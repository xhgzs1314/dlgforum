<?php
/**
 * 发布帖子（N-01/N-05/F-03/H-01）
 * - 传统表单提交：沿用 alert + 跳转（兼容旧客户端）
 * - AJAX（X-Requested-With: XMLHttpRequest）：返回 JSON，由 SPA 局部提示
 * - 发布成功后解析 @提及（mention 表）并给被提及者累加未读
 */
require_once __DIR__ . '/../cofd/bootstrap.php';
require_once __DIR__ . '/../cofd/common.php';
require_once __DIR__ . '/../cofd/mention.php';
require_once __DIR__ . '/../cofd/unread.php';
require_once __DIR__ . '/../cofd/tags.php';
// 注意：本文件不 require safetp.php —— safetp 会向响应注入 token 脚本，
// 会污染 AJAX JSON 响应；此处直接用 dg_user_session() 判会话。

dg_require_post_raw_token();

$isAjax = isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower((string)$_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';

function callplus_deny($isAjax, $resp, $status)
{
    if ($isAjax) {
        dg_json_response($resp, $status);
    }
    echo "<script>alert('" . dg_e($resp['message']) . "');window.location.href = '../user/';</script>";
    exit;
}

$title = isset($_POST['title']) ? trim((string)$_POST['title']) : '';
$content = isset($_POST['content']) ? (string)$_POST['content'] : '';
$fromclass = isset($_POST['fromclass']) ? trim((string)$_POST['fromclass']) : '';
$tagInput = isset($_POST['tag_ids']) ? $_POST['tag_ids'] : (isset($_POST['tags']) ? $_POST['tags'] : array());
$sess = dg_user_session();
if (!$sess) {
    if ($isAjax) {
        dg_json_response(array('type' => 'error', 'message' => '未登录或登录已过期'), 401);
    }
    header('Location: /user/lgreg.php');
    exit;
}
$fromer = (string)$sess['uid'];
$time_now = date('Y-m-d H:i:s');

if ($title === '' || $content === '') {
    if ($isAjax) {
        dg_json_response(array('type' => 'error', 'message' => '标题和内容不能为空'), 400);
    }
    echo "<script>alert('标题和内容不能为空');window.location.href = '../user/';</script>";
    exit;
}
if (mb_strlen($title) > 120) {
    $title = mb_substr($title, 0, 120);
}
if ($fromclass === '') {
    $fromclass = 'noclass';
}
/* E-01：标签参数权威校验（最多 5 个、必须存在），不通过则不进入治理链路 */
$tagCheck = dg_tags_validate_ids($conn, $tagInput, 5);
if ($tagCheck['invalid'] || $tagCheck['too_many']) {
    callplus_deny($isAjax, array('type' => 'error', 'message' => '标签不存在或最多选择 5 个'), 400);
}
$tagIds = $tagCheck['valid'];

/* G-02/G-03：禁言与验证等级（服务端权威，先于内容落库） */
$mute = dg_mute_gate($conn, $fromer);
if ($mute) {
    callplus_deny($isAjax, $mute, 403);
}
$verify = dg_verify_gate($conn, $fromer);
if ($verify) {
    callplus_deny($isAjax, $verify, 403);
}

/* G-01：板块发帖权限校验（view/post/等级），noclass 不受板块约束 */
if ($fromclass !== 'noclass') {
    $bchk = $conn->prepare("SELECT * FROM post_class WHERE id = ? LIMIT 1");
    $bchk->bind_param('s', $fromclass);
    $bchk->execute();
    $boardRow = $bchk->get_result()->fetch_assoc();
    $bchk->close();
    $denyMsg = '';
    if (!$boardRow || (string)($boardRow['type'] ?? 'board') === 'category') {
        $denyMsg = '发布板块不存在';
    } elseif (!dg_perm_board($conn, $fromer, (string)$boardRow['id'], 'view', false)) {
        $denyMsg = '没有查看该板块的权限';
    } elseif (!dg_perm_board($conn, $fromer, (string)$boardRow['id'], 'post', false)) {
        $denyMsg = '没有在该板块发帖的权限';
    } elseif (dg_user_cultivation_level($conn, $fromer) < (int)($boardRow['levels'] ?? 0)) {
        $denyMsg = '道行不足，无法在该板块发帖';
    }
    if ($denyMsg !== '') {
        dg_log('perm', 'post_denied', array('uid' => $fromer, 'class' => $fromclass, 'reason' => $denyMsg));
        if ($isAjax) {
            dg_json_response(array('type' => 'error', 'message' => $denyMsg), 403);
        }
        echo "<script>alert('" . dg_e($denyMsg) . "');window.location.href = '../user/';</script>";
        exit;
    }
}

function generateUniquePostId($conn, $length = 8)
{
    do {
        $id = (string)random_int(10000000, 99999999);
        $stmt = $conn->prepare("SELECT 1 FROM post WHERE id = ? LIMIT 1");
        $stmt->bind_param('s', $id);
        $stmt->execute();
        $exists = $stmt->get_result()->num_rows > 0;
        $stmt->close();
    } while ($exists);
    return $id;
}

$id = generateUniquePostId($conn);
$content2 = preg_replace('/[\xF0-\xF7].../s', '', $content);
$content2 = dg_sanitize_html($content2);

/* G-03：自动审核（block 拦截 / replace 替换 / alert 告警落审计） */
$automod = dg_automod_evaluate($conn, $fromer, array(
    'title' => array('text' => $title, 'html' => false),
    'content' => array('text' => $content2, 'html' => true),
), 'post', 'post:create');
if ($automod['blocked']) {
    callplus_deny($isAjax, array('type' => 'error', 'code' => 'automod_blocked', 'message' => $automod['message']), 403);
}
$title = (string)$automod['fields']['title'];
$content2 = (string)$automod['fields']['content'];
if (trim($title) === '' || trim(strip_tags($content2)) === '') {
    callplus_deny($isAjax, array('type' => 'error', 'message' => '内容不合法'), 400);
}
/* G-03：帖子慢模式（服务端限流） */
$slow = dg_slowmode_check($conn, 'post', $fromer);
if (!$slow['allowed']) {
    callplus_deny($isAjax, array(
        'type' => 'error',
        'code' => 'slow_mode',
        'message' => $slow['message'],
        'retry_after' => $slow['retry_after'],
        'seconds' => $slow['seconds'],
    ), 429);
}
$zt = '0';
$stmt = $conn->prepare("INSERT INTO post (id, phead, pbody, zt, fromer, timei, class) VALUES (?,?,?,?,?,?,?)");
$stmt->bind_param('sssssss', $id, $title, $content2, $zt, $fromer, $time_now, $fromclass);
if ($stmt->execute()) {
    $stmt->close();
    // E-01：帖子落库后绑定标签（失败不回滚主帖）
    try {
        dg_post_tags_set($conn, $id, $tagIds);
    } catch (Throwable $e) {
        dg_log('content', 'post_tags_failed', array('post_id' => $id, 'error' => $e->getMessage()));
    }
    // F-03：解析正文中的 @提及（mention 表 is_read=0 即未读，排除作者本人）
    try {
        dg_mentions_create($conn, $fromer, 'post', $id, null, $content2);
    } catch (Throwable $e) {
        dg_log('unread', 'post_mention_failed', array('post_id' => $id, 'error' => $e->getMessage()));
    }
    dg_log('content', 'post_created', array('post_id' => $id, 'uid' => $fromer, 'class' => $fromclass));
    dg_audit('post.create', 'post', $id, null, array('title' => $title, 'class' => $fromclass, 'uid' => $fromer, 'tag_ids' => $tagIds));
    if ($isAjax) {
        dg_json_response(array(
            'type' => 'success',
            'message' => '帖子发布成功，等待审核',
            'post_id' => $id,
        ));
    }
    $conn->close();
    echo "<script>alert('帖子发布成功，请耐心等待审核');window.location.href = '../user/';</script>";
    exit;
}
$stmt->close();
dg_log('content', 'post_create_failed', array('uid' => $fromer, 'error' => $conn->error));
if ($isAjax) {
    dg_json_response(array('type' => 'error', 'message' => '帖子发布失败，请稍后重试'), 500);
}
$conn->close();
echo "<script>alert('帖子发布失败，请稍后重试');window.location.href = '../user/';</script>";
exit;
