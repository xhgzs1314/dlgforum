<?php
require_once dirname(__DIR__, 1) . '/cofd/admin_guard.php';

header("Content-type:text/html;charset=utf-8");
include("../cofd/locokie.php");
include("../cofd/common.php");
$dellkey=$_GET['delkey'];
$userid=$_GET['userid'];
$deltitle = $_GET['utitle'];
$wbbi = "564$dellkey";
$sqm = "帖子($deltitle)删除通知";
$bdwz = "您的帖子：$deltitle</br>已被管理员删除";
if($dellkey=="")
{
    die("删除的值不可为空");
}
else
{
    $oldStmt = $conn->prepare("SELECT id, phead, pbody, fromer, class, zt, timei FROM post WHERE id = ? LIMIT 1");
    $oldStmt->bind_param('s', $dellkey);
    $oldStmt->execute();
    $oldPost = $oldStmt->get_result()->fetch_assoc();
    $oldStmt->close();
    $stmt = $conn->prepare("DELETE FROM post WHERE id = ?");
    $stmt->bind_param('s', $dellkey);
    if ($stmt->execute()) {
        $stmt->close();
        $lt = $conn->prepare("DELETE FROM post_tag WHERE post_id = ?");
        $lt->bind_param('s', $dellkey);
        $lt->execute();
        $lt->close();
        $stmt = $conn->prepare("INSERT INTO mail (id,title,content,user_for) VALUES (?,?,?,?)");
        $stmt->bind_param("ssss", $wbbi, $sqm, $bdwz, $userid);
        $stmt->execute();
        $stmt->close();
        dg_log('audit', 'admin_post_deleted', array('post_id' => $dellkey));
        dg_audit('post.delete', 'post', $dellkey, $oldPost ?: array('post_id' => $dellkey), array('deleted' => true, 'notify_user' => $userid));
        echo "<script>alert('删除成功');location='keylist.php';</script>";
    } else {
        $stmt->close();
        echo "<script>alert('没有找到！');location='keylist.php';</script>";
    }
}
$conn->close(); 
?>