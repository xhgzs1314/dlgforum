<?php
require_once __DIR__ . '/../cofd/bootstrap.php';
require_once __DIR__ . '/../cofd/safetp.php';
require_once __DIR__ . '/../cofd/common.php';
require_once __DIR__ . '/../cofd/tags.php';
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
/* E-01：可选标签筛选（slug），非法 slug 视为无匹配 */
$tagSlugRaw = isset($_POST['tag']) ? trim((string)$_POST['tag']) : '';
$tagSlug = preg_match('/^[A-Za-z0-9_-]{1,64}$/', $tagSlugRaw) ? $tagSlugRaw : '';
$tagRow = $tagSlug !== '' ? dg_tag_by_slug($conn, $tagSlug) : null;
$tagId = $tagRow ? (int)$tagRow['id'] : 0;
$tagActive = $tagSlug !== '';

/* IA-01/G-01：解析板块键（slug 优先、id 兜底）并校验查看权限；须在帖子查询前归一为板块 id */
$sessClass = dg_user_session();
$uidClass = $sessClass ? (string)$sessClass['uid'] : '';
$boardRow = null;
$boardDenied = false;
if ($search !== 'all_post_toshow') {
    if (dg_table_has_column($conn, 'post_class', 'slug')) {
        $bstmt = $conn->prepare("SELECT * FROM post_class WHERE slug = ? OR id = ? ORDER BY (slug = ?) DESC LIMIT 1");
        $bstmt->bind_param('sss', $search, $search, $search);
    } else {
        $bstmt = $conn->prepare("SELECT * FROM post_class WHERE id = ? LIMIT 1");
        $bstmt->bind_param('s', $search);
    }
    $bstmt->execute();
    $boardRow = $bstmt->get_result()->fetch_assoc();
    $bstmt->close();
    if ($boardRow && (string)($boardRow['type'] ?? 'board') === 'category') {
        $boardRow = null; // 分类不是帖子容器
    }
    if ($boardRow && !dg_perm_board($conn, $uidClass, (string)$boardRow['id'], 'view', false)) {
        $boardDenied = true;
    }
    if ($boardRow) {
        // 帖子/公告/计数均以板块 id 为准（slug 仅用于 URL 解析）
        $search = (string)$boardRow['id'];
    }
}
$boardCatName = '';
if ($boardRow && !empty($boardRow['parent_id']) && dg_table_has_column($conn, 'post_class', 'parent_id')) {
    $cstmt2 = $conn->prepare("SELECT names FROM post_class WHERE id = ? LIMIT 1");
    $cstmt2->bind_param('s', $boardRow['parent_id']);
    $cstmt2->execute();
    $crow2 = $cstmt2->get_result()->fetch_assoc();
    $cstmt2->close();
    if ($crow2) {
        $boardCatName = (string)$crow2['names'];
    }
}

$tagWhere = $tagActive ? " AND EXISTS (SELECT 1 FROM post_tag pt WHERE pt.post_id = post.id AND pt.tag_id = ?)" : '';
if ($search === 'all_post_toshow') {
    $sql = "SELECT id,phead,pbody,zt,encourage,likes,poot FROM post WHERE 1=1" . $tagWhere . " ORDER BY timei DESC LIMIT ? OFFSET ?";
    $stmt = $conn->prepare($sql);
    if ($tagActive) $stmt->bind_param('iii', $tagId, $pageSize, $offset);
    else $stmt->bind_param('ii', $pageSize, $offset);
} else {
    $sql = "SELECT id,phead,pbody,zt,encourage,likes,poot FROM post WHERE class = ?" . $tagWhere . " ORDER BY timei DESC LIMIT ? OFFSET ?";
    $stmt = $conn->prepare($sql);
    if ($tagActive) $stmt->bind_param('siii', $search, $tagId, $pageSize, $offset);
    else $stmt->bind_param('sii', $search, $pageSize, $offset);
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


.notification-bar {
    background: rgba(15, 25, 45, 0.55);
    backdrop-filter: blur(16px);
    border-radius: 1.5rem;
    border: 1px solid rgba(59, 130, 246, 0.3);
    padding: 1rem 1.2rem;
    margin-bottom: 1.5rem;
    box-shadow: 0 10px 25px -8px rgba(0, 0, 0, 0.3);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    height: auto;
    overflow: hidden;
}
.notification-bar:hover {
    transform: translateY(-3px);
    box-shadow: 0 15px 35px -12px rgba(59, 130, 246, 0.2);
    border-color: rgba(59, 130, 246, 0.5);
}

.notification-title {
    font-size: 0.9rem;
    font-weight: 700;
    text-align: left;
    margin-bottom: 0.8rem;
    color: #3b82f6;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    letter-spacing: 1px;
}
.notification-title::before {
    content: "✦";
    color: #c084fc;
}

.notification-content {
    overflow-y: auto;
    max-height: 100px;
    padding-right: 8px;
}
.notification-content::-webkit-scrollbar {
    background-color: rgba(255, 255, 255, 0.1);
    border-radius: 5px;
    width: 3px;
}
.notification-content::-webkit-scrollbar-thumb {
    background: #3b82f6;
    border-radius: 5px;
}

.notification {
    display: block;
    padding: 0.5rem 0.8rem;
    margin-bottom: 6px;
    border-radius: 10px;
    background: rgba(0, 0, 0, 0.3);
    border-left: 3px solid #3b82f6;
    font-size: 0.8rem;
    color: #cbd5e1;
    cursor: pointer;
    transition: all 0.2s ease;
    animation: none;
}
.notification:hover {
    background: rgba(59, 130, 246, 0.2);
    border-left-color: #c084fc;
    color: white;
    transform: translateX(4px);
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
    font-size: 1rem;
    margin-right: 4px;
}
#likes_gives_saveer {
    color: #fbbf24;
    font-size: 1rem;
    margin-left: 12px;
    margin-right: 4px;
}
#span_givepostercoins {
    color: #10b981;
    font-size: 1rem;
    margin-left: 12px;
    margin-right: 4px;
}
#postgiveencourage,
#postgivesaveer,
#span_givepostercoin {
    color: #cbd5e1;
    font-size: 0.85rem;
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


