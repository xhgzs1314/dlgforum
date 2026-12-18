<?php
require('../cofd/safetp.php');
?>
<!DOCTYPE html>
<html lang="zh-CN">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no">
    <title>灵境·洞府 | 个人资料修改</title>
    <link rel="stylesheet" href="/yhxplus/stable/authgame/auth1.1.css">
    <script src="/yhxplus/stable/authgame/auth1.1.js"></script>
    <link rel='stylesheet' href='/ast/message/message.min.css'>
    <script src='/ast/message/message.min.js'></script>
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
            color: #f0f3fa;
            justify-content: center;
            align-items: center;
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
                radial-gradient(2px 2px at 15px 25px, #fff, rgba(0, 0, 0, 0)),
                radial-gradient(1px 1px at 80px 180px, #aaf, rgba(0, 0, 0, 0)),
                radial-gradient(1.5px 1.5px at 200px 350px, #f9f, rgba(0, 0, 0, 0)),
                radial-gradient(2px 2px at 450px 120px, #ffb, rgba(0, 0, 0, 0)),
                radial-gradient(1px 1px at 600px 500px, #6af, rgba(0, 0, 0, 0)),
                radial-gradient(2px 2px at 850px 300px, #fff, rgba(0, 0, 0, 0)),
                radial-gradient(1px 1px at 1050px 620px, #cfc, rgba(0, 0, 0, 0)),
                radial-gradient(2px 2px at 1250px 150px, #f0f, rgba(0, 0, 0, 0));
            background-size: 180px 180px;
            background-repeat: no-repeat;
            opacity: 0.5;
            pointer-events: none;
            animation: starFloat 50s linear infinite;
        }

        @keyframes starFloat {

            0%,
            100% {
                transform: translateY(0px);
                opacity: 0.4;
            }

            50% {
                transform: translateY(-15px);
                opacity: 0.7;
            }
        }


        ::-webkit-scrollbar {
            width: 5px;
            height: 5px;
        }

        ::-webkit-scrollbar-track {
            background: rgba(20, 25, 45, 0.6);
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb {
            background: linear-gradient(135deg, #3b82f6, #c084fc);
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(135deg, #60a5fa, #d8b4fe);
        }


        .form-container {
           
            width: 100%;
            background: rgba(15, 25, 45, 0.55);
            backdrop-filter: blur(16px);
            border-radius: 2rem;
            border: 1px solid rgba(59, 130, 246, 0.3);
            box-shadow: 0 25px 45px -12px rgba(0, 0, 0, 0.5), inset 0 1px 0 rgba(255, 255, 255, 0.05);
            padding: 2rem 2rem 2.2rem;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            transform-style: preserve-3d;
            position: relative;
            z-index: 2;
        }

        .form-container:hover {
            transform: translateY(-5px);
            box-shadow: 0 30px 55px -18px rgba(59, 130, 246, 0.3);
            border-color: rgba(59, 130, 246, 0.6);
        }


        .form-header {
            text-align: center;
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 1px dashed rgba(59, 130, 246, 0.3);
        }

        .form-header i {
            font-size: 2.5rem;
            background: linear-gradient(135deg, #3b82f6, #c084fc);
            background-clip: text;
            -webkit-background-clip: text;
            color: transparent;
            margin-bottom: 0.5rem;
        }

        .form-header h2 {
            font-size: 1.8rem;
            font-weight: 700;
            background: linear-gradient(135deg, #fff, #b9e0ff);
            background-clip: text;
            -webkit-background-clip: text;
            color: transparent;
            letter-spacing: -0.3px;
        }

        .form-header p {
            color: #9ca3af;
            font-size: 0.85rem;
            margin-top: 0.3rem;
        }


        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 0.5rem;
            color: #cbd5e1;
            font-weight: 500;
            font-size: 0.85rem;
            letter-spacing: 0.3px;
        }

        .form-group label i {
            color: #3b82f6;
            font-size: 0.9rem;
        }

        .form-group input,
        .form-group textarea {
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

        .form-group input:focus,
        .form-group textarea:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.2);
            background: rgba(0, 0, 0, 0.6);
        }

        .form-group textarea {
            resize: vertical;
            min-height: 100px;
            line-height: 1.5;
        }

        .input-hint {
            display: block;
            font-size: 0.7rem;
            color: #6c7a91;
            margin-top: 0.3rem;
        }


        .two-columns {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }


        .submit-btn {
            width: 100%;
            background: linear-gradient(95deg, #3b82f6, #6366f1);
            border: none;
            padding: 1rem;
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


        .submit-btn.loading {
            opacity: 0.8;
            cursor: wait;
        }

        .submit-btn .loader {
            display: none;
            width: 18px;
            height: 18px;
            border: 2px solid rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            border-top-color: white;
            animation: spin 0.8s linear infinite;
        }

        .submit-btn.loading .loader {
            display: inline-block;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }


        @media (max-width: 560px) {
            .form-container {
                padding: 1.5rem;
            }

            .two-columns {
                grid-template-columns: 1fr;
                gap: 1rem;
            }

            .form-header h2 {
                font-size: 1.5rem;
            }
        }
    </style>
</head>

<body>
    <div class="form-container">
        <div class="form-header">
            <i class="fas fa-user-astronaut"></i>
            <h2>洞府·灵籍修改</h2>
            <p>更新你的仙籍信息 · 千面修真</p>
        </div>

        <form id="profileForm">

            <div class="form-group">
                <label><i class="fas fa-image"></i> 法相灵镜 (头像链接)</label>
                <textarea id="avatarInput" rows="2" placeholder="https://example.com/avatar.jpg" required></textarea>
                <span class="input-hint">支持 JPG/PNG/WebP，建议正方形图片</span>
            </div>
            <div class="two-columns">
                <div class="form-group">
                    <label><i class="fas fa-signature"></i> 道号·昵称</label>
                    <input type="text" id="nicknameInput" placeholder="你的道号" maxlength="20">
                </div>
                <div class="form-group">
                    <label><i class="fas fa-envelope"></i> 灵讯·邮箱</label>
                    <input type="email" id="emailInput" placeholder="your@email.com">
                </div>
            </div>


            <div class="form-group">
                <label><i class="fas fa-feather-alt"></i> 剑铭·个性签名</label>
                <textarea id="signatureInput" rows="3" placeholder="一念起，万水千山..."></textarea>
                <span class="input-hint">最多100字，展示个人风采</span>
            </div>
            <input type="hidden" id="userId" value="">

            <button type="button" class="submit-btn" id="submitBtn">
                <span class="loader"></span>
                <span><i class="fas fa-save"></i> 飞剑传书 · 保存修改</span>
            </button>
        </form>
    </div>

    <script src="other/j3.js"></script>
    <script>
        if (window === window.top) {
            alert("服务器异常");
            location.href = "/ban.php";
        }
        const avatarInput = document.getElementById('avatarInput');
        const nicknameInput = document.getElementById('nicknameInput');
        const emailInput = document.getElementById('emailInput');
        const signatureInput = document.getElementById('signatureInput');
        const userIdField = document.getElementById('userId');
        const submitBtn = document.getElementById('submitBtn');
        const userId = sessionStorage.getItem('user');
        if (userId) {
            userIdField.value = userId;
        } else {

            alert('请重新登录');
            window.parent.location.href = '/lgreg.php';
        }

        function loadExtraFields() {
            const savedNick = localStorage.getItem('user_nickname_' + userId);
            const savedEmail = localStorage.getItem('user_email_' + userId);
            const savedSig = localStorage.getItem('user_signature_' + userId);
            if (savedNick) nicknameInput.value = savedNick;
            if (savedEmail) emailInput.value = savedEmail;
            if (savedSig) signatureInput.value = savedSig;
        }
        loadExtraFields();


        function saveExtraFields() {
            if (nicknameInput.value.trim()) {
                localStorage.setItem('user_nickname_' + userId, nicknameInput.value.trim());
            }
            if (emailInput.value.trim()) {
                localStorage.setItem('user_email_' + userId, emailInput.value.trim());
            }
            if (signatureInput.value.trim()) {
                localStorage.setItem('user_signature_' + userId, signatureInput.value.trim());
            }
        }



        async function performAvatarUpdate(avatarUrl) {
            return new Promise((resolve, reject) => {
                const token = 'yhalpomxhys0183';
                const data = {
                    tximg: avatarUrl,
                    id: userId,
                    token: token
                };
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = '/user/update.php';
                form.style.display = 'none';
                for (const key in data) {
                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = key;
                    input.value = data[key];
                    form.appendChild(input);
                }
                document.body.appendChild(form);

                form.submit();
                resolve(true);
            });
        }


        function submitAllFields() {
            const avatarLink = avatarInput.value.trim();
            const nickname = nicknameInput.value.trim();
            const email = emailInput.value.trim();
            const signature = signatureInput.value.trim();

            if (!avatarLink) {
                Qmsg.error('法相灵镜(头像链接)不可为空');
                return false;
            }


            if (typeof auth_game !== 'undefined' && auth_game.auth_new) {
                auth_game.auth_new(1, 2).then(result => {
                    if (!result) {
                        Qmsg.error("人机验证失败，请重试");
                        return false;
                    }

                    subimt_request('/user/update.php', {
                        'tximg': avatarLink,
                        'uname': nickname,
                        'bdmail': email,
                        'signature': signature,
                        'id': userId,
                        'token': 'yhalpomxhys0183'
                    });

                    saveToLocalStorage();
                }).catch(err => {
                    Qmsg.error("验证异常, 请刷新后重试");
                });
            } else {
                subimt_request('/user/update.php', {
                    'tximg': avatarLink,
                    'uname': nickname,
                    'bdmail': email,
                    'signature': signature,
                    'id': userId,
                    'token': 'yhalpomxhys0183'
                });
                saveToLocalStorage();
            }
            return true;
        }


        submitBtn.addEventListener('click', function(e) {
            e.preventDefault();
            submitAllFields();
        });


        if (typeof subimt_request !== 'function') {
            console.warn('subimt_request not defined, define fallback');
            window.subimt_request = function(url, data) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = url;
                form.style.display = 'none';
                for (const key in data) {
                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = key;
                    input.value = data[key];
                    form.appendChild(input);
                }
                document.body.appendChild(form);
                form.submit();
            };
        }
    </script>
</body>

</html>