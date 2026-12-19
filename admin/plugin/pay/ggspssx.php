<?php
require_once dirname(__DIR__, 3) . '/cofd/admin_guard.php';

header("Content-type:text/html;charset=utf-8");
require('../../../cofd/common.php');
$bmen = isset($_POST['sbnmd']) ? (string)$_POST['sbnmd'] : '';
$name = isset($_POST['name']) ? (string)$_POST['name'] : '';
$description = isset($_POST['description']) ? (string)$_POST['description'] : '';
$price = isset($_POST['price']) ? (int)$_POST['price'] : 0;
$stmt = $conn->prepare("UPDATE shopsp SET spname = ?, spjs = ?, spjg = ? WHERE spkm = ?");
$stmt->bind_param('ssis', $name, $description, $price, $bmen);
$stmt->execute();
$stmt->close();
$conn->close();
?>