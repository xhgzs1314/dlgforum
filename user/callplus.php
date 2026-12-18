<?php
define('token','yhalpomxhys0183');
if ($_SERVER['REQUEST_METHOD']!== 'POST') {
    header('HTTP/1.0 404 Forbidden');
    exit;
}
$auth_token = isset($_POST['token'])? $_POST['token'] : null;
if ($auth_token === null) {
    header('HTTP/1.0 404 Forbidden');
    exit;
}
if($auth_token != token) {
    header('HTTP/1.0 405 Forbidden');
    exit;
}
require('../cofd/common.php');
$title = $_POST['title'];
$content = $_POST['content'];
$id2 = $_POST['id'];
$time_now = date('Y-m-d H:i:s');
$fromclass = $_POST['fromclass'];
if($fromclass == null || $fromclass == ''){
    $fromclass = 'noclass';
}
function generateUniqueId($conn, $length = 8) {
    $characters = '0123456789';
    $id = '';
    do {
        $id = '';
        for ($i = 0; $i < $length; $i++) {
            $id .= $characters[rand(0, strlen($characters) - 1)];
        }
        $result = $conn->query("SELECT 1 FROM post WHERE id = '$id'");
        if ($result !== false && $result->num_rows > 0) {
            $id = ''; 
        } else {
            break;
        }
    } while ($id === '');
    return $id;
}

$id = generateUniqueId($conn);
if ($id === false) {
    die("id处理异常");
}
function removeByte4($str){
    return preg_replace('/[\xF0-\xF7].../s', '', $str);
}
$content2 = removeByte4($content);

$sqlInsert = "INSERT INTO post (id, phead, pbody, zt, fromer,timei,class) VALUES ('$id', '$title', '$content2', '0','$id2','$time_now','$fromclass')";
if ($conn->query($sqlInsert) === TRUE) {
} else {
    die("帖子发布失败");
}
$conn->close();
echo "<script>alert('帖子发布成功，请耐心等待审核');window.location.href = '../user/';</script>";
exit();
?>


