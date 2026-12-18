<?php
require('../cofd/common.php');
if (isset($_GET['newname'])) {
    $nname = $_GET['newname'];
    $userid = $_GET['userid'];
    $sql = "UPDATE user SET uname='" . $nname . "' WHERE id=" . $userid; 
if ($conn->query($sql) === TRUE) { 
    http_response_code(250);
} else {  
    http_response_code(400);
    exit();
}  
}
    $conn->close();