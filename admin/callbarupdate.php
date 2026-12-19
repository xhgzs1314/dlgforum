<?php
require_once dirname(__DIR__, 1) . '/cofd/admin_guard.php';

header("Content-type:text/html;charset=utf-8");
include("../cofd/locokie.php");
require('../cofd/common.php');
$id=$_GET['id'];
$name=$_POST['name'];
$jl=$_POST['jl'];
          $sql = "UPDATE bar SET names= ?,describeion=? WHERE id=?"; 
          $stmt = $conn->prepare($sql);  
          $stmt->bind_param("sss", $name,$jl, $id);  
          if($stmt->execute()){
              echo "<script>alert('OK');location='barlist.php';</script>";  
          } else {  
              echo "Error updating record: " . $conn->error;  
          }  
?>