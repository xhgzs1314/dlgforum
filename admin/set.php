<?php require_once dirname(__DIR__, 1) . '/cofd/admin_guard.php'; ?>
﻿<!DOCTYPE html>
<html lang="zh">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" />
<title>熙鹤Agrt-后台</title>
<link href="../ast/css/bootstrap.min.css" rel="stylesheet">
<link href="../ast/css/materialdesignicons.min.css" rel="stylesheet">
<link href="../ast/css/style.min.css" rel="stylesheet">
<script type="text/javascript" src="../ast/js/jquery.min.js"></script>
<link rel="stylesheet" href="../ast/layui/css/layui.css" />
<script type="text/javascript" src="../ast/js/bootstrap.min.js"></script>
<script type="text/javascript" src="../ast/layui/layui.js"></script>
<script type="text/javascript" src="../ast/js/perfect-scrollbar.min.js"></script>
<script type="text/javascript" src="../ast/js/main.min.js"></script>
<script src="/ast/layui/html5.min.js"></script>
	<script src="/ast/layui/respond.min.js"></script>
  <link rel="stylesheet" href="/ast/fontawe/css/all.css">
<script type="text/javascript" src="../ast/js/puo.js"></script>
	<style>
		a{outline:0;color:#3498db;text-decoration:none;cursor:pointer}
    .select {
    position: relative;
    display: block;
    margin: 0 auto;
    width: 100%;
    max-width: 325px;
    color: #cccccc;
    text-align: left;
    user-select: none;
    -webkit-touch-callout: none;
}
.select .placeholder {
    position: relative;
    display: block;
    background-color: #393d41;
    z-index: 1;
    padding: 1em;
    border-radius: 2px;
    cursor: pointer;
}
.select .placeholder:hover {
    background: #34383c;
}
.select .placeholder:after {
    position: absolute;
    right: 1em;
    top: 50%;
    transform: translateY(-50%);
    font-family: 'FontAwesome';
    content: '\f078';
    z-index: 10;
}
.select.is-open .placeholder:after {
    content: '\f077';
}
.select.is-open ul {
    display: block;
}
.select.select--white .placeholder {
    background: #fff;
    color: #999;
}
.select.select--white .placeholder:hover {
    background: #fafafa;
}
.select ul {
    display: none;
    position: absolute;
    overflow: hidden;
    width: 100%;
    background: #fff;
    border-radius: 2px;
    top: 100%;
    left: 0;
    list-style: none;
    margin: 5px 0 0 0;
    padding: 0;
    z-index: 100;
}
.select ul li {
    display: block;
    text-align: left;
    padding: 0.8em 1em 0.8em 1em;
    color: #999;
    cursor: pointer;
}
.select ul li:hover {
    background: #4ebbf0;
    color: #fff;
}
.select2-container .select2-choice>.select2-chosen {
    text-align:center;
    color:#29f;
}
input[type="text"],
input[type="email"],
input[type="password"],
textarea {
    width: 100%; 
    padding: 10px;
    margin-bottom: 10px;
    border: none;
    border-bottom: 2px solid #6e7bff; 
    background: transparent;
    color: black;
    font-size: 16px;
    transition: border-color 0.3s, background-color 0.3s;
}
input[type="text"]:focus,
input[type="email"]:focus,
input[type="password"]:focus,
textarea:focus {
    outline: none;
    border-bottom-color: #fff;
    background-color: rgba(255, 255, 255, 0.1); 
}

input[type="text"]::placeholder,
input[type="email"]::placeholder,
input[type="password"]::placeholder {
    color: #bbb; 
}


.select2-container--default .select2-selection--multiple {
    background: transparent;
    border: none;
    box-shadow: none;
}


.select2-container--default .select2-selection--multiple .select2-selection__choice {
    background: linear-gradient(135deg, #7f5a83 0%, #0d324d 100%); 
    color: #ffffff;
    border: none;
    border-radius: 24px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.5);
    padding: 5px 15px;
    margin-top: 5px;
    margin-right: 10px;
    transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
}


.select2-container--default .select2-selection--multiple .select2-selection__choice:hover {
    transform: scale(1.05);
    box-shadow: 0 6px 12px rgba(0, 0, 0, 0.6);
}


.select2-container--default .select2-selection--multiple .select2-selection__choice__remove {
    color: #ffffff;
    margin-left: 5px;
    opacity: 0.8;
    transition: color 0.2s ease-in-out;
}


.select2-container--default .select2-selection--multiple .select2-selection__choice__remove:hover {
    color: #ff6a00;
}


.select2-selection__choice .select2-selection__choice__text {
    margin-left: 5px;
    font-weight: 500;
}


@keyframes float {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-5px); }
}

.select2-container--default .select2-selection--multiple .select2-selection__choice {
    animation: float 3s ease-in-out infinite;
}


.select2-container--default .select2-selection--multiple .select2-selection__choice .select2-selection__choice__remove {
    animation: float 4s ease-in-out infinite;
}

.select2-search--inline .select2-search__field {
  margin-top: 5px; 
}
@keyframes fadeIn {
  from { opacity: 0; }
  to { opacity: 1; }
}

.select2-container--default .select2-selection--multiple .select2-selection__choice {
  animation: fadeIn 0.3s;
}
	</style>
