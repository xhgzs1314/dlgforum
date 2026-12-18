<?php
require('../cofd/common.php');
$order = $_GET['searchid'] ?? '1';
$sql = "SELECT * FROM shopsplist WHERE lxfs = '$order'";
$products = [];
$result = $conn->query($sql);
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $products[] = [
            'ddh' => $row['ddh'],
            'spname' => $row['ddname'],
            'km' => $row['spkey'],
            'lxfs' => $order,
        ];
    }
    $result->free();
} else {
    http_response_code(500);
}
$conn->close();
header('Content-Type: application/json');
$json = json_encode($products, JSON_PRETTY_PRINT);
echo $json;
?>