<?php


require_once("epay.config.php");
require_once("EpayCore.class.php");
?>
<!DOCTYPE HTML>
<html>
	<head>
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
	<title>Pay</title>
	</head>
	<body>
<?php
$epay = new EpayCore($epay_config);
$verify_result = $epay->verifyReturn();

if($verify_result) {

	
	$out_trade_no = $_GET['out_trade_no'];


	$trade_no = $_GET['trade_no'];

	
	$trade_status = $_GET['trade_status'];

	
	$type = $_GET['type'];


	if($_GET['trade_status'] == 'TRADE_SUCCESS') {
	}
	else {
		echo 'trade_status=' . htmlspecialchars((string)($_GET['trade_status'] ?? ''), ENT_QUOTES, 'UTF-8');
	}

	 echo "<script>alert('下单成功');location='./index.php';</script>";
}
else {
	 echo "<script>alert('支付失败');location='./index.php';</script>";
}
?>
	</body>
</html>