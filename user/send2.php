<?php
$chat_file = $_COOKIE['address'];
if (isset($_POST['message'])) {
    $message = $_POST['message'];
    $user = $_POST['username'];
    $userid = $_POST['userid'];
    $png = $_POST['png'];
    if ($message) {
        $ary_msg = array(
            'name'=>$user,
            'msg'=>$message,
            'id'=>$userid,
            'png'=>$png,
            'time'=>date('Y-m-d H:i:s'),
        );
        $z_ary = json_encode($ary_msg,JSON_UNESCAPED_UNICODE);
        file_put_contents($chat_file, $z_ary.PHP_EOL, FILE_APPEND);
    }
}
?>