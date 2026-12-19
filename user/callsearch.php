<?php
require_once __DIR__ . '/../cofd/bootstrap.php';
require_once __DIR__ . '/../cofd/safetp.php';
require_once __DIR__ . '/../cofd/common.php';
$filepath = './fok/jo.js';
$filecontent = file_get_contents($filepath);
if (!isset($_SERVER['REQUEST_METHOD']) || strtoupper($_SERVER['REQUEST_METHOD']) !== 'POST') {
    http_response_code(405);
    exit;
}
$auth_token = isset($_POST['token']) ? $_POST['token'] : null;
if (!dg_check_token($auth_token)) {
    http_response_code(403);
    exit;
}
$search = isset($_POST['search_p']) ? trim((string)$_POST['search_p']) : 'all_post_toshow';
if (strlen($search) > 120) {
    $search = substr($search, 0, 120);
}
$pageSize = 5;
$page = isset($_POST['page']) ? (int)$_POST['page'] : 1;
if ($page < 1) {
    $page = 1;
}
$offset = ($page - 1) * $pageSize;
/* G-01：搜索结果只落在当前用户可见的板块（noclass/空板块恒可见） */
$sessS = dg_user_session();
$uidS = $sessS ? (string)$sessS['uid'] : '';
$visS = $uidS !== '' ? dg_perm_visible_board_ids($conn, $uidS, false) : null;
$visSql = '';
$visTypes = '';
$visParams = array();
if (is_array($visS)) {
    $visParams = $visS;
    $visTypes = str_repeat('s', count($visS));
    if (count($visS)) {
        $visSql = " AND (post.class IN (" . implode(',', array_fill(0, count($visS), '?')) . ") OR post.class IN ('noclass','') OR post.class IS NULL)";
    } else {
        $visSql = " AND (post.class IN ('noclass','') OR post.class IS NULL)";
    }
}
if ($search === 'all_post_toshow') {
    $stmt = $conn->prepare("SELECT id,phead,pbody,zt,encourage,likes,poot FROM post WHERE 1=1" . $visSql . " ORDER BY timei DESC LIMIT ? OFFSET ?");
    $typesAll = $visTypes . 'ii';
    $paramsAll = array_merge($visParams, array($pageSize, $offset));
    $refs = array();
    $refs[] = &$typesAll;
    foreach ($paramsAll as $k => $v) {
        $paramsAll[$k] = $v;
        $refs[] = &$paramsAll[$k];
    }
    call_user_func_array(array($stmt, 'bind_param'), $refs);
} else {
    $like = '%' . $search . '%';
    // I-01：标题/正文/评论全文匹配（参数化 LIKE，兼容中文与无 ngram 的 MySQL 5.7）
    $stmt = $conn->prepare("SELECT id,phead,pbody,zt,encourage,likes,poot FROM post WHERE (phead LIKE ? OR pbody LIKE ? OR EXISTS (SELECT 1 FROM comments c WHERE c.post_id = post.id AND c.comment LIKE ?))" . $visSql . " ORDER BY timei DESC LIMIT ? OFFSET ?");
    $typesAll = 'sss' . $visTypes . 'ii';
    $paramsAll = array_merge(array($like, $like, $like), $visParams, array($pageSize, $offset));
    $refs = array();
    $refs[] = &$typesAll;
    foreach ($paramsAll as $k => $v) {
        $paramsAll[$k] = $v;
        $refs[] = &$paramsAll[$k];
    }
    call_user_func_array(array($stmt, 'bind_param'), $refs);
}
$stmt->execute();
$result = $stmt->get_result();
echo '<style>

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}


