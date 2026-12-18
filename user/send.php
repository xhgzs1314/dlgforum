<?php
define('chat_file', 'lts.txt');
if (isset($_POST['message'])) {
    $message = $_POST['message'];
    $user = trim($_POST['username']);
    $userid = trim($_POST['userid']);
    $png = trim($_POST['png']);
    if ($message) {
        $ary_msg = array(
            'name'=>$user,
            'msg'=>$message,
            'id'=>$userid,
            'png'=>$png,
        );
        $z_ary = json_encode($ary_msg,JSON_UNESCAPED_UNICODE);
        file_put_contents(chat_file, $z_ary.PHP_EOL, FILE_APPEND);
    }
}
?>
