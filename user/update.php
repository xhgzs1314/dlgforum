<?php
/**
 * 更新个人资料（N-01/N-02）
 */
require_once __DIR__ . '/../cofd/bootstrap.php';
require_once __DIR__ . '/../cofd/safetp.php';
require_once __DIR__ . '/../cofd/common.php';

dg_require_post_raw_token();

$sess = dg_user_session();
$uid = (string)$sess['uid'];
$updateFields = array();
$params = array();
$types = '';
if (isset($_POST['tximg']) && !empty($_POST['tximg'])) {
    $val = (string)$_POST['tximg'];
    if (strlen($val) > 200) {
        $val = substr($val, 0, 200);
    }
    $updateFields[] = "tximg = ?";
    $params[] = $val;
    $types .= 's';
}
if (isset($_POST['uname']) && !empty($_POST['uname'])) {
    $val = trim((string)$_POST['uname']);
    if (mb_strlen($val) > 20) {
        $val = mb_substr($val, 0, 20);
    }
    $updateFields[] = "uname = ?";
    $params[] = $val;
    $types .= 's';
}
if (isset($_POST['bdmail']) && !empty($_POST['bdmail'])) {
    $val = trim((string)$_POST['bdmail']);
    if (!filter_var($val, FILTER_VALIDATE_EMAIL)) {
        echo "<script>alert('邮箱格式不正确');window.location.href='../user/';</script>";
        exit;
    }
    $updateFields[] = "bdmail = ?";
    $params[] = $val;
    $types .= 's';
}
if (isset($_POST['signature']) && !empty($_POST['signature'])) {
    $val = (string)$_POST['signature'];
    if (mb_strlen($val) > 100) {
        $val = mb_substr($val, 0, 100);
    }
    $updateFields[] = "signature = ?";
    $params[] = $val;
    $types .= 's';
}
if (empty($updateFields)) {
    echo "<script>alert('没有要修改的内容');window.location.href='../user/';</script>";
    exit;
}
$sql = "UPDATE user SET " . implode(', ', $updateFields) . " WHERE id = ?";
$params[] = $uid;
$types .= 's';
$stmt = $conn->prepare($sql);
if ($stmt === false) {
    dg_log('db', 'update_user_prepare_failed', array('error' => $conn->error));
    die('服务器繁忙，请稍后重试');
}
$stmt->bind_param($types, ...$params);
$result = $stmt->execute();
$stmt->close();
if ($result) {
    dg_log('content', 'user_profile_updated', array('uid' => $uid));
    if (isset($_POST['tximg'])) {
        echo "<script>sessionStorage.setItem('sspng', " . dg_js((string)$_POST['tximg']) . ");</script>";
    }
    if (isset($_POST['uname']) && !empty($_POST['uname'])) {
        echo "<script>sessionStorage.setItem('user_nm', " . dg_js((string)$_POST['uname']) . ");</script>";
    }
    echo "<script>alert('✨ 仙籍更新成功！');window.location.href='../user/';</script>";
} else {
    echo "<script>alert('更新失败，请重试');window.location.href='../user/';</script>";
}
$conn->close();
exit;
