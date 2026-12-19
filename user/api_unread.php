<?php
/**
 * 未读徽章计数（H-01）
 * GET /user/api_unread.php → {"type":"success","post":n,"mention":n,"total":n}
 */
require_once __DIR__ . '/../cofd/bootstrap.php';
require_once __DIR__ . '/../cofd/common.php';
require_once __DIR__ . '/../cofd/unread.php';

$sess = dg_require_user_api();
$badges = dg_unread_badges($conn, (string)$sess['uid']);
dg_json_response(array(
    'type' => 'success',
    'post' => (int)$badges['post'],
    'mention' => (int)$badges['mention'],
    'total' => (int)$badges['total'],
));
