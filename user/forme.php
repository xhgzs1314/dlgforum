<?php
require('../cofd/safetp.php');
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#070a10">
    <title>灵境·洞府 | 个人资料修改</title>
    <script src="/ast/dg/theme.js"></script>
    <link rel="stylesheet" href="/ast/dg/tokens.css">
    <link rel="stylesheet" href="/ast/dg/pages.css">
    <link rel="stylesheet" href="/ast/fontawe/css/all.min.css">
    <link rel="stylesheet" href="/yhxplus/stable/authgame/auth1.1.css">
    <script src="/yhxplus/stable/authgame/auth1.1.js"></script>
    <link rel="stylesheet" href="/ast/message/message.min.css">
    <script src="/ast/message/message.min.js"></script>
</head>
<body class="dg-page">
<div class="dg-grain" aria-hidden="true"></div>

<main class="form-wrap">
    <section class="form-container">
        <div class="form-header">
            <span class="dg-kicker">Profile</span>
            <h2>洞府 · 灵籍修改</h2>
            <p>更新你的仙籍信息 · 千面修真</p>
        </div>

        <form id="profileForm">
            <div class="form-group">
                <label for="avatarInput"><i class="fas fa-image" aria-hidden="true"></i> 法相灵镜（头像链接）</label>
                <textarea id="avatarInput" rows="2" placeholder="https://example.com/avatar.jpg" required></textarea>
                <span class="input-hint">支持 JPG / PNG / WebP，建议正方形图片</span>
            </div>
            <div class="two-columns">
                <div class="form-group">
                    <label for="nicknameInput"><i class="fas fa-signature" aria-hidden="true"></i> 道号 · 昵称</label>
                    <input type="text" id="nicknameInput" placeholder="你的道号" maxlength="20">
                </div>
                <div class="form-group">
                    <label for="emailInput"><i class="fas fa-envelope" aria-hidden="true"></i> 灵讯 · 邮箱</label>
                    <input type="email" id="emailInput" placeholder="your@email.com">
                </div>
            </div>

            <div class="form-group">
                <label for="signatureInput"><i class="fas fa-feather-alt" aria-hidden="true"></i> 剑铭 · 个性签名</label>
                <textarea id="signatureInput" rows="3" placeholder="一念起，万水千山..."></textarea>
                <span class="input-hint">最多 100 字，展示个人风采</span>
            </div>
            <input type="hidden" id="userId" value="">

            <button type="button" class="submit-btn" id="submitBtn">
                <span class="loader"></span>
                <span><i class="fas fa-save" aria-hidden="true"></i> 飞剑传书 · 保存修改</span>
            </button>
        </form>
    </section>
</main>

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
        window.parent.location.href = '/user/lgreg.php';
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

    function saveToLocalStorage() {
        saveExtraFields();
    }

    function submitAllFields() {
        const avatarLink = avatarInput.value.trim();
        const nickname = nicknameInput.value.trim();
        const email = emailInput.value.trim();
        const signature = signatureInput.value.trim();

        if (!avatarLink) {
            Qmsg.error('法相灵镜（头像链接）不可为空');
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
                Qmsg.error("验证异常，请刷新后重试");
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
