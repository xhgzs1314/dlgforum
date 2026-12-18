<?php
require('../cofd/common.php');
$title = $_GET['uname'];
$content = $_GET['tximg'];
$id2 = $_GET['id'];
$sql = "UPDATE user SET uname='" . $title . "' WHERE id=" . $id2; 
if ($conn->query($sql) === TRUE) { 
    $sql= "UPDATE user SET tximg='" . $content . "' WHERE id=" . $id2;  
    $conn->query($sql);
    echo "<script>alert('OK');location='../user/';</script>";  
    exit();
} else {  
    echo "Error updating record: " . $conn->error;  
    exit();
}  
?>