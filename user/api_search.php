<?php
/**
 * I-05 全局搜索弹层数据源
 * GET /user/api_search.php?q=关键词 → {"type":"success","query":"...","results":[{id,title,snippet,class}]}
 * 标题/正文/评论参数化 LIKE 匹配（与 /user/search?q= 结果页一致），最多 8 条。
 */
require_once __DIR__ . '/../cofd/bootstrap.php';
require_once __DIR__ . '/../cofd/common.php';

dg_require_user_api();

$q = isset($_GET['q']) ? trim((string)$_GET['q']) : '';
if ($q === '' || mb_strlen($q, 'UTF-8') > 60) {
    dg_json_response(array('type' => 'success', 'query' => mb_substr($q, 0, 60, 'UTF-8'), 'results' => array()));
}

$like = '%' . addcslashes($q, "\\%_") . '%';
/* G-01：搜索结果只落在当前用户可见的板块（noclass/空板块恒可见） */
$sessS = dg_user_session();
$uidS = $sessS ? (string)$sessS['uid'] : '';
$visS = $uidS !== '' ? dg_perm_visible_board_ids($conn, $uidS, false) : null;
$visSql = '';
$visTypes = '';
$visParams = array();
if (is_array($visS)) {
    $visTypes = str_repeat('s', count($visS));
    if (count($visS)) {
        $visSql = " AND (post.class IN (" . implode(',', array_fill(0, count($visS), '?')) . ") OR post.class IN ('noclass','') OR post.class IS NULL)";
        $visParams = $visS;
    } else {
        $visSql = " AND (post.class IN ('noclass','') OR post.class IS NULL)";
    }
}
$stmt = $conn->prepare(
    "SELECT id, phead, pbody, `class` FROM post
     WHERE (phead LIKE ? OR pbody LIKE ?
        OR EXISTS (SELECT 1 FROM comments c WHERE c.post_id = post.id AND c.comment LIKE ?))" . $visSql . "
     ORDER BY timei DESC LIMIT 8"
);
if (!$stmt) {
    dg_json_response(array('type' => 'error', 'message' => '搜索暂不可用'), 500);
}
$typesAll = 'sss' . $visTypes;
$paramsAll = array_merge(array($like, $like, $like), $visParams);
$refs = array();
$refs[] = &$typesAll;
foreach ($paramsAll as $k => $v) {
    $paramsAll[$k] = $v;
    $refs[] = &$paramsAll[$k];
}
call_user_func_array(array($stmt, 'bind_param'), $refs);
$stmt->execute();
$res = $stmt->get_result();
$results = array();
while ($row = $res->fetch_assoc()) {
    $plain = trim(preg_replace('/\s+/u', ' ', strip_tags((string)$row['pbody'])));
    $snippet = mb_substr($plain, 0, 110, 'UTF-8');
    if (mb_strlen($plain, 'UTF-8') > 110) $snippet .= '…';
    $results[] = array(
        'id' => (string)$row['id'],
        'title' => (string)$row['phead'],
        'snippet' => $snippet,
        'class' => (string)$row['class'],
    );
}
$stmt->close();
dg_json_response(array('type' => 'success', 'query' => $q, 'results' => $results));
