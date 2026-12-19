<?php
/**
 * 穗币支付扣款（N-01）
 * 不再信任前端传入的余额与用户 ID：以会话用户 + 数据库余额为准，事务化扣减。
 */
require_once __DIR__ . '/../cofd/bootstrap.php';
require_once __DIR__ . '/../cofd/safetp.php';
require_once __DIR__ . '/../cofd/common.php';

$sess = dg_user_session();
$uid = (string)$sess['uid'];
$price = isset($_GET['price']) ? (int)$_GET['price'] : 0;
if ($price <= 0) {
    http_response_code(400);
    exit;
}
$conn->begin_transaction();
try {
    $stmt = $conn->prepare("SELECT spkcin FROM user WHERE id = ? FOR UPDATE");
    $stmt->bind_param('s', $uid);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    if (!$row || (int)$row['spkcin'] < $price) {
        $conn->rollback();
        http_response_code(400);
        exit;
    }
    $stmt = $conn->prepare("UPDATE user SET spkcin = spkcin - ? WHERE id = ? AND spkcin >= ?");
    $stmt->bind_param('iss', $price, $uid, $price);
    $stmt->execute();
    $affected = $stmt->affected_rows;
    $stmt->close();
    if ($affected < 1) {
        $conn->rollback();
        http_response_code(400);
        exit;
    }
    $conn->commit();
    dg_log('shop', 'coin_payment', array('uid' => $uid, 'price' => $price));
    $conn->close();
    http_response_code(250);
} catch (Throwable $e) {
    $conn->rollback();
    dg_log('shop', 'coin_payment_error', array('uid' => $uid, 'error' => $e->getMessage()));
    http_response_code(500);
}
