<?php
/**
 * 安装执行接口（N-06 / G-06 / N-05）
 * - 仅 POST，校验输入
 * - 事务化执行 inl.sql，任一语句失败回滚并返回 JSON 失败（不再以含 success 字符串作为判据）
 * - 安装成功：随机生成后台初始口令（password_hash 存储，must_change_pw=1）
 *   原子写入 config.php，生成 cofd/secrets.local.php，写入安装锁 cofd/installed.lock
 */
require_once __DIR__ . '/../cofd/bootstrap.php';

header('Content-Type: application/json; charset=utf-8');

function install_fail($message, $status = 400, $extra = array())
{
    http_response_code($status);
    echo json_encode(array_merge(array('success' => false, 'message' => $message), $extra), JSON_UNESCAPED_UNICODE);
    exit;
}

if (!isset($_SERVER['REQUEST_METHOD']) || strtoupper($_SERVER['REQUEST_METHOD']) !== 'POST') {
    install_fail('仅支持 POST 请求', 405);
}
$lock = __DIR__ . '/../cofd/installed.lock';
if (is_file($lock)) {
    dg_log('install', 'install_blocked_locked');
    install_fail('系统已完成安装（检测到安装锁），如需重装请手动删除 cofd/installed.lock 与 install 目录', 403);
}

$dbHost = isset($_POST['dbHost']) ? trim((string)$_POST['dbHost']) : '';
$dbName = isset($_POST['dbName']) ? trim((string)$_POST['dbName']) : '';
$dbUsername = isset($_POST['dbUsername']) ? trim((string)$_POST['dbUsername']) : '';
$dbPassword = isset($_POST['dbPassword']) ? (string)$_POST['dbPassword'] : '';
if ($dbHost === '' || $dbName === '' || $dbUsername === '') {
    install_fail('数据库主机、名称、用户名均不能为空');
}
if (!preg_match('/^[A-Za-z0-9_\-\x{4e00}-\x{9fa5}]{1,64}$/u', $dbName)) {
    install_fail('数据库名称格式不合法');
}

mysqli_report(MYSQLI_REPORT_OFF);
$conn = @new mysqli($dbHost, $dbUsername, $dbPassword, $dbName);
if ($conn->connect_error) {
    dg_log('install', 'db_connect_failed', array('error' => $conn->connect_error));
    install_fail('数据库连接失败：' . $conn->connect_error, 400);
}
$conn->set_charset('utf8mb4');

function install_parse_sql_file($path)
{
    $raw = @file_get_contents($path);
    if ($raw === false || trim($raw) === '') {
        return array(false, array());
    }
    $statements = array();
    $current = '';
    foreach (preg_split('/\r\n|\r|\n/', $raw) as $line) {
        $trim = trim($line);
        if ($trim === '' || preg_match('/^(--|#)/', $trim)) {
            continue;
        }
        $current .= $line . "\n";
        if (preg_match('/;\s*$/', $trim)) {
            $stmt = trim($current);
            $stmt = rtrim($stmt, "; \t\n\r");
            if ($stmt !== '') {
                $statements[] = $stmt;
            }
            $current = '';
        }
    }
    if (!empty(trim($current))) {
        return array(false, array());
    }
    return array(true, $statements);
}

$sqlFiles = array(__DIR__ . '/inl.sql', __DIR__ . '/tables_ext.sql', __DIR__ . '/tables_upload.sql');
$statements = array();
foreach ($sqlFiles as $sqlFile) {
    if (!is_file($sqlFile)) {
        $conn->close();
        install_fail('找不到安装 SQL 文件：' . basename($sqlFile), 500);
    }
    list($parseOk, $stmts) = install_parse_sql_file($sqlFile);
    if (!$parseOk) {
        $conn->close();
        install_fail('安装 SQL 文件存在未闭合的语句：' . basename($sqlFile), 500);
    }
    $statements = array_merge($statements, $stmts);
}
if (empty($statements)) {
    $conn->close();
    install_fail('安装 SQL 文件未解析出任何语句', 500);
}

