<?php
require '../../../cofd/common.php';
$delkey = $_GET['dellkey'];
$km = $_POST['kmil'];
$lines = explode("\n", $km);
foreach ($lines as $line) {  
$sql = "INSERT INTO kami (km,gs) VALUES ('$line','$delkey')"; 
if ($conn->query($sql) === TRUE) { 
		echo "<script>alert('OK'); location='./kami.php?delkey=$delkey';</script>";
		}else{
				echo "<script>alert('失败'); location='./kami.php?delkey=$delkey';</script>";
		}
		}
		$conn->close();  