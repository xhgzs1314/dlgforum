<?php
header("Content-type:text/html;charset=utf-8");
include("../cofd/locokie.php");
include("../cofd/common.php");
$dellkey=$_GET['delkey'];
$userid=$_GET['userid'];
$deltitle = $_GET['utitle'];
$wbbi = "564$dellkey";
$sqm = "帖子($deltitle)删除通知";
$bdwz = "您的帖子：$deltitle</br>已被管理员删除";
if($dellkey=="")
{
    die("删除的值不可为空");
}
else
{
    $sql = "DELETE FROM post WHERE id = '" . $dellkey . "'";
    if ($conn->query($sql) === TRUE) {
    $stmt = $conn->prepare("INSERT INTO mail (id,title,content,user_for) VALUES (?,?,?,?)");  
	$stmt->bind_param("ssss",$wbbi,$sqm, $bdwz,$userid);
    $stmt->execute();
    echo "<script>alert('删除成功');location='keylist.php';</script>";
    } else {
    echo "<script>alert('没有找到！');location='keylist.php';</script>";
    } 
}
$stmt->close();  
$conn->close(); 
?>