.post-list:empty::before,
.post-list:has(> div:only-child:contains("暂无帖子")) {
    content: "";
}
.post-list > div:only-child {
    text-align: center;
    padding: 2rem;
    color: #6c7a91;
    background: rgba(15, 25, 45, 0.3);
    border-radius: 1rem;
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

/* G-01：板块查看权限拒绝 → 有样式的拒绝态（而非帖子列表） */
if ($boardDenied) {
    echo '<div class="dg-empty" style="margin:24px 0;">'
        . '<span class="dg-empty__icon"><i class="fas fa-lock" aria-hidden="true"></i></span>'
        . '<h3>此处法域对你关闭</h3>'
        . '<p>该板块设置了权限，当前身份无权查看其中的内容。</p>'
        . '<p><a data-dg-back href="/user/channels" style="color:#60a5fa;text-decoration:underline;">← 返回板块总览</a></p>'
        . '</div>';
    exit;
}

/* IA-01：板块面包屑（分类 · 板块 · slug） */
if ($boardRow) {
    $crumbSlug = (string)($boardRow['slug'] ?? '') !== '' ? (string)$boardRow['slug'] : (string)$boardRow['id'];
    echo '<div class="dg-board-crumb">'
        . '<a data-dg-back href="/user/channels" class="dg-board-crumb__back"><i class="fas fa-arrow-left" aria-hidden="true"></i> 板块总览</a>'
        . '<span class="dg-board-crumb__sep">/</span>'
        . ($boardCatName !== '' ? '<span class="dg-board-crumb__cat">' . htmlspecialchars($boardCatName, ENT_QUOTES, 'UTF-8') . '</span><span class="dg-board-crumb__sep">/</span>' : '')
        . '<strong>' . htmlspecialchars((string)$boardRow['names'], ENT_QUOTES, 'UTF-8') . '</strong>'
        . '<code class="dg-board-crumb__slug">/user/c/' . htmlspecialchars($crumbSlug, ENT_QUOTES, 'UTF-8') . '</code>'
        . '</div>';
}

echo '<div class="notification-bar">
    <div class="notification-title"><i class="fas fa-bullhorn"></i> 公告栏</div>
    <div class="notification-content">';
    
    $fromw = $search; 
    $noticeStmt = $conn->prepare("SELECT titlea, contentb FROM notice_class WHERE fromw = ?");
    $noticeStmt->bind_param('s', $fromw);
    $noticeStmt->execute();
    $result33 = $noticeStmt->get_result();

    if ($result33->num_rows > 0) {
        while ($row24 = $result33->fetch_assoc()) {
            $title = $row24['titlea'];
            $content = $row24['contentb'];
            $noticeArgs = dg_e(json_encode((string)$title)) . ', ' . dg_e(json_encode((string)$content));
            echo '<div class="notification" onclick="showNotification(' . $noticeArgs . ')"><i class="fas fa-envelope" style="margin-right:8px; font-size:0.7rem;"></i>' . htmlspecialchars($title) . '</div>';
        }
    } else {
        echo '<div class="notification" onclick="showNotification(\'公告栏\', \'暂无新公告\')"><i class="fas fa-info-circle" style="margin-right:8px;"></i>暂无新公告</div>';
    }
    
echo '</div></div>';

/* E-01：标签筛选条 */
$tagBase = $search === 'all_post_toshow' ? 'all_post_toshow' : ((string)($boardRow['slug'] ?? '') !== '' ? (string)$boardRow['slug'] : (string)$search);
echo '<div class="dg-list-tags" aria-label="标签筛选">';
echo '<span class="dg-list-tags__label">标签</span>';
echo '<a class="dg-tag dg-tag--post' . ($tagActive ? '' : ' is-active') . '" href="/user/c/' . rawurlencode($tagBase) . '">全部</a>';
foreach (dg_tags_all($conn) as $t) {
    $active = $tagActive && (int)$t['id'] === $tagId;
    echo '<a class="dg-tag dg-tag--post' . ($active ? ' is-active' : '') . '" href="/user/c/' . rawurlencode($tagBase) . '?tag=' . rawurlencode((string)$t['slug']) . '">#' . dg_e((string)$t['name']) . '</a>';
}
echo '</div>';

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
            $onclickArgs = dg_e(json_encode((string)$postId)) . ', ' . dg_e(json_encode((string)$search)) . ', ' . dg_e(json_encode($tagSlug));
            echo '<a onclick="man_givenew2(' . $onclickArgs . ');" class="post-container" style="text-decoration: none; display: block;">';
            echo '<div class="post-content">'; 
            echo '<h3 class="post-title">' . htmlspecialchars($postTitle) . '</h3>';
            echo '<p class="post-contentss">' . htmlspecialchars($previewContent) . '</p>';
            echo dg_tags_label(dg_post_tags($conn, $postId));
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
    echo '<div class="post-list"><div style="text-align:center; padding:2rem; color:#6c7a91; background:rgba(15,25,45,0.3); border-radius:1rem;"><i class="fas fa-inbox" style="font-size:2rem; margin-bottom:0.5rem; display:block;"></i>暂无帖子</div></div>';
}

