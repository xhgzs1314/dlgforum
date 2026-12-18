<?php
$chat_file = 'lts.txt';
$user_id = isset($_POST['user_id']) ? $_POST['user_id'] : '';
if (file_exists($chat_file)) {
    $chat_lines = file($chat_file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    $chat_messages_html = "";
    foreach ($chat_lines as $line) {
        $chat_data = json_decode($line, true);
        if ($chat_data && isset($chat_data['id'])) {
            $avatar_url = $chat_data['png'] ?? 'default_avatar.jpg';
            $is_own_message = $chat_data['id'] === $user_id;
            $class = $is_own_message ? 'message right' : 'message left';
            $chat_messages_html .= "<div class='{$class}'>\n";
            if (!$is_own_message) {
                $chat_messages_html .= "<div class='avatar'><img src='{$avatar_url}' alt='" . htmlspecialchars($chat_data['name']) . "'s Avatar'></div>\n";
            }
            $chat_messages_html .= "<div class='message-content'>\n";
            $chat_messages_html .= "<span class='user-name'>" . htmlspecialchars($chat_data['name']) . "</span>\n";
            $chat_messages_html .= "<div class='text'>" . htmlspecialchars($chat_data['msg']) . "</div>\n";
            $chat_messages_html .= "</div>\n"; 
            if ($is_own_message) {
                $chat_messages_html .= "<div class='avatar own'><img src='{$avatar_url}' alt='Your Avatar'></div>\n";
            }
            $chat_messages_html .= "</div>\n"; 
        }
    }
    echo $chat_messages_html;
    exit; 
} else {
    http_response_code(404);
    echo 'Chat file not found.';
    exit;
}
?>