<?php
require('../cofd/safetp.php');
?>
<!DOCTYPE html>
<html lang="zh">
<head>
    <meta charset="UTF-8">
    <title>更改属性</title>
    <link rel="stylesheet" href="/yhxplus/stable/authgame/auth1.1.css">
    <script src="/yhxplus/stable/authgame/auth1.1.js"></script>
    <link rel='stylesheet' href='/ast/message/message.min.css'>
    <script src='/ast/message/message.min.js'></script>
    <style>
        body {
            font-family: 'SF Pro Display', 'Segoe UI', sans-serif;
            background: radial-gradient(ellipse at bottom, #1b2735 0%, #090a0f 100%);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            overflow: hidden;
            color: #e0e0e0;
        }

        .form-container {
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            backdrop-filter: blur(15px);
            width: 600px;
            padding: 40px;
            border-radius: 16px;
            position: relative;
            overflow: hidden;
            transform: translateY(0);
            transition: all 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        .form-container:hover {
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.4);
            transform: translateY(-5px);
        }

        .form-header {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 15px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .form-header h2 {
            margin: 0;
            color: #7db9e8;
            font-weight: 600;
            letter-spacing: 0.5px;
        }

        .form-header p {
            color: rgba(255, 255, 255, 0.6);
            margin-top: 8px;
            font-size: 14px;
        }

        .form-group {
            margin-bottom: 25px;
            position: relative;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #7db9e8;
            font-size: 16px;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .form-group:focus-within label {
            color: #a8d1ff;
            transform: translateX(5px);
        }

        .form-group input[type="text"],
        .form-group textarea {
            border: none;
            border-bottom: 2px solid #5e81ac;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            outline: none;
            width: 100%;
            background-color: rgba(255, 255, 255, 0.1);
            color: #fff;
            padding: 12px 15px;
            font-size: 16px;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .form-group input[type="text"]:focus,
        .form-group textarea:focus {
            border-bottom-color: #7db9e8;
            box-shadow: 0 4px 15px rgba(125, 185, 232, 0.25);
            background-color: rgba(255, 255, 255, 0.12);
        }

        .form-group textarea {
            resize: vertical;
            min-height: 120px;
            max-height: 200px;
            line-height: 1.6;
        }

        .form-group button {
            background: linear-gradient(135deg, #5e81ac 0%, #7db9e8 100%);
            color: #fff;
            border: none;
            border-radius: 8px;
            padding: 12px 15px;
            font-size: 16px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            width: 100%;
            margin-top: 10px;
            position: relative;
            overflow: hidden;
        }

        .form-group button::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: all 0.6s ease;
        }

        .form-group button:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(125, 185, 232, 0.3);
        }

        .form-group button:hover::before {
            left: 100%;
        }

        .form-group button:active {
            transform: translateY(0);
        }

        .form-container::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url('../ast/photo/star.png') no-repeat center;
            background-size: cover;
            opacity: 0.1;
            z-index: -1;
            filter: grayscale(30%);
        }

        .stars {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
        }

        .star {
            position: absolute;
            background: white;
            border-radius: 50%;
            animation: twinkle 2s infinite;
        }

        @keyframes twinkle {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.2; }
        }

        .input-hint {
            font-size: 13px;
            color: rgba(255, 255, 255, 0.5);
            margin-top: 5px;
            display: block;
        }

     
        .loader {
            display: none;
            width: 20px;
            height: 20px;
            border: 2px solid rgba(255,255,255,0.3);
            border-radius: 50%;
            border-top-color: white;
            animation: spin 1s ease-in-out infinite;
            margin-right: 8px;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        button.loading .loader {
            display: inline-block;
        }

        button.loading span {
            display: inline-block;
        }
    </style>
</head>
<body>
    <div class="form-container">
        <div class="form-header">
            <h2>更改头像设置</h2>
            <p>请输入头像图片的链接地址进行更新</p>
        </div>
        <form id="myForm">
            <div class="form-group">
                <label for="content">头像链接</label>
                <textarea id="content" name="content" rows="4" placeholder="例如: https://example.com/avatar.jpg" required></textarea>
                <span class="input-hint">支持JPG、PNG格式，建议尺寸为200x200像素</span>
            </div>
            <div class="form-group">
                <textarea id="wid" name="id" style="display: none;" rows="6" required></textarea>
            </div>
            <div class="form-group">
                <button type="button" onclick="regzc()">
                    <div class="loader"></div>
                    <span>提交更改</span>
                </button>
            </div>
        </form>
    </div>
    <div class="stars"></div>

    <script src="other/j3.js"></script>
    <script>
        
        const stars = document.querySelector('.stars');
        const starsCount = 300;
        
        for(let i = 0; i < starsCount; i++) {
            const star = document.createElement('div');
            star.className = 'star';
            
            
            const size = Math.random() * 3;
            star.style.width = `${size}px`;
            star.style.height = `${size}px`;
            star.style.left = `${Math.random() * 100}%`;
            star.style.top = `${Math.random() * 100}%`;
            
            
            star.style.opacity = Math.random() * 0.8 + 0.2;
            star.style.animationDelay = `${Math.random() * 2}s`;
            star.style.animationDuration = `${Math.random() * 3 + 1}s`;
            
            stars.appendChild(star);
        }

        
        
    </script>
    <script>
        if (window === window.top) {
            alert("服务器异常");
            location.href = "/ban.php";
        }
    </script>
</body>
</html>