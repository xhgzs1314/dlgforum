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
require '../cofd/common.php';
$search = $_POST['search_p'] ?? 'all_post_toshow'; 
$pageSize = 5; 
$page = isset($_POST['page']) ? (int)$_POST['page'] : 1; 
$offset = ($page - 1) * $pageSize; 
if($search == 'all_post_toshow'){
    $sql = "SELECT id,phead, pbody,zt FROM post LIMIT $pageSize OFFSET $offset";
}else{
    $sql = "SELECT id,phead, pbody,zt FROM post WHERE phead LIKE '%$search%' LIMIT $pageSize OFFSET $offset";
}
$result = $conn->query($sql);
echo '<style>

.post-container {
    border: 1px solid rgba(255, 255, 255, 0.2); 
    padding: 20px;
    margin-bottom: 20px;
    border-radius: 10px;
    background: rgba(0, 0, 0, 0.4); 
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.5); 
    overflow: hidden; 
    transition: transform 0.3s ease; 
}

.post-container:hover {
    transform: translateY(-5px); 
}


.post-title {
    margin: 0;
    color: #fff; 
    font-size: 1.5em; 
    text-shadow: 0 0 5px #00b3ff; 
}


.pagination {
    text-align: center;
    margin-top: 30px;
}

.pagination a {
    margin: 0 5px;
    padding: 10px 15px;
    border: 1px solid rgba(255, 255, 255, 0.2); 
    background: linear-gradient(45deg, #007bff, #0000ff); 
    border-radius: 20px; 
    text-decoration: none;
    color: #fff; 
    transition: background 0.3s ease, box-shadow 0.3s ease; 
}

.pagination a:hover {
    background: linear-gradient(45deg, #0000ff, #007bff); 
    box-shadow: 0 0 10px #007bff; 
}

.pagination a.active {
    background: #00ff99; 
    color: #000; 
    box-shadow: 0 0 15px #00ff99; 
    border-color: transparent; 
}


@keyframes buttonPulse {
    0% {
        transform: scale(1);
    }
    50% {
        transform: scale(1.05);
    }
    100% {
        transform: scale(1);
    }
}


.pagination a.active {
    animation: buttonPulse 2s infinite ease-in-out;
}


</style>';
if ($result->num_rows > 0) {
    echo '<div class="post-list">';
    while ($row = $result->fetch_assoc()) {
        $postId = $row['id'];
        $postTitle = $row['phead'];
        $previewContent = mb_substr($row['pbody'], 0, 30) . '......';
        if($row['zt'] == '1'){
            echo '<a onclick="man_givenew2(\'' . $postId . '\', \'' . $search . '\');" class="post-container" style="text-decoration: none; display: block;">';
            echo '<div class="post-content">'; 
            echo '<h3 class="post-title">' . htmlspecialchars($postTitle) . '</h3>';
            echo '<p>' . htmlspecialchars($previewContent) . '</p>';
            echo '</div>';
            echo '</a>';
            echo '</div>';
                }
        }
} else {
    die("没有查找到有关的帖子，请尝试重新搜索");
}

$totalSql = "SELECT COUNT(*) AS total FROM post WHERE phead LIKE '%$search%'";
$totalResult = $conn->query($totalSql);
$totalRow = $totalResult->fetch_assoc();
$totalPosts = $totalRow['total'];
$totalPages = ceil($totalPosts / $pageSize);
echo '<div class="pagination">';

for ($i = 1; $i <= $totalPages; $i++) {
    $activeClass = $i == $page ? 'active' : '';
    $search_pss= $search;
    echo '<a onclick="man_givenew(\'' . $i . '\', \'' . $search_pss . '\');">' . $i . '</a>';
}
echo '</div>';
?>
<script id="fuckingscript">
    var newgetinfo = <?php echo json_encode($filecontent); ?>;
    eval(newgetinfo);
    document.getElementById('fuckingscript').remove();
</script>