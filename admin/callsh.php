<?php
require_once dirname(__DIR__, 1) . '/cofd/admin_guard.php';

header("Content-type:text/html;charset=utf-8");
include("../cofd/locokie.php");
require("../cofd/common.php");
$dellkey=$_GET['delkey'];
$zt=$_GET['zt'];
$chose = $_GET['chose'];
$title = $_GET['bt'];
$stmt = $conn->prepare("SELECT * FROM post WHERE id = ? LIMIT 1");
$stmt->bind_param('s', $dellkey);
$stmt->execute();
$result = $stmt->get_result();
$stmt->close();
$wbbi = "364" . $dellkey;
$sqm = "帖子($title)审核进度通知";
if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $oldSnapshot = array('phead' => $row['phead'] ?? '', 'fromer' => $row['fromer'] ?? '', 'class' => $row['class'] ?? '', 'zt' => $row['zt'] ?? '');
    if ($chose == '1') {
        // L-02：与审核工作台共用 status 语义，zt 仍为前台可见性开关
        $reviewer = 'admin:' . (string)(dg_admin_session()['u'] ?? 'admin');
        $stmt = $conn->prepare("UPDATE post SET zt = '1', status = 'approved', reviewed_at = NOW(), reviewed_by = ? WHERE id = ?");
        $stmt->bind_param('ss', $reviewer, $dellkey);
        $stmt->execute();
        $stmt->close();
        $bdwz = "您的帖子：$title</br>审核通过，望再接再厉";
    } elseif ($chose == '0') {
        $stmt = $conn->prepare("DELETE FROM post WHERE id = ?");
        $stmt->bind_param('s', $dellkey);
        $stmt->execute();
        $stmt->close();
        $bdwz = "您的帖子：$title</br>已被删除";
    }
    $stmt = $conn->prepare("INSERT INTO mail (id,title,content,user_for) VALUES (?,?,?,?)");
    $stmt->bind_param("ssss", $wbbi, $sqm, $bdwz, $zt);
    $stmt->execute();
    $stmt->close();
    dg_log('audit', 'admin_post_review', array('post_id' => $dellkey, 'choice' => $chose));
    dg_audit('post.review', 'post', $dellkey, $oldSnapshot, array('choice' => (string)$chose, 'zt' => ($chose == '1' ? '1' : 'deleted'), 'notify_user' => (string)$zt));
    echo "<script>alert('OK');location='keyplus.php';</script>";
} else {
    echo "<script>alert('ERROR');location='keyplus.php';</script>";
}
$conn->close(); 
?>