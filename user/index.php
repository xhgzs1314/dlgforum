<?php 
echo "<script>";
echo "var value = sessionStorage.getItem('user');";
echo "if (value === null || value === '') {";
echo "    alert('未登录！');";
echo "    location = './login.php';";
echo "}";
echo "</script>";
require('../admin/xuplwzxy/ccywm.php');
if($arr[0] == "2"){
	echo "<script>alert('网站维护中'); window.location.href = '/wh.php';</script>";
}
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1" />
	<meta name="renderer" content="webkit" />
	<meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />
	<title>论坛中心</title>
	<link rel="stylesheet" href="../ast/layui/css/layui.css" />
	<link rel="stylesheet" href="../ast/css/jmcv.css" />
	<link rel="icon" href="../ast/photo/favicon.ico" type="image/x-icon" />
	<link rel="shoucut icon" href="../ast/photo/favicon.ico" type="image/x-icon" />
	<script src="https://cdn.bootcss.com/html5shiv/r29/html5.min.js"></script>
	<script src="https://cdn.bootcss.com/respond.js/1.4.2/respond.min.js"></script>
	<script type="text/javascript" src="../ast/js/jquery.min.js"></script>
	<script type="text/javascript" src="../ast/js/bootstrap.min.js"></script>
</head>
<body class="layui-layout-body">
	<div class="layui-layout layui-layout-admin">
		<div class="layui-header">
			<a class="layui-logo" href="javascript:window.location.reload();">论坛中心</a>
			<nav class="layui-layout-left">
				<ul class="layui-inline layui-nav layui-nav-switch" style="padding: 0;">
					
						</a>
					
			
		
					<li class="layui-nav-item">
						<a href="javascript: window.right.location.reload();" title="刷新"><i class="layui-icon layui-icon-refresh"></i></a>
					</li>	
				</ul>
				<ul class="layui-inline layui-nav lay-nav-header" id="headerNav" lay-filter="headerNav">
					<li class="layui-nav-item">
					
					</li>					
				</ul>
			</nav>
			<nav class="layui-layout-right">
				<ul class="layui-nav">
					
						</a>
					</li>
					
				</ul>
			</nav>
		</div>

		<div class="layui-side layui-bg-black">
			<div class="layui-side-scroll">
				<nav>
					<ul class="layui-nav layui-nav-tree" id="sideNav" lay-filter="sideNav" lay-shrink="all">
						<li class="layui-card-body preloader">
							<ul class="layui-nav layui-nav-tree" lay-filter="test">
							<dd> <li class="layui-nav-item layui-nav-item">
							   <a href="gctd.php">首页</a>
							  </li>	</dd>		 
							<li class="layui-nav-item">
							    <a href="javascript:;">发布帖子</a>
							    <dl class="layui-nav-child">
							      <dd><a href="zgsq.php">发布帖子</a></dd>
							      <dd><a href="forme.php">我的资料</a></dd>
							    </dl>
							  </dl>
							  </li>
							  <li class="layui-nav-item">
							    <dd><a href="notice.php">消息通知</a></dd>
							  </dl>
							  </li>
							  <li class="layui-nav-item">
							  <dd>
  <a href="javascript:;" onclick="logout();">退出登录</a>
</dd>
							  </dl>
							  </li>
							</ul>
						</li>
					</ul>
				</nav>
			</div>
		</div>	  
		<div class="layui-body">		
			<iframe name="right" id="right" frameborder="0" class="layui-body-iframe" src="gctd.php"></iframe>
		</div>

		<div class="layui-footer">
			<p>
				<span>© 2024-<label class="thisYear">Agrt-创新·热爱</label> </span>
				
				
				</a>
			</p>
		</div>
		<a href="javascript:void(0);" class="layout-mobile-aside layui-hide">
			<i class="layui-icon layui-icon-right"></i>
		</a>
		<div class="layout-mobile-shadow layui-hide"></div>
	</div>
	<script type="text/javascript" src="../ast/layui/layui.js"></script>
	<script type="text/javascript" src="../ast/js/puo.js"></script>
	<script type="text/javascript" src="../ast/js/coldb.js"></script>
	<script>
layui.use(['element', 'jquery'], function(){  
  var element = layui.element;  
  var $ = layui.jquery;  
  $('.layui-nav-tree dd a').on('click', function(e){  
    e.preventDefault();   
    var href = $(this).attr('href'); 
    if (href) {  
      $('#right').attr('src', href); 
    }  
  });  
  element.init();  
});
function logout() {
  sessionStorage.removeItem('user'); 
  alert("您已退出登录")
  window.location.href = 'login.php'; 
}
	</script>
	</body>
</html>



