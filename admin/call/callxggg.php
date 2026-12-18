<?php
header("Content-type:text/html;charset=utf-8");
require('../../cofd/common.php');
$id = $_POST['id'];  
  $title =$_POST['title'];  
  $nr = $_POST['content'];  
  $sql = "SELECT * FROM dlgglist WHERE id = " . $id;
        $result = $conn->query($sql);  
        if ($result->num_rows > 0) {  
            $row = $result->fetch_assoc();  
            $sql = "UPDATE dlgglist SET bt='" . $title . "' WHERE id=" . $id;  
            if ($conn->query($sql) === TRUE) {  
                $sql= "UPDATE dlgglist SET nr='" . $nr . "' WHERE id=" . $id;  
                $conn->query($sql);  
                echo "success";  
            } else {  
                echo "Error updating record: " . $conn->error;  
            }  
        } else {  
            echo "error";  
        }
  ?>