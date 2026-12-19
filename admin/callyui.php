<?php
require_once dirname(__DIR__, 1) . '/cofd/admin_guard.php';

header("Content-type:text/html;charset=utf-8");
include("../cofd/locokie.php");
require('../cofd/common.php');
require_once __DIR__ . '/../cofd/tags.php';
$id = isset($_GET['id']) ? (string)$_GET['id'] : '';
$name = isset($_POST['name']) ? (string)$_POST['name'] : '';
$jl = isset($_POST['jl']) ? (string)$_POST['jl'] : '';
$tagIds = dg_tags_validate_ids($conn, isset($_POST['tag_ids']) ? $_POST['tag_ids'] : array(), 5);
if ($tagIds['invalid'] || $tagIds['too_many']) {
    echo "<script>alert('标签不存在或最多选择 5 个');location='keylist.php';</script>";
    exit;
}
$stmt = $conn->prepare("SELECT id, phead, pbody, class, fromer FROM post WHERE id = ? LIMIT 1");
$stmt->bind_param('s', $id);
$stmt->execute();
$oldPost = $stmt->get_result()->fetch_assoc();
$stmt->close();
if ($oldPost) {
    $stmt = $conn->prepare("UPDATE post SET phead = ?, pbody = ? WHERE id = ?");
    $stmt->bind_param('sss', $name, $jl, $id);
    if ($stmt->execute()) {
        $stmt->close();
        $oldTags = array();
        foreach (dg_post_tags($conn, $id) as $pt) $oldTags[] = (int)$pt['id'];
        $newTags = dg_post_tags_set($conn, $id, $tagIds['valid']);
        dg_log('audit', 'admin_post_updated', array('post_id' => $id));
        dg_audit('post.update', 'post', $id,
            array('phead' => $oldPost['phead'], 'pbody' => $oldPost['pbody'], 'tag_ids' => $oldTags),
            array('phead' => $name, 'pbody' => $jl, 'tag_ids' => $newTags));
        echo "<script>alert('OK');location='keylist.php';</script>";
    } else {
        $stmt->close();
        echo "<script>alert('更新失败');location='keylist.php';</script>";
    }
} else {
    echo "<script>alert('ERROR');location='keylist.php';</script>";
}
?>