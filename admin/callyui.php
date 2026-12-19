<?php
require_once dirname(__DIR__, 1) . '/cofd/admin_guard.php';

header("Content-type:text/html;charset=utf-8");
include("../cofd/locokie.php");
require('../cofd/common.php');
$id = isset($_GET['id']) ? (string)$_GET['id'] : '';
$name = isset($_POST['name']) ? (string)$_POST['name'] : '';
$jl = isset($_POST['jl']) ? (string)$_POST['jl'] : '';
$stmt = $conn->prepare("SELECT id FROM post WHERE id = ? LIMIT 1");
$stmt->bind_param('s', $id);
$stmt->execute();
$exists = $stmt->get_result()->num_rows > 0;
$stmt->close();
if ($exists) {
    $stmt = $conn->prepare("UPDATE post SET phead = ?, pbody = ? WHERE id = ?");
    $stmt->bind_param('sss', $name, $jl, $id);
    if ($stmt->execute()) {
        $stmt->close();
        dg_log('audit', 'admin_post_updated', array('post_id' => $id, 'admin' => $session['u']));
        echo "<script>alert('OK');location='keylist.php';</script>";
    } else {
        $stmt->close();
        echo "<script>alert('更新失败');location='keylist.php';</script>";
    }
} else {
    echo "<script>alert('ERROR');location='keylist.php';</script>";
}
?>