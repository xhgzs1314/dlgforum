<?php
/**
 * 私信消息渲染（N-02）
 */
require_once __DIR__ . '/../cofd/bootstrap.php';
require_once __DIR__ . '/../cofd/common.php';
require_once __DIR__ . '/../cofd/chat.php';

$sess = dg_require_user_api();
$user_id = (string)$sess['uid'];
$cookieAddress = isset($_COOKIE['address']) ? $_COOKIE['address'] : '';
$chat_file = dg_private_chat_file($conn, $user_id, $cookieAddress);
if ($chat_file === null || !is_file($chat_file)) {
    $conn->close();
    http_response_code(404);
    echo 'Chat file not found.';
    exit;
}
$chat_lines = file($chat_file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
$chat_rows = array();
foreach ($chat_lines as $line) {
    $data = json_decode($line, true);
    if ($data && isset($data['id'], $data['name'], $data['msg'])) {
        $chat_rows[] = $data;
    }
}
$chat_colors = dg_role_color_map($conn, array_column($chat_rows, 'id'));
$conn->close();
$chat_messages_html = '';
foreach ($chat_rows as $chat_data) {
    $avatar_url = isset($chat_data['png']) ? (string)$chat_data['png'] : 'default_avatar.jpg';
    $is_own_message = ((string)$chat_data['id'] === $user_id);
    $class = $is_own_message ? 'message right' : 'message left';
    $safeName = dg_e($chat_data['name']);
    $safeMsg = dg_e($chat_data['msg']);
    $safeAvatar = dg_e($avatar_url);
    $chat_messages_html .= "<div class='{$class}'>\n";
    if (!$is_own_message) {
        $chat_messages_html .= "<div class='avatar'><img src='" . $safeAvatar . "' alt='" . $safeName . "'></div>\n";
    }
    $chat_messages_html .= "<div class='message-content'>\n";
    $mid = (string)$chat_data['id'];
    $roleStyle = isset($chat_colors[$mid]) ? " style='--dg-role-color:" . $chat_colors[$mid] . "'" : '';
    $chat_messages_html .= "<span class='user-name dg-role-color'" . $roleStyle . ">" . $safeName . "</span>\n";
    $chat_messages_html .= "<div class='text'>" . $safeMsg . "</div>\n";
    $chat_messages_html .= "</div>\n";
    if ($is_own_message) {
        $chat_messages_html .= "<div class='avatar own'><img src='" . $safeAvatar . "' alt='Your Avatar'></div>\n";
    }
    $chat_messages_html .= "</div>\n";
}
echo $chat_messages_html;
