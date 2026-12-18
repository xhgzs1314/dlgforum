<?php
require('./cofd/blacklist.php');
$ip = $_SERVER['REMOTE_ADDR'];
if (in_array($ip, $blacklist)) {
  } else{
    array_push($blacklist, $ip);
    $arrayAsString = var_export($blacklist, true);
$newArrFileContent = "<?php\n\$blacklist = $arrayAsString;\n";
file_put_contents('./cofd/blacklist.php', $newArrFileContent);
  }
?>
<h3>你已被拉入黑名单！若有疑问请联系管理员</h3>