<?php
/**
 * 数据库公共连接（N-01/N-05/N-06）
 */
require_once __DIR__ . '/bootstrap.php';
$fmc_l = __DIR__ . '/../config.php';
require $fmc_l;
$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);
if ($conn->connect_error) {
    dg_log('db', 'connect_failed', array('error' => $conn->connect_error));
    http_response_code(503);
    die('数据库连接失败，请联系管理员');
}
$conn->set_charset('utf8mb4');
$tabsearch = 'shopspfllist';
$result = $conn->query("SHOW TABLES LIKE 'shopspfllist'");
$hasTable = $result && $result->num_rows > 0;
if (!$hasTable) {
    header('Location: /juk.html');
    exit;
}
$currentVersion = phpversion();
if (version_compare($currentVersion, '7.2.0') < 0) {
    echo 'php版本必须是7.2及以上';
    exit;
}
?>
