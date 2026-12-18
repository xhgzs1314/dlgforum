<?php
require('../cofd/common.php');
$userid = $_GET['userid'] ?? '1';
$date = $_GET['date'] ?? date('Y-m-d'); 
$sql = "SELECT * FROM user WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $userid);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $qddate = $row['qddate']; 
    $coins = $row['spkcin']; 
} else {
    $response = ['type' => 'error', 'message' => '未找到用户。'];
    echo json_encode($response);
    exit;
}
if ($qddate == date('Y-m-d') || $date < date('Y-m-d') || $date > date('Y-m-d')) {
    $response = ['type' => 'error', 'message' => '今天已经签到过了或禁止补签。'];
    echo json_encode($response);
    exit;
}
$newCoins = $coins + 100; 
$sqlUpdate = "UPDATE user SET spkcin = ?, qddate = ? WHERE id = ?";
$stmt = $conn->prepare($sqlUpdate);
$stmt->bind_param("sss", $newCoins, $date, $userid); 

if ($stmt->execute()) {
    $response = ['type' => 'success', 'message' => '签到成功，已奖励100穗币。'];
} else {
    $response = ['type' => 'error', 'message', '签到失败，请稍后再试。'];
}

$stmt->close();
$conn->close();

header('Content-Type: application/json');
echo json_encode($response, JSON_PRETTY_PRINT);
?>