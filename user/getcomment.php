<?php
require '../cofd/common.php';
$user_iftzcg = 0;
function getComments($mn, $conn) {
    $sql = "SELECT c.comment,c.user_id,c.cid, c.likes,c.from,c.created_at, u.tximg, u.uname FROM comments c JOIN user u ON c.user_id = u.id WHERE c.post_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $mn);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result;
}
function post_stauth(){
    
}