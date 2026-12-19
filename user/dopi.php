<?php
/**
 * 私信联系人检索（N-01）
 */
require_once __DIR__ . '/../cofd/bootstrap.php';
require_once __DIR__ . '/../cofd/common.php';

header('Content-Type: application/json; charset=utf-8');
$sess = dg_require_user_api();
$uid = (string)$sess['uid'];
$searchValue = isset($_GET['searchValue']) ? trim((string)$_GET['searchValue']) : '';
if ($searchValue === '' || strlen($searchValue) > 40) {
    echo json_encode([], JSON_UNESCAPED_UNICODE);
    exit;
}
$like1 = '%|' . $searchValue;
$like2 = $searchValue . '|%';
$stmt = $conn->prepare("SELECT tperson, home FROM messages WHERE tperson LIKE ? OR tperson LIKE ?");
$stmt->bind_param('ss', $like1, $like2);
$stmt->execute();
$result = $stmt->get_result();
$rows = [];
while ($row = $result->fetch_assoc()) {
    $rows[] = $row;
}
$stmt->close();

$users = [];
foreach ($rows as $row) {
    $tpersonValue = (string)$row['tperson'];
    if (strpos($tpersonValue, '|' . $searchValue) !== false) {
        $parts = explode('|', $tpersonValue, 2);
        $userId = $parts[0];
    } else {
        $parts = explode('|', $tpersonValue, 2);
        $userId = isset($parts[1]) ? $parts[1] : '';
    }
    // 仅返回与当前用户相关的会话联系人
    if (strpos($tpersonValue, $uid . '|') === false && strpos($tpersonValue, '|' . $uid) === false) {
        continue;
    }
    if ($userId === '' || $userId === $uid) {
        continue;
    }
    $uStmt = $conn->prepare("SELECT uname, tximg FROM user WHERE id = ? LIMIT 1");
    $uStmt->bind_param('s', $userId);
    $uStmt->execute();
    $uRow = $uStmt->get_result()->fetch_assoc();
    $uStmt->close();
    if ($uRow) {
        $uRow['home'] = $row['home'];
        $uRow['tszid'] = $userId;
        $users[] = $uRow;
    }
}
$contactColors = dg_role_color_map($conn, array_column($users, 'tszid'));
foreach ($users as $k => $u) {
    $users[$k]['color'] = isset($contactColors[$u['tszid']]) ? $contactColors[$u['tszid']] : '';
}
$conn->close();
echo json_encode($users, JSON_UNESCAPED_UNICODE);
