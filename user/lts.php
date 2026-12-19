<?php
require('../cofd/safetp.php');
$jsonString = file_get_contents('../api/config.json');
$configData = json_decode($jsonString, true);
$notice = is_array($configData) && isset($configData[1]) ? $configData[1] : '欢迎来到公共聊天室，请文明发言。';
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#070a10">
    <title>灵犀台 · 公共聊天室</title>
    <script src="/ast/dg/theme.js"></script>
    <link rel="stylesheet" href="/ast/dg/tokens.css">
    <link rel="stylesheet" href="/ast/fontawe/css/all.min.css">
    <link rel="stylesheet" href="./lts/chatpublic.css">
</head>
<body class="dg-page chat-page">
<div class="dg-grain" aria-hidden="true"></div>

<div id="welcomeModal" class="modal">
    <div class="modal-background"></div>
    <div class="modal-content" role="dialog" aria-modal="true" aria-labelledby="roomNoticeTitle">
        <div class="modal-header">
            <span class="close" role="button" tabindex="0" aria-label="关闭公告">&times;</span>
            <h2 id="roomNoticeTitle"><i class="fas fa-bullhorn" aria-hidden="true"></i> 聊天室 · 公告</h2>
        </div>
        <div class="modal-body">
            <p><?php echo htmlspecialchars($notice, ENT_QUOTES, 'UTF-8'); ?></p>
        </div>
        <div class="modal-footer">
            <button class="button-jump" id="acceptButton" type="button">我已阅读，进入聊天室</button>
        </div>
    </div>
</div>

<div class="chat-shell">
    <header class="chat-head">
        <div class="chat-head__main">
            <span class="chat-head__icon"><i class="fas fa-comments" aria-hidden="true"></i></span>
            <div>
                <h1>灵犀台 <span class="chat-head__tag">公共聊天室</span></h1>
                <p>来自聚落的同修们正在这里闲聊</p>
            </div>
        </div>
        <div class="chat-head__live"><span class="chat-live-dot" aria-hidden="true"></span> Lobby Live</div>
    </header>

    <div class="chat" id="chat" role="log" aria-live="polite" aria-label="聊天记录"></div>

    <div class="input-container">
        <div class="input-wrap">
            <i class="far fa-comment-dots" aria-hidden="true"></i>
            <input type="text" id="message" placeholder="说点什么…（Enter 发送）" maxlength="500" autocomplete="off" aria-label="输入消息">
        </div>
        <button id="send" type="button">发送</button>
    </div>
</div>

<script src="./lts/chatpublic.js"></script>
<script>
    if (window === window.top) {
        alert("服务器异常");
        location.href = "/ban.php";
    }
</script>
</body>
</html>
