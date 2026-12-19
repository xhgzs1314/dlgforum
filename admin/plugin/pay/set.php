<?php
require_once dirname(__DIR__, 3) . '/cofd/admin_guard.php';

require('../../../cofd/common.php');
require('./cookie.php');
?>
<!DOCTYPE html>
<html lang="zh">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" />
<title>支付Pay-附赠插件</title>
<link href="../../../ast/css/bootstrap.min.css" rel="stylesheet">
<link href="../../../ast/css/materialdesignicons.min.css" rel="stylesheet">
<link href="../../../ast/css/style.min.css" rel="stylesheet">
<script type="text/javascript" src="../../../ast/js/jquery.min.js"></script>
<script type="text/javascript" src="../../../ast/js/bootstrap.min.js"></script>
<script type="text/javascript" src="../../../ast/js/perfect-scrollbar.min.js"></script>
<script type="text/javascript" src="../../../ast/js/main.min.js"></script>
</head>
<style>   
</style>
<body>
  <div class="lyear-layout-web">
    <div class="lyear-layout-container">
      <aside class="lyear-layout-sidebar">
        <div id="logo" class="sidebar-header">
          <a href="index.php"><img src="../../../ast/photo/logo.png" title="附赠插件-支付PayAndShop" alt="支付Pay" /></a>
        </div>
        <div class="lyear-layout-sidebar-scroll">

          <nav class="sidebar-main">
            <ul class="nav nav-drawer">
              <li class="nav-item"> <a href="index.php"><i class="mdi mdi-home"></i>首页</a> </li>
			   <li class="nav-item nav-item-has-subnav">
               <a href="javascript:void(0)"><i class="mdi mdi-credit-card"></i>支付配置</a>
			   <ul class="nav nav-subnav">
			       <li> <a href="zfjk.php">支付接口设置</a> </li>
			     <li> <a href="ysdemo.php">支付演示</a> </li>
			     </ul>
			   </li>
			     <li class="nav-item"> <a href="ddgl.php"><i class="mdi mdi-receipt"></i>订单管理</a> </li>
			  <li class="nav-item nav-item-has-subnav">
                <a href="javascript:void(0)"><i class="mdi mdi-shopping"></i>商品管理</a>
                <ul class="nav nav-subnav">
                  <li> <a href="flglst.php">分类列表</a> </li>
				    <li> <a href="flgl.php">添加分类</a> </li>
                </ul>
              </li>
				  <ul class="nav nav-drawer">
				    <li class="nav-item"> <a href="../../index.php"><i class="mdi mdi-home"></i>返回后台首页</a> </li>
				    <li class="nav-item nav-item-has-subnav">
                </ul>
              </li>
            </ul>
          </nav>

          <div class="sidebar-footer">
            <p class="copyright">Copyright &copy; 2024 <a target="_blank" href="">附赠插件-支付Pay</a> All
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
              <span class="navbar-page-title">附赠插件-支付Pay</span>
            </div>

            <ul class="topbar-right">
              <li class="dropdown dropdown-profile">
                
                 
                
                </ul>
              </li>
            </ul>

          </div>
        </nav>

      </header>
