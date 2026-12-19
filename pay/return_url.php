<?php
require '../cofd/common.php';
require_once("epay.config.php");
require_once("EpayCore.class.php");
$epay = new EpayCore($epay_config);
$verify_result = $epay->verifyReturn();
if($verify_result) {
	$out_trade_no = $_GET['out_trade_no'];
	$trade_no = $_GET['trade_no'];
	$trade_status = $_GET['trade_status'];
	$type = $_GET['type'];
	$param2 = $_GET['param'];
	$partss = explode("|", $param2);
	$param = $partss[0];
	$paramlx = $partss[1];
	$spddname = $partss[2];
	if($_GET['trade_status'] == 'TRADE_SUCCESS') {
	}
	else {
		echo 'trade_status=' . dg_e($_GET['trade_status'] ?? '');
		echo "<script>alert('支付失败');location='../user/index.php';</script>";  
		exit;
	}
	$randomSpkeyQuery = "SELECT km FROM kami WHERE gs = ? ORDER BY RAND() LIMIT 1";
	$randomSpkeyStmt = $conn->prepare($randomSpkeyQuery);  
	$randomSpkeyStmt->bind_param("s", $param);  
	$randomSpkeyStmt->execute();  
	$randomSpkeyResult = $randomSpkeyStmt->get_result();  
	$randomSpkey = '';  
	if ($randomSpkeyResult && $randomSpkeyResult->num_rows > 0) {  
	    $row = $randomSpkeyResult->fetch_assoc();  
	    $randomSpkey = $row['km'];  
	    $insertStmt = $conn->prepare("INSERT INTO shopsplist (ddh, ddname, spkey, lxfs) VALUES (?, ?, ?, ?)");
	    $insertStmt->bind_param("ssss", $out_trade_no, $spddname, $randomSpkey, $paramlx);
	    $insertStmt->execute();
	    $insertStmt->close();
	    $deleteQuery = "DELETE FROM kami WHERE km = ?";  
	    $deleteStmt = $conn->prepare($deleteQuery);  
	    $deleteStmt->bind_param("s", $randomSpkey);  
	    $deleteStmt->execute();  
    echo "<script>alert('下单成功');location='../user/index.php';</script>";  
} else {  
    echo "<script>alert('支付失败');location='../user/index.php';</script>";  
}  
}
if (isset($randomSpkeyStmt) && $randomSpkeyStmt) { $randomSpkeyStmt->close(); }
if (isset($deleteStmt) && $deleteStmt) { $deleteStmt->close(); }
?>