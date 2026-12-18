<?php
header("Content-type:text/html;charset=utf-8");
require('../../../cofd/common.php');
$id=$_POST['id'];
$name=$_POST['name'];
      $sql = "SELECT * FROM shopspfllist WHERE id = " . $id;  
      $result = $conn->query($sql);  
      if ($result->num_rows > 0) {  
          $row = $result->fetch_assoc();  
          $sql = "UPDATE shopspfllist SET flm='" . $name . "' WHERE id=" . $id;  
          if ($conn->query($sql) === TRUE) {  
              echo "<script>alert('OK');location='./flglst.php';</script>";  
          } else {  
              echo "Error updating record: " . $conn->error;  
          }  
      } else {  
          echo "<script>alert('ERROR');location='./flglst.php';</script>";  
      }
?>