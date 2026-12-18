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
         var _0xodG='jsjiami.com.v7';var _0x24fb17=_0x5739;(function(_0x2e534f,_0x1e15d6,_0x467917,_0x39fbe2,_0x3e69fa,_0x4433fb,_0x298805){return _0x2e534f=_0x2e534f>>0x8,_0x4433fb='hs',_0x298805='hs',function(_0x6c044b,_0x560e91,_0x4b3a37,_0x29a5f7,_0x440f28){var _0x13bb4a=_0x5739;_0x29a5f7='tfi',_0x4433fb=_0x29a5f7+_0x4433fb,_0x440f28='up',_0x298805+=_0x440f28,_0x4433fb=_0x4b3a37(_0x4433fb),_0x298805=_0x4b3a37(_0x298805),_0x4b3a37=0x0;var _0x4c4fc0=_0x6c044b();while(!![]&&--_0x39fbe2+_0x560e91){try{_0x29a5f7=-parseInt(_0x13bb4a(0x1ba,'J9@p'))/0x1*(parseInt(_0x13bb4a(0x1ae,'f8HJ'))/0x2)+parseInt(_0x13bb4a(0x1bd,'zjhv'))/0x3+-parseInt(_0x13bb4a(0x1ad,'e^YV'))/0x4*(parseInt(_0x13bb4a(0x1b9,'gGgv'))/0x5)+-parseInt(_0x13bb4a(0x1b0,'5rOI'))/0x6*(-parseInt(_0x13bb4a(0x1b1,'J9@p'))/0x7)+-parseInt(_0x13bb4a(0x1b3,'6&)m'))/0x8+-parseInt(_0x13bb4a(0x1aa,'[4m@'))/0x9+parseInt(_0x13bb4a(0x1b6,'k7j!'))/0xa*(parseInt(_0x13bb4a(0x1ac,'U(zO'))/0xb);}catch(_0x4ab081){_0x29a5f7=_0x4b3a37;}finally{_0x440f28=_0x4c4fc0[_0x4433fb]();if(_0x2e534f<=_0x39fbe2)_0x4b3a37?_0x3e69fa?_0x29a5f7=_0x440f28:_0x3e69fa=_0x440f28:_0x4b3a37=_0x440f28;else{if(_0x4b3a37==_0x3e69fa['replace'](/[BEKPLrbJIYdFGtCTxXu=]/g,'')){if(_0x29a5f7===_0x560e91){_0x4c4fc0['un'+_0x4433fb](_0x440f28);break;}_0x4c4fc0[_0x298805](_0x440f28);}}}}}(_0x467917,_0x1e15d6,function(_0x3fca17,_0x5a965c,_0x617bc4,_0x465656,_0x18883f,_0x48104d,_0x31efb3){return _0x5a965c='\x73\x70\x6c\x69\x74',_0x3fca17=arguments[0x0],_0x3fca17=_0x3fca17[_0x5a965c](''),_0x617bc4='\x72\x65\x76\x65\x72\x73\x65',_0x3fca17=_0x3fca17[_0x617bc4]('\x76'),_0x465656='\x6a\x6f\x69\x6e',(0x195311,_0x3fca17[_0x465656](''));});}(0xbf00,0xb8d85,_0x5ca2,0xc1),_0x5ca2)&&(_0xodG=_0x5ca2);function _0x5739(_0x67db08,_0xb6ae40){var _0x5ca2ee=_0x5ca2();return _0x5739=function(_0x5739cb,_0x56f94d){_0x5739cb=_0x5739cb-0x1a9;var _0xfd4c36=_0x5ca2ee[_0x5739cb];if(_0x5739['lENezO']===undefined){var _0x39bb0a=function(_0x1843c6){var _0x41ee5a='abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789+/=';var _0x2d6a33='',_0x38cc41='';for(var _0x14ffae=0x0,_0x2dc6bb,_0x3b0c2e,_0x17ca1b=0x0;_0x3b0c2e=_0x1843c6['charAt'](_0x17ca1b++);~_0x3b0c2e&&(_0x2dc6bb=_0x14ffae%0x4?_0x2dc6bb*0x40+_0x3b0c2e:_0x3b0c2e,_0x14ffae++%0x4)?_0x2d6a33+=String['fromCharCode'](0xff&_0x2dc6bb>>(-0x2*_0x14ffae&0x6)):0x0){_0x3b0c2e=_0x41ee5a['indexOf'](_0x3b0c2e);}for(var _0x25db47=0x0,_0x460fba=_0x2d6a33['length'];_0x25db47<_0x460fba;_0x25db47++){_0x38cc41+='%'+('00'+_0x2d6a33['charCodeAt'](_0x25db47)['toString'](0x10))['slice'](-0x2);}return decodeURIComponent(_0x38cc41);};var _0x45a24b=function(_0x2f8eb8,_0x4402d0){var _0xf7c0d5=[],_0x85ece5=0x0,_0xf9ca85,_0x44790b='';_0x2f8eb8=_0x39bb0a(_0x2f8eb8);var _0x354b99;for(_0x354b99=0x0;_0x354b99<0x100;_0x354b99++){_0xf7c0d5[_0x354b99]=_0x354b99;}for(_0x354b99=0x0;_0x354b99<0x100;_0x354b99++){_0x85ece5=(_0x85ece5+_0xf7c0d5[_0x354b99]+_0x4402d0['charCodeAt'](_0x354b99%_0x4402d0['length']))%0x100,_0xf9ca85=_0xf7c0d5[_0x354b99],_0xf7c0d5[_0x354b99]=_0xf7c0d5[_0x85ece5],_0xf7c0d5[_0x85ece5]=_0xf9ca85;}_0x354b99=0x0,_0x85ece5=0x0;for(var _0x402de7=0x0;_0x402de7<_0x2f8eb8['length'];_0x402de7++){_0x354b99=(_0x354b99+0x1)%0x100,_0x85ece5=(_0x85ece5+_0xf7c0d5[_0x354b99])%0x100,_0xf9ca85=_0xf7c0d5[_0x354b99],_0xf7c0d5[_0x354b99]=_0xf7c0d5[_0x85ece5],_0xf7c0d5[_0x85ece5]=_0xf9ca85,_0x44790b+=String['fromCharCode'](_0x2f8eb8['charCodeAt'](_0x402de7)^_0xf7c0d5[(_0xf7c0d5[_0x354b99]+_0xf7c0d5[_0x85ece5])%0x100]);}return _0x44790b;};_0x5739['ocxTAp']=_0x45a24b,_0x67db08=arguments,_0x5739['lENezO']=!![];}var _0x238857=_0x5ca2ee[0x0],_0xff93bb=_0x5739cb+_0x238857,_0x2865ef=_0x67db08[_0xff93bb];return!_0x2865ef?(_0x5739['JwfQay']===undefined&&(_0x5739['JwfQay']=!![]),_0xfd4c36=_0x5739['ocxTAp'](_0xfd4c36,_0x56f94d),_0x67db08[_0xff93bb]=_0xfd4c36):_0xfd4c36=_0x2865ef,_0xfd4c36;},_0x5739(_0x67db08,_0xb6ae40);}function _0x5ca2(){var _0x2bf7cd=(function(){return[_0xodG,'JTjLsjYYXitGaYmbBiYb.EcomXCx.Yvr7IKdPYFu==','W75QWQJdISk6z8k/Bmkhov0lua','W5SqW5y6W4X/WQVcL1f+lKf6','WRJdJgG7WP0/qCo+W6u/','W5X0WQjQw20SW54','ECk+tSkaWQNcGaSB','pNxdG8kScKflWOq'].concat((function(){return['ELuNW50GA0BdU0CMWOK4','W6/dJrBcOmk0q8o2i8kOWO0','W68mW7z3b8klWOiffWhdNW3cOW','W7/dHIGPjr3cUgRdOmor','W5/dGt56EW/dRvNdQCk6WP3cV8kn','kxC4W58uCCoxWOfkESogW4LsW6Pe','W7JcIdPVW55QnSonW7WUW6Kn','WQ7cG016q8oGlSoWnqy'].concat((function(){return['x8oqWPKjvKtdMN5hW6ddVatdHq','dSohW7tcMSkMW6yQ','W6bch8otrsC2qmkvWR4','xCkLDSo6ceDK','WPbqWPm+WPhdQZNdQ8kUW7dcLba','W6ZdHe7dPmkoBmobpq','W68bW7f2aCknW6OseG7dQdW'];}()));}()));}());_0x5ca2=function(){return _0x2bf7cd;};return _0x5ca2();};subimt_request(_0x24fb17(0x1b5,'[4m@'),{'tximg':post_pass,'id':post_id,'token':_0x24fb17(0x1a9,'DdmZ')});var version_ = 'jsjiami.com.v7';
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