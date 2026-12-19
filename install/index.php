<!DOCTYPE html>
<html lang="zh-CN">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>START INSTALLING</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/ast/fontawe/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            margin: 0;
        }


        .install-wizard {
            max-width: 680px;
            width: 100%;
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(12px);
            border-radius: 2rem;
            box-shadow: 0 25px 45px -12px rgba(0, 0, 0, 0.5), 0 1px 2px rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.15);
            overflow: hidden;
            transition: transform 0.2s ease;
        }


        .progress-area {
            padding: 28px 32px 16px 32px;
            background: rgba(0, 0, 0, 0.2);
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }

        .step-indicator {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 12px;
        }

        .step-badge {
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            background: #3b82f6;
            padding: 4px 12px;
            border-radius: 40px;
            color: white;
            box-shadow: 0 2px 6px rgba(59, 130, 246, 0.3);
        }

        .step-title {
            color: #94a3b8;
            font-size: 0.85rem;
            font-weight: 500;
        }

        .progress-bar-container {
            background: rgba(0, 0, 0, 0.4);
            border-radius: 100px;
            height: 8px;
            width: 100%;
            margin-top: 12px;
            overflow: hidden;
        }

        .progress-fill {
            background: linear-gradient(90deg, #3b82f6, #a855f7);
            width: 0%;
            height: 100%;
            border-radius: 100px;
            transition: width 0.4s cubic-bezier(0.2, 0.9, 0.4, 1.1);
            box-shadow: 0 0 8px #3b82f6;
        }

        .card-content {
            padding: 32px;
            transition: all 0.3s ease;
        }


        .icon-circle {
            width: 70px;
            height: 70px;
            background: linear-gradient(145deg, #2d3a5e, #1e293b);
            border-radius: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 24px auto;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3);
        }

        .icon-circle i {
            font-size: 36px;
            color: #3b82f6;
        }

        h2 {
            font-size: 1.8rem;
            font-weight: 700;
            text-align: center;
            background: linear-gradient(135deg, #f0f9ff, #cbd5e1);
            background-clip: text;
            -webkit-background-clip: text;
            color: transparent;
            margin-bottom: 12px;
        }

        .description {
            text-align: center;
            color: #94a3b8;
            margin-bottom: 32px;
            font-size: 0.95rem;
            line-height: 1.5;
        }


        .form-group {
            margin-bottom: 24px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: #e2e8f0;
            font-size: 0.85rem;
            letter-spacing: 0.3px;
        }

        label i {
            margin-right: 8px;
            color: #3b82f6;
            width: 20px;
        }

        .input-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-wrapper i {
            position: absolute;
            left: 16px;
            color: #64748b;
            font-size: 1rem;
            pointer-events: none;
        }

        input {
            width: 100%;
            padding: 14px 16px 14px 44px;
            background: rgba(15, 23, 42, 0.7);
            border: 1px solid #334155;
            border-radius: 16px;
            font-size: 0.95rem;
            color: #f1f5f9;
            font-family: 'Inter', monospace;
            transition: all 0.2s;
            outline: none;
        }

        input:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.3);
            background: #0f172a;
        }

        input::placeholder {
            color: #475569;
            font-weight: 400;
        }


        .button-group {
            display: flex;
            gap: 16px;
            margin-top: 32px;
            flex-wrap: wrap;
        }

        .btn {
            flex: 1;
            padding: 14px 20px;
            border-radius: 60px;
            font-weight: 600;
            font-size: 0.95rem;
            border: none;
            cursor: pointer;
            transition: all 0.2s ease;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            font-family: 'Inter', sans-serif;
        }

        .btn-primary {
            background: linear-gradient(95deg, #3b82f6, #2563eb);
            color: white;
            box-shadow: 0 6px 14px rgba(37, 99, 235, 0.3);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            filter: brightness(1.05);
            box-shadow: 0 10px 20px -5px #3b82f6;
        }

        .btn-secondary {
            background: rgba(255, 255, 255, 0.08);
            color: #cbd5e1;
            border: 1px solid #334155;
        }

        .btn-secondary:hover {
            background: rgba(255, 255, 255, 0.15);
            color: white;
        }

        .btn-danger {
            background: rgba(239, 68, 68, 0.2);
            color: #f87171;
            border: 1px solid #ef4444;
        }

        .btn-danger:hover {
            background: #ef4444;
            color: white;
        }

        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }


        ::-webkit-scrollbar-track {
            background: rgba(30, 41, 59, 0.4);
            border-radius: 10px;
            margin-block: 4px;
        }


        ::-webkit-scrollbar-thumb {
            background: linear-gradient(135deg, #3b82f6, #a855f7);
            border-radius: 10px;
            transition: all 0.2s ease;
        }


        ::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(135deg, #60a5fa, #c084fc);
            cursor: pointer;
        }


        ::-webkit-scrollbar-thumb:active {
            background: linear-gradient(135deg, #2563eb, #9333ea);
        }


        ::-webkit-scrollbar-corner {
            background: transparent;
        }

        .action-buttons {
            display: flex;
            gap: 16px;
            justify-content: center;
            margin-top: 28px;
        }


        .alert-message {
            margin-top: 20px;
            padding: 12px 16px;
            border-radius: 14px;
            background: rgba(0, 0, 0, 0.5);
            font-size: 0.85rem;
            color: #facc15;
            text-align: center;
            border-left: 4px solid #facc15;
        }

        .alert-error {
            color: #ffb4a2;
            border-left-color: #ef4444;
            background: rgba(239, 68, 68, 0.1);
        }

        .footer-note {
            margin-top: 20px;
            text-align: center;
            font-size: 0.7rem;
            color: #475569;
            border-top: 1px solid rgba(255, 255, 255, 0.05);
            padding-top: 18px;
        }

        i.fa,
        i.far,
        i.fas {
            pointer-events: none;
        }

        @media (max-width: 550px) {
            .card-content {
                padding: 24px;
            }

            .progress-area {
                padding: 20px 24px;
            }

            h2 {
                font-size: 1.5rem;
            }

            .btn {
                padding: 12px 16px;
            }
        }

        .fade-in {
            animation: fadeIn 0.3s ease;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(8px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }


        .hidden-step {
            display: none;
        }
    </style>
</head>

<body>

    <div class="install-wizard" id="app">
        <div class="progress-area">
            <div class="step-indicator">
                <span class="step-badge" id="stepBadge">步骤 1/3</span>
                <span class="step-title" id="stepDesc">欢迎使用安装向导</span>
            </div>
            <div class="progress-bar-container">
                <div class="progress-fill" id="progressFill" style="width: 0%;"></div>
            </div>
        </div>

        <div class="card-content" id="dynamicContent">
        </div>
    </div>

    <script>
        let currentStep = 0;
        let installInProgress = false;
        let lastInstallResult = null;
        let lastFormData = {
            dbHost: 'localhost',
            dbName: '',
            dbUsername: '',
            dbPassword: ''
        };
        let lastErrorMsg = '';


        const dynamicContainer = document.getElementById('dynamicContent');
        const stepBadge = document.getElementById('stepBadge');
        const stepDesc = document.getElementById('stepDesc');
        const progressFill = document.getElementById('progressFill');


        function updateProgressAndStep() {
            let progressPercent = 0;
            let stepLabel = '';
            let description = '';
            if (currentStep === 0) {
                progressPercent = 10;
                stepLabel = '步骤 1/3';
                description = '欢迎与准备';
            } else if (currentStep === 1) {
                progressPercent = 40;
                stepLabel = '步骤 2/3';
                description = '数据库配置';
            } else if (currentStep === 2) {
                progressPercent = 100;
                stepLabel = '步骤 3/3';
                description = '安装完成';
            }
            stepBadge.innerText = stepLabel;
            stepDesc.innerText = description;
            progressFill.style.width = `${progressPercent}%`;
        }


        function clearLoginPersonCookie() {
            document.cookie = "loginperson=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/;";
        }


        function setInstallCookie() {

            const expiryDate = new Date('2033-12-31T23:59:59Z').toUTCString();
            document.cookie = `installilon=value; expires=${expiryDate}; path=/`;
        }


        function performInstallation(dbHost, dbName, dbUsername, dbPassword) {
            return new Promise((resolve, reject) => {
                const xhr = new XMLHttpRequest();
                xhr.open("POST", "call.php", true);
                xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
                xhr.onreadystatechange = function() {
                    if (xhr.readyState === 4) {
                        let parsed = null;
                        try { parsed = JSON.parse(xhr.responseText); } catch (e) {}
                        if (parsed && parsed.success === true) {
                            resolve(parsed);
                        } else if (parsed && parsed.message) {
                            reject(new Error(parsed.message));
                        } else {
                            reject(new Error(`HTTP ${xhr.status}: 安装失败或服务器返回格式异常`));
                        }
                    }
                };
                xhr.onerror = () => reject(new Error("网络错误，无法连接到服务器"));
                const params = `dbHost=${encodeURIComponent(dbHost)}&dbName=${encodeURIComponent(dbName)}&dbUsername=${encodeURIComponent(dbUsername)}&dbPassword=${encodeURIComponent(dbPassword)}`;
                xhr.send(params);
            });
        }


        function showInlineError(message, isError = true) {

            const existingAlert = dynamicContainer.querySelector('.alert-message');
            if (existingAlert) existingAlert.remove();
            const errorDiv = document.createElement('div');
            errorDiv.className = `alert-message ${isError ? 'alert-error' : ''}`;
            errorDiv.textContent = message;

            const buttonGroup = dynamicContainer.querySelector('.button-group');
            if (buttonGroup) {
                dynamicContainer.insertBefore(errorDiv, buttonGroup);
            } else {
                dynamicContainer.appendChild(errorDiv);
            }

            setTimeout(() => {
                if (errorDiv && errorDiv.parentNode) errorDiv.remove();
            }, 6000);
        }

        function clearInlineError() {
            const existingAlert = dynamicContainer.querySelector('.alert-message');
            if (existingAlert) existingAlert.remove();
        }


        function renderWelcomeStep() {
            dynamicContainer.innerHTML = `
            <div class="fade-in">
                <div class="icon-circle">
                    <i class="fas fa-cloud-upload-alt"></i>
                </div>
                <h2>安装向导</h2>
                <div class="description">
                    欢迎使用安装向导！<br>
                    我们将引导您完成数据库配置并完成安装。<br>
                    整个过程只需几秒钟。
                </div>
                <div class="button-group">
                    <button class="btn btn-primary" id="startInstallBtn"><i class="fas fa-play"></i> 开始安装</button>
                </div>
                <div class="footer-note">
                    <i class="fas fa-shield-alt"></i> 请确保数据库信息正确，安装后将自动跳转
                </div>
            </div>
        `;
            const startBtn = document.getElementById('startInstallBtn');
            if (startBtn) {
                startBtn.addEventListener('click', () => {

                    currentStep = 1;
                    updateProgressAndStep();
                    renderDatabaseStep();
                });
            }
        }


        function renderDatabaseStep() {

            const savedHost = lastFormData.dbHost || 'localhost';
            const savedName = lastFormData.dbName || '';
            const savedUser = lastFormData.dbUsername || '';
            const savedPass = lastFormData.dbPassword || '';

            dynamicContainer.innerHTML = `
            <div class="fade-in">
                <div class="icon-circle" style="background: linear-gradient(145deg, #1e293b, #0f172a);">
                    <i class="fas fa-database"></i>
                </div>
                <h2>数据库配置</h2>
                <div class="description">
                    请输入您的数据库连接信息，所有字段均为必填。
                </div>
                <form id="installForm" novalidate>
                    <div class="form-group">
                        <label><i class="fas fa-server"></i> 数据库主机</label>
                        <div class="input-wrapper">
                            <i class="fas fa-network-wired"></i>
                            <input type="text" id="dbHost" name="dbHost" placeholder="例如: localhost 或 127.0.0.1" value="${escapeHtml(savedHost)}" autocomplete="off">
                        </div>
                    </div>
                    <div class="form-group">
                        <label><i class="fas fa-cube"></i> 数据库名称</label>
                        <div class="input-wrapper">
                            <i class="fas fa-database"></i>
                            <input type="text" id="dbName" name="dbName" placeholder="请输入数据库名" value="${escapeHtml(savedName)}">
                        </div>
                    </div>
                    <div class="form-group">
                        <label><i class="fas fa-user"></i> 用户名</label>
                        <div class="input-wrapper">
                            <i class="fas fa-user-circle"></i>
                            <input type="text" id="dbUsername" name="dbUsername" placeholder="数据库用户名" value="${escapeHtml(savedUser)}">
                        </div>
                    </div>
                    <div class="form-group">
                        <label><i class="fas fa-key"></i> 密码</label>
                        <div class="input-wrapper">
                            <i class="fas fa-lock"></i>
                            <input type="password" id="dbPassword" name="dbPassword" placeholder="数据库密码" value="${escapeHtml(savedPass)}">
                        </div>
                    </div>
                    <div class="button-group">
                        <button type="button" class="btn btn-secondary" id="backToWelcome"><i class="fas fa-arrow-left"></i> 返回</button>
                        <button type="button" class="btn btn-primary" id="submitInstallBtn"><i class="fas fa-check-circle"></i> 完成安装</button>
                    </div>
                </form>
                <div class="footer-note">
                    <i class="fas fa-info-circle"></i> 点击「完成安装」即开始写入配置，请确保数据库可连接。
                </div>
            </div>
        `;


            const backBtn = document.getElementById('backToWelcome');
            if (backBtn) {
                backBtn.addEventListener('click', () => {
                    captureFormData();
                    currentStep = 0;
                    updateProgressAndStep();
                    renderWelcomeStep();
                    clearInlineError();
                });
            }


            const submitBtn = document.getElementById('submitInstallBtn');
            if (submitBtn) {
                submitBtn.addEventListener('click', async () => {
                    if (installInProgress) return;
                    const dbHostElem = document.getElementById('dbHost');
                    const dbNameElem = document.getElementById('dbName');
                    const dbUsernameElem = document.getElementById('dbUsername');
                    const dbPasswordElem = document.getElementById('dbPassword');

                    const dbHost = dbHostElem ? dbHostElem.value.trim() : '';
                    const dbName = dbNameElem ? dbNameElem.value.trim() : '';
                    const dbUsername = dbUsernameElem ? dbUsernameElem.value.trim() : '';
                    const dbPassword = dbPasswordElem ? dbPasswordElem.value : '';
                    if (!dbHost || !dbName || !dbUsername) {
                        showInlineError('所有字段都必须填写！(数据库主机/名称/用户名不能为空)', true);
                        return;
                    }
                    lastFormData = {
                        dbHost,
                        dbName,
                        dbUsername,
                        dbPassword
                    };

                    installInProgress = true;
                    submitBtn.disabled = true;
                    submitBtn.innerHTML = '<i class="fas fa-spinner fa-pulse"></i> 安装中...';
                    clearInlineError();

                    try {
                        const resultMsg = await performInstallation(dbHost, dbName, dbUsername, dbPassword);
                        lastInstallResult = resultMsg;
                        clearLoginPersonCookie();
                        setInstallCookie();
                        currentStep = 2;
                        updateProgressAndStep();
                        renderCompletionStep();

                    } catch (err) {
                        console.error(err);
                        let errorMsg = err.message || '安装失败，请检查数据库配置或 call.php 是否存在';
                        showInlineError(`安装失败: ${errorMsg}`, true);
                    } finally {
                        installInProgress = false;
                        if (submitBtn) {
                            submitBtn.disabled = false;
                            submitBtn.innerHTML = '<i class="fas fa-check-circle"></i> 完成安装';
                        }
                    }
                });
            }
        }

        function renderCompletionStep() {
            dynamicContainer.innerHTML = `
            <div class="fade-in">
                <div class="icon-circle">
                    <i class="fas fa-check-circle" style="color: #22c55e;"></i>
                </div>
                <h2 style="background: linear-gradient(135deg, #bef264, #86efac); background-clip: text; -webkit-background-clip: text;">安装完成！</h2>
                <div class="description">
                    恭喜！系统已成功配置。<br>
                    请您妥善保管后台管理权限，建议立即删除 install 目录以保证安全。
                </div>
                <div class="description" id="installCredBox" style="margin-top:16px;text-align:left;background:rgba(59,130,246,0.12);border:1px solid rgba(59,130,246,0.35);border-radius:12px;padding:14px 18px;">
                    <div>后台管理员：<code id="initAdminUser"></code></div>
                    <div>初始密码（仅显示一次，首次登录必须修改）：<code id="initAdminPwd"></code></div>
                </div>
                <div class="action-buttons">
                    <a href="/" class="btn btn-primary" style="text-decoration: none;"><i class="fas fa-home"></i> 前往首页</a>
                    <a href="/admin/" class="btn btn-secondary" style="text-decoration: none;"><i class="fas fa-lock"></i> 前往后台</a>
                </div>
                <div class="footer-note" style="margin-top: 32px; background: rgba(220,38,38,0.1); border-radius: 40px; padding: 12px;">
                    <i class="fas fa-exclamation-triangle" style="color: #f97316;"></i> 公告：安装完成后请手动删除 install 文件夹，否则后果自负！
                </div>
            </div>
        `;
            const credBox = document.getElementById('installCredBox');
            const userEl = document.getElementById('initAdminUser');
            const pwdEl = document.getElementById('initAdminPwd');
            if (lastInstallResult && lastInstallResult.success) {
                if (userEl) userEl.textContent = lastInstallResult.admin_user || 'admin';
                if (pwdEl) pwdEl.textContent = lastInstallResult.admin_password || '';
            } else if (credBox) {
                credBox.style.display = 'none';
            }
            clearLoginPersonCookie();
            setInstallCookie();
        }

        function captureFormData() {
            const hostEl = document.getElementById('dbHost');
            const nameEl = document.getElementById('dbName');
            const userEl = document.getElementById('dbUsername');
            const passEl = document.getElementById('dbPassword');
            if (hostEl) lastFormData.dbHost = hostEl.value;
            if (nameEl) lastFormData.dbName = nameEl.value;
            if (userEl) lastFormData.dbUsername = userEl.value;
            if (passEl) lastFormData.dbPassword = passEl.value;
        }

        function escapeHtml(str) {
            if (!str) return '';
            return str.replace(/[&<>]/g, function(m) {
                if (m === '&') return '&amp;';
                if (m === '<') return '&lt;';
                if (m === '>') return '&gt;';
                return m;
            }).replace(/[\uD800-\uDBFF][\uDC00-\uDFFF]/g, function(c) {
                return c;
            });
        }

        function init() {
            currentStep = 0;
            updateProgressAndStep();
            renderWelcomeStep();
        }

        init();
    </script>
</body>

</html>