<?php
require('../admin/xuplwzxy/ccywm.php');
if($arr[0] == "2"){
	echo "<script>alert('网站维护中'); window.location.href = '/wh.php';</script>";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
 
    <title>Reg From it</title>
    <link rel="stylesheet" href="../ast/layui/css/layui.css">
    <link rel="stylesheet" href="../ast/css/style2.css">
	<link rel="icon" href="../ast/photo/favicon.ico" type="image/x-icon" />
	<link rel="shoucut icon" href="../ast/photo/favicon.ico" type="image/x-icon" />
 <style>
    #code{ 
      font-family:Arial,宋体; 
      font-style:italic; 
      color:green; 
      border:0; 
      padding:2px 3px; 
      letter-spacing:3px; 
      font-weight:bolder; 
    }
 </style>
</head>
<body>
 
<div class="login-main">
    <header class="layui-elip">注册-Agrt</header>
        <div class="layui-input-inline">
            <input type="text" name="account" id='userr' required lay-verify="required" placeholder="用户名" autocomplete="off"
                   class="layui-input">
        </div>
        <div class="layui-input-inline">
            <input type="password" name="password" id="passr" required lay-verify="required" placeholder="密码" autocomplete="off"
                   class="layui-input">
        </div>
        <div class="layui-input-inline">
            <input type="yzm" name="yzm" id ='yzm' required lay-verify="required" placeholder="验证码" autocomplete="off"
                   class="layui-input">
                   <input type="button" id="code" onclick="createCode()" style="width:350px" title='点击更换验证码' /> 
        <div class="layui-input-inline login-btn">
        <button lay-submit lay-filter="login" id="regford" onclick="regzc()" class="layui-btn">注册</button>
        </div>
        <hr/>
	 <p><a href="javascript:;" id="registerBtn"  class="fl">立即登录</a><a href="../" class="fr">返回主页</a></p>
</div>
<script src="../ast/layui/layui.js"></script>
<script type="text/javascript">
var button = document.getElementById('regford');
button.style.display = 'none';
document.addEventListener('DOMContentLoaded', function() {
    var inputField = document.getElementById('yzm');
    inputField.addEventListener('input', function() {
        if (this.value.length === 4) {
            this.disabled = true;
            validate()
        }
    });
});
	
	document.getElementById('registerBtn').addEventListener('click', function(e){  
	        e.preventDefault();
			location = 'login.php';
    });
    var code ; 
       createCode()
function createCode(){ 
  code = "";  
  var codeLength = 4;
  var checkCode = document.getElementById("code");  
  var random = new Array(0,1,2,3,4,5,6,7,8,9,'A','B','C','D','E','F','G','H','I','J','K','L','M','N','O','P','Q','R',  
                         'S','T','U','V','W','X','Y','Z');
  for(var i = 0; i < codeLength; i++) { 
    var index = Math.floor(Math.random()*36);
    code += random[index];
  }  
  checkCode.value = code; 
}  
function validate(){  
  var inputCode = document.getElementById("yzm").value.toUpperCase();    
  if(inputCode.length <= 0) { 
  }else if(inputCode != code ) { 
    alert("验证码输入错误！@_@");   
    createCode();
    document.getElementById("yzm").value = "";  
    document.getElementById("yzm").disabled = false;
  }else {  
    document.getElementById("regford").style.display = '';
  } 
}
function regzc(){
    var post_user = document.getElementById("userr").value;  
    var post_pass = document.getElementById("passr").value;  
    var encodedUser = encodeURIComponent(post_user);
    var encodedPass = encodeURIComponent(post_pass);
    var query = 'account=' + encodedUser + '&password=' + encodedPass;
    location = 'callreg.php?' + query;
}
</script>

</body>
</html>