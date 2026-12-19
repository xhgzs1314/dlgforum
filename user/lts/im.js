var modal2 = document.getElementById("welcomeModal2");
var closeButton2 = document.querySelector(".modal2 .close2");
var acceptButton2 = document.getElementById("acceptButton2");
var sessionStorageUseridd = sessionStorage.getItem('user');
layui.use(['layer'], function(){
    var layer = layui.layer;
    fetch('dopi.php?searchValue='+sessionStorageUseridd)
    .then(response => {
        if (!response.ok) {
            throw new Error('Network response was not ok');
        }
        return response.json();
    })
    .then(data => {
        const contactsList = document.getElementById('contactsList');
        data.forEach(item => {
            const contactItem = document.createElement('div');
            contactItem.classList.add('contact-item');
            const roleColor = /^#(?:[0-9A-Fa-f]{3}|[0-9A-Fa-f]{6})$/.test(item.color || '') ? item.color : '';
            contactItem.innerHTML = `
                <div class="avatar" style="background-image: url('${item.tximg}');"></div>
                <div class="info dg-role-color"${roleColor ? ` style="--dg-role-color:${roleColor}"` : ''}>${item.uname}</div>
            `;
            contactItem.addEventListener('click', function() {
                document.getElementById('chat-frame').src = 'message.php?lts_id=' + encodeURIComponent(item.home) + '&tszid=' + encodeURIComponent(item.tszid);
            });
            contactsList.appendChild(contactItem);
        });
    })
    .catch(error => {
        layer.msg('数据加载失败：' + error.message);
    });
});
function showMenu(env){
	    	env.preventDefault();	    	
	        var e = env || window.event;
	       var context = document.getElementById("context");
	       context.style.display = "block";
	       var x = e.clientX;
	       var y = e.clientY;
	       context.style.left =x-100+"px" 
	       context.style.top = y+"px" 
	       return false;
	    };
	  document.onclick = function(){
		  closeMenu()
	
	  };
	  function closeMenu(){
			var contextmenu = document.getElementById("context");
		      contextmenu.style.display = "none";
	}
    function about_sx(){
        modal2.style.display = "block";
    }
    closeButton2.onclick = function() {
        modal2.style.display = "none";
};

    acceptButton2.onclick = function() {
        modal2.style.display = "none";
};

function add_talking(){
    let sign = prompt("输入对方id");
    if(sign == null || sign == ""){
        layer.msg('ID不能为空');
        return false;
    }    
    fetch('addtalk.php?qqqzid='+sessionStorageUseridd+'&sqzid='+sign, {
        method: 'GET',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
      }).then(response => {
        if (response.ok) {
            layer.msg('会话创建成功');
        } else {
            throw new Error('网络响应错误，状态码：' + response.status);
        }
    })
    .catch(error => {
        if (error.message.includes('400')) {
            layer.msg('会话创建失败：会话已存在');
        } else {
            layer.msg('请求失败：' + error.message);
        }
    });
}