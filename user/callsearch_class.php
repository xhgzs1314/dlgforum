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
    $sql = "SELECT id,phead, pbody,zt,encourage,likes,poot FROM post WHERE class='$search' LIMIT $pageSize OFFSET $offset";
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
.post-contentss{
    color: #fff; 
    font-size: 1em; 
    text-shadow: 0 0 5px #ff00ff; 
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

#likes_gives_gooder{
    color: #ff6d57;  
    margin-right: 10px;
}
    #likes_gives_saveer{
    color: #ff6d57;  
    margin-left:10px;
    margin-right: 10px;
    }
#span_givepostercoins{
    color: #ff6d57;  
    margin-left:10px;
    margin-right: 10px;
}
#span_givepostercoin{
    color:  #ffdd57;  
}
#postgiveencourage{
    color: #ffdd57;  
}
#postgivesaveer{
    color: #ffdd57;  
}
.notification-bar {
    background-color: #1e1e1e;
    color: #fff;
    padding: 10px;
    overflow-x: hidden;
    overflow-y: auto;
    white-space: nowrap;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.5);
    position: relative;
    height: 125px;
    margin-bottom: 15px;
}

.notification-title {
    font-size: 18px;
    font-weight: bold;
    text-align: center;
    margin-bottom: 10px;
}

.notification-content {
    overflow-y: auto;
    height: 90px;
}
.notification-bar::-webkit-scrollbar {
    background-color: #888;   
    border-radius: 5px;      
    display: none;            

}

.notification-content::-webkit-scrollbar {
    background-color: #888;   
    border-radius: 5px;       
}
.notification {
    display: block;
    padding: 5px 10px;
    margin-bottom: 5px;
    border-radius: 5px;
    background-color: #333;
    animation: slideIn 5s linear infinite;
}

@keyframes slideIn {
    0% { transform: translateY(100%); }
    100% { transform: translateY(-100%); }
}

</style>';
?>
<div class="notification-bar">
    <div class="notification-title">公告栏</div>
    <div class="notification-content">
        <?php
        $fromw = $search; 
        $sql = "SELECT titlea, contentb FROM notice_class WHERE fromw='$fromw'";
        $result33 = $conn->query($sql);

        if ($result33->num_rows > 0) {
            while ($row24 = $result33->fetch_assoc()) {
                $title = $row24['titlea'];
                $content = $row24['contentb'];
                echo '<div class="notification" onclick="showNotification(\'' . $title . '\', \'' . $content . '\')">' . htmlspecialchars($title) . '</div>';
            }
        }else{
            echo '<div class="notification" onclick="showNotification(\'公告栏\', \'暂无新公告\')">暂无新公告</div>';
        }
        ?>
    </div>
</div>
<?php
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
        $previewContent = mb_substr($row['pbody'], 0, 30) . '......';
        if($row['zt'] == '1'){
            echo '<a onclick="man_givenew2(\'' . $postId . '\', \'' . $search . '\');" class="post-container" style="text-decoration: none; display: block;">';
            echo '<div class="post-content">'; 
            echo '<h3 class="post-title">' . htmlspecialchars($postTitle) . '</h3>';
            echo '<p class="post-contentss">' . ($previewContent) . '</p>';
            echo '</div>';
            echo '<i id="likes_gives_gooder" class="fas fa-thumbs-up fa-2x"></i><span id="postgiveencourage">'.$row['encourage'].'</span> <i id="likes_gives_saveer" class="fas fa-bookmark fa-2x"></i><span id="postgivesaveer">'.$row['likes'].'</span> <i id="span_givepostercoins" class="fas fa-money-bill fa-2x"></i><span id="span_givepostercoin">'.$row['poot'].'</span>';
            echo '</a>';
            echo '</div>';
                }
        }
} else {
    echo '<div class="post-list">暂无帖子</div>';
}

$totalSql = "SELECT COUNT(*) AS total FROM post WHERE class = '$search'";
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
<script>
    function showNotification(title, content) {
        parent.layer.alert(content);
    }
</script>