<?php
require('../cofd/common.php');
if (isset($_GET['qqqzid'])) {
    $qqzid = $_GET['qqqzid'];
    $sqzid = $_GET['sqzid'];
    $tpersonq = $qqzid.'|'.$sqzid;
    $tpersonq2 = $sqzid.'|'.$qqzid;
    if($qqzid == $sqzid){
        http_response_code(600);
        exit;
    }
    $sql = "SELECT id FROM messages WHERE tperson = '$tpersonq' OR tperson = '$tpersonq2'";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
        http_response_code(400);
        exit;
} else {
    $homef = 'sx'.$qqzid.'lko'.$sqzid;
    $fileHandle = '../api/message/'.$qqzid.'alx'.$sqzid.'.txt';
    $fileHandle2 = $qqzid.'alx'.$sqzid.'.txt';
    $receiver = '../api/message/'.$fileHandle2;
    fopen($fileHandle, "w");
    $sql = "INSERT INTO messages (home, homelink, tperson) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $homef, $receiver, $tpersonq);
    $stmt->execute();        
    http_response_code(250);
}
}
    $stmt->close();
    $conn->close();