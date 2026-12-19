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
    $stmt = $conn->prepare("DELETE FROM keybn WHERE keyz = ?");
    $stmt->bind_param('s', $dellkey);
    if ($stmt->execute()) {
        $stmt->close();
        echo "<script>alert('删除成功');location='../keylist.php';</script>";
    } else {
        $stmt->close();
        echo "<script>alert('没有找到这个key！');location='../keylist.php';</script>";
    }
}
?>