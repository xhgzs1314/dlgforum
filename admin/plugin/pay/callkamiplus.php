<?php
require_once dirname(__DIR__, 3) . '/cofd/admin_guard.php';

require '../../../cofd/common.php';
$delkey = isset($_GET['dellkey']) ? trim((string)$_GET['dellkey']) : '';
$km = isset($_POST['kmil']) ? (string)$_POST['kmil'] : '';
$lines = explode("\n", $km);
$ok = true;
foreach ($lines as $line) {
    $line = trim($line);
    if ($line === '') {
        continue;
    }
    $stmt = $conn->prepare("INSERT INTO kami (km, gs) VALUES (?, ?)");
    $stmt->bind_param('ss', $line, $delkey);
    if (!$stmt->execute()) {
        $ok = false;
    }
    $stmt->close();
}
$target = './kami.php?delkey=' . urlencode($delkey);
if ($ok) {
    echo "<script>alert('OK'); location='" . $target . "';</script>";
} else {
    echo "<script>alert('失败'); location='" . $target . "';</script>";
}
$conn->close();