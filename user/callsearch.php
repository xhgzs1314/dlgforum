<?php
require '../cofd/common.php';
$search = $_GET['search_p']; 
$pageSize = 5; 
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1; 
$offset = ($page - 1) * $pageSize; 
$sql = "SELECT id,phead, pbody,zt FROM post WHERE phead LIKE '%$search%' LIMIT $pageSize OFFSET $offset";
$result = $conn->query($sql);
echo '<style>
    .post-container {
        border: 1px solid #ddd;
        padding: 10px;
        margin-bottom: 10px;
        border-radius: 5px;
    }
    .post-title {
        margin: 0;
        color: #333;
    }
    .pagination {
        text-align: center;
        margin-top: 20px;
    }
    .pagination a {
        margin: 0 5px;
        padding: 5px 10px;
        border: 1px solid #ddd;
        border-radius: 5px;
        text-decoration: none;
        color: #333;
    }
    .pagination a.active {
        background-color: #007bff;
        color: white;
        border-color: #007bff;
    }
</style>';
if ($result->num_rows > 0) {
    echo '<div class="post-list">';
    while ($row = $result->fetch_assoc()) {
        $postId = $row['id'];
        $postTitle = $row['phead'];
        $previewContent = mb_substr($row['pbody'], 0, 30) . '......';
        if($row['zt'] == '1'){
            echo '<a href="gctdxq.php?id=' . $postId . '" class="post-container" style="text-decoration: none; display: block;">';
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
    $pageLink = $_SERVER['PHP_SELF'] . "?page=$i&search_p=" . urlencode($search);
    echo '<a href="' . $pageLink . '" class="' . $activeClass . '">' . $i . '</a>';
}
echo '</div>';
?>