<?php require_once dirname(__DIR__, 3) . '/cofd/admin_guard.php'; ?>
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
require_once dirname(__DIR__, 3) . '/cofd/admin_guard.php';

require_once("epay.config.php");
require_once("EpayCore.class.php");
$notify_url = 'http://114514boki.com/admin/plugin/pay/notify_url.php';  
$return_url = 'http://114514boki.com/admin/plugin/pay/return_url.php';
$out_trade_no = $_POST['rmoney'];
$type = $_POST['type'];
$name = $_POST['rmoney'];
$money = $_POST['money'];
$parameter = array(
	"pid" => $epay_config['pid'],
	"type" => $type,
	"notify_url" => $notify_url,
	"return_url" => $return_url,
	"out_trade_no" => $out_trade_no,
	"name" => $name,
	"money"	=> $money,
);
$epay = new EpayCore($epay_config);
$html_text = $epay->pagePay($parameter);
echo $html_text;

?>
<p>正在为您跳转到支付页面，请稍候...</p>
</body>
</html>