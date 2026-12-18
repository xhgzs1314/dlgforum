<?php
header("Content-type:text/html;charset=utf-8");
include("../cofd/locokie.php");
require('../cofd/common.php');
$id=$_GET['id'];
$name=$_POST['name'];
$jl=$_POST['jl'];
      $sql = "SELECT * FROM post WHERE id = " . $id;  
      $result = $conn->query($sql);  
      if ($result->num_rows > 0) {  
          $row = $result->fetch_assoc();  
          $sql = "UPDATE post SET phead='" . $name . "' WHERE id=" . $id;  
          if ($conn->query($sql) === TRUE) {  
              $sql= "UPDATE post SET pbody='" . $jl . "' WHERE id=" . $id;  
              $conn->query($sql);  
              echo "<script>alert('OK');location='keylist.php';</script>";  
          } else {  
              echo "Error updating record: " . $conn->error;  
          }  
      } else {  
          echo "<script>alert('ERROR');location='keylist.php';</script>";  
      }
?>