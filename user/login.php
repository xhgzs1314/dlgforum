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
 
    <title>Login From it</title>
    <link rel="stylesheet" href="../ast/layui/css/layui.css">
    <link rel="stylesheet" href="../ast/css/style2.css">
	<link rel="icon" href="../ast/photo/favicon.ico" type="image/x-icon" />
	<link rel="shoucut icon" href="../ast/photo/favicon.ico" type="image/x-icon" />
 
</head>
<body>
 
<div class="login-main">
    <header class="layui-elip">登录-Agrt</header>
    <form class="layui-form" form action="calllog.php" method="post" name="edit-form" >
        <div class="layui-input-inline">
            <input type="text" name="account" required lay-verify="required" placeholder="用户名" autocomplete="off"
                   class="layui-input">
        </div>
        <div class="layui-input-inline">
            <input type="password" name="password" required lay-verify="required" placeholder="密码" autocomplete="off"
                   class="layui-input">
        </div>
        <div class="layui-input-inline login-btn">
            <button lay-submit lay-filter="login" class="layui-btn">登录</button>
        </div>
        <hr/>
    </form>
	 <p><a href="javascript:;" id="registerBtn"  class="fl">立即注册</a><a href="../" class="fr">返回主页</a></p>
</div>
<script src="../ast/layui/layui.js"></script>
<script type="text/javascript">
	document.getElementById('registerBtn').addEventListener('click', function(e){  
	        e.preventDefault();
			location = 'reg.php';
    });
</script>
<script>
					var value = sessionStorage.getItem('user');
					if (value === null || value === '') {
					}else{
						alert("您已登录")
						location = 'index.php'
					}
				 </script>
</body>
</html>