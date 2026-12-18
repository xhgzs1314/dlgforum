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
    background: radial-gradient(circle, #1b1e27, #000);
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
    margin: 0;
    overflow: hidden;
    color: #e0e0e0;
}

.form-container {
    background: rgba(255, 255, 255, 0.05);
    border: 1px solid rgba(255, 255, 255, 0.1);
    box-shadow: 0 0 15px rgba(255, 255, 255, 0.2);
    backdrop-filter: blur(15px);
    width: 600px;
    padding: 30px;
    border-radius: 10px;
    position: relative;
    overflow: hidden;
}

.form-group {
    margin-bottom: 25px;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    color: #7db9e8;
    font-size: 16px;
    font-weight: 500;
}

.form-group input[type="text"],
.form-group textarea {
    border: none;
    border-bottom: 2px solid #5e81ac;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
    outline: none;
    width: 100%;
    background-color: rgba(255, 255, 255, 0.15);
    color: #fff;
    padding: 10px;
    font-size: 16px;
    border-radius: 5px;
}

.form-group input[type="text"]:focus,
.form-group textarea:focus {
    border-bottom-color: #7db9e8;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.25);
}

.form-group textarea {
    resize: vertical;
    min-height: 150px;
}

.form-group button {
    background-color: #5e81ac;
    color: #fff;
    border: none;
    border-radius: 5px;
    padding: 10px 15px;
    font-size: 16px;
    cursor: pointer;
    transition: background-color 0.3s ease, transform 0.2s ease;
    width: 100%;
    margin-top: 10px;
}

.form-group button:hover {
    background-color: #4a698d;
    transform: scale(1.03);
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
    opacity: 0.15;
    z-index: -1;
    filter: grayscale(50%);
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
    width: 2px;
    height: 2px;
    background: white;
    border-radius: 50%;
    animation: twinkle 1.5s infinite;
}

@keyframes twinkle {
    0%, 100% {
        opacity: 1;
    }
    50% {
        opacity: 0.3;
    }
}
    </style>
</head>
<body>
    <div class="form-container">
        <form id="myForm" >
            <div class="form-group">
                <label for="content">头像</label>
                <textarea id="content" name="content" rows="6" placeholder="头像的图片的链接" required></textarea>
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
function regzc(){
    var post_pass = document.getElementById("content").value;  
    var post_id = sessionStorage.getItem('user');
    if(post_pass == ""){
        alert("请输入完整信息");
        return false;
    }
    auth_game.auth_new(1,2)
    .then(result=>{
        if(!result){
            Qmsg.error("人机验证失败，请重试");
            return false;
        }else{
            subimt_request('update.php', {
        tximg: post_pass,
        id: post_id,
        token:"yhalpomxhys0183"
    });
        }
    });
   
}
</script>
<script>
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
<script>
    if (window === window.top) {
        alert("服务器异常");
        location.href = "/ban.php";
    }
</script>