<?php
header("Content-type:text/html;charset=utf-8");
require $_SERVER['DOCUMENT_ROOT'] . '/cofd/common.php';
$user=$_POST['username'];
$pass=$_POST['password'];
$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);  
$stmt = $conn->prepare("SELECT * FROM users WHERE username = ? AND password = ?");  
$stmt->bind_param("ss", $user, $pass); 
$stmt->execute();  
$result = $stmt->get_result();  
$row = $result->fetch_assoc(); 
if ($result->num_rows > 0) {    
	$userId = htmlspecialchars($row['username'], ENT_QUOTES, 'UTF-8');
	echo "<script>sessionStorage.setItem('users', '" . $userId . "');</script>"; 
    echo "<script>alert('账号密码正确！登录成功');location='../index.php';</script>";  
} else {  
    echo "<script>alert('管理员账号或密码错误!');location='../login.php';</script>";  
}   
$stmt->close();  
$conn->close(); 
?>