<?php
require_once dirname(__DIR__, 1) . '/cofd/admin_guard.php';

header("Content-type:text/html;charset=utf-8");
include("../cofd/locokie.php");
require('../cofd/common.php');
$id=$_GET['id'];
$name=$_POST['name'];
$jl=$_POST['jl'];
$jld=$_POST['jld'];
$sql = "UPDATE post_class SET names=?, describeion=?, levels=? WHERE id=?";
$stmt = $conn->prepare($sql);

if ($stmt) {
    $stmt->bind_param("ssss", $name, $jl, $jld, $id);

    if ($stmt->execute()) {
        echo "<script>alert('OK');location='classlist.php';</script>";
    } else {
        echo "Error updating record: " . $stmt->error;
    }
} else {
    echo "Error preparing SQL statement: " . $conn->error;
}
?>