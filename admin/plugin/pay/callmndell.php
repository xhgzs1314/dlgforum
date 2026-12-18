<?php
header("Content-type:text/html;charset=utf-8");
include("../../../cofd/common.php");
$dellkey=$_GET['delkey'];
$bkey=$_GET['bkey'];
if($dellkey=="")
{
}
else
{
    $sql = "DELETE FROM kami WHERE id = '" . $dellkey . "'";
    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('OK'); location='./kami.php?delkey=$bkey&mno=gl';</script>";
    } else {
   echo "<script>alert('失败'); location='./kami.php?delkey=$bkey&mno=gl';</script>";
    }
}
?>