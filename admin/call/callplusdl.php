<?php
require_once dirname(__DIR__, 2) . '/cofd/admin_guard.php';

	header("content-type:text/html;charset=utf-8");
	require('../../cofd/common.php');
	$sqm=$_POST['title'];
	$bdwz=$_POST['zygg'];
	if (empty($sqm) || empty($bdwz) ) {  
	    echo "<script>alert('所有信息都要填！');location='../dl.php?mno=dllist';</script>";  
	    exit;  
	}  
	$stmt = $conn->prepare("INSERT INTO dlusers (user,pass) VALUES (?, ?)");  
	$stmt->bind_param("ss", $sqm, $bdwz);
	if ($stmt->execute()) {  
	    echo "<script>alert('OK');location='../dl.php?mno=dllist';</script>";  
	} else {  
	    echo "<script>alert('失败');location='../dl.php?mno=dllist';</script>";  
	    echo "Error: " . $stmt->error; 
	}  
	$stmt->close();  
	$conn->close();  
?>