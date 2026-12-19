<?php
/**
 * @提及自动补全候选（F-03 / J-06）
 * GET /user/api_users.php?q=前缀 → {"type":"success","users":[{id,username,uname,tximg}]}
 * 按 username / uname 前缀匹配，最多 8 个；q 为空返回空列表。
 */
require_once __DIR__ . '/../cofd/bootstrap.php';
require_once __DIR__ . '/../cofd/common.php';

$sess = dg_require_user_api();
$q = isset($_GET['q']) ? trim((string)$_GET['q']) : '';
if ($q === '' || mb_strlen($q) > 32) {
    dg_json_response(array('type' => 'success', 'users' => array()));
}
$users = array();
$stmt = $conn->prepare(
    "SELECT id, username, uname, tximg FROM `user`
     WHERE `username` LIKE ? OR `uname` LIKE ?
     ORDER BY `id` ASC LIMIT 8"
);
if ($stmt) {
    // 前缀匹配：转义 LIKE 通配符，仍走参数化绑定
    $like = addcslashes($q, "\\%_") . '%';
    $stmt->bind_param('ss', $like, $like);
    $stmt->execute();
    $res = $stmt->get_result();
    while ($row = $res->fetch_assoc()) {
        $users[] = array(
            'id' => (string)$row['id'],
            'username' => (string)$row['username'],
            'uname' => (string)$row['uname'],
            'tximg' => (string)$row['tximg'],
        );
    }
    $stmt->close();
}
dg_json_response(array('type' => 'success', 'users' => $users));
