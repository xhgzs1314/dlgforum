<?php
/**
 * 保存成员角色分配（G-01）：默认角色忽略（人人自动持有）
 */
require_once dirname(__DIR__, 2) . '/cofd/admin_guard.php';
dg_require_admin_perm('admin.roles');

header("content-type:text/html;charset=utf-8");
require('../../cofd/common.php');

$uid = trim((string)$_POST['user_id']);
if ($uid === '') {
    echo "<script>alert('缺少用户');location='../userrole.php';</script>";
    exit;
}
$uchk = $conn->prepare("SELECT 1 FROM user WHERE id = ? LIMIT 1");
$uchk->bind_param('s', $uid);
$uchk->execute();
$exists = $uchk->get_result()->num_rows > 0;
$uchk->close();
if (!$exists) {
    echo "<script>alert('用户不存在');location='../userrole.php';</script>";
    exit;
}

// 合法角色（排除默认角色与不存在的角色）
$roleIds = array();
$rolesIn = isset($_POST['roles']) && is_array($_POST['roles']) ? $_POST['roles'] : array();
if (count($rolesIn)) {
    $marks = implode(',', array_fill(0, count($rolesIn), '?'));
    $types = str_repeat('i', count($rolesIn));
    $stmt = $conn->prepare("SELECT id, is_default FROM role WHERE id IN ($marks)");
    $refs = array();
    $refs[] = &$types;
    foreach ($rolesIn as $k => $v) {
        $rolesIn[$k] = (int)$v;
        $refs[] = &$rolesIn[$k];
    }
    call_user_func_array(array($stmt, 'bind_param'), $refs);
    $stmt->execute();
    $res = $stmt->get_result();
    while ($r = $res->fetch_assoc()) {
        if (empty($r['is_default'])) {
            $roleIds[] = (int)$r['id'];
        }
    }
    $stmt->close();
}

$oldRoleIds = array();
$oldStmt = $conn->prepare("SELECT role_id FROM user_role WHERE user_id = ?");
$oldStmt->bind_param('s', $uid);
$oldStmt->execute();
$oldRes = $oldStmt->get_result();
while ($rr = $oldRes->fetch_assoc()) {
    $oldRoleIds[] = (int)$rr['role_id'];
}
$oldStmt->close();
$del = $conn->prepare("DELETE FROM user_role WHERE user_id = ?");
$del->bind_param('s', $uid);
$del->execute();
$del->close();
if (count($roleIds)) {
    $ins = $conn->prepare("INSERT IGNORE INTO user_role (user_id, role_id) VALUES (?, ?)");
    foreach ($roleIds as $rid) {
        $ins->bind_param('si', $uid, $rid);
        $ins->execute();
    }
    $ins->close();
}

dg_log('admin', 'userrole_saved', array('uid' => $uid, 'roles' => $roleIds));
dg_audit('user.roles', 'user', $uid, array('roles' => $oldRoleIds), array('roles' => $roleIds));
echo "<script>alert('OK：已保存 " . count($roleIds) . " 个附加角色');location='../userrole.php?search=" . rawurlencode($uid) . "';</script>";
$conn->close();
