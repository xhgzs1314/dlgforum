<?php
require_once dirname(__DIR__, 3) . '/cofd/admin_guard.php';

header("Content-type:text/html;charset=utf-8");
include("../../../cofd/common.php");
$dellkey=$_GET['delkey'];
$bkey=$_GET['bkey'];
if($dellkey=="")
{
}
else
{
    $stmt = $conn->prepare("DELETE FROM kami WHERE id = ?");
    $stmt->bind_param('s', $dellkey);
    if ($stmt->execute()) {
        $stmt->close();
        echo "<script>alert('OK'); location='./kami.php?delkey=" . urlencode($bkey) . "&mno=gl';</script>";
    } else {
        $stmt->close();
        echo "<script>alert('失败'); location='./kami.php?delkey=" . urlencode($bkey) . "&mno=gl';</script>";
    }
}
?>