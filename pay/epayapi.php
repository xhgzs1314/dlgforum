<!DOCTYPE html>
<html>
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>正在为您跳转到支付页面，请稍候...</title>
	<style type="text/css">
body{margin:0;padding:0}
p{position:absolute;left:50%;top:50%;height:35px;margin:-35px 0 0 -160px;padding:20px;font:bold 16px/30px "宋体",Arial;text-indent:40px;border:1px solid #c5d0dc}
#waiting{font-family:Arial}
	</style>
</head>
<body>
<?php
$fullUrl = empty($_SERVER['HTTPS']) ? 'http://' : 'https://';  
 $fullUrl .= $_SERVER['HTTP_HOST'];  
 $fullUrl .= $_SERVER['REQUEST_URI'];  
 $protocolDomain = parse_url($fullUrl, PHP_URL_SCHEME) . '://' . parse_url($fullUrl, PHP_URL_HOST) . '/';
   require 'epay.config.php';
require_once("epay.config.php");
require_once("EpayCore.class.php");
$notify_url = $protocolDomain.'pay/notify_url.php';  
$return_url = $protocolDomain.'pay/return_url.php';
$out_trade_no = $_GET['rmoney']; 
$type = $_GET['type']; 
$name = $_GET['sname']; 
$money = $_GET['price']; 
$param = $_GET['param'].'|'.$name;
$parameter = array(
	"pid" => $epay_config['pid'],
	"type" => $type,
	"notify_url" => $notify_url,
	"return_url" => $return_url,
	"out_trade_no" => $out_trade_no,
	"name" => $name,
	"money"	=> $money,
	"param"	=> $param,
);
$epay = new EpayCore($epay_config);
$html_text = $epay->pagePay($parameter);
echo $html_text;

?>
<p>正在为您跳转到支付页面，请稍候...</p>
</body>
</html>