</head>
<body>
  <div class="lyear-layout-web">
    <div class="lyear-layout-container">
      <aside class="lyear-layout-sidebar">
        <div id="logo" class="sidebar-header">
          <a href="index.php"><img src="/yhxplus/stable/emoji/one/1f604-new.png" title="熙鹤Agrt" alt="熙鹤Agrt" /></a>
        </div>
        <div class="lyear-layout-sidebar-scroll">

          <nav class="sidebar-main">
            <ul class="nav nav-drawer">
              <li class="nav-item"> <a href="index.php"><i class="mdi mdi-home"></i> 后台首页</a> </li>
              <li class="nav-item"> <a href="stats.php"><i class="mdi mdi-chart-line"></i> 站点分析</a> </li>
              <li class="nav-item nav-item-has-subnav">
			     <a href="javascript:void(0)"><i class="mdi mdi-palette"></i>数据管理</a>
			   <ul class="nav nav-subnav">
			     <li class="nav-item nav-item-has-subnav">
                <a href="javascript:void(0)"><i class="mdi mdi-palette"></i> 网站资源管理</a>
                <ul class="nav nav-subnav">
                  <li> <a href="wzxym.php">网站信息设置</a> </li>
                  <li> <a href="lts-pz.php">聊天室配置</a> </li>
                  <li> <a href="pzsetting.php?s=mail">配置文件</a> </li>
                </ul>
              </li>
			  </li>
        <li class="nav-item nav-item-has-subnav">
                <a href="javascript:void(0)"><i class="fas fa-rocket"></i>板块管理</a>
                <ul class="nav nav-subnav">
                  <li> <a href="classlist.php">板块列表</a> </li>
                  <li> <a href="classperm.php">板块权限</a> </li>
				</ul>
              </li>
              <li class="nav-item nav-item-has-subnav">
                <a href="javascript:void(0)"><i class="fas fa-user-shield"></i>角色与权限</a>
                <ul class="nav nav-subnav">
                  <li> <a href="rolelist.php">角色列表</a> </li>
                  <li> <a href="userrole.php">成员角色</a> </li>
                  <li> <a href="members.php">成员管理</a> </li>
				</ul>
              </li>
              <li class="nav-item nav-item-has-subnav">
                <a href="javascript:void(0)"><i class="fas fa-shield-halved"></i>治理与安全</a>
                <ul class="nav nav-subnav">
                  <li> <a href="moderation.php">内容审核工作台</a> </li>
                  <li> <a href="verify.php">验证等级</a> </li>
                  <li> <a href="automod.php">自动审核</a> </li>
                  <li> <a href="auditlog.php">审计日志</a> </li>
				</ul>
              </li>
              <li class="nav-item nav-item-has-subnav">
                <a href="javascript:void(0)"><i class="mdi mdi-account-settings-variant"></i>帖子管理</a>
                <ul class="nav nav-subnav">
                  <li> <a href="keylist.php">帖子列表</a> </li>
                <li> <a href="keyplus.php">帖子审核</a> </li>
                <li> <a href="taglist.php">标签管理</a> </li>
				</ul>
              </li>
              <li class="nav-item nav-item-has-subnav">
                <a href="javascript:void(0)"><i class="fas fa-medal"></i>勋谓管理</a>
                <ul class="nav nav-subnav">
                  <li> <a href="barlist.php">勋谓列表</a> </li>
                <li> <a href="bargave.php">授予勋谓</a> </li>
				</ul>
              </li>
        <li class="nav-item nav-item-has-subnav">
            <li class="nav-item"> <a href="dl.php"><i class="mdi mdi-note-text"></i>公告管理</a> </li>
            <li class="nav-item"> <a href="./plugin/pay/"><i class="mdi mdi-store"></i>商品管理</a> </li> 
</li>
				<li class="nav-item nav-item-has-subnav">
				
				</ul>
				</li>

				
			  
				</li>
			
                </ul>
              </li>
            </ul>
          </nav>
          <div class="sidebar-footer">
            <p class="copyright">Copyright &copy; 2024 <a target="_blank" href="">熙鹤Agrt</a> All
              rights reserved.</p>
          </div>
        </div>
      </aside>
      <header class="lyear-layout-header">

        <nav class="navbar navbar-default">
          <div class="topbar">

            <div class="topbar-left">
              <div class="lyear-aside-toggler">
                <span class="lyear-toggler-bar"></span>
                <span class="lyear-toggler-bar"></span>
                <span class="lyear-toggler-bar"></span>
              </div>
              <span class="navbar-page-title">Admin-熙鹤Agrt</span>
            </div>
            <ul class="topbar-right">
              <li class="dropdown dropdown-profile">
                <a href="javascript:void(0)" data-toggle="dropdown">
                  <img class="img-avatar img-avatar-48 m-r-10" src="http://q1.qlogo.cn/g?b=qq&nk=<?php
require_once dirname(__DIR__, 1) . '/cofd/admin_guard.php';
 include_once("./xuplwzxy/xydoc.php"); echo dg_e($arr[1]); ?>&s=640" alt="熙鹤" />
                  <span><?php include_once("./xuplwzxy/xydoc.php"); echo $arr[0]; ?><span class="caret"></span></span>
                </a>
                <ul class="dropdown-menu dropdown-menu-right">
                  <li> <a href="cdxl.php"><i class="mdi mdi-account"></i> 个人信息</a> </li>
                  <li> <a href="gapwp.php"><i class="mdi mdi-lock-outline"></i> 修改密码</a> </li>
                  <li class="divider"></li>
                  <li> <a href="./call/logout.php" id="tloging" ><i class="mdi mdi-logout-variant"></i>退出登录</a> </li>
                </ul>
              </li>
            </ul>

          </div>
        </nav>

<script>
var __dgLogout = document.getElementById("tloging");
if (__dgLogout) {
  __dgLogout.addEventListener("click", function() {
    try { sessionStorage.removeItem('users'); } catch (e) {}
  });
}
</script>
      </header>
