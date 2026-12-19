<?php
require_once dirname(__DIR__, 2) . '/cofd/admin_guard.php';

header("Content-type:text/html;charset=utf-8");
require('../../cofd/common.php');
$id = isset($_GET['id']) ? (string)$_GET['id'] : '';
$name = isset($_POST['name']) ? (string)$_POST['name'] : '';
$jl = isset($_POST['jl']) ? (string)$_POST['jl'] : '';
$dx = isset($_POST['fsdx']) ? $_POST['fsdx'] : [];
if (is_array($dx) && count($dx) > 0) {
    $text = implode('|', array_map('strval', $dx));
} else {
    $text = '';
}
$stmt = $conn->prepare("SELECT id, title, content, user_for FROM mail WHERE id = ? LIMIT 1");
$stmt->bind_param('s', $id);
$stmt->execute();
$oldMail = $stmt->get_result()->fetch_assoc();
$stmt->close();
if ($oldMail) {
    $stmt = $conn->prepare("UPDATE mail SET title = ?, content = ?, user_for = ? WHERE id = ?");
    $stmt->bind_param('ssss', $name, $jl, $text, $id);
    if ($stmt->execute()) {
        $stmt->close();
        dg_log('audit', 'admin_mail_updated', array('mail_id' => $id));
        dg_audit('mail.update', 'mail', $id, array('title' => $oldMail['title'], 'content' => $oldMail['content'], 'user_for' => $oldMail['user_for']), array('title' => $name, 'content' => $jl, 'user_for' => $text));
        echo "<script>alert('OK');location='../dl.php?mno=gg';</script>";
    } else {
        $stmt->close();
        echo "<script>alert('更新失败');location='../dl.php?mno=gg';</script>";
    }
} else {
    echo "<script>alert('ERROR');location='../dl.php?mno=gg';</script>";
}
?>