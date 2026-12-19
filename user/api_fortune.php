<?php
/**
 * 今日运势接口（本地自持，取代原第三方星座接口）
 * GET /user/api_fortune.php?date=Y-m-d
 * → {"type":"success","data":{...}}
 *
 * 需登录；date 可选，缺省为今天，仅接受今天前后一年内的合法日期。
 */
require_once __DIR__ . '/../cofd/bootstrap.php';
require_once __DIR__ . '/../cofd/common.php';
require_once __DIR__ . '/../cofd/fortune.php';

$sess = dg_require_user_api();
$uid = (string)$sess['uid'];

$date = isset($_GET['date']) ? trim((string)$_GET['date']) : date('Y-m-d');
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
    dg_json_response(array('type' => 'error', 'message' => '日期格式无效'), 400);
}
$parts = explode('-', $date);
if (!checkdate((int)$parts[1], (int)$parts[2], (int)$parts[0])) {
    dg_json_response(array('type' => 'error', 'message' => '日期无效'), 400);
}
$ts = strtotime($date . ' 00:00:00');
if ($ts === false || abs($ts - time()) > 366 * 86400) {
    dg_json_response(array('type' => 'error', 'message' => '日期超出可查询范围'), 400);
}

dg_json_response(array(
    'type' => 'success',
    'data' => fortune_build($date, $uid),
));
