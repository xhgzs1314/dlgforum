<?php
/**
 * 创建分类/板块（IA-01）
 * POST: type(category|board) / title / zygg(描述) / level / parent_id / slug / position
 */
require_once dirname(__DIR__, 2) . '/cofd/admin_guard.php';
dg_require_admin_perm('admin.boards');

header("content-type:text/html;charset=utf-8");
require('../../cofd/common.php');

function generateUniqueId($conn, $length = 7)
{
    $characters = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $id = '';
    do {
        $id = '';
        for ($i = 0; $i < $length; $i++) {
            $id .= $characters[rand(0, strlen($characters) - 1)];
        }
        $result = $conn->prepare("SELECT 1 FROM post_class WHERE id = ?");
        $result->bind_param("s", $id);
        $result->execute();
        $result->store_result();
        $result->free_result();
        if ($result !== false && $result->num_rows > 0) {
            $id = '';
        } else {
            break;
        }
    } while ($id === '');
    return $id;
}

function classgg_slug_unique($conn, $slug, $selfId = '')
{
    $stmt = $conn->prepare("SELECT 1 FROM post_class WHERE slug = ? AND id <> ? LIMIT 1");
    $stmt->bind_param('ss', $slug, $selfId);
    $stmt->execute();
    $used = $stmt->get_result()->num_rows > 0;
    $stmt->close();
    return !$used;
}

$type = isset($_POST['type']) && $_POST['type'] === 'category' ? 'category' : 'board';
$sqm = trim((string)$_POST['title']);
$bdwz = trim((string)$_POST['zygg']);
$level = trim((string)$_POST['level']);
$parentId = isset($_POST['parent_id']) ? trim((string)$_POST['parent_id']) : '';
$slugIn = isset($_POST['slug']) ? strtolower(trim((string)$_POST['slug'])) : '';
$position = isset($_POST['position']) ? (int)$_POST['position'] : 0;

if ($sqm === '' || $bdwz === '') {
    echo "<script>alert('名称与描述都要填！');location='../classlist.php';</script>";
    exit;
}
if ($type === 'board') {
    if ($level === '' || !preg_match('/^\d+$/', $level)) {
        echo "<script>alert('等级限制必须是不小于 0 的整数');location='../classlist.php';</script>";
        exit;
    }
} else {
    $level = '0';
    $parentId = '';
}

$supportsTree = dg_post_class_supports_tree($conn);
if (!$supportsTree) {
    $type = 'board';
    $parentId = '';
}

// 校验父级必须为存在的分类
if ($parentId !== '') {
    $pstmt = $conn->prepare("SELECT 1 FROM post_class WHERE id = ? AND type = 'category' LIMIT 1");
    $pstmt->bind_param('s', $parentId);
    $pstmt->execute();
    $parentOk = $pstmt->get_result()->num_rows > 0;
    $pstmt->close();
    if (!$parentOk) {
        echo "<script>alert('所属分类不存在');location='../classlist.php';</script>";
        exit;
    }
}

$wbbi = generateUniqueId($conn);

// slug：显式 > 名称推导 > id 兜底（保证唯一）
if ($slugIn !== '' && !dg_slug_valid($slugIn)) {
    echo "<script>alert('slug 只能使用小写字母、数字和连字符，且以字母开头');location='../classlist.php';</script>";
    exit;
}
if ($slugIn === '') {
    $slugIn = dg_slug_from_name($sqm);
}
$slugFinal = $slugIn;
if ($slugFinal === '' || !classgg_slug_unique($conn, $slugFinal)) {
    $slugFinal = $wbbi;
    while (!classgg_slug_unique($conn, $slugFinal)) {
        $wbbi = generateUniqueId($conn);
        $slugFinal = $wbbi;
    }
}

$stmt = $conn->prepare("INSERT INTO post_class (names, describeion, id, levels, type, parent_id, slug, position) VALUES (?,?,?,?,?,?,?,?)");
$stmt->bind_param("sssssssi", $sqm, $bdwz, $wbbi, $level, $type, $parentId, $slugFinal, $position);
if ($stmt->execute()) {
    dg_log('admin', 'class_created', array('id' => $wbbi, 'type' => $type, 'name' => $sqm, 'slug' => $slugFinal));
    dg_audit('board.create', 'board', $wbbi, null, array('type' => $type, 'name' => $sqm, 'slug' => $slugFinal, 'parent_id' => $parentId, 'level' => $level, 'position' => $position));
    echo "<script>alert('OK');location='../classlist.php';</script>";
} else {
    dg_log('admin', 'class_create_failed', array('error' => $stmt->error));
    echo "<script>alert('失败：" . dg_e($stmt->error) . "');location='../classlist.php';</script>";
}
$stmt->close();
$conn->close();
