<?php
require_once dirname(__DIR__, 3) . '/cofd/admin_guard.php';

header("Content-type:text/html;charset=utf-8");
require('../../../cofd/common.php');
$delkey= $_GET['dellkey'];
	$named= $_POST['named'];
	$jsd= $_POST['jsd'];
	$priced= $_POST['priced'];
	 $random = substr(str_shuffle('0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ'), 0, 4);   
	 $sql = "INSERT INTO shop (spname, spjs, spprice,flid, spkm) VALUES (?, ?, ?, ?, ?)";
	 $stmt = $conn->prepare($sql);  
	 $stmt->bind_param("sssss",  $named, $jsd, $priced,$delkey, $random);  
	 $stmt->execute(); 
		echo "<script>alert('OK'); location='./fsshopd.php?delkey=$delkey';</script>";
?>