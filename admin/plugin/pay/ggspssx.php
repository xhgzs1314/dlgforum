<?php
header("Content-type:text/html;charset=utf-8");
require('../../../cofd/common.php');
$bmen = $_POST['sbnmd'];
$name = $_POST['name'];
$description = $_POST['description'];
$price = $_POST['price'];
$sql = "UPDATE shopsp SET spname = '$name', spjs = '$description', spjg = '$price' WHERE spkm = '$bmen'";  
$conn->query($sql);
$conn->close(); 
?>