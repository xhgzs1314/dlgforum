<?php 
echo "<script>";
echo "var value = sessionStorage.getItem('user');";
echo "if (value === null || value === '') {";
echo "    alert('未登录！');";
echo "    location = './lgreg.php';";
echo "}";
echo "</script>";
require('../admin/xuplwzxy/ccywm.php');
if($arr[0] == "2"){
	echo "<script>alert('网站维护中'); window.location.href = '/wh.php';</script>";
}
require('safe.php');
require($_SERVER['DOCUMENT_ROOT'].'/setting.php');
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
	<script src="/ast/layui/html5.min.js"></script>
	<script src="/ast/layui/respond.min.js"></script>
	<script type="text/javascript" src="../ast/js/jquery.min.js"></script>
	<script type="text/javascript" src="../ast/js/bootstrap.min.js"></script>
</head>
<style>
	.layui-layout-body {
  background-color: #1e1e2f; 
}



.layui-header {
  background: linear-gradient(135deg, #0f0c29 0%, #302b63 100%); 
  box-shadow: 0 2px 5px rgba(0, 0, 0, 0.5); 
}

.layui-logo {
  color: #00ff9d; 
  font-weight: bold; 
  transition: color 0.3s ease; 
}

.layui-logo:hover {
  color: #fff; 
}
.layui-side {
  background: linear-gradient(135deg, #0f0c29 0%, #302b63 100%); 
  box-shadow: 0 0 20px rgba(0, 255, 157, 0.5); 
  color: #fff;
  font-family: 'Orbitron', sans-serif; 
}


.layui-nav-tree .layui-nav-item {
  margin: 5px 0; 
  transition: all 0.3s ease;
}

.layui-nav-tree .layui-nav-item:first-child {
  margin-top: 20px; 
}

.layui-nav-tree .layui-nav-item:last-child {
  margin-bottom: 20px; 
}


.layui-nav-tree .layui-nav-item a {
  padding: 15px 25px; 
  border-radius: 5px; 
  background-color: rgba(255, 255, 255, 0.1); 
  color: #fff; 
  box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2); 
}

.layui-nav-tree .layui-nav-item a:hover,
.layui-nav-tree .layui-this > a {
  background-color: rgba(0, 255, 157, 0.3); 
  color: #00ff9d; 
  box-shadow: 0 5px 15px rgba(0, 255, 157, 0.7); 
  transform: translateY(-2px); 
}


.layui-nav-tree .layui-nav-child {
  background: transparent; 
}

.layui-nav-tree .layui-nav-child a {
  padding: 10px 20px; 
  color: #bbb; 
  margin-top: 5px; 
}

.layui-nav-tree .layui-nav-child a:hover {
  color: #fff; 
  background-color: rgba(255, 255, 255, 0.1); 
}


.layui-nav-item .logout-btn {
  background: #ff4d4d; 
  color: #fff; 
  padding: 10px 20px; 
  border: none; 
  border-radius: 5px; 
  transition: all 0.3s ease; 
}

.layui-nav-item .logout-btn:hover {
  background: #ff6a6a; 
}


@keyframes star-glow {
  0% {
    background-position: 0 0;
  }
  100% {
    background-position: -100% 5000%;
  }
}
@keyframes glow {
  0%, 100% { text-shadow: 0 0 5px #00ff9d; }
  50% { text-shadow: 0 0 20px #00ff9d; }
}


.layui-side {
  animation: star-glow 60s linear infinite;
}


.preloader::before {
  content: '';
  display: block;
  margin: 20px auto;
  width: 50px;
  height: 50px;
  border-radius: 50%;
  background: radial-gradient(circle at center, #fff 20%, transparent 60%);
  animation: spin 2s linear infinite;
}
	</style>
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
							    <a href="javascript:;">个人中心</a>
							    <dl class="layui-nav-child">
							      <dd><a href="forme.php">资料修改</a></dd>
								  <dd><a href="notice.php">消息通知</a></dd>
								  <dd><a href="sxp.php">个人私信</a></dd>
								  <dd><a href="daydate.php">个人签到</a></dd>
							    </dl>
							  </dl>
							  </li>
							  <li class="layui-nav-item">
							    <dd><a href="lts.php">聊天室</a></dd>
							  </dl>
							  </li>
							  <li class="layui-nav-item">
							  <dd><a href="zgsq.php">发布帖子</a></dd>
							  </dl>
							  </li> 
							  <li class="layui-nav-item">
							  <dd><a href="spcoins.php">论坛商城</a></dd>
							  </dl>
							  </li> 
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
				<span>© 2025-<label class="thisYear"><?php echo $version_array['version'];?></label> </span>
				
				
				</a>
			</p>
		</div>
		<a href="javascript:void(0);" class="layout-mobile-aside layui-hide">
			<i class="layui-icon layui-icon-right"></i>
		</a>
		<div class="layout-mobile-shadow layui-hide"></div>
	</div>
	<script type="text/javascript" src="/ast/layui/layui.js"></script>
	<script type="text/javascript" src="/ast/js/puo.js"></script>
	<script type="text/javascript" src="/ast/js/coldb.js"></script>
	<script src="/ast/fiopl.js"></script>
	<script>
layui.use(['element', 'jquery'], function(){  
  var element = layui.element;  
  var $ = layui.jquery;  
  $('.layui-nav-tree dd a').on('click', function(e){  
    e.preventDefault();   
    var href = $(this).attr('href'); 
	if(href){
		if(href !== 'gctd.php') {
			$('#right').attr('src', href); 
		}
	}
  });  
  element.init();  
});
function logout() {
  sessionStorage.removeItem('user'); 
  alert("您已退出登录")
  window.location.href = 'lgreg.php'; 
}
	</script>
	</body>
</html>



