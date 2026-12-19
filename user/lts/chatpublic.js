/* ============================================================
   灵犀台 · 公共聊天室脚本（增量渲染 + 轻提示 + 冷却按钮）
   File: /user/lts/chatpublic.js
   ============================================================ */
var lastMessageTime = 0;
var messageInterval = 5000;
var modal = document.getElementById("welcomeModal");
var closeButton = document.querySelector(".modal .close");
var acceptButton = document.getElementById("acceptButton");
var chat = document.getElementById('chat');
var messageInput = document.getElementById('message');
var sendButton = document.getElementById('send');
var sessionStorageUser = sessionStorage.getItem('user_nm');
var sessionStorageUserid = sessionStorage.getItem('user');
var sessionpng = sessionStorage.getItem('sspng');
var lastRenderedHtml = null;
var firstLoadDone = false;

function notify(msg, type) {
    if (window.DG && DG.toast) DG.toast(msg, type || 'warn');
}

function setSpeakingInterval() {
    fetch('../api/config.json')
        .then(function (response) { return response.text(); })
        .then(function (text) {
            var intervalArray = JSON.parse(text);
            if (intervalArray && intervalArray.length > 0) {
                messageInterval = Number(intervalArray[0]) || 5000;
                updateSendButton();
            }
        })
        .catch(function (error) { console.error('Error fetching the interval:', error); });
}

window.addEventListener('load', function () {
    setSpeakingInterval();
    if (modal) modal.style.display = "block";
});

if (closeButton) {
    closeButton.onclick = function () { if (modal) modal.style.display = "none"; };
    closeButton.addEventListener('keydown', function (e) {
        if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); if (modal) modal.style.display = "none"; }
    });
}
if (acceptButton) {
    acceptButton.onclick = function () { if (modal) modal.style.display = "none"; };
}
if (modal) {
    var bg = modal.querySelector('.modal-background');
    if (bg) bg.addEventListener('click', function () { modal.style.display = "none"; });
}

function canSendMessage() {
    var currentTime = new Date().getTime();
    return (currentTime - lastMessageTime) >= messageInterval;
}

function updateSendButton() {
    var now = new Date().getTime();
    var timeUntilNextMessage = (lastMessageTime + messageInterval) - now;
    var timeLeft = Math.ceil(timeUntilNextMessage / 1000);
    if (timeUntilNextMessage > 0) {
        sendButton.disabled = true;
        sendButton.textContent = timeLeft + ' 秒';
    } else {
        sendButton.disabled = false;
        sendButton.textContent = '发送';
    }
}

function renderEmptyIfNeeded() {
    if (chat.children.length === 0) {
        var empty = document.createElement('div');
        empty.className = 'chat-empty';
        empty.innerHTML = '<i class="far fa-comments" aria-hidden="true"></i><strong>还没有人发言</strong><span>来打破沉默，说第一句话吧。</span>';
        chat.appendChild(empty);
    }
}

function loadChat() {
    fetch('gavef.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'user_id=' + encodeURIComponent(sessionStorageUserid || '')
    })
    .then(function (response) {
        if (!response.ok) throw new Error('Network response was not ok');
        return response.text();
    })
    .then(function (html) {
        if (html === lastRenderedHtml && firstLoadDone) return;
        var nearBottom = chat.scrollHeight - chat.scrollTop - chat.clientHeight < 90;
        var parser = new DOMParser();
        var doc = parser.parseFromString(html, 'text/html');
        var messages = doc.querySelectorAll('.message');
        if (messages.length === 0 && firstLoadDone) return;
        // Only rebuild when the rendered markup actually changed
        var nextHtml = html.trim();
        if (nextHtml === lastRenderedHtml && firstLoadDone) return;
        lastRenderedHtml = nextHtml;
        chat.innerHTML = '';
        messages.forEach(function (message) {
            chat.appendChild(document.importNode(message, true));
        });
        renderEmptyIfNeeded();
        if (!firstLoadDone || nearBottom) {
            chat.scrollTop = chat.scrollHeight;
        }
        firstLoadDone = true;
    })
    .catch(function (error) {
        console.error('Error loading chat:', error);
        if (!firstLoadDone) {
            chat.innerHTML = '<div class="chat-empty"><i class="fas fa-plug-circle-xmark" aria-hidden="true"></i><strong>消息加载失败</strong><span>请检查网络后稍候重试。</span></div>';
        }
    });
}

if (sendButton) {
    sendButton.addEventListener('click', function () {
        var message = messageInput.value.trim();
        if (!message) return;
        if (!canSendMessage()) {
            notify('稍等片刻，' + Math.ceil((messageInterval - (new Date().getTime() - lastMessageTime)) / 1000) + ' 秒后才能再发言');
            return;
        }
        fetch('send.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: 'message=' + encodeURIComponent(message) +
                '&username=' + encodeURIComponent(sessionStorageUser || '') +
                '&userid=' + encodeURIComponent(sessionStorageUserid || '') +
                '&png=' + encodeURIComponent(sessionpng || '')
        }).then(function (response) {
            return response.text().then(function (text) {
                var data = {};
                try { data = text ? JSON.parse(text) : {}; } catch (e) { data = {}; }
                return { ok: response.ok, data: data };
            });
        }).then(function (res) {
            if (res.ok && res.data && res.data.type === 'success') {
                messageInput.value = '';
                lastRenderedHtml = null;
                loadChat();
                lastMessageTime = new Date().getTime();
                updateSendButton();
            } else {
                var msg = (res.data && res.data.message) ? res.data.message : '发送失败，请稍后重试';
                notify(msg, 'error');
                if (res.data && (res.data.code === 'slow_mode' || res.data.code === 'user_muted')) {
                    var waitSec = Number(res.data.retry_after || res.data.remaining || 0);
                    if (waitSec > 0) {
                        messageInterval = Math.max(messageInterval, waitSec * 1000);
                        lastMessageTime = new Date().getTime();
                        updateSendButton();
                    }
                }
            }
        }).catch(function () {
            notify('发送失败，请稍后重试', 'error');
        });
    });
}

if (messageInput) {
    messageInput.addEventListener('keydown', function (e) {
        if (e.key === 'Enter' && !e.shiftKey) {
            e.preventDefault();
            sendButton.click();
        }
    });
}

setInterval(updateSendButton, 1000);
loadChat();
setInterval(loadChat, 3000);
