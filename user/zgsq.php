<?php
require('../cofd/safetp.php');
?>
<!DOCTYPE html>
<html lang="zh">
<head>
    <meta charset="UTF-8">
    <title>发布帖子</title>
    <style>
        body {
            font-family: 'SF Pro Display', 'Segoe UI', sans-serif;
            background: radial-gradient(circle, #202030, #000);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            overflow: hidden;
        }
        .form-container {
            background: rgba(255, 255, 255, 0.1);
            border: none;
            box-shadow: 0 0 10px rgba(255, 255, 255, 0.3);
            backdrop-filter: blur(10px);
            width: 600px;
        }

        .form-group button {
            background-color: #5e81ac;
            transition: background-color 0.3s ease, transform 0.2s ease;
            width: 100%;
        }
        .form-group {
    margin-bottom: 20px;
}
        .form-group label {
            display: block;
            margin-bottom: 5px;
            color: #7db9e8;
        }
        .form-group input[type="text"],
.form-group textarea {
    border: none;
    border-bottom: 2px solid #5e81ac; 
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1); 
    outline: none; 
    width: 100%;
    background-color: rgba(255, 255, 255, 0.2); 
    color: #fff; 
}
.form-group input[type="text"]:focus,
.form-group textarea:focus {
    border-bottom-color: #7db9e8; 
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.3); 
}
        .form-group textarea {
            resize: vertical; 
            width: 100%;
        }
        .form-group button:hover {
            background-color: #4a698d;
            transform: scale(1.02);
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
        }
    </style>
</head>
<body>
    <div class="form-container">
        <form id="myForm" >
            <div class="form-group">
                <label for="title">标题</label>
                <input type="text" id="title" placeholder="输入帖子标题" name="title" required>
            </div>
            <div class="form-group">
                <label for="content">内容</label>
                <textarea id="editor_id" name="content" rows="6" placeholder="输入帖子内容" required></textarea>
            </div>
            <div class="form-group">
                <textarea id="wid"  name="id" style="display: none;" rows="6" required></textarea>
            </div>
            <div class="form-group">
                <button onclick="regzc()">提交</button>
            </div>
        </form>
    </div>
    <div class="stars"></div>
</body>
<script>
function regzc(){
    var post_user = document.getElementById("title").value;  
    var post_pass = document.getElementById("editor_id").value;  
    var post_id = sessionStorage.getItem('user');
    var encodedUser = encodeURIComponent(post_user);
    var encodedPass = encodeURIComponent(post_pass);
    var encodedid = encodeURIComponent(post_id);
    if(encodedUser == "" || encodedPass == ""){
        alert("请输入标题和内容");
        return false;
    }
    var query = 'title=' + encodedUser + '&content=' + encodedPass + '&id=' + encodedid;
    location = 'callplus.php?' + query;
}
</script>
<script>
        // ... 脚本内容保持不变 ...

        // 添加一些简单的星星闪烁动画（可选）
        const stars = document.querySelector('.stars');
        const starsCount = 200;
        for(let i = 0; i < starsCount; i++) {
            const star = document.createElement('div');
            star.className = 'star';
            star.style.left = `${Math.random() * 100}%`;
            star.style.top = `${Math.random() * 100}%`;
            star.style.opacity = Math.random();
            stars.appendChild(star);
        }

        // 添加CSS动画
        const styleSheet = document.createElement('style');
        styleSheet.type = 'text/css';
        styleSheet.innerHTML = `
            .star {
                position: absolute;
                width: 2px;
                height: 2px;
                background: white;
                border-radius: 50%;
                animation: twinkle 1s infinite;
            }
            @keyframes twinkle {
                0%, 100% { opacity: 1; }
                50% { opacity: 0.5; }
            }
        `;
        document.head.appendChild(styleSheet);
    </script>
</html>