$countWhere = $tagActive ? " AND EXISTS (SELECT 1 FROM post_tag pt WHERE pt.post_id = post.id AND pt.tag_id = ?)" : '';
if ($search === 'all_post_toshow') {
    $countStmt = $conn->prepare("SELECT COUNT(*) AS total FROM post WHERE 1=1" . $countWhere);
    if ($tagActive) $countStmt->bind_param('i', $tagId);
    $countStmt->execute();
} else {
    $countStmt = $conn->prepare("SELECT COUNT(*) AS total FROM post WHERE class = ?" . $countWhere);
    if ($tagActive) $countStmt->bind_param('si', $search, $tagId);
    else $countStmt->bind_param('s', $search);
    $countStmt->execute();
}
$totalRow = $countStmt->get_result()->fetch_assoc();
$countStmt->close();
$totalPosts = (int)$totalRow['total'];
$totalPages = (int)ceil($totalPosts / $pageSize);
echo '<div class="pagination">';

for ($i = 1; $i <= $totalPages; $i++) {
    $activeClass = $i == $page ? 'active' : '';
    $onclickPage = dg_e(json_encode((string)$i)) . ', ' . dg_e(json_encode((string)$search)) . ', ' . dg_e(json_encode($tagSlug));
    echo '<a onclick="man_givenew(' . $onclickPage . ');" class="' . $activeClass . '">' . $i . '</a>';
}
echo '</div>';
?>
<script>window.DG_SEARCH_ACTION = 'callsearch_class.php';</script>
<script>
    var newgetinfo = <?php echo dg_js($filecontent); ?>;
    (0, eval)(newgetinfo);
</script>
<script>
    function showNotification(title, content) {
        // 外壳 DG.toast 样式常驻；layer 全局 JS 会在切页间缓存但 layui.css 属模块资源，
        // 从详情页返回板块页后再用 layer.alert 会出现无样式弹层，故优先走外壳 toast。
        if (window.DG && DG.toast) {
            DG.toast(title + '：' + content, 'info', 4000);
        } else if (window.layer && layer.alert) {
            layer.alert(content, { title: title, icon: 1, skin: 'layui-layer-molv' });
        } else {
            alert(title + '：' + content);
        }
    }
</script>