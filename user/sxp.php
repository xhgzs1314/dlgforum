<?php
require('../cofd/safetp.php');
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#070a10">
    <title>个人私信 · 散修聚落</title>
    <script src="/ast/dg/theme.js"></script>
    <link rel="stylesheet" href="/ast/dg/tokens.css">
    <link rel="stylesheet" href="/ast/dg/private.css">
    <link rel="stylesheet" href="/ast/fontawe/css/all.min.css">
    <link rel="stylesheet" href="/ast/layui/css/layui.css" media="all">
</head>
<body class="dg-page private-page" oncontextmenu="showMenu(event)">
<div class="dg-grain" aria-hidden="true"></div>

<div id="welcomeModal2" class="modal2">
  <div class="modal2-background"></div>
  <div class="modal2-content" role="dialog" aria-modal="true" aria-labelledby="privateListNotice">
    <div class="modal2-header">
      <span class="close2" role="button" tabindex="0" aria-label="关闭">&times;</span>
      <h2 id="privateListNotice"><i class="fas fa-shield-halved" style="color:var(--dg-accent);margin-right:6px;"></i> 私信 · 必看</h2>
    </div>
    <div class="modal2-body">
      <p>交友需谨慎，切莫透露隐私信息。<br>Tips: 你需要知道对方的 ID 才可以与对方交流！<br>无需担心与你交流的始终是一个人，只不过头像和名字变了罢。<br>By. 熙鹤</p>
    </div>
    <div class="modal2-footer">
      <button class="button-jump2" id="acceptButton2" type="button">我同意</button>
    </div>
  </div>
</div>

<div class="im-container">
    <aside class="im-left-panel">
        <div class="im-side-head">
            <h1><i class="fas fa-paper-plane" aria-hidden="true"></i> 传音录</h1>
            <p>点击会话开始一对一私信</p>
            <div class="im-side-tip"><i class="fas fa-computer-mouse" aria-hidden="true"></i> 右键空白处可新建 / 删除会话</div>
        </div>
        <div id="contactsList" class="contacts-list"></div>
    </aside>
    <section class="im-right-panel">
        <div class="im-placeholder" id="imPlaceholder">
            <i class="fas fa-comments" aria-hidden="true"></i>
            <strong>选择一位道友</strong>
            <span>从左侧传音录中点选会话，开始你们的私密对话。</span>
        </div>
        <iframe id="chat-frame" title="私信会话" src="about:blank"></iframe>
    </section>
</div>

<div class="contextmenu" id="context">
    <ul>
        <li><a href="javascript:about_sx();">必看提示</a></li>
        <li><a href="javascript:add_talking();">添加会话</a></li>
        <li><a href="javascript:deltalking();">删除会话</a></li>
    </ul>
</div>

<script src="/ast/layui/layui.js"></script>
<script src="./lts/im.js"></script>
<script>
  layui.use(['layer'], function(){
    var layer = layui.layer;
    layer.load(2);
    window.addEventListener('load', function() {
        layer.closeAll('loading');
    });
  });

  function deltalking(){
    var sign = sessionStorage.getItem('ssslyxid');
    fetch('deltalk.php?qqqzid=' + sessionStorageUseridd + '&sqzid=' + sign, {
        method: 'GET',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
      }).then(response => {
        if (response.ok) {
            layui.layer.msg('会话删除成功');
        } else {
            throw new Error('网络响应错误，状态码：' + response.status);
        }
    })
    .catch(error => {
        if (error.message.includes('400')) {
            layui.layer.msg('会话删除失败');
        } else {
            layui.layer.msg('请求失败：' + error.message);
        }
    });
  }

  (function () {
    var frame = document.getElementById('chat-frame');
    var placeholder = document.getElementById('imPlaceholder');
    if (frame && placeholder) {
      frame.addEventListener('load', function () {
        var src = frame.getAttribute('src') || '';
        placeholder.style.display = src && src !== 'about:blank' ? 'none' : 'flex';
      });
    }
    var contacts = document.getElementById('contactsList');
    if (contacts) {
      var timer = setInterval(function () {
        if (contacts.children.length > 0) {
          clearInterval(timer);
          return;
        }
        if (!contacts.querySelector('.im-empty')) {
          var empty = document.createElement('div');
          empty.className = 'im-empty';
          empty.innerHTML = '<i class="far fa-address-book" aria-hidden="true"></i>暂无会话<br>右键打开菜单，输入对方 ID 新建会话';
          contacts.appendChild(empty);
        }
      }, 400);
      setTimeout(function () { clearInterval(timer); }, 6000);
    }
  })();
</script>
</body>
</html>
