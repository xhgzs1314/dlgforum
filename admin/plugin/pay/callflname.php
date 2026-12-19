<?php
require_once dirname(__DIR__, 3) . '/cofd/admin_guard.php';

header("Content-type:text/html;charset=utf-8");
require('../../../cofd/common.php');
$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
$name = isset($_POST['name']) ? (string)$_POST['name'] : '';
$stmt = $conn->prepare("SELECT id FROM shopspfllist WHERE id = ? LIMIT 1");
$stmt->bind_param('i', $id);
$stmt->execute();
$exists = $stmt->get_result()->num_rows > 0;
$stmt->close();
if ($exists) {
    $stmt = $conn->prepare("UPDATE shopspfllist SET flm = ? WHERE id = ?");
    $stmt->bind_param('si', $name, $id);
    if ($stmt->execute()) {
        $stmt->close();
        echo "<script>alert('OK');location='./flglst.php';</script>";
    } else {
        $stmt->close();
        echo "<script>alert('更新失败');location='./flglst.php';</script>";
    }
} else {
    echo "<script>alert('ERROR');location='./flglst.php';</script>";
}
?>