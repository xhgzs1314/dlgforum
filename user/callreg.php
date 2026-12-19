<?php
/**
 * 用户注册（N-01/N-02/N-05）
 * - 全部参数化 SQL，密码使用 password_hash 存储
 * - 兼容前端提交 account/account2、password/password2
 */
require_once __DIR__ . '/../cofd/bootstrap.php';
require_once __DIR__ . '/../cofd/common.php';

if (!isset($_SERVER['REQUEST_METHOD']) || strtoupper($_SERVER['REQUEST_METHOD']) !== 'POST') {
    http_response_code(405);
    exit;
}
$auth_token = isset($_POST['token']) ? $_POST['token'] : '';
if (!dg_check_token($auth_token)) {
    http_response_code(403);
    echo "<script>alert('请求校验失败，请刷新重试');location='./lgreg.php';</script>";
    exit;
}
$user_name = isset($_POST['account']) ? trim((string)$_POST['account']) : (isset($_POST['account2']) ? trim((string)$_POST['account2']) : '');
$pass_word = isset($_POST['password']) ? (string)$_POST['password'] : (isset($_POST['password2']) ? (string)$_POST['password2'] : '');
$mail = isset($_POST['mail']) ? trim((string)$_POST['mail']) : '';
if ($user_name === '' || $pass_word === '') {
    echo "<script>alert('缺少必要的参数');location='./lgreg.php';</script>";
    exit;
}
if (!preg_match('/^[A-Za-z0-9_\-\x{4e00}-\x{9fa5}]{3,30}$/u', $user_name)) {
    echo "<script>alert('账号格式不合法（3~30 位字母/数字/下划线/中文）');location='./lgreg.php';</script>";
    exit;
}
if (strlen($pass_word) < 6) {
    echo "<script>alert('密码至少 6 位');location='./lgreg.php';</script>";
    exit;
}
if ($mail !== '' && !filter_var($mail, FILTER_VALIDATE_EMAIL)) {
    echo "<script>alert('邮箱格式不正确');location='./lgreg.php';</script>";
    exit;
}

// 检查账号是否已存在
$chk = $conn->prepare("SELECT id FROM user WHERE username = ? LIMIT 1");
$chk->bind_param('s', $user_name);
$chk->execute();
if ($chk->get_result()->num_rows > 0) {
    $chk->close();
    echo "<script>alert('该账号已被注册');location='./lgreg.php';</script>";
    exit;
}
$chk->close();

function generateUniqueUserId($conn, $length = 7)
{
    do {
        $id = (string)random_int((int)str_pad('1', $length, '0'), (int)str_pad('9', $length, '9'));
        $stmt = $conn->prepare("SELECT 1 FROM user WHERE id = ? LIMIT 1");
        $stmt->bind_param('s', $id);
        $stmt->execute();
        $exists = $stmt->get_result()->num_rows > 0;
        $stmt->close();
    } while ($exists);
    return $id;
}

$id = generateUniqueUserId($conn);
$uname = '用户' . $id;
$imgurl = '/ast/photo/logo.png';
$hashed = dg_password_hash($pass_word);
$qddate = date('Y-m-d');
$spkcin = 0;
$insert = $conn->prepare("INSERT INTO user (id, username, password, tximg, uname, spkcin, qddate, bdmail) VALUES (?,?,?,?,?,?,?,?)");
$insert->bind_param('sssssiss', $id, $user_name, $hashed, $imgurl, $uname, $spkcin, $qddate, $mail);
if ($insert->execute()) {
    $insert->close();
    dg_log('auth', 'user_register_success', array('uid' => $id, 'username' => $user_name));
    $conn->close();
    echo "<script>alert('账号注册成功'); location.href = './lgreg.php';</script>";
    exit;
}
$insert->close();
dg_log('auth', 'user_register_failed', array('username' => $user_name));
$conn->close();
echo "<script>alert('注册失败，请稍后重试');location='./lgreg.php';</script>";
