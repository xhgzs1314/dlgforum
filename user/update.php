<?php
require('../cofd/common.php');
$content = $_GET['tximg'];
$id2 = $_GET['id'];
    $sql= "UPDATE user SET tximg='" . $content . "' WHERE id=" . $id2;  
    $conn->query($sql);
    echo "<script>sessionStorage.setItem('sspng', '" . $content . "');</script>";
    echo "<script>alert('OK');location='../user/';</script>";  
    exit();
    $conn->close();
?>