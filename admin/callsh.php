<?php
header("Content-type:text/html;charset=utf-8");
include("../cofd/locokie.php");
require("../cofd/common.php");
$dellkey=$_GET['delkey'];
$zt=$_GET['zt'];
$chose = $_GET['chose'];
$title = $_GET['bt'];
$sql = "SELECT * FROM post WHERE id = " . $dellkey;  
$result = $conn->query($sql);  
$wbbi = "364$dellkey";
$sqm = "帖子($title)审核进度通知";
if ($result->num_rows > 0) {  
    $row = $result->fetch_assoc();  
    if($chose == '1'){
    $sql = "UPDATE post SET zt='" . '1' . "' WHERE id=" . $dellkey;  
    $bdwz = "您的帖子：$title</br>审核通过，望再接再厉";
    }elseif($chose == '0'){
    $sql = "DELETE FROM post WHERE id=" . $dellkey;  
    $bdwz = "您的帖子：$title</br>已被删除";
    }
    $conn->query($sql);
    $stmt = $conn->prepare("INSERT INTO mail (id,title,content,user_for) VALUES (?,?,?,?)");  
	$stmt->bind_param("ssss",$wbbi,$sqm, $bdwz,$zt);
    $stmt->execute();
    echo "<script>alert('OK');location='keyplus.php';</script>"; 
} else {  
    echo "<script>alert('ERROR');location='keyplus.php';</script>";  
}
$stmt->close();  
$conn->close(); 
?>