<?php
require_once __DIR__ . '/../cofd/bootstrap.php';
if (dg_user_session()) {
    header('Location: /user/index.php', true, 302);
    exit;
}
?>
<!DOCTYPE html>
<html lang="zh-CN">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#070a10">
    <title>登录 · 注册 | 散修聚落</title>
    <script src="/ast/dg/theme.js"></script>
    <link rel="stylesheet" href="/ast/dg/tokens.css">
    <link rel="stylesheet" href="/ast/dg/auth.css">
    <link rel="stylesheet" href="/ast/fontawe/css/all.min.css">
    <link rel="icon" href="../ast/photo/favicon.ico" type="image/x-icon" />
</head>

<body class="dg-page auth-page">
<div class="dg-grain" aria-hidden="true"></div>

    <a href="/" class="back-home"><i class="fas fa-arrow-left"></i> 返回首页</a>

    <span class="auth-theme" data-dg-theme-switch></span>

    <aside class="auth-brand" aria-label="聚落介绍">
        <span class="dg-seal dg-seal--lg auth-brand__seal" aria-hidden="true">散</span>
        <span class="dg-kicker">San Xiu Ju Luo</span>
        <h1>散修聚落<br><em>同道者，请入席</em></h1>
        <p class="auth-brand__quote">「乔迁新居十里地，从此我辈皆散修。」<br>一方自由、纯粹、不设限的技术交流之地。</p>
        <ul class="auth-brand__points">
            <li><i class="fas fa-palette" aria-hidden="true"></i> 玄夜 / 素笺双主题，随心切换</li>
            <li><i class="fas fa-feather-pointed" aria-hidden="true"></i> 发帖、讨论、私信与公共聊天室</li>
            <li><i class="fas fa-shield-halved" aria-hidden="true"></i> 聚落公约与静默校验，守护清净</li>
        </ul>
    </aside>

    <div class="auth-container">
        <div class="auth-header">
            <i class="fas fa-dragon"></i>
            <h2>散修聚落</h2>
            <p>登录 或 注册，加入同道行列</p>
        </div>

        <div class="tab-bar">
            <button class="tab-btn active" data-tab="login">登录</button>
            <button class="tab-btn" data-tab="register">注册</button>
        </div>


        <div id="loginPanel" class="form-panel">
            <div class="input-group"><input type="text" id="loginUser" placeholder="账号 / Username" autocomplete="off"></div>
            <div class="input-group"><input type="password" id="loginPass" placeholder="密钥 / Key"></div>
            <button class="action-btn" id="doLoginBtn"><i class="fas fa-sign-in-alt"></i> 登录</button>
            <div id="loginFeedback" class="feedback-msg"></div>
        </div>


        <div id="registerPanel" class="form-panel" style="display: none;">
            <div class="input-group"><input type="text" id="regUser" placeholder="账号 / Username" autocomplete="off"></div>
            <div class="input-group"><input type="password" id="regPass" placeholder="密钥 / Key（至少 6 位）"></div>
            <div class="captcha-row">
                <input type="text" id="captchaInput" placeholder="验证码" style="flex:1;">
                <div class="captcha-display" id="captchaDisplay">XXXX</div>
            </div>
            <div class="input-group"><input type="email" id="regEmail" placeholder="邮箱地址（选填）"></div>
            <div class="mail-code-group">
                <input type="text" id="mailCodeInput" placeholder="邮箱验证码（选填）" style="flex:1;">
                <button class="small-btn" id="getMailCodeBtn">获取验证码</button>
            </div>
            <button class="action-btn" id="doRegisterBtn"><i class="fas fa-user-plus"></i> 注册</button>
            <div id="regFeedback" class="feedback-msg"></div>
        </div>

        <div class="footer-note">
            <i class="fas fa-shield-alt"></i> 人机验证保障账户安全
        </div>
    </div>

    <script src="/ast/layui/layui.js"></script>
    <script>
        var DG_TOKEN = <?php echo dg_js(DG_APP_TOKEN); ?>;
        let currentCaptcha = '';
        let globalMailCode = '';

        function createCode() {
            const code = Math.random().toString(36).substr(2, 6).toUpperCase();
            currentCaptcha = code;
            const captchaDiv = document.getElementById('captchaDisplay');
            if (captchaDiv) captchaDiv.innerText = code;
            return code;
        }

        function generateMailCode() {
            globalMailCode = Math.random().toString(36).substr(2, 6).toUpperCase();
            return globalMailCode;
        }

        function showFeedback(elementId, msg, isError = true) {
            const el = document.getElementById(elementId);
            if (el) {
                el.style.color = isError ? '#f97316' : '#4ade80';
                el.innerText = msg;
                setTimeout(() => { el.innerText = ''; }, 4000);
            }
        }

        function subimt_request(url, data) {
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
        }

        function regzc() {
            var post_user = document.getElementById('regUser').value.trim();
            var post_pass = document.getElementById('regPass').value;
            var accoutcode = document.getElementById('captchaInput').value.trim();
            var mailcode2 = document.getElementById('mailCodeInput').value.trim();
            var mailz = document.getElementById('regEmail').value.trim();
            if (accoutcode.toUpperCase() !== currentCaptcha) {
                showFeedback('regFeedback', '验证码错误');
                createCode();
                return false;
            }
            if (post_user.length < 3 || post_user.length > 30) {
                showFeedback('regFeedback', '账号长度需在 3~30 个字符之间');
                return false;
            }
            if (post_pass.length < 6) {
                showFeedback('regFeedback', '密码至少 6 位');
                return false;
            }
            if (mailcode2 !== '' && mailcode2 !== globalMailCode) {
                showFeedback('regFeedback', '邮箱验证码错误');
                return false;
            }
            subimt_request('callreg.php', {
                account: post_user,
                password: post_pass,
                mail: mailz,
                token: DG_TOKEN
            });
        }

        function logzc() {
            var post_userl = document.getElementById('loginUser').value.trim();
            var post_passl = document.getElementById('loginPass').value;
            if (post_userl === '' || post_passl === '') {
                showFeedback('loginFeedback', '账号或密码不能为空');
                return false;
            }
            subimt_request('calllog.php', {
                account2: post_userl,
                password2: post_passl,
                token: DG_TOKEN
            });
        }

        function sendMailCode() {
            const email = document.getElementById('regEmail').value.trim();
            if (!email) {
                showFeedback('regFeedback', '请先填写邮箱');
                return;
            }
            const newCode = generateMailCode();
            fetch('juslr/mailsend.php?to=' + encodeURIComponent(email) + '&subject=' + encodeURIComponent('注册验证码') + '&message=' + encodeURIComponent('注册验证码：' + newCode))
                .then(res => res.json())
                .then(data => {
                    if (data.code === 400) {
                        showFeedback('regFeedback', '邮箱验证码发送失败');
                    } else {
                        showFeedback('regFeedback', '验证码已发送', false);
                    }
                })
                .catch(() => showFeedback('regFeedback', '发送失败，请检查网络'));
        }
        const loginPanel = document.getElementById('loginPanel');
        const registerPanel = document.getElementById('registerPanel');
        const tabBtns = document.querySelectorAll('.tab-btn');

        function switchTab(tab) {
            if (tab === 'login') {
                loginPanel.style.display = 'block';
                registerPanel.style.display = 'none';
            } else {
                loginPanel.style.display = 'none';
                registerPanel.style.display = 'block';
                createCode();
                generateMailCode();
            }
        }

        tabBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                tabBtns.forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
                switchTab(btn.getAttribute('data-tab'));
            });
        });
        document.getElementById('doLoginBtn').addEventListener('click', logzc);
        document.getElementById('doRegisterBtn').addEventListener('click', regzc);
        document.getElementById('getMailCodeBtn').addEventListener('click', sendMailCode);
        document.getElementById('captchaDisplay').addEventListener('click', createCode);
        const urlParams = new URLSearchParams(window.location.search);
        const mode = urlParams.get('mode');
        if (mode === 'register') {
            document.querySelector('.tab-btn[data-tab="register"]').click();
        }
        createCode();
        generateMailCode();
    </script>
</body>

</html>
