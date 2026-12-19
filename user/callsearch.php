<link rel="stylesheet" href="/ast/fontawe/css/all.min.css">
<?php
$filepath = './fok/jo.js';
$filecontent = file_get_contents($filepath);
define('token','yhalpomxhys0183');
if ($_SERVER['REQUEST_METHOD']!== 'POST') {
    header('HTTP/1.0 404 Forbidden');
    exit;
}
$auth_token = isset($_POST['token'])? $_POST['token'] : null;
if ($auth_token === null) {
    header('HTTP/1.0 404 Forbidden');
    exit;
}
if($auth_token != token) {
    header('HTTP/1.0 405 Forbidden');
    exit;
}
require('../cofd/safetp.php');
require '../cofd/common.php';
$search = $_POST['search_p'] ?? 'all_post_toshow'; 
$pageSize = 5; 
$page = isset($_POST['page']) ? (int)$_POST['page'] : 1; 
$offset = ($page - 1) * $pageSize; 
if($search == 'all_post_toshow'){
    $sql = "SELECT id,phead, pbody,zt,encourage,likes,poot FROM post LIMIT $pageSize OFFSET $offset";
}else{
    $sql = "SELECT id,phead, pbody,zt,encourage,likes,poot FROM post WHERE phead LIKE '%$search%' LIMIT $pageSize OFFSET $offset";
}
$result = $conn->query($sql);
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
</style><link rel="stylesheet" href="/ast/dg/tokens.css"><link rel="stylesheet" href="/ast/dg/results.css"><script src="/ast/dg/theme.js"></script>';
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
            echo '<a onclick="man_givenew2(\'' . $postId . '\', \'' . addslashes($search) . '\');" class="post-container" style="text-decoration: none; display: block;">';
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

$totalSql = "SELECT COUNT(*) AS total FROM post WHERE phead LIKE '%$search%'";
$totalResult = $conn->query($totalSql);
$totalRow = $totalResult->fetch_assoc();
$totalPosts = $totalRow['total'];
$totalPages = ceil($totalPosts / $pageSize);
echo '<div class="pagination">';

for ($i = 1; $i <= $totalPages; $i++) {
    $activeClass = $i == $page ? 'active' : '';
    $search_pss = $search;
    echo '<a onclick="man_givenew(\'' . $i . '\', \'' . addslashes($search_pss) . '\');" class="' . $activeClass . '">' . $i . '</a>';
}
echo '</div>';
?>
<script id="fuckingscript">
    var newgetinfo = <?php echo json_encode($filecontent); ?>;
    eval(newgetinfo);
    document.getElementById('fuckingscript').remove();
</script>