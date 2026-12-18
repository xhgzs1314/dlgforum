<?php
require('../cofd/common.php');
$searchValue = isset($_GET['searchValue']) ? trim($_GET['searchValue']) : '';
if (!empty($searchValue)) {
    $sql = "SELECT tperson,home FROM messages WHERE tperson LIKE '%|$searchValue' OR tperson LIKE '$searchValue|%'";
    $result = mysqli_query($conn, $sql);
    $users = [];

    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $tpersonValue = $row['tperson'];
            if (strpos($tpersonValue, '|' . $searchValue) !== false) {
                $userId = strtok($tpersonValue, '|');
            } else {
                $parts = explode('|', $tpersonValue, 2);
                $userId = $parts[1];
            }
            $userSql = "SELECT uname, tximg FROM user WHERE id = ?";
            $stmt = $conn->prepare($userSql);
            if ($stmt) {
                $stmt->bind_param('s', $userId);
                $stmt->execute();
                $userStmt = $stmt->get_result();
                if ($userRow = $userStmt->fetch_assoc()) {
                    $userRow['home'] = $row['home'];
                    $userRow['tszid'] = $userId;
                    $users[] = $userRow;
                }

                $stmt->close();
            } else {
                die('MySQLi prepare error: ' . $conn->error);
            }
        }
    }
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($users, JSON_UNESCAPED_UNICODE);
} else {
    echo json_encode([]);
}

mysqli_close($conn);
?>