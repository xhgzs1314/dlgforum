<?php
require_once __DIR__ . '/../cofd/bootstrap.php';
require_once __DIR__ . '/../admin/plugin/pay/ccywm.php';
require_once __DIR__ . '/../cofd/functions.php';
$web = encrypt($arr[0], 'D', DG_PAY_KEY);
$id_y = encrypt($arr[1], 'D', DG_PAY_KEY);
$key_y = encrypt($arr[2], 'D', DG_PAY_KEY);
$epay_config = array();
$epay_config['apiurl'] = $web;
$epay_config['pid'] = $id_y;
$epay_config['key'] = $key_y;
