<?php
header("Content-type:text/html;charset=utf-8");
define('token','yhalpomxhys0183');
if ($_SERVER['REQUEST_METHOD']!== 'POST') {
    header('HTTP/1.0 404 Forbidden');
    exit;
}
$auth_token = isset($_POST['token'])? $_POST['token'] : null;
if ($auth_token === null) {
    header('HTTP/1.0 404 Forbidden');
    exit;
}
if($auth_token != token) {
    header('HTTP/1.0 405 Forbidden');
    exit;
}
require '../cofd/common.php';
$user=$_POST['account2'];
$pass=$_POST['password2'];
$stmt = $conn->prepare("SELECT * FROM user WHERE username = ? AND password = ?");  
$stmt->bind_param("ss", $user, $pass); 
$stmt->execute();  
$result = $stmt->get_result(); 
$row = $result->fetch_assoc(); 
if ($result->num_rows > 0) {    
    $userId = htmlspecialchars($row['id'], ENT_QUOTES, 'UTF-8');
    $userName = htmlspecialchars($row['uname'], ENT_QUOTES, 'UTF-8');
    $tximg = $row['tximg'];
    setcookie('user_key_'.$userId,$userId, 0, '/');
    setcookie('user_key',$userId, 0, '/');
    echo "<script>sessionStorage.setItem('user', '" . $userId . "');</script>";
    echo "<script>sessionStorage.setItem('user_nm', '" . $userName . "');</script>";
    echo "<script>sessionStorage.setItem('sspng', '" . $tximg . "');</script>";
    echo "<script>alert('账号密码正确！登录成功');location='./index.php';</script>";  
} else {  
    echo "<script>alert('管理员账号或密码错误!');location='./lgreg.php';</script>";  
}   
$stmt->close();  
$conn->close(); 
?>