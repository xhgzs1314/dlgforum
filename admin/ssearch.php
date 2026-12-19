<?php
require_once dirname(__DIR__, 1) . '/cofd/admin_guard.php';

require('../config.php');

$mysqli = new mysqli($db_host, $db_user, $db_pass, $db_name);

if ($mysqli->connect_error) {
    die("连接失败: " . $mysqli->connect_error);
}

$searchTerm = isset($_GET['search']) ? $_GET['search'] : '';

$sql = "SELECT id, username FROM user WHERE id LIKE ? OR username LIKE ?";

$stmt = $mysqli->prepare($sql);
if ($stmt === false) {
    die("准备SQL语句失败: " . $mysqli->error);
}

$searchTermLike = '%' . $searchTerm . '%';
$stmt->bind_param('ss', $searchTermLike, $searchTermLike);

$stmt->execute();
$result = $stmt->get_result();

$users = array();
while ($user = $result->fetch_assoc()) {
    $users[] = $user;
}
echo json_encode(['results' => $users]);
$stmt->close();
$mysqli->close();
?>