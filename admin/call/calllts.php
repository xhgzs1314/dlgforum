<?php
require_once dirname(__DIR__, 2) . '/cofd/admin_guard.php';

header("Content-type:text/html;charset=utf-8");
$kg = $_POST['kg'];
$bn = $_POST['bn'];
$file_path = '../../api/config.json';
$jsonString = file_get_contents($file_path);
$configData = json_decode($jsonString, true);
$configData[0] = $kg * 1000;
$configData[1] = $bn;
$jsonString = json_encode($configData, JSON_UNESCAPED_UNICODE);  
file_put_contents($file_path, $jsonString); 
echo "<script>alert('OK');location='../lts-pz.php';</script>";  