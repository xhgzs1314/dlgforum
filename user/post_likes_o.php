<?php
function decryptAES($encryptedData, $key, $ivStr) {
    $iv = hex2bin($ivStr); 
    $key = utf8_encode($key);
    $encryptedData = base64_decode($encryptedData);
    $decrypted = openssl_decrypt($encryptedData, 'AES-256-CBC', $key, OPENSSL_RAW_DATA, $iv);
    return $decrypted;
}
define('token', 'yhalpomxhys0183');
define('key', '39mfxfcb91482b04ha17s24829lo1ab7');
if ($_SERVER['REQUEST_METHOD']!== 'POST') {
    echo json_encode(array('type' => 'error', 'message' => '非法请求'));
    exit;
}
$rawData = file_get_contents('php://input');
if (empty($rawData)) {
    echo json_encode(array('type' => 'error', 'message' => '非法请求'));
    exit;
}
$data = json_decode($rawData, true);
$auth_token_s = isset($data['token'])? $data['token'] : null;
$auth_token = decryptAES($auth_token_s, key, $data['afx']);
if ($auth_token === null) {
    echo json_encode(array('type' => 'error', 'message' => '解密失败'));
    exit;
}
if ($auth_token != token) {
    echo json_encode(array('type' => 'error', 'message' => '验证失败'));
    exit;
}
require_once $_SERVER['DOCUMENT_ROOT'].'/cofd/common.php';
$sql = null;
$cid = $data['cid'];
if($data['status']){
    $sql = "UPDATE post SET encourage=encourage - 1 WHERE id=?";
}else{
    $sql = "UPDATE post SET encourage=encourage + 1 WHERE id=?";
}
$stmt = $conn->prepare($sql);
$stmt->bind_param('s', $cid);
if($stmt->execute()){
    echo json_encode(array('type' => 'success', 'message' => '操作成功'));
}else{
    echo json_encode(array('type' => 'error', 'message' => '操作失败'));
}
$stmt->close();
$conn->close();