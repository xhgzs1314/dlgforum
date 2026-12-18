<?php  
 $fmc_l = __DIR__.'/../config.php';  
 require $fmc_l;
$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);    
if ($conn->connect_error) {    
    die("连接失败: " . $conn->connect_error);    
}  
$currentVersion = phpversion();  
if (version_compare($currentVersion, '7.4.0') >= 0) { 
 }else{
	 echo 'php版本必须是7.4及以上';
	 exit;
 }
?>