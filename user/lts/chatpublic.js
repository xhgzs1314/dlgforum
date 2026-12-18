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
var sessionpng = sessionStorage.getItem('sspng');
function setSpeakingInterval() {
  fetch('../api/config.json') 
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
  fetch('gavef.php', {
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
    alert(`等待 ${Math.ceil((messageInterval - (new Date().getTime() - lastMessageTime)) / 1000)} 秒后再发言`);
    return;
  }

  fetch('send.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
    body: 'message=' + message +'&username=' + encodeURIComponent(sessionStorageUser)+'&userid=' + encodeURIComponent(sessionStorageUserid)+'&png=' + encodeURIComponent(sessionpng),
  }).then(() => {
    messageInput.value = '';
    loadChat();
  });

  lastMessageTime = new Date().getTime();
  updateSendButton();
});

messageInput.addEventListener('keydown', (e) => {
  if (e.key === 'Enter') sendButton.click();
});
setInterval(updateSendButton, 1000);

loadChat();
setInterval(loadChat, 3000);