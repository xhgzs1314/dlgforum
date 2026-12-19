<?php
/**
 * 点赞 / 取消点赞（鼓励）（N-01/N-03）
 */
require_once __DIR__ . '/../cofd/bootstrap.php';
require_once __DIR__ . '/../cofd/common.php';

if (!isset($_SERVER['REQUEST_METHOD']) || strtoupper($_SERVER['REQUEST_METHOD']) !== 'POST') {
    dg_json_response(array('type' => 'error', 'message' => '非法请求'), 405);
}
$rawData = file_get_contents('php://input');
$data = json_decode((string)$rawData, true);
if (!is_array($data)) {
    dg_json_response(array('type' => 'error', 'message' => '非法请求'), 400);
}
dg_require_post_aes_token($data);
dg_require_user_api();
$cid = isset($data['cid']) ? (string)$data['cid'] : '';
if ($cid === '' || strlen($cid) > 64) {
    dg_json_response(array('type' => 'error', 'message' => '参数错误'), 400);
}
$status = !empty($data['status']);
if ($status) {
    $stmt = $conn->prepare("UPDATE post SET encourage = GREATEST(CAST(COALESCE(encourage,0) AS SIGNED) - 1, 0) WHERE id = ?");
} else {
    $stmt = $conn->prepare("UPDATE post SET encourage = CAST(COALESCE(encourage,0) AS SIGNED) + 1 WHERE id = ?");
}
$stmt->bind_param('s', $cid);
if ($stmt->execute()) {
    echo json_encode(array('type' => 'success', 'message' => '操作成功'), JSON_UNESCAPED_UNICODE);
} else {
    echo json_encode(array('type' => 'error', 'message' => '操作失败'), JSON_UNESCAPED_UNICODE);
}
$stmt->close();
$conn->close();
