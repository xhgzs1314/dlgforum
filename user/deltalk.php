<?php
/**
 * 删除私信会话（N-01）
 */
require_once __DIR__ . '/../cofd/bootstrap.php';
require_once __DIR__ . '/../cofd/safetp.php';
require_once __DIR__ . '/../cofd/common.php';

$sess = dg_user_session();
$me = (string)$sess['uid'];
$qqzid = isset($_GET['qqqzid']) ? trim((string)$_GET['qqqzid']) : '';
$sqzid = isset($_GET['sqzid']) ? trim((string)$_GET['sqzid']) : '';
if (!preg_match('/^[0-9A-Za-z_]{1,32}$/', $qqzid) || !preg_match('/^[0-9A-Za-z_]{1,32}$/', $sqzid)) {
    http_response_code(400);
    exit;
}
if ($qqzid !== $me) {
    http_response_code(403);
    exit;
}
if ($qqzid === $sqzid) {
    http_response_code(400);
    exit;
}
$tperson1 = $qqzid . '|' . $sqzid;
$tperson2 = $sqzid . '|' . $qqzid;
$stmt = $conn->prepare("SELECT id, homelink FROM messages WHERE tperson = ? OR tperson = ?");
$stmt->bind_param('ss', $tperson1, $tperson2);
$stmt->execute();
$result = $stmt->get_result();
$rows = [];
while ($row = $result->fetch_assoc()) {
    $rows[] = $row;
}
$stmt->close();
if (empty($rows)) {
    http_response_code(400);
    $conn->close();
    exit;
}
$baseDir = realpath(dirname(__DIR__) . '/api/message');
foreach ($rows as $row) {
    $homelink = (string)$row['homelink'];
    if ($baseDir !== false && preg_match('#^\.\./api/message/[^/]+\.txt$#', $homelink)) {
        $target = dirname(__DIR__) . '/api/message/' . basename($homelink);
        $real = realpath($target);
        if ($real !== false && strpos($real, $baseDir . DIRECTORY_SEPARATOR) === 0 && is_file($real)) {
            @unlink($real);
        }
    }
    $del = $conn->prepare("DELETE FROM messages WHERE id = ?");
    $newid = (int)$row['id'];
    $del->bind_param('i', $newid);
    $del->execute();
    $del->close();
}
dg_log('chat', 'private_conversation_deleted', array('uid' => $me, 'peer' => $sqzid));
http_response_code(250);
$conn->close();
