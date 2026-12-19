<?php
require_once __DIR__ . '/../cofd/bootstrap.php';
$sess = dg_admin_session();
if ($sess) {
    header('Location: /admin/' . (!empty($sess['mc']) ? 'gapwp.php?force=1' : 'index.php'), true, 302);
    exit;
}
?>
<main class="lyear-layout-content">
    <div class="container-fluid">
        <!DOCTYPE html>
        <html lang="zh-CN">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no">
            <title>灵境·登仙台 | 后台登录</title>
            <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;400;500;600;700;800&family=Orbitron:wght@400;500;600;700&display=swap" rel="stylesheet">
            <link rel="stylesheet" href="/ast/fontawe/css/all.min.css">
            <style>
                * {
                    margin: 0;
                    padding: 0;
                    box-sizing: border-box;
                }

                body {
                    min-height: 100vh;
                    background: radial-gradient(ellipse at 20% 30%, #0a0c1a, #03050b);
                    font-family: 'Inter', sans-serif;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    position: relative;
                    overflow-x: hidden;
                }

 
                body::before {
                    content: '';
                    position: fixed;
                    top: 0;
                    left: 0;
                    width: 100%;
                    height: 100%;
                    background-image: 
                        radial-gradient(2px 2px at 15px 25px, #fff, rgba(0,0,0,0)),
                        radial-gradient(1px 1px at 80px 180px, #aaf, rgba(0,0,0,0)),
                        radial-gradient(1.5px 1.5px at 200px 350px, #f9f, rgba(0,0,0,0)),
                        radial-gradient(2px 2px at 450px 120px, #ffb, rgba(0,0,0,0)),
                        radial-gradient(1px 1px at 600px 500px, #6af, rgba(0,0,0,0)),
                        radial-gradient(2px 2px at 850px 300px, #fff, rgba(0,0,0,0)),
                        radial-gradient(1px 1px at 1050px 620px, #cfc, rgba(0,0,0,0)),
                        radial-gradient(2px 2px at 1250px 150px, #f0f, rgba(0,0,0,0));
                    background-size: 200px 200px;
                    background-repeat: no-repeat;
                    opacity: 0.5;
                    pointer-events: none;
                    animation: starFloat 50s linear infinite;
                }

                @keyframes starFloat {
                    0%, 100% { transform: translateY(0px); opacity: 0.4; }
                    50% { transform: translateY(-15px); opacity: 0.7; }
                }

                ::-webkit-scrollbar { width: 5px; height: 5px; }
                ::-webkit-scrollbar-track { background: rgba(20, 25, 45, 0.6); border-radius: 10px; }
                ::-webkit-scrollbar-thumb { background: linear-gradient(135deg, #3b82f6, #c084fc); border-radius: 10px; }
                ::-webkit-scrollbar-thumb:hover { background: linear-gradient(135deg, #60a5fa, #d8b4fe); }

       
                .login-container {
                    position: relative;
                    width: 400px;
                    max-width: 90%;
                    background: rgba(15, 25, 45, 0.55);
                    backdrop-filter: blur(16px);
                    border-radius: 2rem;
                    border: 1px solid rgba(59, 130, 246, 0.3);
                    box-shadow: 0 25px 45px -12px rgba(0, 0, 0, 0.5), inset 0 1px 0 rgba(255,255,255,0.05);
                    padding: 2rem 1.8rem;
                    margin: 0 auto;
                    transition: transform 0.3s ease, box-shadow 0.3s ease;
                    transform-style: preserve-3d;
                }

                .login-container:hover {
                    transform: translateY(-5px);
                    box-shadow: 0 30px 55px -18px rgba(59, 130, 246, 0.3);
                    border-color: rgba(59, 130, 246, 0.6);
                }

           
                .login-header {
                    text-align: center;
                    margin-bottom: 2rem;
                }

                .login-icon {
                    font-size: 3rem;
                    background: linear-gradient(135deg, #3b82f6, #c084fc);
                    background-clip: text;
                    -webkit-background-clip: text;
                    color: transparent;
                    margin-bottom: 0.5rem;
                }

                .login-header h2 {
                    font-size: 1.8rem;
                    font-weight: 700;
                    background: linear-gradient(135deg, #fff, #b9e0ff);
                    background-clip: text;
                    -webkit-background-clip: text;
                    color: transparent;
                    letter-spacing: -0.3px;
                }

                .login-header p {
                    color: #9ca3af;
                    font-size: 0.8rem;
                    margin-top: 0.3rem;
                }

    
                form {
                    display: flex;
                    flex-direction: column;
                    gap: 1.2rem;
                }

                .input-group {
                    display: flex;
                    flex-direction: column;
                    gap: 0.5rem;
                }

                .input-group label {
                    display: flex;
                    align-items: center;
                    gap: 0.5rem;
                    color: #cbd5e1;
                    font-size: 0.85rem;
                    font-weight: 500;
                }

                .input-group label i {
                    color: #3b82f6;
                    font-size: 0.9rem;
                }

                .input-group input {
                    width: 100%;
                    padding: 0.9rem 1rem;
                    background: rgba(0, 0, 0, 0.45);
                    border: 1px solid rgba(59, 130, 246, 0.25);
                    border-radius: 1rem;
                    color: #f0f3fa;
                    font-size: 0.9rem;
                    font-family: 'Inter', sans-serif;
                    transition: all 0.2s;
                    outline: none;
                }

                .input-group input:focus {
                    border-color: #3b82f6;
                    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.2);
                    background: rgba(0, 0, 0, 0.6);
                }

                .input-group input::placeholder {
                    color: #4b5563;
                }

           
                .submit-btn {
                    width: 100%;
                    background: linear-gradient(95deg, #3b82f6, #6366f1);
                    border: none;
                    padding: 0.9rem;
                    border-radius: 2rem;
                    font-weight: 700;
                    font-size: 1rem;
                    color: white;
                    cursor: pointer;
                    transition: all 0.2s;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    gap: 0.6rem;
                    margin-top: 0.5rem;
                    box-shadow: 0 6px 14px rgba(59, 130, 246, 0.3);
                }

                .submit-btn:hover {
                    transform: translateY(-2px);
                    filter: brightness(1.05);
                    box-shadow: 0 10px 20px -5px #3b82f6;
                }

                .submit-btn:active {
                    transform: translateY(0);
                }

                .login-footer {
                    text-align: center;
                    margin-top: 1.5rem;
                    padding-top: 1rem;
                    border-top: 1px solid rgba(59, 130, 246, 0.2);
                    font-size: 0.7rem;
                    color: #6c7a91;
                }

                .login-footer a {
                    color: #3b82f6;
                    text-decoration: none;
                }

                .login-footer a:hover {
                    text-decoration: underline;
                }

             
                @media (max-width: 480px) {
                    .login-container {
                        padding: 1.5rem;
                    }
                    .login-header h2 {
                        font-size: 1.5rem;
                    }
                }
            </style>
        </head>
        <body>
            <div class="login-container">
                <div class="login-header">
                    <div class="login-icon"><i class="fas fa-dragon"></i></div>
                    <h2>登仙台 · 后台登录</h2>
                    <p>持令入内，洞天福地</p>
                </div>

                <form action="./call/calllog.php" method="post">
                    <input type="hidden" name="token" value="<?php echo dg_e(DG_APP_TOKEN); ?>">
                    <div class="input-group">
                        <label><i class="fas fa-user"></i> 道号 / 用户名</label>
                        <input type="text" id="username" name="username" placeholder="请输入用户名" required>
                    </div>
                    <div class="input-group">
                        <label><i class="fas fa-key"></i> 密钥 / 密码</label>
                        <input type="password" id="password" name="password" placeholder="请输入密码" required>
                    </div>
                    <button type="submit" class="submit-btn">
                        <i class="fas fa-sign-in-alt"></i> 登入仙籍
                    </button>
                </form>

                <div class="login-footer">
                    <i class="fas fa-shield-alt"></i> 仙道贵生 · 无量度人
                </div>
            </div>

        </body>
        </html>
    </div>
</main>