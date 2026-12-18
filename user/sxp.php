<?php
require('../cofd/safetp.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>个人私信</title>
    <link rel="stylesheet" href="/ast/layui/css/layui.css" media="all">
    <link rel="stylesheet" href="./lts/mtk.css">
    <link rel="stylesheet"  href="./lts/im2.css"/>
</head>
<body>
<div id="welcomeModal2" class="modal2">
  <div class="modal2-background"></div>
  <div class="modal2-content">
    <div class="modal2-header">
      <span class="close2">&times;</span>
      <h2>必看</h2>
    </div>
    <div class="modal2-body">
      <p>交友需谨慎，切莫透漏隐私信息</br>Tips:你需要知道对方的ID才可以与对方交流!</br>无需担心与你交流的始终是一个人，只不过头像和名字变了罢</br>By.熙鹤</p>
    </div>
    <div class="modal2-footer">
      <button class="button-jump2" id="acceptButton2">我同意</button>
    </div>
  </div>
</div>
<div class="im-container">
    <div class="im-left-panel" id="contactsList">
    </div>
    <div class="im-right-panel">
        <iframe id="chat-frame" src="about:blank"></iframe>
    </div>
</div>
<body oncontextmenu="showMenu(event)">
<div class="contextmenu" id="context">
    <ul>
        <li><a href="javascript:about_sx();">必看</a></li>
        <li><a href="javascript:add_talking();">添加会话</a> </li>
        <li><a href="javascript:deltalking();">删除会话</a> </li>
    </ul>
    
<script src="/ast/layui/layui.js"></script> 
<script src="./lts/im.js"></script> 
</body>
<script>
  layui.use(['layer'], function(){
    var layer = layui.layer;
    layer.load(2); 
    window.onload = function() {
        layer.closeAll('loading');
        layer.msg('加载完毕', {icon: 1, shade: 0.3});
    };
});
  function deltalking(){
    var sign = sessionStorage.getItem('ssslyxid'); 
    fetch('deltalk.php?qqqzid='+sessionStorageUseridd+'&sqzid='+sign, {
        method: 'GET',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
      }).then(response => {
        if (response.ok) {
            layer.msg('会话删除成功');
        } else {
            throw new Error('网络响应错误，状态码：' + response.status);
        }
    })
    .catch(error => {
        if (error.message.includes('400')) {
            layer.msg('会话删除失败');
        } else {
            layer.msg('请求失败：' + error.message);
        }
    });
  }
</script>
</html>
<script>
  if (window === window.top) {
        alert("服务器异常");
        location.href = "/ban.php";
    }
</script>