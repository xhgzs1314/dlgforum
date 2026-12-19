<?php
/**
 * 删除评论（N-01/N-03）
 * - AES token + 登录校验
 * - 仅评论作者或帖子作者可删除
 * - 全部参数化
 */
require_once __DIR__ . '/../cofd/bootstrap.php';
require_once __DIR__ . '/../cofd/common.php';

function delete_comment_tree($cid, $conn)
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
$stmt = $conn->prepare("SELECT c.cid, c.comment, c.post_id, c.user_id, p.fromer FROM comments c LEFT JOIN post p ON p.id = c.post_id WHERE c.cid = ? LIMIT 1");
$stmt->bind_param('s', $cid);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();
$stmt->close();
if (!$row) {
    dg_json_response(array('type' => 'error', 'message' => '评论不存在'), 404);
}
if ((string)$row['user_id'] !== $uid && (string)$row['fromer'] !== $uid) {
    dg_log('content', 'comment_delete_forbidden', array('cid' => $cid, 'uid' => $uid));
    dg_json_response(array('type' => 'error', 'message' => '无权删除该评论'), 403);
}
$conn->begin_transaction();
try {
    delete_comment_tree($cid, $conn);
    $conn->commit();
    dg_log('content', 'comment_deleted', array('cid' => $cid, 'uid' => $uid));
    dg_audit('comment.delete', 'comment', $cid, $row, array('deleted' => true, 'uid' => $uid), $uid);
    $conn->close();
    echo json_encode(array('type' => 'success', 'message' => '删除成功'), JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
    $conn->rollback();
    $conn->close();
    dg_log('content', 'comment_delete_failed', array('error' => $e->getMessage()));
    echo json_encode(array('type' => 'error', 'message' => '删除失败'), JSON_UNESCAPED_UNICODE);
}
