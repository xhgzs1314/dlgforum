<?php
require('../cofd/common.php');
$sql = "SELECT id FROM hit";  
$result = $conn->query($sql);  
if ($result) {  
    $hitCount = mysqli_num_rows($result);  
	}
?>