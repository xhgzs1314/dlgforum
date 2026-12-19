<?php
require_once dirname(__DIR__, 2) . '/cofd/admin_guard.php';

$arrilist = [
    'code' => 0,
    'message' => ''
];

require($_SERVER['DOCUMENT_ROOT'] . '/cofd/common.php');

try {
    $namesValue = $_POST['userId'];
    $namesValue_me = $_POST['medalName'];
    $query = "SELECT id FROM bar WHERE names = ?";
    $stmt = $conn->prepare($query);
    if ($stmt === false) {
        throw new Exception("SQL 准备失败: " . $conn->error);
    }
    $stmt->bind_param("s", $namesValue_me);
    $stmt->execute();
    $result = $stmt->get_result(); 
    $row = $result->fetch_assoc(); 
    $stmt->close();

    if (empty($row)) {
        $arrilist['code'] = -1;
        $arrilist['message'] = '指定的勋章名称值不存在';
        echo json_encode($arrilist, JSON_UNESCAPED_UNICODE);
        exit;
    }
    $barId = $row['id'];
    $query = "SELECT bars FROM user WHERE id = ?";
    $stmt = $conn->prepare($query);
    if ($stmt === false) {
        throw new Exception("SQL 准备失败: " . $conn->error);
    }
    $stmt->bind_param("s", $namesValue);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $stmt->close();

    if (empty($row)) {
        $arrilist['code'] = -1;
        $arrilist['message'] = '用户不存在';
        echo json_encode($arrilist, JSON_UNESCAPED_UNICODE);
        exit;
    }

    $barsData = $row['bars'];
    $barsArray = json_decode($barsData, true);
    if (json_last_error() !== JSON_ERROR_NONE) {
        $arrilist['code'] = -1;
        $arrilist['message'] = 'bars字段不是有效的JSON格式';
        echo json_encode($arrilist, JSON_UNESCAPED_UNICODE);
        exit;
    }


    if (isset($barsArray[$barId]) || array_key_exists($barId, $barsArray)) {
        unset($barsArray[$barId]);
    }else{
        $arrilist['code'] = -1;
        $arrilist['message'] = '勋章不存在，无法删除';
        echo json_encode($arrilist, JSON_UNESCAPED_UNICODE);
        exit;
    }
    $updatedBarsData = json_encode($barsArray);
    $query = "UPDATE user SET bars = ? WHERE id = ?";
    $stmt = $conn->prepare($query);
    if ($stmt === false) {
        throw new Exception("SQL 准备失败: " . $conn->error);
    }
    $stmt->bind_param("ss", $updatedBarsData, $namesValue);
    $stmt->execute();

    if ($stmt->error) {
        throw new Exception("更新失败: " . $stmt->error);
    }

    $arrilist['message'] = '操作成功';
    echo json_encode($arrilist, JSON_UNESCAPED_UNICODE);

    $stmt->close();
    $conn->close();
} catch (Exception $e) {
    $arrilist['code'] = -1;
    $arrilist['message'] = $e->getMessage();
    echo json_encode($arrilist, JSON_UNESCAPED_UNICODE);
}