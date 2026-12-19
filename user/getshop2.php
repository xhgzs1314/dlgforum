<?php
require_once __DIR__ . '/../cofd/bootstrap.php';
require_once __DIR__ . '/../cofd/common.php';
dg_require_user_api();
$order = isset($_GET['searchid']) ? (string)$_GET['searchid'] : '1';
$products = [];
$stmt = $conn->prepare("SELECT * FROM shopsplist WHERE lxfs = ?");
$stmt->bind_param('s', $order);
if ($stmt->execute()) {
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $products[] = [
            'ddh' => $row['ddh'],
            'spname' => $row['ddname'],
            'km' => $row['spkey'],
            'lxfs' => $order,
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
