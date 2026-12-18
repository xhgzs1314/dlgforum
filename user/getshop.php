<?php
require('../cofd/common.php');
$flid = $_GET['flid'] ?? 'ltzy';
$sql = "SELECT spname, spjs, spprice, spht,spkm FROM shop WHERE flid = '$flid'";
$products = [];
$result = $conn->query($sql);
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $products[] = [
            'ht' => $row['spht'],
            'name' => $row['spname'],
            'description' => $row['spjs'],
            'price' => $row['spprice'],
            'param' => $row['spkm'],
        ];
    }
    $result->free();
} else {
    http_response_code(500);
    exit;
}
$conn->close();
header('Content-Type: application/json');
$json = json_encode($products, JSON_PRETTY_PRINT);
echo $json;
?>