<?php
require_once dirname(__DIR__, 2) . '/cofd/admin_guard.php';

header("Content-type:text/html;charset=utf-8");
include("../../cofd/common.php");
$dellkey=$_GET['delkey'];
if($dellkey=="")
{
}
else
{
    $stmt = $conn->prepare("DELETE FROM mail WHERE id = ?");
    $stmt->bind_param('s', $dellkey);
    if ($stmt->execute()) {
        $stmt->close();
        echo "<script>alert('删除成功');location='../dl.php?mno=gg';</script>";
    } else {
        $stmt->close();
        echo "<script>alert('没有找到！');location='../dl.php?mno=gg';</script>";
    }
}
?>