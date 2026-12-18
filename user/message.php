<?php
require('../cofd/common.php');
require('../cofd/safetp.php');
$jsonString = file_get_contents('../api/config2.json');
$configData = json_decode($jsonString, true);
$lts_id = $_GET['lts_id'];
$tszid = $_GET['tszid'];
if($lts_id == ''){
    echo "建立会话失败！原因：Error-id-airing";
    die();
}
echo "<script>sessionStorage.setItem('ssslyxid', '" . $tszid . "');</script>";
$stmt = $conn->prepare("SELECT * FROM messages WHERE home = ?");
$stmt->bind_param("s", $lts_id); 
if ($stmt->execute()) {
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $expire = time() + 3600;
            $homelink = $row['homelink'];
            setcookie('address', $homelink, [
              'expires' => $expire,
              'path'    => '/', 
              'samesite' => 'Strict' 
          ]);
          $arr_us = explode('|', $row['tperson']);
          echo "<script>sessionStorage.setItem('user_l1', '" . $arr_us[0] . "');</script>";
          echo "<script>sessionStorage.setItem('user_l2', '" . $arr_us[1] . "');</script>";
        }
    } else {
        echo "此会话不存在！若需创建请选择用户右键创建会话";
        exit;
    }
} else {
    echo "未知错误: " . $stmt->error;
    exit;
}
$stmt->close();
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>个人私信</title>
<link rel="stylesheet" href="./lts/chatpublic.css">
</head>
<body>
<div id="welcomeModal" class="modal">
  <div class="modal-background"></div>
  <div class="modal-content">
    <div class="modal-header">
      <span class="close">&times;</span>
      <h2>私信-必看</h2>
    </div>
    <div class="modal-body">
      <p><?php echo $configData[1]; ?></p>
    </div>
    <div class="modal-footer">
      <button class="button-jump" id="acceptButton">我同意</button>
    </div>
  </div>
</div>
<div class="container">
  <div class="chat" id="chat"></div>
  <div class="input-container">
    <input type="text" id="message" placeholder="输入消息">
    <button id="send">发送</button>
  </div>
</div>
</body>
</html>
<script src="./lts/sx.js"></script>