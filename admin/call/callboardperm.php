<?php
/**
 * 保存板块权限覆盖矩阵（G-01）：重置该板块 board_overwrite 行；「继承」= 不落行
 */
require_once dirname(__DIR__, 2) . '/cofd/admin_guard.php';
dg_require_admin_perm('admin.boards');

header("content-type:text/html;charset=utf-8");
require('../../cofd/common.php');

$boardId = trim((string)$_POST['board_id']);
if ($boardId === '') {
    echo "<script>alert('缺少板块');location='../classlist.php';</script>";
    exit;
}
$chk = $conn->prepare("SELECT names FROM post_class WHERE id = ? LIMIT 1");
$chk->bind_param('s', $boardId);
$chk->execute();
$board = $chk->get_result()->fetch_assoc();
$chk->close();
if (!$board) {
    echo "<script>alert('没有找到该板块');location='../classlist.php';</script>";
    exit;
}

$boardCatalog = dg_perm_board_catalog();
$raw = isset($_POST['ow']) && is_array($_POST['ow']) ? $_POST['ow'] : array();

// 收集合法行：roleId(>=0) × boardKey(∈目录) × mode(0/1)
$rows = array();
foreach ($raw as $roleId => $keys) {
    $roleId = (int)$roleId;
    if ($roleId < 0 || !is_array($keys)) {
        continue;
    }
    foreach ($keys as $bkey => $mode) {
        if (!isset($boardCatalog[$bkey])) {
            continue;
        }
        if ($mode === '' || $mode === null) {
            continue; // 继承：不落行
        }
        $mode = (int)$mode;
        if ($mode !== 0 && $mode !== 1) {
            continue;
        }
        $rows[] = array($boardId, $roleId, $bkey, $mode);
    }
}

$oldRows = array();
$oldStmt = $conn->prepare("SELECT role_id, perm_key, mode FROM board_overwrite WHERE board_id = ? ORDER BY role_id ASC, perm_key ASC");
$oldStmt->bind_param('s', $boardId);
$oldStmt->execute();
$oldRes = $oldStmt->get_result();
while ($or = $oldRes->fetch_assoc()) {
    $oldRows[] = array('role_id' => (int)$or['role_id'], 'perm_key' => (string)$or['perm_key'], 'mode' => (int)$or['mode']);
}
$oldStmt->close();
$del = $conn->prepare("DELETE FROM board_overwrite WHERE board_id = ?");
$del->bind_param('s', $boardId);
$del->execute();
$del->close();
if (count($rows)) {
    $ins = $conn->prepare("INSERT INTO board_overwrite (board_id, role_id, perm_key, mode) VALUES (?,?,?,?)");
    foreach ($rows as $r) {
        $ins->bind_param('sisi', $r[0], $r[1], $r[2], $r[3]);
        $ins->execute();
    }
    $ins->close();
}

dg_log('admin', 'boardperm_saved', array('board_id' => $boardId, 'rows' => count($rows)));
dg_audit('board.permissions', 'board', $boardId, array('board' => $board['names'], 'overwrites' => $oldRows), array('board' => $board['names'], 'overwrites' => $rows));
echo "<script>alert('OK：已保存 " . count($rows) . " 条覆盖');location='../classperm.php?skey=" . rawurlencode($boardId) . "';</script>";
$conn->close();
