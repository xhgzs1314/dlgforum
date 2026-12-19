<?php
require_once dirname(__DIR__, 3) . '/cofd/admin_guard.php';

	header("content-type:text/html;charset=utf-8");
	require('../../../cofd/common.php');
	$flm=$_POST['name'];
	 $flkey = substr(str_shuffle('0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ'), 0, 5); 
	$stmt = $conn->prepare("INSERT INTO shopspfllist (flm,flkey) VALUES (?,?)");  
	$stmt->bind_param("ss", $flm, $flkey);
	if ($stmt->execute()) {  
	    echo "<script>alert('OK');location='./flglst.php';</script>";  
	} else {  
	    echo "<script>alert('失败');location='./flglst.php';</script>";  
	    echo "Error: " . $stmt->error; 
	}  
	$stmt->close();  
	$conn->close();  
?>