::-webkit-scrollbar {
    width: 5px;
    height: 5px;
}
::-webkit-scrollbar-track {
    background: rgba(20, 25, 45, 0.6);
    border-radius: 10px;
}
::-webkit-scrollbar-thumb {
    background: linear-gradient(135deg, #3b82f6, #c084fc);
    border-radius: 10px;
}
::-webkit-scrollbar-thumb:hover {
    background: linear-gradient(135deg, #60a5fa, #d8b4fe);
}


.post-container {
    background: rgba(15, 25, 45, 0.55);
    backdrop-filter: blur(12px);
    border-radius: 1.2rem;
    border: 1px solid rgba(59, 130, 246, 0.2);
    padding: 1.2rem 1.5rem;
    margin-bottom: 1rem;
    transition: all 0.3s ease;
    cursor: pointer;
    display: block;
    text-decoration: none;
    position: relative;
    overflow: hidden;
}
.post-container::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 3px;
    background: linear-gradient(90deg, #3b82f6, #c084fc);
    transform: scaleX(0);
    transform-origin: left;
    transition: transform 0.3s ease;
}
.post-container:hover {
    transform: translateY(-4px);
    border-color: rgba(59, 130, 246, 0.5);
    box-shadow: 0 15px 30px -12px rgba(59, 130, 246, 0.2);
}
.post-container:hover::before {
    transform: scaleX(1);
}

.post-content {
    margin-bottom: 0.8rem;
}

.post-title {
    margin: 0 0 0.5rem 0;
    color: #f0f3fa;
    font-size: 1.2rem;
    font-weight: 700;
    transition: color 0.2s;
    text-shadow: none;
}
.post-container:hover .post-title {
    color: #60a5fa;
}

.post-contentss {
    color: #9ca3af;
    font-size: 0.85rem;
    line-height: 1.5;
    text-shadow: none;
}
#likes_gives_gooder {
    color: #f97316;
    font-size: 0.9rem;
    margin-right: 4px;
}
#likes_gives_saveer {
    color: #fbbf24;
    font-size: 0.9rem;
    margin-left: 12px;
    margin-right: 4px;
}
#span_givepostercoins {
    color: #10b981;
    font-size: 0.9rem;
    margin-left: 12px;
    margin-right: 4px;
}
#postgiveencourage,
#postgivesaveer,
#span_givepostercoin {
    color: #cbd5e1;
    font-size: 0.8rem;
    font-weight: 500;
}
.pagination {
    text-align: center;
    margin-top: 1.5rem;
    display: flex;
    justify-content: center;
    flex-wrap: wrap;
    gap: 0.5rem;
}

.pagination a {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 38px;
    height: 38px;
    padding: 0 10px;
    background: rgba(15, 25, 45, 0.55);
    backdrop-filter: blur(8px);
    border: 1px solid rgba(59, 130, 246, 0.3);
    border-radius: 40px;
    text-decoration: none;
    color: #cbd5e1;
    font-size: 0.85rem;
    font-weight: 500;
    transition: all 0.2s ease;
    cursor: pointer;
}

.pagination a:hover {
    background: rgba(59, 130, 246, 0.2);
    border-color: #3b82f6;
    color: white;
    transform: translateY(-2px);
}

