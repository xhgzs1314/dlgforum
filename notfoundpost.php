<!DOCTYPE html>
<html lang="zh-CN">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>未找到此帖子</title>

  <link rel="stylesheet" href="/ast/fontawe/css/all.min.css">
</head>
<style>
  * {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
  }

  body {
    font-family: 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
    background-color: #f8f9fa;
    color: #333;
    min-height: 100vh;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    padding: 2rem;
    position: relative;
    overflow-x: hidden;
  }

 
  body::before,
  body::after {
    content: '';
    position: absolute;
    width: 300px;
    height: 300px;
    border-radius: 50%;
    z-index: 0;
    opacity: 0.1;
  }

  body::before {
    background: #007bff;
    top: -150px;
    left: -150px;
  }

  body::after {
    background: #ff4d4d;
    bottom: -150px;
    right: -150px;
  }

  .container {
    text-align: center;
    background: white;
    padding: 4rem 2rem;
    border-radius: 12px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
    max-width: 600px;
    width: 100%;
    position: relative;
    z-index: 1;
    transition: transform 0.3s ease;
  }

  .container:hover {
    transform: translateY(-5px);
  }

  .error-icon {
    font-size: 6rem;
    color: #ff4d4d;
    margin-bottom: 1.5rem;
    animation: pulse 2s infinite;
  }

  h1 {
    font-size: 5rem;
    font-weight: 700;
    color: #2d3436;
    margin-bottom: 1rem;
    letter-spacing: -2px;
  }

  .message {
    font-size: 1.3rem;
    color: #636e72;
    margin-bottom: 2rem;
    line-height: 1.6;
  }

  .possible-reasons {
    margin-bottom: 2.5rem;
    padding: 0 1rem;
  }

  .possible-reasons p {
    font-size: 1.1rem;
    color: #2d3436;
    margin-bottom: 1rem;
    font-weight: 500;
  }

  ul {
    list-style-type: none;
  }
::-webkit-scrollbar{
  display: none;
}
  ul li {
    font-size: 1rem;
    color: #636e72;
    margin-bottom: 0.8rem;
    display: flex;
    align-items: center;
    justify-content: center;
  }

  ul li i {
    color: #ff4d4d;
    margin-right: 0.5rem;
    font-size: 0.9rem;
  }

  .actions {
    display: flex;
    flex-wrap: wrap;
    gap: 1rem;
    justify-content: center;
    margin-top: 1.5rem;
  }

  .home-link, .back-link {
    display: inline-flex;
    align-items: center;
    padding: 0.9rem 2rem;
    border-radius: 30px;
    font-size: 1rem;
    font-weight: 500;
    text-decoration: none;
    transition: all 0.3s ease;
  }

  .home-link {
    background-color: #007bff;
    color: white;
  }

  .home-link:hover {
    background-color: #0056b3;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0, 123, 255, 0.3);
  }

  .back-link {
    background-color: #f1f5f9;
    color: #2d3436;
  }

  .back-link:hover {
    background-color: #e2e8f0;
    transform: translateY(-2px);
  }

  .home-link i, .back-link i {
    margin-right: 0.5rem;
  }

  .footer {
    margin-top: 3rem;
    color: #b2bec3;
    font-size: 0.9rem;
  }

  @keyframes pulse {
    0% { transform: scale(1); }
    50% { transform: scale(1.05); }
    100% { transform: scale(1); }
  }

  @media (max-width: 576px) {
    h1 {
      font-size: 3.5rem;
    }
    
    .error-icon {
      font-size: 4rem;
    }
    
    .container {
      padding: 2.5rem 1rem;
    }
    
    .home-link, .back-link {
      padding: 0.8rem 1.5rem;
      width: 100%;
      justify-content: center;
    }
  }
</style>
<body>
  <div class="container">
    <div class="error-icon">
      <i class="fas fa-exclamation-triangle"></i>
    </div>
    <h1>404</h1>
    <p class="message">抱歉，您访问的帖子不存在或无法访问</p>
    
    <div class="possible-reasons">
      <p>可能的原因：</p>
      <ul>
        <li><i class="fas fa-times-circle"></i> 帖子已被删除</li>
        <li><i class="fas fa-clock"></i> 帖子正在审核中</li>
        <li><i class="fas fa-lock"></i> 您的等级没有权限查看此帖子</li>
        <li><i class="fas fa-link"></i> 链接可能已过期或错误</li>
      </ul>
    </div>
    
    <div class="actions">
      
    </div>
  </div>
  
 
</body>
</html>