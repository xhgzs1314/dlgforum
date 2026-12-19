<?php
require '../cofd/common.php';
$user_iftzcg = 0;

/**
 * E-04：按帖子取评论（含 parent_id），按时间升序便于构树
 */
function getComments($mn, $conn) {
    // L-02：待审/已驳回/已软删评论不进入前台评论树（旧库无列时保持原行为）
    $visible = '';
    if (dg_table_has_column($conn, 'comments', 'status')) {
        $visible .= " AND (c.status = 'approved' OR c.status IS NULL OR c.status = '')";
    }
    if (dg_table_has_column($conn, 'comments', 'deleted_at')) {
        $visible .= " AND c.deleted_at IS NULL";
    }
    $sql = "SELECT c.comment,c.user_id,c.cid,c.likes,c.from,c.parent_id,c.created_at, u.tximg, u.uname
            FROM comments c JOIN user u ON c.user_id = u.id
            WHERE c.post_id = ? $visible
            ORDER BY c.created_at ASC, c.cid ASC";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $mn);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result;
}

/**
 * 将评论行构造成树；兼容旧数据（parent_id 为空时用 from 回退）。
 * 返回 array(rootNodes, byCid)，每个节点含 children 与 depth。
 */
function dg_comment_tree($rows, $maxDepth = 6)
{
    $nodes = array();
    foreach ($rows as $r) {
        $r['depth'] = 0;
        $r['children'] = array();
        $nodes[(string)$r['cid']] = $r;
    }
    $roots = array();
    foreach ($nodes as $cid => $node) {
        $parent = isset($node['parent_id']) ? trim((string)$node['parent_id']) : '';
        if ($parent === '' || $parent === 'null') {
            $parent = isset($node['from']) ? trim((string)$node['from']) : '';
        }
        if ($parent === '' || $parent === 'null' || $parent === $cid || !isset($nodes[$parent])) {
            $roots[] = $cid;
            continue;
        }
        $depth = $nodes[$parent]['depth'] + 1;
        while ($depth >= $maxDepth && isset($nodes[$parent]['parent_key'])) {
            $parent = $nodes[$parent]['parent_key'];
            $depth = ($parent && isset($nodes[$parent])) ? $nodes[$parent]['depth'] + 1 : 0;
        }
        if ($depth >= $maxDepth) {
            $roots[] = $cid;
            continue;
        }
        $nodes[$cid]['parent_key'] = $parent;
        $nodes[$cid]['depth'] = $depth;
        $nodes[$parent]['children'][] = $cid;
    }
    return array('roots' => $roots, 'nodes' => $nodes);
}

function dg_comment_reply_depth($conn, $parentCid)
{
    $depth = 1;
    $seen = array();
    $cur = (string)$parentCid;
    while ($cur !== '' && $cur !== 'null' && !isset($seen[$cur])) {
        $seen[$cur] = true;
        $stmt = $conn->prepare("SELECT parent_id, `from` FROM comments WHERE cid = ? LIMIT 1");
        if (!$stmt) break;
        $stmt->bind_param('s', $cur);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        if (!$row) break;
        $next = trim((string)($row['parent_id'] ?? ''));
        if ($next === '' || $next === 'null') $next = trim((string)($row['from'] ?? ''));
        if ($next === '' || $next === 'null') break;
        $depth++;
        $cur = $next;
    }
    return $depth;
}

function post_stauth(){

}
