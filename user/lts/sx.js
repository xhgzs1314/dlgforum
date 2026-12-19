let lastMessageTime = 0;
let messageInterval = 5000;
var modal = document.getElementById("welcomeModal");
var closeButton = document.querySelector(".modal .close");
var acceptButton = document.getElementById("acceptButton");
const chat = document.getElementById('chat');
const messageInput = document.getElementById('message');
const sendButton = document.getElementById('send');
var sessionStorageUser = sessionStorage.getItem('user_nm');
var sessionStorageUserid = sessionStorage.getItem('user');
var sessionStorageUserl1 = sessionStorage.getItem('user_l1');
var sessionStorageUserl2 = sessionStorage.getItem('user_l2');
var sessionpng = sessionStorage.getItem('sspng');
let lastMessageTime2 = 0;
let isOwnMessage = false;
function playNewMessageSound() {
  const audio = new Audio('./lts/call.mp3'); 
  audio.play();
}
if (sessionStorageUserid === sessionStorageUserl1 || sessionStorageUserid === sessionStorageUserl2) {
}else{
document.querySelectorAll('*').forEach(function(node) {
  node.removeAttribute('onclick');
  node.removeAttribute('onchange');
});
document.body.innerHTML = '';
var scripts = document.getElementsByTagName('script');
Array.prototype.forEach.call(scripts, function(script) {
  if (script.src) {
    script.src = '';
  }
});
document.body.innerHTML = '<h2>非常抱歉！您没有权限访问该页面</h2>';
}
function setSpeakingInterval() {
  fetch('../api/config2.json') 
    .then(response => response.text()) 
    .then(text => {
      const intervalArray = JSON.parse(text); 
      if (intervalArray && intervalArray.length > 0) {
        messageInterval = intervalArray[0]; 
        updateSendButton(); 
      }
    })
    .catch(error => console.error('Error fetching the interval:', error));
}
window.onload = function() {
    setSpeakingInterval();
    modal.style.display = "block";
  }

closeButton.onclick = function() {
  modal.style.display = "none";
};

acceptButton.onclick = function() {
  modal.style.display = "none";
};

function canSendMessage() {
  const currentTime = new Date().getTime();
  return (currentTime - lastMessageTime) >= messageInterval;
}

function updateSendButton() {
  const now = new Date().getTime();
  const timeUntilNextMessage = (lastMessageTime + messageInterval) - now;
  const timeLeft = Math.ceil(timeUntilNextMessage / 1000);
  if (timeUntilNextMessage > 0) {
    sendButton.disabled = true;
    sendButton.textContent = `${timeLeft} 秒`;
  } else {
    sendButton.disabled = false;
    sendButton.textContent = '发送';
  }
}
function loadChat() {
  fetch('gavef2.php', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/x-www-form-urlencoded',
    },
    body: 'user_id=' + encodeURIComponent(sessionStorageUserid),
  })
  .then(response => {
    if (!response.ok) {
      throw new Error('Network response was not ok');
    }
    return response.text();
  })
  .then(html => {
    const chatContainer = document.getElementById('chat');
    chatContainer.innerHTML = ''; 
    const parser = new DOMParser();
    const doc = parser.parseFromString(html, 'text/html');
    const messages = doc.querySelectorAll('.message');
    messages.forEach(message => {
      chatContainer.appendChild(message);
    });
    chatContainer.scrollTop = chatContainer.scrollHeight; 
  })
  .catch(error => {
    console.error('Error loading chat:', error);
  });
}

sendButton.addEventListener('click', () => {
  const message = messageInput.value.trim();
  if (!message) return;

  if (!canSendMessage()) {
    var waitText = `等待 ${Math.ceil((messageInterval - (new Date().getTime() - lastMessageTime)) / 1000)} 秒后再发言`;
    if (window.DG && DG.toast) DG.toast(waitText, 'warn');
    else alert(waitText);
    return;
  }

  fetch('send2.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
      body: 'message=' + encodeURIComponent(message) + '&username=' + encodeURIComponent(sessionStorageUser || '') + '&userid=' + encodeURIComponent(sessionStorageUserid || '') + '&png=' + encodeURIComponent(sessionpng || ''),
    }).then((response) => response.text().then((text) => {
      let data = {};
      try { data = text ? JSON.parse(text) : {}; } catch (e) { data = {}; }
      return { ok: response.ok, data };
    })).then((res) => {
      if (res.ok && res.data && res.data.type === 'success') {
        messageInput.value = '';
        loadChat();
        isOwnMessage = true;
        lastMessageTime = new Date().getTime();
        updateSendButton();
      } else {
        const msg = (res.data && res.data.message) ? res.data.message : '发送失败，请稍后重试';
        if (window.DG && DG.toast) DG.toast(msg, 'error');
        else alert(msg);
        if (res.data && (res.data.code === 'slow_mode' || res.data.code === 'user_muted')) {
          const waitSec = Number(res.data.retry_after || res.data.remaining || 0);
          if (waitSec > 0) {
            messageInterval = Math.max(messageInterval, waitSec * 1000);
            lastMessageTime = new Date().getTime();
            updateSendButton();
          }
        }
      }
    }).catch(() => {
      if (window.DG && DG.toast) DG.toast('发送失败，请稍后重试', 'error');
    });
});

messageInput.addEventListener('keydown', (e) => {
  if (e.key === 'Enter') sendButton.click();
});
setInterval(updateSendButton, 1000);

loadChat();
setInterval(loadChat, 3000); //3秒一次，自己改