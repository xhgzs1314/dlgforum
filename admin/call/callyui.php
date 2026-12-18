<?php
header("Content-type:text/html;charset=utf-8");
require('../../cofd/common.php');
$id=$_GET['id'];
$name=$_POST['name'];
$jl=$_POST['jl'];
$dx=$_POST['fsdx'];
if (is_array($dx) && count($dx) > 0) {
    $text = implode('|', $dx);
} else {
    $text = ''; 
}
      $sql = "SELECT * FROM mail WHERE id = " . $id;  
      $result = $conn->query($sql);  
      if ($result->num_rows > 0) {  
          $row = $result->fetch_assoc();  
          $sql = "UPDATE mail SET title='" . $name . "' WHERE id=" . $id;  
          if ($conn->query($sql) === TRUE) {  
              $sql= "UPDATE mail SET content='" . $jl . "' WHERE id=" . $id;  
              $conn->query($sql);  
              $sql= "UPDATE mail SET user_for='" . $text . "' WHERE id=" . $id;  
              $conn->query($sql);  
              echo "<script>alert('OK');location='../dl.php?mno=gg';</script>";  
          } else {  
              echo "Error updating record: " . $conn->error;  
          }  
      } else {  
          echo "<script>alert('ERROR');location='../dl.php?mno=gg';</script>";  
      }
?>