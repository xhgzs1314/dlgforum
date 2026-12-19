<?php
require_once dirname(__DIR__, 2) . '/cofd/admin_guard.php';

require('../cofd/common.php');
$sql = "SELECT id FROM hit";  
$result = $conn->query($sql);  
if ($result) {  
    $hitCount = mysqli_num_rows($result);  
	}
?>