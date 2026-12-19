<?php
/**
 * L-02：审核工作台批量处置处理器
 * POST tab / action / ids[]，按白名单逐条写入审计后回跳工作台。
 */
require_once dirname(__DIR__, 2) . '/cofd/admin_guard.php';
dg_require_admin_perm('admin.posts');

header('content-type:text/html;charset=utf-8');
require('../../cofd/common.php');

$tab = isset($_POST['tab']) ? trim((string)$_POST['tab']) : 'post';
$action = isset($_POST['action']) ? trim((string)$_POST['action']) : '';
$status = isset($_POST['status']) ? trim((string)$_POST['status']) : 'pending';
$ids = isset($_POST['ids']) && is_array($_POST['ids']) ? $_POST['ids'] : array();
$actor = 'admin:' . (string)(dg_admin_session()['u'] ?? 'admin');

$result = dg_moderation_apply($conn, $tab, $action, $ids, $actor);
dg_log('moderation', 'batch_apply', array('tab' => $tab, 'action' => $action, 'ok' => $result['ok'], 'fail' => $result['fail']));
$back = '../moderation.php?tab=' . rawurlencode($tab) . '&status=' . rawurlencode($status)
    . '&done=' . $result['ok'] . '&fail=' . $result['fail'];
echo "<script>alert('已处理 " . (int)$result['ok'] . " 条，失败 " . (int)$result['fail'] . " 条');location='" . $back . "';</script>";
