<?php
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
require('../cofd/common.php');
$content = $_POST['tximg'];
$id2 = $_POST['id'];
    $sql= "UPDATE user SET tximg='" . $content . "' WHERE id=" . $id2;  
    $conn->query($sql);
    echo "<script>sessionStorage.setItem('sspng', '" . $content . "');</script>";
    echo "<script>alert('OK');location='../user/';</script>";  
    exit();
    $conn->close();
?>