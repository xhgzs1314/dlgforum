<?php
require('../cofd/safetp.php');
?>
<!doctype html>
<html lang="zxx">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="keywords">
  <title>发布帖子</title>
  <link rel="stylesheet" href="/ast/fontawe/css/all.min.css">
  <link rel="stylesheet" href="/yhxplus/stable/authgame/auth1.1.css">
  <link rel='stylesheet' href='/ast/message/message.min.css'>
  <link rel="stylesheet" href="/ast/layui/css/layui.css">
  <script src="/ast/layui/layui.js"></script>
  <script src='/ast/message/message.min.js'></script>
</head>
<style>
  body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    margin: 0;
    padding: 0;
    background-color: #f7f7f7;
  }
  
  header {
    background-color: #282c34;
    color: #61dafb;
    padding: 20px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
  }
  
  header h1 {
    margin: 0;
    font-size: 2.5em;
    text-align: center;
  }
  
  main {
    padding: 20px;
  }
  
  .post-container {
    background-color: #ffffff;
    padding: 40px;
    border-radius: 8px;
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    max-width: 800px;
    margin: 0 auto;
  }
  
  .post-container input, .post-container #post-content {
    width: 100%;
    padding: 10px;
    margin-bottom: 20px;
    border: 1px solid #cccccc;
    border-radius: 4px;
    font-size: 1.2em;
  }
  
  #post-content{
    height: 300px; 
    overflow-y: auto;
  }
  #post-content img{
    max-width: 25%;
    height: auto;
  }
  .post-container #post-content {
    height: 200px;
    resize: vertical;
  }
  
  .post-container button {
    display: block;
    width: 100%;
    padding: 10px;
    background-color: #61dafb;
    color: #282c34;
    text-decoration: none;
    border: none;
    border-radius: 4px;
    font-size: 1.2em;
    cursor: pointer;
    transition: background-color 0.3s ease;
  }
  
  .post-container button:hover {
    background-color: #4a90e2;
  }
  
  .divider {
    border-bottom: 1px solid #cccccc;
    margin-bottom: 20px;
  }
  
  .toolbar {
    display: flex;
    justify-content: space-between;
    margin-bottom: 10px;
  }
  
  .toolbar button {
    background-color: #f7f7f7;
    border: 1px solid #cccccc;
    border-radius: 4px;
    padding: 5px 10px;
    cursor: pointer;
    transition: background-color 0.3s ease;
  }
  
  .toolbar button:hover {
    background-color: #e7e7e7;
  }
  
  .toolbar i {
    margin-right: 5px;
  }

.emoji-container {
  display: flex;
  flex-wrap: wrap;
  gap: 5px; 
}
.emoji-item {
  display: inline-block;
  cursor: pointer;
  padding: 5px;
  border: 1px solid #ccc; 
  border-radius: 4px; 
}
.emoji-item:hover {
  background-color: #f0f0f0; 
}
</style>
<body>
  <header>
    <h1>发布帖子</h1>
  </header>
  <main>
    
    <div class="post-container">
      <input type="text" placeholder="输入标题" id="post-title">
      <div class="divider"></div>
      <div class="toolbar">
        <button id="image_place"><i class="fas fa-image"></i> 图片</button>
        <button id="video_place"><i class="fas fa-video"></i> 视频</button>
        <button id="emoji_place"><i class="fas fa-rocket"></i> 表情</button>
      </div>
      <div id="post-content" contenteditable="true"></div>
      <button id="publish-btn">发布</button>
    </div>
  </main>
<div id="emoji-putinthecontiner" style="display: none;">

<script src="/yhxplus/stable/authgame/auth1.1.js"></script>
</body>
</html>
<script>
document.getElementById('emoji_place').addEventListener('click',function(){
  const emojiContainer = document.getElementById('emoji-putinthecontiner');
      emojiContainer.innerHTML = ''; 
      const container = document.createElement('div');
      container.className = 'emoji-container';
      for (var a = 128512; a <= 128580; a++) {
        const emojis = '&#' + a;
        const emojiItem = document.createElement('p');
        emojiItem.className = 'emoji-item';
        emojiItem.innerHTML = emojis;
        container.appendChild(emojiItem);
      }
      for (var b = 129296; b <= 129488; b++) {
        const emojis = '&#' + b;
        const emojiItem = document.createElement('p');
        emojiItem.className = 'emoji-item';
        emojiItem.innerHTML = emojis;
        container.appendChild(emojiItem);
      }

      emojiContainer.appendChild(container);
      layer.open({
        type: 1,
        title: 'Emoji',
        content: 
        emojiContainer.innerHTML,
        area: ['300px', '300px']
        ,
        success: function(layero, index){
            const emojiItems = document.querySelectorAll('.emoji-item');
            for (var i = 0; i < emojiItems.length; i++) {
              emojiItems[i].addEventListener('click', function() {
                document.getElementById('post-content').innerHTML += this.innerHTML;
              });
            }
        }
      });
});
document.getElementById('video_place').addEventListener('click',function(event){
  event.preventDefault();
    layer.prompt({title: '视频URL', formType: 2}, function(text, index2){
        if(text !== ''){
            layer.close(index2);
            var html = `<video controls><source src="${text}" type="video/mp4"></video>`;
            document.getElementById('post-content').innerHTML += html;
      }else{
          layer.msg('请输入视频URL');
      }
    })
});
document.getElementById('image_place').addEventListener('click',function(event){
    layer.prompt({title: '图片URL', formType: 2}, function(text, index2){
        if(text !== ''){
            layer.close(index2);
            var html = `<img src="${text}" alt="图片">`;
            document.getElementById('post-content').innerHTML += html;
      }else{
          layer.msg('请输入图片URL');
      }
    }) 
});
function subimt_request(url, data) {
    const form = document.createElement('form');
    form.setAttribute('method', 'POST');
    form.setAttribute('action', url);
    form.setAttribute('style', 'display:none;'); 
    for (const key in data) {
        const input = document.createElement('input');
        input.setAttribute('type', 'hidden');
        input.setAttribute('name', key);
        input.setAttribute('value', data[key]);
        form.appendChild(input);
    }
    document.body.appendChild(form);
    form.submit();
}
document.getElementById('publish-btn').addEventListener('click',function(){
    var titles = document.getElementById('post-title').value;
    var contents = document.getElementById('post-content').innerHTML;
    if(titles === '' || titles === null){
        Qmsg.error('帖子标题不能为空');
        return false;
    }
    if(contents === '' || contents === null){
        Qmsg.error('帖子内容不能为空');
        return false;
    }
    var post_id = sessionStorage.getItem('user');
    auth_game.auth_new(1,2)
    .then(result=>{
        if(result){
            subimt_request('callplus.php', {title: titles, content: contents,id:post_id,token:"yhalpomxhys0183"});
        }else{
            Qmsg.error("人机验证失败，请重试");
        }
    });
});
</script>
<script>
  if (window === window.top) {
        alert("服务器异常");
        location.href = "/ban.php";
    }
</script>