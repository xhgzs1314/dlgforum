<?php
require('../cofd/common.php');
require('../cofd/safetp.php');
$jsonString = file_get_contents('../api/config2.json');
$configData = json_decode($jsonString, true);
$noticeText = is_array($configData) && isset($configData[1]) ? $configData[1] : '交友需谨慎，切莫透露隐私信息。';
$lts_id = $_GET['lts_id'] ?? '';
$tszid = $_GET['tszid'] ?? '';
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
<html lang="zh-CN">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
<meta name="theme-color" content="#070a10">
<title>灵犀台 · 个人私信</title>
<script src="/ast/dg/theme.js"></script>
<link rel="stylesheet" href="/ast/dg/tokens.css">
<link rel="stylesheet" href="/ast/fontawe/css/all.min.css">
<link rel="stylesheet" href="./lts/chatpublic.css">
</head>
<body class="dg-page chat-page">
<div class="dg-grain" aria-hidden="true"></div>

<div id="welcomeModal" class="modal">
  <div class="modal-background"></div>
  <div class="modal-content" role="dialog" aria-modal="true" aria-labelledby="privateNoticeTitle">
    <div class="modal-header">
      <span class="close" role="button" tabindex="0" aria-label="关闭提示">&times;</span>
      <h2 id="privateNoticeTitle"><i class="fas fa-shield-halved" aria-hidden="true"></i> 私信 · 必看</h2>
    </div>
    <div class="modal-body">
      <p><?php echo htmlspecialchars($noticeText, ENT_QUOTES, 'UTF-8'); ?></p>
    </div>
    <div class="modal-footer">
      <button class="button-jump" id="acceptButton" type="button">我已知晓</button>
    </div>
  </div>
</div>

<div class="chat-shell">
  <header class="chat-head">
    <div class="chat-head__main">
      <span class="chat-head__icon"><i class="fas fa-paper-plane" aria-hidden="true"></i></span>
      <div>
        <h1>传音台 <span class="chat-head__tag">一对一私信</span></h1>
        <p>只有你们两个人能看到的对话</p>
      </div>
    </div>
    <div class="chat-head__live"><span class="chat-live-dot" aria-hidden="true"></span> Private</div>
  </header>
  <div class="chat" id="chat" role="log" aria-live="polite" aria-label="私信记录"></div>
  <div class="input-container">
    <div class="input-wrap">
      <i class="far fa-comment-dots" aria-hidden="true"></i>
      <input type="text" id="message" placeholder="写下想说的话…（Enter 发送）" maxlength="500" autocomplete="off" aria-label="输入私信">
    </div>
    <button id="send" type="button">发送</button>
  </div>
</div>
<script src="./lts/sx.js"></script>
</body>
</html>
