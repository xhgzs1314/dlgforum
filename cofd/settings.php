<?php
/**
 * 站点治理设置（G-02/G-03/G-05 共用键值表 site_setting）
 * 旧库未迁移时：读取回落默认值，写入时自动补建表，保证不阻塞业务。
 */
if (!function_exists('dg_table_exists')) {
    function dg_table_exists($conn, $table)
    {
        static $cache = array();
        $t = preg_replace('/[^A-Za-z0-9_]/', '', (string)$table);
        if ($t === '') {
            return false;
        }
        if (array_key_exists($t, $cache)) {
            return $cache[$t];
        }
        $ok = false;
        if ($conn instanceof mysqli && empty($conn->connect_error)) {
            $res = @$conn->query("SHOW TABLES LIKE '" . $conn->real_escape_string($t) . "'");
            $ok = $res && $res->num_rows > 0;
            if ($res) {
                $res->close();
            }
        }
        $cache[$t] = $ok;
        return $ok;
    }
}

if (!function_exists('dg_setting_ensure_table')) {
    function dg_setting_ensure_table($conn)
    {
        if (dg_table_exists($conn, 'site_setting')) {
            return true;
        }
        $ok = @$conn->query("CREATE TABLE IF NOT EXISTS `site_setting` (
            `skey` varchar(64) NOT NULL,
            `svalue` text,
            `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (`skey`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
        if ($ok) {
            // 清掉表存在缓存，下一次即可识别
            return true;
        }
        return false;
    }
}

if (!function_exists('dg_setting_get')) {
    function dg_setting_get($conn, $key, $default = null)
    {
        static $cache = array();
        $key = (string)$key;
        if (!dg_table_exists($conn, 'site_setting') && !dg_setting_ensure_table($conn)) {
            return $default;
        }
        // 表刚补建时 table_exists 缓存仍可能是 false，这里直接查即可
        if (array_key_exists($key, $cache)) {
            return $cache[$key];
        }
        $stmt = @$conn->prepare("SELECT svalue FROM site_setting WHERE skey = ? LIMIT 1");
        if (!$stmt) {
            return $default;
        }
        $stmt->bind_param('s', $key);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        $val = ($row && array_key_exists('svalue', $row) && $row['svalue'] !== null) ? $row['svalue'] : $default;
        $cache[$key] = $val;
        return $val;
    }
}

if (!function_exists('dg_setting_int')) {
    function dg_setting_int($conn, $key, $default = 0)
    {
        $v = dg_setting_get($conn, $key, null);
        if ($v === null || $v === '') {
            return (int)$default;
        }
        return (int)$v;
    }
}

if (!function_exists('dg_setting_set')) {
    function dg_setting_set($conn, $key, $value)
    {
        static $cache = array();
        $key = (string)$key;
        $value = (string)$value;
        if (!dg_table_exists($conn, 'site_setting')) {
            dg_setting_ensure_table($conn);
        }
        $stmt = @$conn->prepare("INSERT INTO site_setting (skey, svalue) VALUES (?, ?) ON DUPLICATE KEY UPDATE svalue = VALUES(svalue)");
        if (!$stmt) {
            return false;
        }
        $stmt->bind_param('ss', $key, $value);
        $ok = $stmt->execute();
        $stmt->close();
        if ($ok) {
            $cache[$key] = $value;
        }
        return (bool)$ok;
    }
}
