<?php
require('../cofd/common.php');
if (isset($_GET['qqqzid'])) {
    $qqzid = $_GET['qqqzid'];
    $sqzid = $_GET['sqzid'];
    $tpersonq = $qqzid.'|'.$sqzid;
    $tpersonq2 = $sqzid.'|'.$qqzid;
    if($qqzid == $sqzid){
        http_response_code(400);
        exit;
    }
    $sql = "SELECT id,homelink FROM messages WHERE tperson = '$tpersonq' OR tperson = '$tpersonq2'";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $newid = $row['id'];
            $homelink = $row['homelink'];
            $fileHandle = $homelink;
            if (file_exists($fileHandle)) {
                unlink($fileHandle); 
            }
            $deleteSql = "DELETE FROM messages WHERE id = $newid";
            if ($conn->query($deleteSql) === TRUE) {
                http_response_code(250);
            } 
        }
    } else {
    http_response_code(400);
    exit;
}
}
    $stmt->close();
    $conn->close();