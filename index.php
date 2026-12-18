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
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<style>
  ::-webkit-scrollbar{
    display: none;
  }
  :root {
    --primary: #3b82f6;
    --primary-light: #60a5fa;
    --primary-dark: #2563eb;
    --secondary: #64748b;
    --dark: #1e293b;
    --light: #f8fafc;
    --gray: #e2e8f0;
    --shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    --transition: all 0.3s ease;
  }
  
  * {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
  }
  
  body {
    font-family: 'Inter', sans-serif;
    background-color: #f8fafc;
    color: var(--dark);
    line-height: 1.6;
  }
  
  header {
    background: linear-gradient(135deg, var(--primary-dark), var(--primary));
    color: white;
    padding: 1.5rem 2rem;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    position: sticky;
    top: 0;
    z-index: 100;
  }
  
  .header-container {
    max-width: 1200px;
    margin: 0 auto;
    display: flex;
    justify-content: space-between;
    align-items: center;
  }
  
  header h1 {
    font-size: 1.8rem;
    font-weight: 600;
    letter-spacing: -0.5px;
  }
  
  nav ul {
    list-style: none;
    display: flex;
    gap: 2rem;
  }
  
  nav a {
    color: rgba(255, 255, 255, 0.9);
    text-decoration: none;
    font-size: 1rem;
    font-weight: 500;
    transition: var(--transition);
    position: relative;
    padding: 0.5rem 0;
  }
  
  nav a:hover {
    color: white;
  }
  
  nav a::after {
    content: '';
    position: absolute;
    width: 0;
    height: 2px;
    bottom: 0;
    left: 0;
    background-color: white;
    transition: var(--transition);
  }
  
  nav a:hover::after {
    width: 100%;
  }
  
  main {
    max-width: 1200px;
    margin: 3rem auto;
    padding: 0 2rem;
  }
  
  section.hero {
    background-color: white;
    padding: 4rem 2rem;
    text-align: center;
    border-radius: 12px;
    box-shadow: var(--shadow);
    margin-bottom: 3rem;
    transition: transform 0.3s ease;
  }
  
  section.hero:hover {
    transform: translateY(-5px);
  }
  
  section.hero h2 {
    margin-top: 0;
    color: var(--dark);
    font-size: 2.2rem;
    font-weight: 700;
    margin-bottom: 1.5rem;
    line-height: 1.3;
  }
  
  section.hero p {
    color: var(--secondary);
    font-size: 1.1rem;
    max-width: 700px;
    margin: 0 auto 2rem;
  }
  
  section.hero a.btn {
    display: inline-block;
    padding: 0.8rem 2rem;
    background-color: var(--primary);
    color: white;
    text-decoration: none;
    border-radius: 8px;
    font-size: 1.1rem;
    font-weight: 500;
    transition: var(--transition);
    border: none;
    cursor: pointer;
    box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
  }
  
  section.hero a.btn:hover {
    background-color: var(--primary-dark);
    transform: translateY(-2px);
    box-shadow: 0 6px 16px rgba(59, 130, 246, 0.4);
  }
  
  section.features {
    background-color: white;
    padding: 3rem 2rem;
    border-radius: 12px;
    box-shadow: var(--shadow);
  }
  
  section.features h3 {
    margin-top: 0;
    color: var(--dark);
    font-size: 1.8rem;
    font-weight: 600;
    margin-bottom: 2rem;
    position: relative;
    padding-bottom: 0.8rem;
  }
  
  section.features h3::after {
    content: '';
    position: absolute;
    width: 60px;
    height: 4px;
    bottom: 0;
    left: 0;
    background-color: var(--primary);
    border-radius: 2px;
  }
  
  .features-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 2rem;
  }
  
  .feature-card {
    padding: 2rem;
    border-radius: 8px;
    background-color: var(--light);
    transition: var(--transition);
  }
  
  .feature-card:hover {
    transform: translateY(-5px);
    box-shadow: var(--shadow);
  }
  
  .feature-card i {
    font-size: 2rem;
    color: var(--primary);
    margin-bottom: 1rem;
  }
  
  .feature-card h4 {
    font-size: 1.3rem;
    margin-bottom: 1rem;
    color: var(--dark);
  }
  
  .feature-card p {
    color: var(--secondary);
    font-size: 1rem;
  }
  
  footer {
    background-color: var(--dark);
    color: rgba(255, 255, 255, 0.8);
    padding: 3rem 2rem;
    margin-top: 3rem;
  }
  
  .footer-container {
    max-width: 1200px;
    margin: 0 auto;
    text-align: center;
  }
  
  footer p {
    margin: 0;
    font-size: 1rem;
  }
  
  .copyright {
    margin-top: 1rem;
    font-size: 0.9rem;
    color: rgba(255, 255, 255, 0.6);
  }
  
  /* 响应式设计 */
  @media (max-width: 768px) {
    .header-container {
      flex-direction: column;
      gap: 1rem;
    }
    
    nav ul {
      gap: 1.5rem;
    }
    
    section.hero h2 {
      font-size: 1.8rem;
    }
    
    .features-grid {
      grid-template-columns: 1fr;
    }
  }
</style>
<body>
  <header>
    <div class="header-container">
      <h1><?php echo $setting_dexs_array['title']; ?></h1>
      <nav>
        <ul>
          <li><a>首页</a></li>
          <li><a id="usercenter">用户中心</a></li>
          <li><a id="aboutus">关于我们</a></li>
        </ul>
      </nav>
    </div>
  </header>
  <main>
    <section class="hero">
      <h2>乔迁新居十里地，从此我辈皆散修</h2>
      <p>欢迎来到<?php echo $setting_dexs_array['title']; ?>，这里是一个专注于技术交流和分享的平台。</p>
      <a id="newworld" class="btn">点我进入新世界</a>
    </section>
    <section class="features">
      <h3>我们的特色</h3>
      <div class="features-grid">
        <div class="feature-card">
          <i class="fas fa-bolt"></i>
          <h4>轻量级设计</h4>
          <p>快速加载，不占用过多资源，让你专注于内容本身。</p>
        </div>
        <div class="feature-card">
          <i class="fas fa-desktop"></i>
          <h4>简洁易用界面</h4>
          <p>直观的操作体验，无需复杂学习，上手即用。</p>
        </div>
        <div class="feature-card">
          <i class="fas fa-comments"></i>
          <h4>技术交流分享</h4>
          <p>专注于技术讨论，让知识传递更加高效。</p>
        </div>
      </div>
    </section>
  </main>
  <footer>
    <div class="footer-container">
      <p><?php echo $setting_dexs_array['title']; ?></p>
      <p class="copyright">&copy; 2025 版权所有.</p>
    </div>
  </footer>
</body>
</html>
<script src="/yhxplus/stable/authgame/auth1.1.js"></script>
<script>
  document.getElementById('newworld').addEventListener('click',function(){
    window.location.href='/user/';
  });
  document.getElementById('usercenter').addEventListener('click',function(){
    window.location.href='/user/';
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