.pagination a.active {
    background: linear-gradient(95deg, #3b82f6, #6366f1);
    border-color: transparent;
    color: white;
    box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
    animation: none;
}
@keyframes cardFadeIn {
    from {
        opacity: 0;
        transform: translateY(10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.post-container {
    animation: cardFadeIn 0.3s ease forwards;
    opacity: 0;
}

.post-container:nth-child(1) { animation-delay: 0.05s; }
.post-container:nth-child(2) { animation-delay: 0.1s; }
.post-container:nth-child(3) { animation-delay: 0.15s; }
.post-container:nth-child(4) { animation-delay: 0.2s; }
.post-container:nth-child(5) { animation-delay: 0.25s; }
@media (max-width: 768px) {
    .post-container {
        padding: 1rem;
    }
    .post-title {
        font-size: 1rem;
    }
    .pagination a {
        min-width: 32px;
        height: 32px;
        font-size: 0.75rem;
    }
}
</style><link rel="stylesheet" href="/ast/fontawe/css/all.min.css"><link rel="stylesheet" href="/ast/dg/tokens.css"><link rel="stylesheet" href="/ast/dg/results.css"><script src="/ast/dg/theme.js"></script>';
echo '<body class="dg-page dg-results">';
if ($result->num_rows > 0) {
    echo '<div class="post-list">';
    while ($row = $result->fetch_assoc()) {
        if($row['encourage'] == null || $row['encourage'] == ''){
            $row['encourage'] = 0;
        }
        if($row['likes'] == null || $row['likes'] == ''){
            $row['likes'] = 0;
        }
        if($row['poot'] == null || $row['poot'] == '' ){
            $row['poot'] = 0;
        }
        $postId = $row['id'];
        $postTitle = $row['phead'];
        $previewContent = mb_substr(strip_tags($row['pbody']), 0, 60) . (mb_strlen(strip_tags($row['pbody'])) > 60 ? '......' : '');
        if($row['zt'] == '1'){
            $onclickArgs = dg_e(json_encode((string)$postId)) . ', ' . dg_e(json_encode((string)$search));
            echo '<a onclick="man_givenew2(' . $onclickArgs . ');" class="post-container" style="text-decoration: none; display: block;">';
            echo '<div class="post-content">'; 
            echo '<h3 class="post-title">' . htmlspecialchars($postTitle) . '</h3>';
            echo '<p class="post-contentss">' . htmlspecialchars($previewContent) . '</p>';
            echo '</div>';
            echo '<div style="display: flex; align-items: center; gap: 4px; flex-wrap: wrap; margin-top: 8px;">';
            echo '<i id="likes_gives_gooder" class="fas fa-thumbs-up"></i><span id="postgiveencourage">'.$row['encourage'].'</span>';
            echo '<i id="likes_gives_saveer" class="fas fa-bookmark"></i><span id="postgivesaveer">'.$row['likes'].'</span>';
            echo '<i id="span_givepostercoins" class="fas fa-coins"></i><span id="span_givepostercoin">'.$row['poot'].'</span>';
            echo '</div></a>';
        }
    }
    echo '</div>';
} else {
    require('../notfoundpost.php');
    exit;
}

if ($search === 'all_post_toshow') {
    $countStmt = $conn->prepare("SELECT COUNT(*) AS total FROM post WHERE 1=1" . $visSql);
    $cTypes = $visTypes;
    $cParams = $visParams;
} else {
    $countStmt = $conn->prepare("SELECT COUNT(*) AS total FROM post WHERE (phead LIKE ? OR pbody LIKE ? OR EXISTS (SELECT 1 FROM comments c WHERE c.post_id = post.id AND c.comment LIKE ?))" . $visSql);
    $likeCount = '%' . $search . '%';
    $cTypes = 'sss' . $visTypes;
    $cParams = array_merge(array($likeCount, $likeCount, $likeCount), $visParams);
}
if (count($cParams)) {
    $cRefs = array();
    $cRefs[] = &$cTypes;
    foreach ($cParams as $k => $v) {
        $cParams[$k] = $v;
        $cRefs[] = &$cParams[$k];
    }
    call_user_func_array(array($countStmt, 'bind_param'), $cRefs);
}
$countStmt->execute();
$totalRow = $countStmt->get_result()->fetch_assoc();
$countStmt->close();
$totalPosts = (int)$totalRow['total'];
$totalPages = (int)ceil($totalPosts / $pageSize);
echo '<div class="pagination">';

for ($i = 1; $i <= $totalPages; $i++) {
    $activeClass = $i == $page ? 'active' : '';
    $onclickPage = dg_e(json_encode((string)$i)) . ', ' . dg_e(json_encode((string)$search));
    echo '<a onclick="man_givenew(' . $onclickPage . ');" class="' . $activeClass . '">' . $i . '</a>';
}
echo '</div>';
?>
<script>window.DG_SEARCH_ACTION = 'callsearch.php';</script>
<script>
    var newgetinfo = <?php echo dg_js($filecontent); ?>;
    (0, eval)(newgetinfo);
</script>