<?php
require_once dirname(__DIR__, 2) . '/cofd/admin_guard.php';

header("Content-type:text/html;charset=utf-8");
require('../../cofd/common.php');
$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
$title = isset($_POST['title']) ? (string)$_POST['title'] : '';
$nr = isset($_POST['content']) ? (string)$_POST['content'] : '';
$stmt = $conn->prepare("SELECT id FROM dlgglist WHERE id = ? LIMIT 1");
$stmt->bind_param('i', $id);
$stmt->execute();
$exists = $stmt->get_result()->num_rows > 0;
$stmt->close();
if ($exists) {
    $stmt = $conn->prepare("UPDATE dlgglist SET bt = ?, nr = ? WHERE id = ?");
    $stmt->bind_param('ssi', $title, $nr, $id);
    if ($stmt->execute()) {
        $stmt->close();
        echo "success";
    } else {
        $stmt->close();
        echo "error";
    }
} else {
    echo "error";
}
  ?>