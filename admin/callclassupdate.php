<?php
/**
 * 更新分类/板块（IA-01）：名称/描述/等级/父级/slug/排序
 */
require_once dirname(__DIR__, 1) . '/cofd/admin_guard.php';
dg_require_admin_perm('admin.boards');

header("Content-type:text/html;charset=utf-8");
include("../cofd/locokie.php");
require('../cofd/common.php');

$id = isset($_GET['id']) ? trim((string)$_GET['id']) : '';
$name = trim((string)$_POST['name']);
$jl = trim((string)$_POST['jl']);
$jld = trim((string)$_POST['jld']);
$parentId = isset($_POST['parent_id']) ? trim((string)$_POST['parent_id']) : '';
$slugIn = isset($_POST['slug']) ? strtolower(trim((string)$_POST['slug'])) : '';
$position = isset($_POST['position']) ? (int)$_POST['position'] : 0;

if ($id === '' || $name === '') {
    echo "<script>alert('参数不完整');location='classlist.php';</script>";
    exit;
}

$supportsTree = dg_post_class_supports_tree($conn);
$type = 'board';
if ($supportsTree) {
    $tstmt = $conn->prepare("SELECT type FROM post_class WHERE id = ? LIMIT 1");
    $tstmt->bind_param('s', $id);
    $tstmt->execute();
    $trow = $tstmt->get_result()->fetch_assoc();
    $tstmt->close();
    $type = $trow ? (string)$trow['type'] : 'board';
}
if (!$supportsTree || $type === 'category') {
    $parentId = '';
    $jld = '0';
}
if (!preg_match('/^\d+$/', $jld)) {
    echo "<script>alert('等级限制必须是不小于 0 的整数');location='classlist.php';</script>";
    exit;
}

// 父级校验：必须为存在的分类，且不能指向自身
if ($parentId !== '') {
    if ($parentId === $id) {
        echo "<script>alert('所属分类不能是自身');location='classlist.php';</script>";
        exit;
    }
    $pstmt = $conn->prepare("SELECT 1 FROM post_class WHERE id = ? AND type = 'category' LIMIT 1");
    $pstmt->bind_param('s', $parentId);
    $pstmt->execute();
    $parentOk = $pstmt->get_result()->num_rows > 0;
    $pstmt->close();
    if (!$parentOk) {
        echo "<script>alert('所属分类不存在');location='classlist.php';</script>";
        exit;
    }
}

// slug：显式 > 现值 > 名称推导 > id 兜底；需唯一（排除自身）
if ($slugIn !== '' && !dg_slug_valid($slugIn)) {
    echo "<script>alert('slug 只能使用小写字母、数字和连字符，且以字母开头');location='classlist.php';</script>";
    exit;
}
$stmt = $conn->prepare("SELECT * FROM post_class WHERE id = ? LIMIT 1");
$stmt->bind_param('s', $id);
$stmt->execute();
$cur = $stmt->get_result()->fetch_assoc();
$stmt->close();
if (!$cur) {
    echo "<script>alert('没有找到该条目');location='classlist.php';</script>";
    exit;
}
if ($slugIn === '') {
    $slugIn = dg_slug_from_name($name);
}
$slugFinal = $slugIn !== '' ? $slugIn : (string)$cur['slug'];
if ($slugFinal === '') {
    $slugFinal = $id;
}
if ($slugFinal !== (string)$cur['slug']) {
    $uchk = $conn->prepare("SELECT 1 FROM post_class WHERE slug = ? AND id <> ? LIMIT 1");
    $uchk->bind_param('ss', $slugFinal, $id);
    $uchk->execute();
    $slugTaken = $uchk->get_result()->num_rows > 0;
    $uchk->close();
    if ($slugTaken) {
        echo "<script>alert('slug 已被其它分类/板块占用：" . dg_e($slugFinal) . "');location='classlist.php';</script>";
        exit;
    }
}

if ($supportsTree) {
    $stmt = $conn->prepare("UPDATE post_class SET names=?, describeion=?, levels=?, parent_id=?, slug=?, position=? WHERE id=?");
    $stmt->bind_param("sssssis", $name, $jl, $jld, $parentId, $slugFinal, $position, $id);
} else {
    $stmt = $conn->prepare("UPDATE post_class SET names=?, describeion=?, levels=? WHERE id=?");
    $stmt->bind_param("ssss", $name, $jl, $jld, $id);
}

if ($stmt->execute()) {
    dg_log('admin', 'class_updated', array('id' => $id, 'name' => $name, 'slug' => $slugFinal, 'parent' => $parentId, 'position' => $position));
    dg_audit('board.update', 'board', $id, $cur, array('names' => $name, 'describeion' => $jl, 'levels' => $jld, 'parent_id' => $parentId, 'slug' => $slugFinal, 'position' => $position));
    echo "<script>alert('OK');location='classlist.php';</script>";
} else {
    dg_log('admin', 'class_update_failed', array('id' => $id, 'error' => $stmt->error));
    echo "<script>alert('失败：" . dg_e($stmt->error) . "');location='classlist.php';</script>";
}
$stmt->close();
$conn->close();
