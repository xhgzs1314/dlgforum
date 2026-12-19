<?php
/**
 * 私信会话页（N-02 XSS 修复）
 */
require_once __DIR__ . '/../cofd/bootstrap.php';
require_once __DIR__ . '/../cofd/safetp.php';
require_once __DIR__ . '/../cofd/common.php';

$jsonString = @file_get_contents(__DIR__ . '/../api/config2.json');
$configData = json_decode((string)$jsonString, true);
$noticeText = is_array($configData) && isset($configData[1]) ? (string)$configData[1] : '交友需谨慎，切莫透露隐私信息。';
$lts_id = isset($_GET['lts_id']) ? trim((string)$_GET['lts_id']) : '';
$tszid = isset($_GET['tszid']) ? trim((string)$_GET['tszid']) : '';
if ($lts_id === '' || strlen($lts_id) > 60) {
    echo '建立会话失败！原因：Error-id-airing';
    exit;
}
$stmt = $conn->prepare("SELECT * FROM messages WHERE home = ? LIMIT 1");
$stmt->bind_param('s', $lts_id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
$stmt->close();
if (!$row) {
    echo '此会话不存在！若需创建请选择用户右键创建会话';
    exit;
}
$me = (string)dg_user_session()['uid'];
$members = explode('|', (string)$row['tperson']);
if (!in_array($me, $members, true)) {
    $conn->close();
    http_response_code(403);
    echo '无权访问该会话';
    exit;
}
$homelink = (string)$row['homelink'];
if (!preg_match('#^\.\./api/message/[0-9A-Za-z_]{1,32}alx[0-9A-Za-z_]{1,32}\.txt$#', $homelink)) {
    $conn->close();
    echo '会话文件异常';
    exit;
}
$expire = time() + 3600;
if (PHP_SAPI !== 'cli' && !headers_sent()) {
    setcookie('address', $homelink, array(
        'expires' => $expire,
        'path' => '/',
        'httponly' => true,
        'secure' => dg_cookie_options($expire)['secure'],
        'samesite' => 'Strict',
    ));
}
$arr_us = explode('|', (string)$row['tperson']);
$l1 = isset($arr_us[0]) ? $arr_us[0] : '';
$l2 = isset($arr_us[1]) ? $arr_us[1] : '';
$conn->close();
if (!headers_sent()) {
    header('Content-Type: text/html; charset=utf-8');
}
?>
<script>
sessionStorage.setItem('ssslyxid', <?php echo dg_js($tszid); ?>);
sessionStorage.setItem('user_l1', <?php echo dg_js($l1); ?>);
sessionStorage.setItem('user_l2', <?php echo dg_js($l2); ?>);
</script>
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
