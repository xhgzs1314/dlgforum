<?php
/**
 * 发布帖子（N-01/N-05）
 */
require_once __DIR__ . '/../cofd/bootstrap.php';
require_once __DIR__ . '/../cofd/safetp.php';
require_once __DIR__ . '/../cofd/common.php';

dg_require_post_raw_token();

$title = isset($_POST['title']) ? trim((string)$_POST['title']) : '';
$content = isset($_POST['content']) ? (string)$_POST['content'] : '';
$fromclass = isset($_POST['fromclass']) ? trim((string)$_POST['fromclass']) : '';
$sess = dg_user_session();
$fromer = (string)$sess['uid'];
$time_now = date('Y-m-d H:i:s');

if ($title === '' || $content === '') {
    echo "<script>alert('标题和内容不能为空');window.location.href = '../user/';</script>";
    exit;
}
if (mb_strlen($title) > 120) {
    $title = mb_substr($title, 0, 120);
}
if ($fromclass === '') {
    $fromclass = 'noclass';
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
$zt = '0';
$stmt = $conn->prepare("INSERT INTO post (id, phead, pbody, zt, fromer, timei, class) VALUES (?,?,?,?,?,?,?)");
$stmt->bind_param('sssssss', $id, $title, $content2, $zt, $fromer, $time_now, $fromclass);
if ($stmt->execute()) {
    $stmt->close();
    dg_log('content', 'post_created', array('post_id' => $id, 'uid' => $fromer, 'class' => $fromclass));
    $conn->close();
    echo "<script>alert('帖子发布成功，请耐心等待审核');window.location.href = '../user/';</script>";
    exit;
}
$stmt->close();
dg_log('content', 'post_create_failed', array('uid' => $fromer, 'error' => $conn->error));
$conn->close();
echo "<script>alert('帖子发布失败，请稍后重试');window.location.href = '../user/';</script>";
exit;
