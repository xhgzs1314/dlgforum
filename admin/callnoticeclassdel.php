<?php
require_once dirname(__DIR__, 1) . '/cofd/admin_guard.php';

header("Content-type:text/html;charset=utf-8");
include("../cofd/locokie.php");
include("../cofd/common.php");
$dellkey=$_GET['delkey'];
if($dellkey=="")
{
    die("删除的值不可为空");
}
else
{
    $stmt = $conn->prepare("DELETE FROM notice_class WHERE id = ?");
    $stmt->bind_param('s', $dellkey);
    if ($stmt->execute()) {
    echo "<script>alert('删除成功');location='classlist.php';</script>";
    } else {
    echo "<script>alert('没有找到！');location='classlist.php';</script>";
    } 
    $stmt->close();
}
$conn->close(); 
?>