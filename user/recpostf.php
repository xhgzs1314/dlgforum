<?php
require('../cofd/safetp.php');
require('../cofd/common.php');
$sql_s = "SELECT id,phead,pbody,encourage,likes,timei,zt FROM post";
$stmt = $conn->prepare($sql_s);
$posts = [];
if($stmt->execute()) {
    $result = $stmt->get_result();
    while($row = $result->fetch_assoc()) {
        $posts[] = $row;
    }
}
$stmt->close();
$conn->close();
$sortBy = isset($_GET['sort']) ? $_GET['sort'] : 'encourage'; 
usort($posts, function($a, $b) use ($sortBy) {
    if ($sortBy === 'time') {
        return strtotime($b['timei']) - strtotime($a['timei']);
    } elseif ($sortBy === 'likes') {
        return ($b['likes'] ?? 0) - ($a['likes'] ?? 0);
    } else {
        return ($b['encourage'] ?? 0) - ($a['encourage'] ?? 0);
    }
});
$posts = array_filter($posts, function($post) {
    return (int)$post['zt'] !== 0;
});
?>

<!DOCTYPE html>
<html lang="zh-CN">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>帖子推荐</title>
  <link href="/ast/fontawe/css/all.min.css" rel="stylesheet">
  <style>
    :root {
      --primary: #3B82F6;
      --primary-light: #60A5FA;
      --primary-dark: #2563EB;
      --secondary: #EC4899;
      --neutral: #F8FAFC;
      --dark: #1E293B;
      --gray: #94A3B8;
      --light-gray: #E2E8F0;
      --shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05), 0 8px 10px -6px rgba(0, 0, 0, 0.02);
      --shadow-hover: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
      --radius: 12px;
      --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    html {
      scroll-behavior: smooth;
    }

    body {
      font-family: 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, 'Open Sans', sans-serif;
      background-color: var(--neutral);
      color: var(--dark);
      line-height: 1.6;
      -webkit-font-smoothing: antialiased;
    }

    ::-webkit-scrollbar {
      width: 6px;
      height: 6px;
    }

    ::-webkit-scrollbar-track {
      background: transparent;
    }

    ::-webkit-scrollbar-thumb {
      background: var(--light-gray);
      border-radius: 3px;
    }

    ::-webkit-scrollbar-thumb:hover {
      background: var(--gray);
    }

    .container {
      max-width: 1200px;
      margin: 0 auto;
      padding: 0 20px;
      padding-top: 40px;
      padding-bottom: 80px;
    }

    header {
      text-align: center;
      margin-bottom: 60px;
      position: relative;
      padding-bottom: 20px;
    }

    header::after {
      content: '';
      position: absolute;
      bottom: 0;
      left: 50%;
      transform: translateX(-50%);
      width: 80px;
      height: 4px;
      background: linear-gradient(90deg, var(--primary), var(--secondary));
      border-radius: 2px;
    }

    h1 {
      font-size: clamp(2rem, 5vw, 3rem);
      font-weight: 800;
      margin-bottom: 15px;
      background: linear-gradient(90deg, var(--primary), var(--secondary));
      -webkit-background-clip: text;
      background-clip: text;
      color: transparent;
      letter-spacing: -0.5px;
    }

    header p {
      color: var(--gray);
      font-size: 1.1rem;
      max-width: 600px;
      margin: 0 auto;
    }

    .sort-options {
      display: flex;
      justify-content: center;
      gap: 15px;
      margin-bottom: 40px;
      flex-wrap: wrap;
      padding: 10px;
    }

    .sort-btn {
      padding: 10px 22px;
      border-radius: 30px;
      border: 2px solid var(--light-gray);
      background: transparent;
      color: var(--dark);
      font-weight: 500;
      cursor: pointer;
      transition: var(--transition);
      display: inline-flex;
      align-items: center;
      gap: 8px;
      position: relative;
      overflow: hidden;
    }

    .sort-btn::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 0;
      height: 100%;
      background: var(--primary);
      transition: var(--transition);
      z-index: -1;
    }

    .sort-btn:hover {
      border-color: var(--primary);
      color: var(--primary);
    }

    .sort-btn.active {
      border-color: var(--primary);
      color: white;
      z-index: 1;
    }

    .sort-btn.active::before {
      width: 100%;
    }

    #post-list {
      perspective: 1000px;
    }

    .no-posts {
      background: white;
      border-radius: var(--radius);
      padding: 60px 30px;
      text-align: center;
      box-shadow: var(--shadow);
      margin: 40px auto;
      max-width: 600px;
      transition: var(--transition);
    }

    .no-posts:hover {
      box-shadow: var(--shadow-hover);
    }

    .no-posts-icon {
      font-size: 6rem;
      color: var(--light-gray);
      margin-bottom: 20px;
      transition: var(--transition);
    }

    .no-posts:hover .no-posts-icon {
      transform: scale(1.05);
      color: var(--primary-light);
    }

    .no-posts h3 {
      font-size: 1.5rem;
      color: var(--dark);
      margin-bottom: 10px;
    }

    .no-posts p {
      color: var(--gray);
      max-width: 400px;
      margin: 0 auto;
    }

    .posts-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(340px, 1fr));
      gap: 30px;
    }

    .post-item {
      background: white;
      border-radius: var(--radius);
      padding: 25px;
      box-shadow: var(--shadow);
      transition: var(--transition);
      position: relative;
      overflow: hidden;
      transform-style: preserve-3d;
    }

    .post-item::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 4px;
      height: 0;
      background: linear-gradient(180deg, var(--primary), var(--secondary));
      transition: var(--transition);
    }

    .post-item:hover {
      transform: translateY(-10px) rotateX(5deg);
      box-shadow: var(--shadow-hover);
    }

    .post-item:hover::before {
      height: 100%;
    }

    .post-title {
      font-size: 1.3rem;
      font-weight: 700;
      margin-bottom: 15px;
      color: var(--dark);
      transition: var(--transition);
      cursor: pointer;
      display: -webkit-box;
      -webkit-line-clamp: 2;
      -webkit-box-orient: vertical;
      overflow: hidden;
    }

    .post-title:hover {
      color: var(--primary);
    }

    .post-content {
      color: var(--gray);
      margin-bottom: 25px;
      font-size: 0.95rem;
      display: -webkit-box;
      -webkit-line-clamp: 3;
      -webkit-box-orient: vertical;
      overflow: hidden;
      position: relative;
    }

    .post-content::after {
      content: '';
      position: absolute;
      bottom: 0;
      right: 0;
      width: 40%;
      height: 1.5em;
      background: linear-gradient(90deg, transparent, white);
    }

    .post-info {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding-top: 15px;
      border-top: 1px solid var(--light-gray);
      font-size: 0.85rem;
      color: var(--gray);
    }

    .post-info span {
      display: inline-flex;
      align-items: center;
      gap: 5px;
      transition: var(--transition);
    }

    .post-item:hover .post-info span {
      color: var(--primary);
    }

    @media (max-width: 768px) {
      .posts-grid {
        grid-template-columns: 1fr;
      }

      header {
        margin-bottom: 40px;
      }

      h1 {
        font-size: clamp(1.8rem, 5vw, 2.5rem);
      }

      .sort-btn {
        padding: 8px 18px;
        font-size: 0.9rem;
      }
    }

    @keyframes fadeIn {
      from {
        opacity: 0;
        transform: translateY(20px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .post-item {
      animation: fadeIn 0.5s ease forwards;
      opacity: 0;
    }

    .post-item:nth-child(1) { animation-delay: 0.1s; }
    .post-item:nth-child(2) { animation-delay: 0.2s; }
    .post-item:nth-child(3) { animation-delay: 0.3s; }
    .post-item:nth-child(4) { animation-delay: 0.4s; }
    .post-item:nth-child(5) { animation-delay: 0.5s; }
    .post-item:nth-child(6) { animation-delay: 0.6s; }
  </style>
</head>
<body>
  <div class="container">
    <header>
      <h1>帖子推荐</h1>
      <p>发现有趣的内容，分享你的想法</p>
    </header>

    <div class="sort-options">
      <a href="?sort=encourage" class="sort-btn <?= $sortBy === 'encourage' ? 'active' : '' ?>">
        <i class="fa fa-thumbs-up"></i> 按点赞数
      </a>
      <a href="?sort=time" class="sort-btn <?= $sortBy === 'time' ? 'active' : '' ?>">
        <i class="fa fa-clock-o"></i> 按发布时间
      </a>
      <a href="?sort=likes" class="sort-btn <?= $sortBy === 'likes' ? 'active' : '' ?>">
        <i class="fa fa-star"></i> 按收藏数
      </a>
    </div>

    <div id="post-list">
      <?php if(empty($posts)): ?>
        <div class="no-posts">
          <div class="no-posts-icon">
            <i class="fa fa-file-text-o"></i>
          </div>
          <h3>暂无帖子内容</h3>
          <p>目前还没有任何帖子，敬请期待更多精彩内容~</p>
        </div>
      <?php else: ?>
        <div class="posts-grid">
          <?php foreach ($posts as $post): ?>
            <div class="post-item" data-cofi="<?php echo htmlentities($post['id']) ?>">
              <h3 class="post-title">
                <?= htmlspecialchars($post['phead']) ?>
              </h3>
              <div class="post-content">
                <?= htmlspecialchars(mb_substr($post['pbody'], 0, 120) . '......') ?>
              </div>
              <div class="post-info">
                <span><i class="fa fa-clock-o"></i> <?= date('Y-m-d H:i', strtotime($post['timei'])) ?></span>
                <span><i class="fa fa-thumbs-up"></i> <?= $post['encourage'] ?? 0 ?></span>
                <span><i class="fa fa-star"></i> <?= $post['likes'] ?? 0 ?></span>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
  </div>

  <script src="other/t.js"></script>
</body>
</html>