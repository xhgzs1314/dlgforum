<?php
/**
 * 删除分类/板块（IA-01）
 * - 分类：存在下属板块时拒绝删除（需先移走或删除板块）
 * - 板块：直接删除，同时清理板块权限覆盖行（G-01）
 */
require_once dirname(__DIR__, 1) . '/cofd/admin_guard.php';
dg_require_admin_perm('admin.boards');

header("Content-type:text/html;charset=utf-8");
include("../cofd/locokie.php");
include("../cofd/common.php");
$dellkey = isset($_GET['delkey']) ? trim((string)$_GET['delkey']) : '';
if ($dellkey === "") {
    die("删除的值不可为空");
}

$type = 'board';
$oldClass = null;
if (dg_post_class_supports_tree($conn)) {
    $tstmt = $conn->prepare("SELECT * FROM post_class WHERE id = ? LIMIT 1");
    $tstmt->bind_param('s', $dellkey);
    $tstmt->execute();
    $trow = $tstmt->get_result()->fetch_assoc();
    $tstmt->close();
    if (!$trow) {
        echo "<script>alert('没有找到！');location='classlist.php';</script>";
        exit;
    }
    $oldClass = $trow;
    $type = (string)$trow['type'];
} else {
    $tstmt = $conn->prepare("SELECT * FROM post_class WHERE id = ? LIMIT 1");
    if ($tstmt) {
        $tstmt->bind_param('s', $dellkey);
        $tstmt->execute();
        $oldClass = $tstmt->get_result()->fetch_assoc();
        $tstmt->close();
    }
}

if ($type === 'category') {
    $cstmt = $conn->prepare("SELECT COUNT(*) AS n FROM post_class WHERE parent_id = ?");
    $cstmt->bind_param('s', $dellkey);
    $cstmt->execute();
    $crow = $cstmt->get_result()->fetch_assoc();
    $cstmt->close();
    if ((int)$crow['n'] > 0) {
        echo "<script>alert('该分类下还有 " . (int)$crow['n'] . " 个板块，请先移动或删除它们');location='classlist.php';</script>";
        exit;
    }
}

$stmt = $conn->prepare("DELETE FROM post_class WHERE id = ?");
$stmt->bind_param('s', $dellkey);
if ($stmt->execute()) {
    if (dg_table_has_column($conn, 'board_overwrite', 'board_id')) {
        $ow = $conn->prepare("DELETE FROM board_overwrite WHERE board_id = ?");
        $ow->bind_param('s', $dellkey);
        $ow->execute();
        $ow->close();
    }
    dg_log('admin', 'class_deleted', array('id' => $dellkey, 'type' => $type));
    dg_audit('board.delete', 'board', $dellkey, $oldClass ?: array('id' => $dellkey, 'type' => $type), null);
    echo "<script>alert('删除成功');location='classlist.php';</script>";
} else {
    echo "<script>alert('没有找到！');location='classlist.php';</script>";
}
$stmt->close();
$conn->close();
