<?php
function generateUniqueId($conn, $length = 8) {
    $characters = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $id = '';
    do {
        $id = '';
        for ($i = 0; $i < $length; $i++) {
            $id .= $characters[rand(0, strlen($characters) - 1)];
        }
        $result = $conn->query("SELECT 1 FROM comments WHERE cid = '$id'");
        if ($result !== false && $result->num_rows > 0) {
            $id = ''; 
        } else {
            break;
        }
    } while ($id === '');
    return $id;
}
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
require('../cofd/common.php');
$userid = $data['userid'];
$plnr = $data['plnr'];
$postid = $data['postid'];
$befrom = $data['from'];
$timenow = date("Y-m-d H:i:s");
$ttt = '0';
$cid_fr = generateUniqueId($conn);
$stmt = $conn->prepare("INSERT INTO `comments` (`comment`, `created_at`, `post_id`, `user_id`,`likes`,`from`,`cid`) VALUES (?,?,?,?,?,?,?)");
$stmt->bind_param("sssssss", $plnr, $timenow, $postid, $userid, $ttt,$befrom ,$cid_fr);
if ($stmt->execute()) {
    $response = ['type' => 'success', 'message' => '评论成功'];
} else {
    $response = ['type' => 'error', 'message' => '评论失败'];
}
$stmt->close();
$conn->close();
header('Content-Type: application/json');
echo json_encode($response, JSON_PRETTY_PRINT);