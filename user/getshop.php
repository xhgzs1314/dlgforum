<?php
require_once __DIR__ . '/../cofd/bootstrap.php';
require_once __DIR__ . '/../cofd/common.php';
dg_require_user_api();
$flid = isset($_GET['flid']) ? (string)$_GET['flid'] : 'ltzy';
$products = [];
$stmt = $conn->prepare("SELECT spname, spjs, spprice, spht, spkm FROM shop WHERE flid = ?");
$stmt->bind_param('s', $flid);
if ($stmt->execute()) {
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $products[] = [
            'ht' => $row['spht'],
            'name' => $row['spname'],
            'description' => $row['spjs'],
            'price' => $row['spprice'],
            'param' => $row['spkm'],
        ];
    }
    $stmt->close();
    $conn->close();
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($products, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    exit;
}
$stmt->close();
$conn->close();
http_response_code(500);
exit;
