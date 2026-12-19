<?php
require_once dirname(__DIR__, 2) . '/cofd/admin_guard.php';

error_reporting(0);

require('../../cofd/common.php');
$resultData = [
    "code" => 0,
    "msg" => "",
    "count" => 0,
    "data" => []
];
$sql = "SELECT id, uname, bars FROM user";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $userId = $row['id'];
        $userName = $row['uname'];
        $barsJson = $row['bars'];
        $bars = json_decode($barsJson, true);
        $medalNames = [];
        foreach ($bars as $barId => $info) {
            $barSql = "SELECT names FROM bar WHERE id = ?";
            $stmt = $conn->prepare($barSql);
            $stmt->bind_param("s", $barId);
            $stmt->execute();
            $barResult = $stmt->get_result();
            if ($barResult->num_rows > 0) {
                $barRow = $barResult->fetch_assoc();
                $medalNames[] = $barRow['names'];
            } else {
                continue;
            }
        }
        if (!empty($medalNames)) {
            $resultData['data'][] = [
                "userId" => $userId,
                "userName" => $userName,
                "medalName" => $medalNames
            ];
            $resultData['count']++;
        }
    }
} else {
    $resultData['msg'] = "未找到用户数据";
}
$stmt->close();
$conn->close();
header('Content-Type: application/json');
echo json_encode($resultData, JSON_UNESCAPED_UNICODE);