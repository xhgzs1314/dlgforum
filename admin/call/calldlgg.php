<?php
require_once dirname(__DIR__, 2) . '/cofd/admin_guard.php';

	header("content-type:text/html;charset=utf-8");
	require('../../cofd/common.php');
	$wbbi=$_POST['ggid'];
	$sqm=$_POST['title'];
	$bdwz=$_POST['zygg'];
	$bdfpp=$_POST['fsdx'];
	if (is_array($bdfpp) && count($bdfpp) > 0) {
		$text = implode('|', $bdfpp);
	} else {
		$text = ''; 
	}
	if (empty($sqm) || empty($bdwz) ) {  
	    echo "<script>alert('所有信息都要填！');location='../dl.php?mno=gg';</script>";  
	    exit;  
	}  
	$stmt = $conn->prepare("INSERT INTO mail (id,title,content,user_for) VALUES (?,?,?,?)");  
	$stmt->bind_param("ssss",$wbbi,$sqm, $bdwz,$text);
	if ($stmt->execute()) {  
	    echo "<script>alert('OK');location='../dl.php?mno=gg';</script>";  
	} else {  
	    echo "<script>alert('失败');location='../dl.php?mno=gg';</script>";  
	    echo "Error: " . $stmt->error; 
	}  
	$stmt->close();  
	$conn->close();  
?>