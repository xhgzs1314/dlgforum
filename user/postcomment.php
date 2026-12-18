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
function getmoreinfo($postid,$getid){
    global $conn;
    $stmt = $conn->prepare("SELECT fromer,phead FROM post WHERE id=?");
    $stmt->bind_param("s", $postid);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) {
        $fromers = $row['fromer'];
        $phead = $row['phead'];
        $stmt = $conn->prepare("SELECT `uname` FROM `user` WHERE `id`=?");
        $stmt->bind_param("s", $getid);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($row = $result->fetch_assoc()) {
            $hex1 =  $row['uname'];
        }
        return [$fromers,$hex1,$phead];
    } else {
        return null;
    }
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
$timenow = date("Y-m-d H:i:s");
$ttt = '0';
$befrom = "null";
$cid_fr  = generateUniqueId($conn);
$stmt = $conn->prepare("INSERT INTO `comments` (`comment`, `created_at`, `post_id`, `user_id`,`likes`,`from`,`cid`) VALUES (?,?,?,?,?,?,?)");
$stmt->bind_param("sssssss", $plnr, $timenow, $postid, $userid, $ttt,$befrom,$cid_fr );
if ($stmt->execute()) {
    $response = ['type' => 'success', 'message' => '评论成功'];
} else {
    $response = ['type' => 'error', 'message' => '评论失败'];
}
try{
    $getsfrominfo = getmoreinfo($postid,$userid);
    $mail_id = $postid.$userid.$getsfrominfo[0].$timenow;
    $mail_title = "您的帖子".$getsfrominfo[2]."有新评论了-".$timenow;
    $mail_content = $timenow."-".$getsfrominfo[1]."给予了你的帖子评论！快去回复吧！";
    $stmt = $conn->prepare("INSERT INTO `mail` (`id`, `title`, `content`, `user_for`) VALUES (?,?,?,?)");
    $stmt->bind_param("ssss", $mail_id, $mail_title, $mail_content, $getsfrominfo[0]);
    $stmt->execute();
}catch(Exception $e){
}
$stmt->close();
$conn->close();
header('Content-Type: application/json');
echo json_encode($response, JSON_PRETTY_PRINT);