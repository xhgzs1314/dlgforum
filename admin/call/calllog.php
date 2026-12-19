<?php
/**
 * 后台登录（G-06/G-07/N-05/N-07）
 * - password_hash 校验，旧明文自动升级
 * - 登录成功签发 HMAC 签名 HttpOnly Cookie（dg_admin）
 * - 首次登录 / 初始口令（must_change_pw=1）强制跳转改密页
 */
require_once dirname(__DIR__, 2) . '/cofd/bootstrap.php';
require_once dirname(__DIR__, 2) . '/cofd/common.php';

if (!isset($_SERVER['REQUEST_METHOD']) || strtoupper($_SERVER['REQUEST_METHOD']) !== 'POST') {
    http_response_code(405);
    exit;
}
$token = isset($_POST['token']) ? $_POST['token'] : '';
if (!dg_check_token($token)) {
    dg_log('auth', 'admin_login_bad_token');
    http_response_code(403);
    echo "<script>alert('请求校验失败');location='../login.php';</script>";
    exit;
}
$user = isset($_POST['username']) ? trim((string)$_POST['username']) : '';
$pass = isset($_POST['password']) ? (string)$_POST['password'] : '';
if ($user === '' || $pass === '') {
    echo "<script>alert('账号或密码不能为空');location='../login.php';</script>";
    exit;
}
$stmt = $conn->prepare("SELECT username, password, COALESCE(must_change_pw, 0) AS must_change_pw FROM users WHERE username = ? LIMIT 1");
$stmt->bind_param('s', $user);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();
$stmt->close();
$ok = false;
if ($row && dg_verify_password($pass, $row['password'])) {
    $ok = true;
    if (!dg_password_is_hashed($row['password'])) {
        $hash = dg_password_hash($pass);
        $up = $conn->prepare("UPDATE users SET password = ? WHERE username = ?");
        $up->bind_param('ss', $hash, $row['username']);
        $up->execute();
        $up->close();
    }
}
if ($ok) {
    $username = (string)$row['username'];
    $mustChange = !empty($row['must_change_pw']);
    dg_login_admin($username, $mustChange);
    dg_log('auth', 'admin_login_success', array('username' => $username, 'must_change' => $mustChange ? 1 : 0));
    dg_audit('admin.login', 'admin', $username, null, array('must_change' => $mustChange ? 1 : 0), 'admin:' . $username);
    if (!headers_sent()) {
        header('Content-Type: text/html; charset=utf-8');
    }
    echo "<script>";
    echo "sessionStorage.setItem('users', " . dg_js($username) . ");";
    if ($mustChange) {
        echo "location='../gapwp.php?force=1';";
    } else {
        echo "location='../index.php';";
    }
    echo "</script>";
} else {
    dg_log('auth', 'admin_login_failed', array('username' => $user));
    dg_audit('admin.login_failed', 'admin', $user, null, array('username' => $user), 'admin:' . $user);
    echo "<script>alert('管理员账号或密码错误!');location='../login.php';</script>";
}
$conn->close();
