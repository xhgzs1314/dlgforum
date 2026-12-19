<?php
/**
 * 用户登录（N-01/N-05/N-07/G-06）
 * - 支持 password_hash 校验，旧明文数据校验成功后自动升级为哈希
 * - 登录成功写 HMAC 签名 HttpOnly/Secure/SameSite=Lax Cookie（dg_user）
 */
require_once __DIR__ . '/../cofd/bootstrap.php';
require_once __DIR__ . '/../cofd/common.php';

if (!isset($_SERVER['REQUEST_METHOD']) || strtoupper($_SERVER['REQUEST_METHOD']) !== 'POST') {
    http_response_code(405);
    exit;
}
$auth_token = isset($_POST['token']) ? $_POST['token'] : '';
if (!dg_check_token($auth_token)) {
    dg_log('auth', 'user_login_bad_token');
    http_response_code(403);
    echo "<script>alert('请求校验失败，请刷新重试');location='./lgreg.php';</script>";
    exit;
}
$user = isset($_POST['account2']) ? trim((string)$_POST['account2']) : (isset($_POST['account']) ? trim((string)$_POST['account']) : '');
$pass = isset($_POST['password2']) ? (string)$_POST['password2'] : (isset($_POST['password']) ? (string)$_POST['password'] : '');
if ($user === '' || $pass === '') {
    echo "<script>alert('账号或密码不能为空');location='./lgreg.php';</script>";
    exit;
}
$stmt = $conn->prepare("SELECT id, uname, tximg, password FROM user WHERE username = ? LIMIT 1");
$stmt->bind_param('s', $user);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();
$stmt->close();
$ok = false;
if ($row && dg_verify_password($pass, $row['password'])) {
    $ok = true;
    if (!dg_password_is_hashed($row['password'])) {
        $hash = dg_password_hash($pass);
        $up = $conn->prepare("UPDATE user SET password = ? WHERE id = ?");
        $up->bind_param('ss', $hash, $row['id']);
        $up->execute();
        $up->close();
    }
}
// L-03：封禁/踢出账号拒绝登录（保留内容，不物理删除用户）
if ($ok) {
    $ban = dg_user_ban_status($conn, (string)$row['id']);
    if ($ban) {
        dg_log('auth', 'user_login_banned', array('uid' => (string)$row['id'], 'kind' => $ban['kind']));
        echo "<script>alert('账号已被" . ($ban['kind'] === 'kick' ? '踢出' : '封禁') . "，请联系管理员');location='./lgreg.php';</script>";
        $ok = false;
    }
}
if ($ok) {
    $userId = (string)$row['id'];
    $userName = (string)$row['uname'];
    $tximg = (string)$row['tximg'];
    $userColor = dg_role_color_for($conn, $userId);
    dg_login_user($userId);
    dg_log('auth', 'user_login_success', array('uid' => $userId));
    if (!headers_sent()) {
        header('Content-Type: text/html; charset=utf-8');
    }
    echo "<script>";
    echo "sessionStorage.setItem('user', " . dg_js($userId) . ");";
    echo "sessionStorage.setItem('user_nm', " . dg_js($userName) . ");";
    echo "sessionStorage.setItem('sspng', " . dg_js($tximg) . ");";
    echo "sessionStorage.setItem('user_color', " . dg_js($userColor) . ");";
    echo "location='./index.php';";
    echo "</script>";
} else {
    dg_log('auth', 'user_login_failed', array('account' => $user));
    echo "<script>alert('账号或密码错误!');location='./lgreg.php';</script>";
}
$conn->close();
