<?php  
 $fmc_l = __DIR__.'/../config.php';  
 require $fmc_l;
$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);    
if ($conn->connect_error) {    
    die("连接失败: " . $conn->connect_error);    
}  
$tabsearch = "shopspfllist";
 $sql = "SHOW TABLES LIKE '$tabsearch'";
   $result = $conn->query($sql);  
   if ($result->num_rows > 0) {  
   } else {  
 header("Location: /juk.html");
 exit; 
 }
$currentVersion = phpversion();  
if (version_compare($currentVersion, '7.2.0') >= 0) { 
 }else{
	 echo 'php版本必须是7.2及以上';
	 exit;
 }

?>