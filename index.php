<?php
require('setting.php');
?>
<!doctype html>
<html lang="zxx">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="keywords">
  <title><?php echo $setting_dexs_array['title']; ?></title>
  <link rel="stylesheet" href="/ast/fontawe/css/all.min.css">
  <link rel="stylesheet" href="/yhxplus/stable/authgame/auth1.1.css">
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
  }
  
  nav ul {
    list-style: none;
    margin: 0;
    padding: 0;
  }
  
  nav li {
    display: inline-block;
    margin-right: 20px;
  }
  
  nav a {
    color: #61dafb;
    text-decoration: none;
    font-size: 1.2em;
    transition: color 0.3s ease;
  }
  
  nav a:hover {
    color: #ffffff;
  }
  
  main {
    padding: 20px;
  }
  
  section.hero {
    background-color: #ffffff;
    padding: 40px;
    text-align: center;
    border-radius: 8px;
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
  }
  
  section.hero h2 {
    margin-top: 0;
    color: #333333;
    font-size: 2.2em;
  }
  
  section.hero p {
    color: #666666;
    font-size: 1.2em;
  }
  
  section.hero a.btn {
    display: inline-block;
    padding: 10px 20px;
    background-color: #61dafb;
    color: #282c34;
    text-decoration: none;
    border-radius: 4px;
    font-size: 1.2em;
    transition: background-color 0.3s ease;
  }
  
  section.hero a.btn:hover {
    background-color: #4a90e2;
  }
  
  section.features {
    background-color: #ffffff;
    padding: 40px;
    border-radius: 8px;
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    margin-top: 20px;
  }
  
  section.features h3 {
    margin-top: 0;
    color: #333333;
    font-size: 1.8em;
  }
  
  section.features ul {
    list-style: disc;
    margin-left: 20px;
  }
  
  section.features li {
    color: #666666;
    font-size: 1.2em;
    margin-bottom: 10px;
  }
  
  footer {
    background-color: #282c34;
    color: #61dafb;
    padding: 20px;
    text-align: center;
    box-shadow: 0 -2px 4px rgba(0,0,0,0.1);
  }
  
  footer p {
    margin: 0;
    font-size: 1.2em;
  }
</style>
<body>
  <header>
    <h1><?php echo $setting_dexs_array['title']; ?></h1>
    <nav>
      <ul>
        <li><a>首页</a></li>
        <li><a id="usercenter">用户中心</a></li>
        <li><a id="aboutus">关于我们</a></li>
      </ul>
    </nav>
  </header>
  <main>
    <section class="hero">
      <h2>乔迁新居十里地，从此我辈皆散修</h2>
      <p>欢迎来到<?php echo $setting_dexs_array['title']; ?>，这里是一个专注于技术交流和分享的平台。</p>
      <a id="newworld" class="btn">点我进入新世界</a>
    </section>
    <section class="features">
      <h3>我们的特色</h3>
      <ul>
        <li>轻量级设计，快速加载</li>
        <li>简洁易用的界面</li>
        <li>专注于技术讨论和分享</li>
      </ul>
    </section>
  </main>
  <footer>
    <p>&copy; 2025 <?php echo $setting_dexs_array['title']; ?>. 版权所有.</p>
  </footer>
</body>
</html>
<script src="/yhxplus/stable/authgame/auth1.1.js"></script>
<script>
  document.getElementById('newworld').addEventListener('click',function(){
    window.location.href='/dexful/';
  });
  document.getElementById('usercenter').addEventListener('click',function(){
    window.location.href='/dexful/';
  });
  document.getElementById('aboutus').addEventListener('click',function(){
    popup_msg_box.yh_popup_new(
      {
      title:'关于我们',
      content:'不与万物争锋，于此独善其身',
      width:'800px',
      height:'520px',
      closable:true
    }
    );
  });
</script>