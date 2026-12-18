<?php
include('../../config.php');
$newpass = $_POST['newpass'];
$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);  
if ($conn->connect_error) {  
    die("连接失败: " . $conn->connect_error);  
} 
$username = 'admin';
$stmt = $conn->prepare("UPDATE users SET password = ? WHERE username = ?");  
$stmt->bind_param("ss", $newpass, $username); 
if ($stmt->execute() === true) {  
    return 'succs';
} else {  
    echo "失败: " . $stmt->error;  
}  
$stmt->close();  
$conn->close();  
?>