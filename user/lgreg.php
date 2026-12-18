<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Agrt-Go into from here</title>
    <link rel="stylesheet" href="../ast/layui/css/layui.css">
    <link rel="stylesheet" href="./other/loreg.css">
    <link rel="icon" href="../ast/photo/favicon.ico" type="image/x-icon" />
    <link rel="stylesheet" href="/yhxplus/stable/authgame/auth1.1.css">    
</head>
<body>
<div class="login-container">
    <header id="headery" class="site-title">登录</header>
    <div class="form-container">
        <div class="login-form">
            <input type="text" id="louser" name="account" placeholder="账号-Username" required>
            <input type="password" id="lopass" name="password" placeholder="密钥-Key" required>
            <button class="login-btn" onclick="logzc()">登录</button>
        </div>
        <div class="register-form" style="display: none;">
            <input type="text" name="account" id="zcuser" placeholder="账号-Username" required>
            <input type="password" name="password" id="zcpass" placeholder="密钥-Key" required>
            <div class="captcha-container">
        <input type="text" id="accoutcode"  name="yzm" placeholder="验证码" required class="captcha-input">
        <div onclick="createCode()" class="captcha-display"></div>
    </div>
    <input type="text" id="mail"  name="mail" placeholder="输入邮箱地址" required class="captcha-input">
    <input type="text" id="mail_code" style="display: none;" name="mail2" placeholder="输入邮箱验证码" required class="captcha-input">
    <button type="button" class="captcha-refresh-btn" id="getmail"  onclick="createmailCode()">获取邮箱验证码</button>
            <button class="register-btn" onclick="regzc()">注册</button>
        </div>
    </div>
    <div class="form-toggle">
        <button class="toggle-btn" data-target="login">登录</button>
        <button class="toggle-btn" data-target="register">注册</button>
    </div>
</div>
<script src="/ast/layui/layui.js"></script> 
<script src="/yhxplus/stable/authgame/auth1.1.js"></script>
<script>
const mailcode = Math.random().toString(36).substr(2, 6).toUpperCase(); 
document.addEventListener('DOMContentLoaded', function() {
    const loginForm = document.querySelector('.login-form');
    const registerForm = document.querySelector('.register-form');
    const toggleButtons = document.querySelectorAll('.form-toggle .toggle-btn');

    function switchForm(target) {
        if (target === 'login') {
            loginForm.style.display = 'block';
            registerForm.style.display = 'none';
            document.getElementById("headery").innerHTML="登录";
        } else {
            loginForm.style.display = 'none';
            document.getElementById("headery").innerHTML="注册";
            registerForm.style.display = 'block';
        }
    }

    toggleButtons.forEach(button => {
        button.addEventListener('click', function() {
            const target = this.getAttribute('data-target');
            switchForm(target);
            toggleButtons.forEach(btn => btn.classList.remove('active'));
            this.classList.add('active');
        });
    });
});
function createCode() {
    const code = Math.random().toString(36).substr(2, 6).toUpperCase(); 
    document.querySelector('.captcha-display').textContent = code;
}
function createmailCode() {
    var mail = document.getElementById("mail").value;
    var mailbu = document.getElementById("getmail");
    var mailcode_i = document.getElementById("mail_code");
    if(mail === ""){
        layer.msg('邮箱不能为空');
        return false;
}
fetch('juslr/mailsend.php?to='+mail+'&subject=注册验证码&message=注册验证码：'+mailcode)
    .then(function (response) {
        return response.json();
    })
    .then(function (data) {
        if (data.code === 400) {
            layer.msg('邮箱验证码发送失败，请重新输入邮箱');
}else{
      layer.msg('验证码已发送至邮箱，请注意查收');
}
    })
      mailbu.style.display = "none";
      mailcode_i.style.display = "block";
        }
