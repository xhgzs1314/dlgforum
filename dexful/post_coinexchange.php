<?php
function getmoreinfo($fromer,$getid){
    global $conn;
    $stmt = $conn->prepare("SELECT phead FROM post WHERE fromer=?");
    $stmt->bind_param("s", $fromer);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) {
        $phead = $row['phead'];
        $stmt = $conn->prepare("SELECT `uname` FROM `user` WHERE `id`=?");
        $stmt->bind_param("s", $getid);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($row = $result->fetch_assoc()) {
            $hex1 =  $row['uname'];
        }
        return [$hex1,$phead];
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
$forwho = $data['forwho'];
$givevalue = $data['value'];
$givevalues = (int)$givevalue;
$timenow = date("Y-m-d H:i:s");
$stmt = $conn->prepare("SELECT spkcin FROM user WHERE id = ?");
$stmt->bind_param("s", $userid);
if ($stmt->execute()) {
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        if($row['spkcin'] >= $givevalues){
            $getsfrominfo = getmoreinfo($forwho,$userid);
            $mail_id = 'coinc_'.$userid.$forwho.$givevalue.$timenow;
            $mail_title = "您的帖子".$getsfrominfo[1]."被".$getsfrominfo[0]."打赏了".$givevalue."个穗币！";
            $mail_content = $timenow."-".$getsfrominfo[0]."打赏了你的帖子！";
            $stmt = $conn->prepare("INSERT INTO `mail` (`id`, `title`, `content`, `user_for`) VALUES (?,?,?,?)");
            $stmt->bind_param("ssss", $mail_id, $mail_title, $mail_content, $forwho);
            if($stmt->execute()){
                $sql = "UPDATE user SET spkcin = spkcin + ? WHERE id = ?";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("is", $givevalues, $forwho);
                if($stmt->execute()){
                    $sql = "UPDATE user SET spkcin = spkcin - ? WHERE id = ?";
                    $stmt = $conn->prepare($sql);
                    $stmt->bind_param("is", $givevalues, $userid);
                    if($stmt->execute()){
                        $sql = "UPDATE post SET poot = poot + ? WHERE fromer = ?";
                        $stmt = $conn->prepare($sql);
                        $stmt->bind_param("is", $givevalues, $forwho);
                        if($stmt->execute()){
                            echo json_encode(array('type' => 'success', 'message' => '打赏成功！'));
                        }else{
                            echo json_encode(array('type' => 'error', 'message' => '打赏失败，请稍后再试'));
                        }
                    }else{
                        echo json_encode(array('type' => 'error', 'message' => '打赏失败，请稍后再试'));
                    }
                }else{
                    echo json_encode(array('type' => 'error', 'message' => '打赏失败，请稍后再试'));
                }
            }else{
                echo json_encode(array('type' => 'error', 'message' => '打赏失败，请稍后再试'));
            }
        }else{
            echo json_encode(array('type' => 'error', 'message' => '穗币不足，无法打赏'));
        }
    }else{
        echo json_encode(array('type' => 'error', 'message' => '用户不存在'));
    }
} else {
    echo json_encode(array('type' => 'error', 'message' => '无效的查询'));
}
$stmt->close();
$conn->close();