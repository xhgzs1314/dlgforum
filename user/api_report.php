<?php
/**
 * L-02 内容举报入口
 * POST /user/api_report.php  (token, target_type, target_id, reason)
 * → {"type":"success","report_id":n}
 *
 * 登录 + DG_TOKEN 双鉴权；目标类型白名单；目标存在性与可见性校验；
 * 同一用户对同一目标只保留一条待处理举报；写入审计日志。
 */
require_once __DIR__ . '/../cofd/bootstrap.php';
require_once __DIR__ . '/../cofd/common.php';

dg_require_post_raw_token();
$sess = dg_require_user_api();
$uid = (string)$sess['uid'];

$targetType = isset($_POST['target_type']) ? trim((string)$_POST['target_type']) : '';
$targetId = isset($_POST['target_id']) ? trim((string)$_POST['target_id']) : '';
$reason = isset($_POST['reason']) ? trim((string)$_POST['reason']) : '';
$allowed = array('post' => '帖子', 'comment' => '评论', 'attachment' => '附件');
if (!isset($allowed[$targetType]) || $targetId === '' || strlen($targetId) > 255) {
    dg_json_response(array('type' => 'error', 'message' => '举报目标无效'), 400);
}
if (mb_strlen($reason, 'UTF-8') < 2 || mb_strlen($reason, 'UTF-8') > 500) {
    dg_json_response(array('type' => 'error', 'message' => '请填写 2~500 字的举报理由'), 400);
}

if ($targetType === 'post') {
    $check = $conn->prepare("SELECT 1 FROM post WHERE id = ? AND zt = '1' LIMIT 1");
} elseif ($targetType === 'comment') {
    $check = $conn->prepare("SELECT 1 FROM comments WHERE cid = ? AND status = 'approved' AND deleted_at IS NULL LIMIT 1");
} else {
    $check = $conn->prepare("SELECT 1 FROM attachment WHERE id = ? AND deleted_at IS NULL LIMIT 1");
}
if (!$check) {
    dg_json_response(array('type' => 'error', 'message' => '目标表不可用'), 500);
}
$check->bind_param('s', $targetId);
$check->execute();
$exists = $check->get_result()->num_rows > 0;
$check->close();
if (!$exists) {
    dg_json_response(array('type' => 'error', 'message' => '举报目标不存在或已被处理'), 404);
}

$dup = $conn->prepare("SELECT id FROM report WHERE reporter_id = ? AND target_type = ? AND target_id = ? AND status = 'pending' LIMIT 1");
if ($dup) {
    $dup->bind_param('sss', $uid, $targetType, $targetId);
    $dup->execute();
    $dupRow = $dup->get_result()->fetch_assoc();
    $dup->close();
    if ($dupRow) {
        dg_json_response(array('type' => 'success', 'report_id' => (int)$dupRow['id'], 'duplicate' => true));
    }
}

$stmt = $conn->prepare("INSERT INTO report (target_type, target_id, reporter_id, reason, status, created_at) VALUES (?, ?, ?, ?, 'pending', NOW())");
if (!$stmt) {
    dg_json_response(array('type' => 'error', 'message' => '举报写入失败'), 500);
}
$stmt->bind_param('ssss', $targetType, $targetId, $uid, $reason);
if (!$stmt->execute()) {
    $stmt->close();
    dg_json_response(array('type' => 'error', 'message' => '举报写入失败'), 500);
}
$rid = (int)$conn->insert_id;
$stmt->close();
dg_audit('report.create', 'report', (string)$rid, null, array(
    'target_type' => $targetType,
    'target_id' => $targetId,
    'reason' => $reason,
), $uid);
dg_json_response(array('type' => 'success', 'report_id' => $rid));
