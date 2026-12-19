<?php
/**
 * 收件箱全部已读（H-01 / H-07）
 * POST /user/api_inbox_read.php  body: token=...
 * 效果：unread 全部清零 + 未读提及标记已读
 */
require_once __DIR__ . '/../cofd/bootstrap.php';
require_once __DIR__ . '/../cofd/common.php';
require_once __DIR__ . '/../cofd/unread.php';

if (!isset($_SERVER['REQUEST_METHOD']) || strtoupper($_SERVER['REQUEST_METHOD']) !== 'POST') {
    dg_json_response(array('type' => 'error', 'message' => '非法请求'), 405);
}
dg_require_post_raw_token();
$sess = dg_require_user_api();
$ok = dg_unread_mark_all($conn, (string)$sess['uid']);
dg_log('inbox', $ok ? 'inbox_mark_all_read' : 'inbox_mark_all_failed', array('uid' => (string)$sess['uid']));
dg_json_response(array('type' => $ok ? 'success' : 'error', 'message' => $ok ? '已全部标记为已读' : '操作失败，请稍后重试'));