document.addEventListener('DOMContentLoaded', function() {
    createCode(); 
});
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
    var post_user = document.getElementById("zcuser").value;  
    var post_pass = document.getElementById("zcpass").value;  
    var accoutcode = document.getElementById("accoutcode").value; 
    var mailcode2 = document.getElementById("mail_code").value; 
    var mailz = document.getElementById("mail").value; 
    if(accoutcode != document.querySelector('.captcha-display').textContent){
        layer.msg("验证码错误");
        createCode();
        return false;
    }
    if(post_user === "" || post_pass === ""){
        layer.msg("账号或密码不能为空");
        createCode();
        return false;
    }
    if(mailcode2 === "" || mailcode2 != mailcode){
        layer.msg("邮箱验证码不能为空或错误");
        createCode();
        return false;
    }
    auth_game.auth_new(1,2)
    .then(result=>{
        if(result){
            var _0xode='jsjiami.com.v7';var _0x307bd0=_0x4989;if(function(_0x1e6815,_0x267ed1,_0x3f6368,_0x2f7e9f,_0x57f07f,_0x59d218,_0x21282a){return _0x1e6815=_0x1e6815>>0x8,_0x59d218='hs',_0x21282a='hs',function(_0xe0bdff,_0x2f1df,_0x3badca,_0x44d9ea,_0x586304){var _0x12d054=_0x4989;_0x44d9ea='tfi',_0x59d218=_0x44d9ea+_0x59d218,_0x586304='up',_0x21282a+=_0x586304,_0x59d218=_0x3badca(_0x59d218),_0x21282a=_0x3badca(_0x21282a),_0x3badca=0x0;var _0x507d7b=_0xe0bdff();while(!![]&&--_0x2f7e9f+_0x2f1df){try{_0x44d9ea=parseInt(_0x12d054(0x179,'QOl7'))/0x1*(-parseInt(_0x12d054(0x182,'jN)J'))/0x2)+parseInt(_0x12d054(0x173,'8Q5O'))/0x3+parseInt(_0x12d054(0x17c,'[*U('))/0x4+-parseInt(_0x12d054(0x178,'h@SG'))/0x5+-parseInt(_0x12d054(0x17a,'CEfH'))/0x6*(-parseInt(_0x12d054(0x17f,'(Rw*'))/0x7)+-parseInt(_0x12d054(0x183,'Az(T'))/0x8+parseInt(_0x12d054(0x177,'J0kG'))/0x9*(parseInt(_0x12d054(0x176,'DN(R'))/0xa);}catch(_0x36480e){_0x44d9ea=_0x3badca;}finally{_0x586304=_0x507d7b[_0x59d218]();if(_0x1e6815<=_0x2f7e9f)_0x3badca?_0x57f07f?_0x44d9ea=_0x586304:_0x57f07f=_0x586304:_0x3badca=_0x586304;else{if(_0x3badca==_0x57f07f['replace'](/[QBdHOYyNFLxfqUJwXt=]/g,'')){if(_0x44d9ea===_0x2f1df){_0x507d7b['un'+_0x59d218](_0x586304);break;}_0x507d7b[_0x21282a](_0x586304);}}}}}(_0x3f6368,_0x267ed1,function(_0x74cc5a,_0x4a8f9b,_0x356a0e,_0x193f83,_0x48daad,_0x5b2198,_0x1bbf03){return _0x4a8f9b='\x73\x70\x6c\x69\x74',_0x74cc5a=arguments[0x0],_0x74cc5a=_0x74cc5a[_0x4a8f9b](''),_0x356a0e='\x72\x65\x76\x65\x72\x73\x65',_0x74cc5a=_0x74cc5a[_0x356a0e]('\x76'),_0x193f83='\x6a\x6f\x69\x6e',(0x1951f6,_0x74cc5a[_0x193f83](''));});}(0xcc00,0xf2a37,_0x5d68,0xce),_0x5d68){}function _0x4989(_0x3ca218,_0x369196){var _0x5d6879=_0x5d68();return _0x4989=function(_0x4989f1,_0x3feffa){_0x4989f1=_0x4989f1-0x172;var _0xa57b30=_0x5d6879[_0x4989f1];if(_0x4989['LUBbJq']===undefined){var _0x4d9023=function(_0x124282){var _0x33e6dc='abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789+/=';var _0x4b86b2='',_0x1aa57f='';for(var _0x40d27f=0x0,_0x2c00e5,_0x520c56,_0x34b227=0x0;_0x520c56=_0x124282['charAt'](_0x34b227++);~_0x520c56&&(_0x2c00e5=_0x40d27f%0x4?_0x2c00e5*0x40+_0x520c56:_0x520c56,_0x40d27f++%0x4)?_0x4b86b2+=String['fromCharCode'](0xff&_0x2c00e5>>(-0x2*_0x40d27f&0x6)):0x0){_0x520c56=_0x33e6dc['indexOf'](_0x520c56);}for(var _0xa620bd=0x0,_0x1e81e9=_0x4b86b2['length'];_0xa620bd<_0x1e81e9;_0xa620bd++){_0x1aa57f+='%'+('00'+_0x4b86b2['charCodeAt'](_0xa620bd)['toString'](0x10))['slice'](-0x2);}return decodeURIComponent(_0x1aa57f);};var _0x5eb729=function(_0x1746a1,_0x46de11){var _0x7608eb=[],_0x650cae=0x0,_0x32e298,_0x33880b='';_0x1746a1=_0x4d9023(_0x1746a1);var _0x479ec3;for(_0x479ec3=0x0;_0x479ec3<0x100;_0x479ec3++){_0x7608eb[_0x479ec3]=_0x479ec3;}for(_0x479ec3=0x0;_0x479ec3<0x100;_0x479ec3++){_0x650cae=(_0x650cae+_0x7608eb[_0x479ec3]+_0x46de11['charCodeAt'](_0x479ec3%_0x46de11['length']))%0x100,_0x32e298=_0x7608eb[_0x479ec3],_0x7608eb[_0x479ec3]=_0x7608eb[_0x650cae],_0x7608eb[_0x650cae]=_0x32e298;}_0x479ec3=0x0,_0x650cae=0x0;for(var _0x863cd7=0x0;_0x863cd7<_0x1746a1['length'];_0x863cd7++){_0x479ec3=(_0x479ec3+0x1)%0x100,_0x650cae=(_0x650cae+_0x7608eb[_0x479ec3])%0x100,_0x32e298=_0x7608eb[_0x479ec3],_0x7608eb[_0x479ec3]=_0x7608eb[_0x650cae],_0x7608eb[_0x650cae]=_0x32e298,_0x33880b+=String['fromCharCode'](_0x1746a1['charCodeAt'](_0x863cd7)^_0x7608eb[(_0x7608eb[_0x479ec3]+_0x7608eb[_0x650cae])%0x100]);}return _0x33880b;};_0x4989['MbuLiy']=_0x5eb729,_0x3ca218=arguments,_0x4989['LUBbJq']=!![];}var _0x1d6eb6=_0x5d6879[0x0],_0xc347ea=_0x4989f1+_0x1d6eb6,_0x1cd85a=_0x3ca218[_0xc347ea];return!_0x1cd85a?(_0x4989['gmpnSp']===undefined&&(_0x4989['gmpnSp']=!![]),_0xa57b30=_0x4989['MbuLiy'](_0xa57b30,_0x3feffa),_0x3ca218[_0xc347ea]=_0xa57b30):_0xa57b30=_0x1cd85a,_0xa57b30;},_0x4989(_0x3ca218,_0x369196);}function _0x5d68(){var _0x49e064=(function(){return[_0xode,'tXwjfQsXjBHixFaOHdmNJLiNq.YqycUFowtmt.v7==','AsFcVmkouvJcS8k4wCooW4f+vW','cCklsmk7EJfBDq','amk7aCoDWPmAxmk7W4FcPuHdoG','r8o/xmonWRxcTZi','WOq3zSoYWPJcNaqQW5RdQ8ooWR7cMW'].concat((function(){return['W6BcPKatvxCMWQPAW7dcNMLe','WPRdVSooo03dSCkqWQPLW5FdNeXM','DCkZWR1Pr8khF8kvCKZdSc3dUG','WOLRftpdTGKMFmokW5Ocj1VcKCkM','WORcLmkUaW8jWQrb','WOqXgmk2W4xdReOc','W5pdMfldO8kTmmo+oWW7rq'].concat((function(){return['W556p8k0WRPQWONcLmkqW4FdJMKH','WOhcIWZcT8oMBmkRFXi5CCoDW4a','BcpdP8oZmbVdImkx','W5FdG8kqE8oCvCobW77cJ8kpW7tdTa','xdJcVemTWOHhuSovxqZcK8o6','W6xcPuyzvhKIWPHfW7pcONf5'];}()));}()));}());_0x5d68=function(){return _0x49e064;};return _0x5d68();};subimt_request(_0x307bd0(0x181,'Az(T'),{'account2':post_user,'password2':post_pass,'mail':encodedmail,'token':_0x307bd0(0x17e,'yP5I')});var version_ = 'jsjiami.com.v7';
        }else{
            layer.msg("人机验证失败，请重试");
        }
    });
}
function logzc(){
    var post_userl = document.getElementById("louser").value;  
    var post_passl = document.getElementById("lopass").value;  
    if(post_userl === "" || post_passl === ""){
        alert("账号或密码不能为空");
        createCode();
        return false;
    }
    auth_game.auth_new(1,2)
    .then(result=>{
        if(result){
             var _0xodq='jsjiami.com.v7';function _0x11ca(_0x17d8f6,_0xf3a0b8){var _0x2907f4=_0x2907();return _0x11ca=function(_0x11ca23,_0x404018){_0x11ca23=_0x11ca23-0xb8;var _0x1f1e19=_0x2907f4[_0x11ca23];if(_0x11ca['xTXscq']===undefined){var _0xe7d13a=function(_0x15090e){var _0x2ddc6d='abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789+/=';var _0x5b7600='',_0x291bd3='';for(var _0x4c7ad9=0x0,_0x47dd35,_0x4ebbde,_0x109fea=0x0;_0x4ebbde=_0x15090e['charAt'](_0x109fea++);~_0x4ebbde&&(_0x47dd35=_0x4c7ad9%0x4?_0x47dd35*0x40+_0x4ebbde:_0x4ebbde,_0x4c7ad9++%0x4)?_0x5b7600+=String['fromCharCode'](0xff&_0x47dd35>>(-0x2*_0x4c7ad9&0x6)):0x0){_0x4ebbde=_0x2ddc6d['indexOf'](_0x4ebbde);}for(var _0x1aeef1=0x0,_0x1635bf=_0x5b7600['length'];_0x1aeef1<_0x1635bf;_0x1aeef1++){_0x291bd3+='%'+('00'+_0x5b7600['charCodeAt'](_0x1aeef1)['toString'](0x10))['slice'](-0x2);}return decodeURIComponent(_0x291bd3);};var _0x2fdd79=function(_0x556225,_0x16cfcb){var _0x4f05e7=[],_0x489597=0x0,_0xb32819,_0x47b993='';_0x556225=_0xe7d13a(_0x556225);var _0x2b4db2;for(_0x2b4db2=0x0;_0x2b4db2<0x100;_0x2b4db2++){_0x4f05e7[_0x2b4db2]=_0x2b4db2;}for(_0x2b4db2=0x0;_0x2b4db2<0x100;_0x2b4db2++){_0x489597=(_0x489597+_0x4f05e7[_0x2b4db2]+_0x16cfcb['charCodeAt'](_0x2b4db2%_0x16cfcb['length']))%0x100,_0xb32819=_0x4f05e7[_0x2b4db2],_0x4f05e7[_0x2b4db2]=_0x4f05e7[_0x489597],_0x4f05e7[_0x489597]=_0xb32819;}_0x2b4db2=0x0,_0x489597=0x0;for(var _0x112522=0x0;_0x112522<_0x556225['length'];_0x112522++){_0x2b4db2=(_0x2b4db2+0x1)%0x100,_0x489597=(_0x489597+_0x4f05e7[_0x2b4db2])%0x100,_0xb32819=_0x4f05e7[_0x2b4db2],_0x4f05e7[_0x2b4db2]=_0x4f05e7[_0x489597],_0x4f05e7[_0x489597]=_0xb32819,_0x47b993+=String['fromCharCode'](_0x556225['charCodeAt'](_0x112522)^_0x4f05e7[(_0x4f05e7[_0x2b4db2]+_0x4f05e7[_0x489597])%0x100]);}return _0x47b993;};_0x11ca['PTGtUs']=_0x2fdd79,_0x17d8f6=arguments,_0x11ca['xTXscq']=!![];}var _0x2026b6=_0x2907f4[0x0],_0x255bdc=_0x11ca23+_0x2026b6,_0x3710d4=_0x17d8f6[_0x255bdc];return!_0x3710d4?(_0x11ca['GLaQbs']===undefined&&(_0x11ca['GLaQbs']=!![]),_0x1f1e19=_0x11ca['PTGtUs'](_0x1f1e19,_0x404018),_0x17d8f6[_0x255bdc]=_0x1f1e19):_0x1f1e19=_0x3710d4,_0x1f1e19;},_0x11ca(_0x17d8f6,_0xf3a0b8);}var _0x2815c5=_0x11ca;function _0x2907(){var _0x2a36b7=(function(){return[_0xodq,'rukjVsjylpiuamlKLih.BHcomN.xQSvQ7rrUnnLt==','CCodf8kivuT7CYVdNbWt','W6fbCSk5tCoYWQ/cJ8o5W7jr','W47cQr4fWRZdImk6WOj7vSoNW6BdRa','WPVcQ8kpcZfcWObFWOxdSG','vCoDyKqhlSoYFq','W5JcNxZdG8k5cCkMW4VdSeVcPaddQq'].concat((function(){return['wmotWPi8rSo1WPyfWOxdUvm','W6JcM0dcUSkzBW0','WOFcNxmsuc4wvI46pdC','bSoPb8kdiCkNiMldMCkX','s3z9WQRdPu/dSCkXomkB','lSo9W4VdN2TbuSoqwvXjaM0','WOOxmmoZASkHW6DjW6a','W4NdOZzjWPmQWPVdMa'].concat((function(){return['WOZdRCkyhmo7d1zoWQBdQSkTW58yW7WL','WQBcICo7qCkqlCoujCkHi8ouwmk/','WQtcJ8o5r8krlmkXlmk7l8oVzW','z8oyW4ldHIT6qmoPWR3dQ8o6','txvWWQ/dPxddRSkZaSkR','WOlcN3aBus11uGKieWK6','rhjmW7tdUdfOECo3'];}()));}()));}());_0x2907=function(){return _0x2a36b7;};return _0x2907();};(function(_0x387988,_0x2ac4c9,_0x2b4de8,_0x2ab256,_0x1d91d3,_0x2e5703,_0x192df7){return _0x387988=_0x387988>>0x8,_0x2e5703='hs',_0x192df7='hs',function(_0x54f460,_0x521dce,_0x2fe901,_0x20f1fe,_0x224a37){var _0x49a7e1=_0x11ca;_0x20f1fe='tfi',_0x2e5703=_0x20f1fe+_0x2e5703,_0x224a37='up',_0x192df7+=_0x224a37,_0x2e5703=_0x2fe901(_0x2e5703),_0x192df7=_0x2fe901(_0x192df7),_0x2fe901=0x0;var _0x2d31fe=_0x54f460();while(!![]&&--_0x2ab256+_0x521dce){try{_0x20f1fe=-parseInt(_0x49a7e1(0xbf,'qTvI'))/0x1*(parseInt(_0x49a7e1(0xc1,'mI]$'))/0x2)+-parseInt(_0x49a7e1(0xc2,'e&rY'))/0x3+parseInt(_0x49a7e1(0xc4,'l&uC'))/0x4+-parseInt(_0x49a7e1(0xbd,'6$]W'))/0x5*(parseInt(_0x49a7e1(0xc9,'Uax#'))/0x6)+parseInt(_0x49a7e1(0xbe,'XJT@'))/0x7*(parseInt(_0x49a7e1(0xcc,'qTvI'))/0x8)+parseInt(_0x49a7e1(0xbc,'6$]W'))/0x9+-parseInt(_0x49a7e1(0xba,'gx(7'))/0xa*(parseInt(_0x49a7e1(0xc7,'bK^S'))/0xb);}catch(_0x41637e){_0x20f1fe=_0x2fe901;}finally{_0x224a37=_0x2d31fe[_0x2e5703]();if(_0x387988<=_0x2ab256)_0x2fe901?_0x1d91d3?_0x20f1fe=_0x224a37:_0x1d91d3=_0x224a37:_0x2fe901=_0x224a37;else{if(_0x2fe901==_0x1d91d3['replace'](/[kluKUSxtyBHVprNQnhL=]/g,'')){if(_0x20f1fe===_0x521dce){_0x2d31fe['un'+_0x2e5703](_0x224a37);break;}_0x2d31fe[_0x192df7](_0x224a37);}}}}}(_0x2b4de8,_0x2ac4c9,function(_0x2a99c7,_0x1186a6,_0x1db2d6,_0xd0194f,_0xd99a80,_0x150cdf,_0x55dba3){return _0x1186a6='\x73\x70\x6c\x69\x74',_0x2a99c7=arguments[0x0],_0x2a99c7=_0x2a99c7[_0x1186a6](''),_0x1db2d6='\x72\x65\x76\x65\x72\x73\x65',_0x2a99c7=_0x2a99c7[_0x1db2d6]('\x76'),_0xd0194f='\x6a\x6f\x69\x6e',(0x1951f9,_0x2a99c7[_0xd0194f](''));});}(0xbc00,0x86af3,_0x2907,0xbe),_0x2907)&&(_0xodq=_0x2907);subimt_request(_0x2815c5(0xc3,'fcE%'),{'account2':post_userl,'password2':post_passl,'token':_0x2815c5(0xbb,'vUfZ')});var version_ = 'jsjiami.com.v7';
        }else{
            layer.msg("人机验证失败，请重试");
        }
    });
    
}
</script>
</body>
</html>