function install_run_sql($conn, $statements)
{
    $conn->begin_transaction();
    foreach ($statements as $idx => $sql) {
        if (!$conn->query($sql)) {
            $err = $conn->error;
            $conn->rollback();
            return array(false, '第 ' . ($idx + 1) . ' 条 SQL 执行失败: ' . $err, $sql);
        }
    }
    return array(true, '', '');
}

list($ok, $err, $failedSql) = install_run_sql($conn, $statements);
if (!$ok) {
    dg_log('install', 'install_sql_failed', array('error' => $err));
    $conn->close();
    install_fail($err, 500, array('failed_sql' => substr($failedSql, 0, 500)));
}

// 生成随机后台管理员口令（哈希入库，首次登录强制改密）
$adminUser = 'admin';
$adminPassword = dg_random_password(16);
$hash = dg_password_hash($adminPassword);
$conn->begin_transaction();
$stmt = $conn->prepare("INSERT INTO users (username, password, must_change_pw, created_at) VALUES (?, ?, 1, NOW())");
if (!$stmt) {
    $conn->rollback();
    $conn->close();
    install_fail('创建管理员失败：' . $conn->error, 500);
}
$stmt->bind_param('ss', $adminUser, $hash);
$execOk = $stmt->execute();
$stmt->close();
if (!$execOk) {
    $conn->rollback();
    $conn->close();
    install_fail('写入管理员账号失败', 500);
}
// 校验核心表是否齐全
$requiredTables = array('user', 'users', 'post', 'post_class', 'comments', 'messages', 'mail', 'shop', 'shopspfllist', 'shopsplist');
foreach ($requiredTables as $tbl) {
    $res = $conn->query("SHOW TABLES LIKE '" . $conn->real_escape_string($tbl) . "'");
    if (!$res || $res->num_rows === 0) {
        $conn->rollback();
        $conn->close();
        install_fail('安装校验失败，缺少数据表：' . $tbl, 500);
    }
}
$conn->commit();
$conn->close();

// 原子写入 config.php（变量值使用 var_export 转义，避免注入）
$configPath = __DIR__ . '/../config.php';
$configData = array(
    'db_host' => $dbHost,
    'db_user' => $dbUsername,
    'db_pass' => $dbPassword,
    'db_name' => $dbName,
);
$configPhp = "<?php\n"
    . "\$db_host = " . var_export($configData['db_host'], true) . ";\n"
    . "\$db_user = " . var_export($configData['db_user'], true) . ";\n"
    . "\$db_pass = " . var_export($configData['db_pass'], true) . ";\n"
    . "\$db_name = " . var_export($configData['db_name'], true) . ";\n";
$tmp = $configPath . '.tmp.' . bin2hex(random_bytes(4));
if (@file_put_contents($tmp, $configPhp, LOCK_EX) === false || !@rename($tmp, $configPath)) {
    @unlink($tmp);
    dg_log('install', 'config_write_failed');
    install_fail('数据库已初始化，但写入 config.php 失败，请检查目录写权限', 500);
}
@chmod($configPath, 0600);

// 触发/生成密钥文件，并写入安装锁
if (!is_file(__DIR__ . '/../cofd/secrets.local.php')) {
    // secrets.php 在被 require 时已自动生成，此处兜底
    $secretPayload = array(
        'app_token' => DG_APP_TOKEN,
        'aes_key' => DG_AES_KEY,
        'cookie_secret' => DG_COOKIE_SECRET,
    );
    @file_put_contents(__DIR__ . '/../cofd/secrets.local.php', "<?php\nreturn " . var_export($secretPayload, true) . ";\n", LOCK_EX);
    @chmod(__DIR__ . '/../cofd/secrets.local.php', 0600);
}
@file_put_contents($lock, json_encode(array('installed_at' => date('c'), 'version' => 'V1.53'), JSON_UNESCAPED_UNICODE));

dg_log('install', 'install_success', array('db' => $dbName));
http_response_code(200);
echo json_encode(array(
    'success' => true,
    'message' => '安装成功',
    'admin_user' => $adminUser,
    'admin_password' => $adminPassword,
    'note' => '请立即保存初始管理员口令，首次登录后台会强制修改密码',
), JSON_UNESCAPED_UNICODE);
