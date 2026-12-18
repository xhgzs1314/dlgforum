<?php
require('../cofd/common.php');
if (isset($_GET['price'])) {
    $price = $_GET['price'];
    $nowprice = $_GET['nmoney'];
    if($nowprice < $price){
        http_response_code(400);
        exit;
    }
    $endmoney = $nowprice - $price;
    $sql = "UPDATE user SET spkcin='" . $endmoney . "' WHERE spkcin=" . $nowprice; 
    if ($conn->query($sql) === TRUE) { 
                http_response_code(250);
            }  else {
    http_response_code(400);
    exit;
}
}
    $stmt->close();
    $conn->close();