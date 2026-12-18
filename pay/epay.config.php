<?php
require '../admin/plugin/pay/ccywm.php';
require('../cofd/functions.php');
$web = encrypt($arr[0],'D','xhpayencrypt');
$id_y = encrypt($arr[1],'D','xhpayencrypt');
$key_y = encrypt($arr[2],'D','xhpayencrypt');
$epay_config['apiurl'] = $web;
$epay_config['pid'] = $id_y;
$epay_config['key'] = $key_y;