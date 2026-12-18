<?php
define('token', 'yhalpomxhys0183');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('HTTP/1.0 404 Forbidden');
    exit;
}

$auth_token = isset($_POST['token']) ? $_POST['token'] : null;
if ($auth_token === null) {
    header('HTTP/1.0 404 Forbidden');
    exit;
}
if ($auth_token != token) {
    header('HTTP/1.0 405 Forbidden');
    exit;
}
require('../cofd/common.php');
$id2 = isset($_POST['id']) ? intval($_POST['id']) : 0;
if ($id2 <= 0) {
    die('参数错误');
}
$updateFields = array();
$params = array();
$types = '';
if (isset($_POST['tximg']) && !empty($_POST['tximg'])) {
    $updateFields[] = "tximg = ?";
    $params[] = $_POST['tximg'];
    $types .= 's';
}
if (isset($_POST['uname']) && !empty($_POST['uname'])) {
    $updateFields[] = "uname = ?";
    $params[] = $_POST['uname'];
    $types .= 's';
}
if (isset($_POST['bdmail']) && !empty($_POST['bdmail'])) {
    $updateFields[] = "bdmail = ?";
    $params[] = $_POST['bdmail'];
    $types .= 's';
}
if (isset($_POST['signature']) && !empty($_POST['signature'])) {
    $updateFields[] = "signature = ?";
    $params[] = $_POST['signature'];
    $types .= 's';
}
if (empty($updateFields)) {
    echo "<script>alert('没有要修改的内容');window.location.href='../user/';</script>";
    exit;
}
$sql = "UPDATE user SET " . implode(', ', $updateFields) . " WHERE id = ?";
$params[] = $id2;
$types .= 'i';
$stmt = $conn->prepare($sql);
if ($stmt === false) {
    die('SQL预处理失败: ' . $conn->error);
}
$stmt->bind_param($types, ...$params);
$result = $stmt->execute();
if ($result) {
    if (isset($_POST['tximg'])) {
        echo "<script>sessionStorage.setItem('sspng', '" . addslashes($_POST['tximg']) . "');</script>";
    }
    echo "<script>alert('✨ 仙籍更新成功！');window.location.href='../user/';</script>";
} else {
    echo "<script>alert('更新失败，请重试');window.location.href='../user/';</script>";
}

$stmt->close();
$conn->close();
exit;
?>