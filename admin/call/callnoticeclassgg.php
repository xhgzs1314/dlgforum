<?php
require_once dirname(__DIR__, 2) . '/cofd/admin_guard.php';

function generateUniqueId($conn, $length = 7) {
    $characters = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $id = '';
    do {
        $id = '';
        for ($i = 0; $i < $length; $i++) {
            $id .= $characters[rand(0, strlen($characters) - 1)];
        }
        $result = $conn->prepare("SELECT 1 FROM notice_class WHERE id = ?");
        $result->bind_param("s", $id);
        $result->execute();
        $result->store_result();
        $result->free_result();
        if ($result !== false && $result->num_rows > 0) {
            $id = ''; 
        } else {
            break;
        }
    } while ($id === '');
    return $id;
}
	header("content-type:text/html;charset=utf-8");
	require('../../cofd/common.php');
	$sqm=$_POST['title'];
	$bdwz=$_POST['zygg'];
    $timenow = date("Y-m-d H:i:s");
    $level = $_POST['level'];
	if (empty($sqm) || empty($bdwz) || empty($level) ) {  
	    echo "<script>alert('所有信息都要填！');location='../classlist.php';</script>";  
	    exit;  
	}  
    $wbbi = generateUniqueId($conn);
	$stmt = $conn->prepare("INSERT INTO notice_class (titlea,contentb,timei,fromw,id) VALUES (?,?,?,?,?)");  
	$stmt->bind_param("sssss",$sqm,$bdwz, $timenow,$level,$wbbi);
	if ($stmt->execute()) {  
	    echo "<script>alert('OK');location='../classlist.php';</script>";  
	} else {  
	    echo "<script>alert('失败');location='../classlist.php';</script>";  
	    echo "Error: " . $stmt->error; 
	}  
	$stmt->close();  
	$conn->close();  
?>