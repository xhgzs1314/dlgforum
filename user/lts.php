<?php
require('../cofd/safetp.php');
$jsonString = file_get_contents('../api/config.json');
$configData = json_decode($jsonString, true);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>公共聊天室</title>
<link rel="stylesheet" href="./lts/chatpublic.css">
</head>
<body>
<div id="welcomeModal" class="modal">
  <div class="modal-background"></div>
  <div class="modal-content">
    <div class="modal-header">
      <span class="close">&times;</span>
      <h2>聊天室-公告</h2>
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
<script src="./lts/chatpublic.js"></script>
</body>
</html>

<script>
  if (window === window.top) {
        alert("服务器异常");
        location.href = "/ban.php";
    }
</script>