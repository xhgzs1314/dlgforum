<?php
/**
 * 删除帖子及评论树（N-01/N-03）
 * - AES token + 登录校验 + 仅作者可删除
 * - 全部参数化
 */
require_once __DIR__ . '/../cofd/bootstrap.php';
require_once __DIR__ . '/../cofd/common.php';

function delete_comments_tree($cid, $conn)
{
    $toDelete = array((string)$cid);
    while (!empty($toDelete)) {
        $current = array_shift($toDelete);
        $stmt = $conn->prepare("DELETE FROM comments WHERE cid = ?");
        $stmt->bind_param('s', $current);
        $stmt->execute();
        $stmt->close();
        $sel = $conn->prepare("SELECT `cid` FROM `comments` WHERE `from` = ?");
        $sel->bind_param('s', $current);
        $sel->execute();
        $res = $sel->get_result();
        while ($row = $res->fetch_assoc()) {
            $toDelete[] = (string)$row['cid'];
        }
        $sel->close();
    }
}

if (!isset($_SERVER['REQUEST_METHOD']) || strtoupper($_SERVER['REQUEST_METHOD']) !== 'POST') {
    dg_json_response(array('type' => 'error', 'message' => '非法请求'), 405);
}
$rawData = file_get_contents('php://input');
$data = json_decode((string)$rawData, true);
if (!is_array($data)) {
    dg_json_response(array('type' => 'error', 'message' => '非法请求'), 400);
}
dg_require_post_aes_token($data);
$sess = dg_require_user_api();
$uid = (string)$sess['uid'];
$cid = isset($data['cid']) ? (string)$data['cid'] : '';
if ($cid === '') {
    dg_json_response(array('type' => 'error', 'message' => '参数错误'), 400);
}
$owner = $conn->prepare("SELECT id, phead, class, fromer, timei FROM post WHERE id = ? LIMIT 1");
$owner->bind_param('s', $cid);
$owner->execute();
$row = $owner->get_result()->fetch_assoc();
$owner->close();
if (!$row) {
    dg_json_response(array('type' => 'error', 'message' => '帖子不存在'), 404);
}
if ((string)$row['fromer'] !== $uid) {
    dg_log('content', 'post_delete_forbidden', array('post_id' => $cid, 'uid' => $uid));
    dg_json_response(array('type' => 'error', 'message' => '无权删除他人帖子'), 403);
}
$conn->begin_transaction();
try {
    $stmt = $conn->prepare("DELETE FROM comments WHERE post_id = ?");
    $stmt->bind_param('s', $cid);
    $stmt->execute();
    $stmt->close();
    delete_comments_tree($cid, $conn);
    $stmt = $conn->prepare("DELETE FROM post WHERE id = ?");
    $stmt->bind_param('s', $cid);
    $stmt->execute();
    $stmt->close();
    $conn->commit();
    dg_log('content', 'post_deleted', array('post_id' => $cid, 'uid' => $uid));
    dg_audit('post.delete', 'post', $cid, $row, array('deleted' => true, 'by_owner' => true, 'uid' => $uid), $uid);
    $conn->close();
    echo json_encode(array('type' => 'success', 'message' => '删除成功'), JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
    $conn->rollback();
    $conn->close();
    dg_log('content', 'post_delete_failed', array('error' => $e->getMessage()));
    echo json_encode(array('type' => 'error', 'message' => '删除失败'), JSON_UNESCAPED_UNICODE);
}
