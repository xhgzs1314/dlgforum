<?php
function decryptAES($encryptedData, $key, $ivStr) {
    $iv = hex2bin($ivStr); 
    $key = utf8_encode($key);
    $encryptedData = base64_decode($encryptedData);
    $decrypted = openssl_decrypt($encryptedData, 'AES-256-CBC', $key, OPENSSL_RAW_DATA, $iv);
    return $decrypted;
}
function deltetewithcomments($cid, $conn) {
    $sql1 = "DELETE from post WHERE id = ?";
    $stmt = $conn->prepare($sql1);
    $stmt->bind_param("s", $cid);
    if($stmt->execute()) {
        $sql2 = "DELETE from comments WHERE post_id = ?";
        $stmt = $conn->prepare($sql2);
        $stmt->bind_param("s", $cid);
        $stmt->execute();
    }
    $to_delete = [$cid];
    while (!empty($to_delete)) {
        $current_cid = array_shift($to_delete);
        $sql = "DELETE FROM comments WHERE cid = '$current_cid'";
        $conn->query($sql);
        $sql = "SELECT `cid` FROM `comments` WHERE `from` = '$current_cid'";
        $result = $conn->query($sql);
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $to_delete[] = $row['cid'];
            }
        }
    }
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
$cid_comm = isset($data['cid'])? $data['cid'] : null;
deltetewithcomments($cid_comm, $conn);
echo json_encode(array('type' => 'success', 'message' => '删除成功'));