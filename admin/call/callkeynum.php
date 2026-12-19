<?php
require_once dirname(__DIR__, 2) . '/cofd/admin_guard.php';

require('../cofd/common.php');
$sql = "SELECT keyz FROM keybn";  
$result = $conn->query($sql);  
if ($result) {  
    $rowCount = mysqli_num_rows($result);  
	}
?>








