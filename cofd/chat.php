<?php
/**
 * 私信会话文件安全定位（N-01/N-07）
 * 绝不直接信任 Cookie 中的文件路径：
 * 1. Cookie 值必须匹配白名单路径格式
 * 2. 必须在 messages 表中存在对应会话
 * 3. 当前登录用户必须是该会话参与者
 */
function dg_private_chat_file($conn, $uid, $cookieAddress)
{
    if (!is_string($cookieAddress) || $cookieAddress === '') {
        return null;
    }
    if (!preg_match('#^\.\./api/message/([0-9A-Za-z_]{1,32})alx([0-9A-Za-z_]{1,32})\.txt$#', $cookieAddress, $m)) {
        return null;
    }
    $stmt = $conn->prepare("SELECT homelink, tperson FROM messages WHERE homelink = ? LIMIT 1");
    $stmt->bind_param('s', $cookieAddress);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    if (!$row) {
        return null;
    }
    $members = explode('|', (string)$row['tperson']);
    if (!in_array((string)$uid, $members, true)) {
        return null;
    }
    $dir = dirname(__DIR__) . '/api/message';
    if (!is_dir($dir)) {
        @mkdir($dir, 0755, true);
    }
    $path = $dir . '/' . $m[1] . 'alx' . $m[2] . '.txt';
    return $path;
}
