<?php
require_once dirname(__DIR__, 3) . '/cofd/admin_guard.php';

header("Content-type:text/html;charset=utf-8");
include("../../../cofd/common.php");
$dellkey=$_GET['delkey'];
$dellkeym=$_GET['delkeym'];
if($dellkey=="")
{
}
else
{
    $stmt = $conn->prepare("DELETE FROM shop WHERE spkm = ?");
    $stmt->bind_param('s', $dellkey);
    if ($stmt->execute()) {
      $stmt->close();
      echo "<script>alert('OK'); location='./fsshopd.php?delkey=" . urlencode($dellkeym) . "';</script>";
    } else {
      $stmt->close();
      echo "<script>alert('失败！'); location='./fsshopd.php?delkey=" . urlencode($dellkeym) . "';</script>";
    }
}
?>