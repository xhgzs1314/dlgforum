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
        $result = $conn->prepare("SELECT 1 FROM bar WHERE id = ?");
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
	if (empty($sqm) || empty($bdwz) ) {  
	    echo "<script>alert('所有信息都要填！');location='../barlist.php';</script>";  
	    exit;  
	}  
    $wbbi = generateUniqueId($conn);
	$stmt = $conn->prepare("INSERT INTO bar (names,describeion,id) VALUES (?,?,?)");  
	$stmt->bind_param("sss",$sqm,$bdwz, $wbbi);
	if ($stmt->execute()) {  
	    echo "<script>alert('OK');location='../barlist.php';</script>";  
	} else {  
	    echo "<script>alert('失败');location='../barlist.php';</script>";  
	    echo "Error: " . $stmt->error; 
	}  
	$stmt->close();  
	$conn->close();  
?>