<?php
require('setting.php');
require('cofd/common.php');
$forums = [];
$sql_forums = "SELECT id, names, describeion, levels FROM post_class ORDER BY levels ASC";
$result_forums = $conn->query($sql_forums);
if ($result_forums && $result_forums->num_rows > 0) {
    while($row = $result_forums->fetch_assoc()) {
        $forum_id = $row['id'];
        $sql_count = "SELECT COUNT(*) as cnt FROM post WHERE class = '$forum_id'";
        $count_result = $conn->query($sql_count);
        $post_count = 0;
        if ($count_result && $count_result->num_rows > 0) {
            $count_row = $count_result->fetch_assoc();
            $post_count = $count_row['cnt'];
        }
        $icon = 'fa-comments';
        if (strpos($row['names'], '技术') !== false || strpos($row['names'], '秘籍') !== false) {
            $icon = 'fa-code';
        } elseif (strpos($row['names'], '交易') !== false || strpos($row['names'], '资源') !== false) {
            $icon = 'fa-gem';
        } elseif (strpos($row['names'], '反馈') !== false || strpos($row['names'], '建设') !== false) {
            $icon = 'fa-tools';
        }
        
        $forums[] = [
            'id' => $row['id'],
            'name' => $row['names'],
            'desc' => $row['describeion'] ?: '暂无描述',
            'icon' => $icon,
            'posts' => $post_count
        ];
    }
}
if (empty($forums)) {
    $forums = [
        ['id' => '1', 'name' => '散修茶话', 'desc' => '闲聊·心得·日常分享', 'icon' => 'fa-comments', 'posts' => 0],
        ['id' => '2', 'name' => '功法秘籍', 'desc' => '技术教程·代码心法', 'icon' => 'fa-code', 'posts' => 0],
        ['id' => '3', 'name' => '灵宝交易', 'desc' => '资源置换·合作邀约', 'icon' => 'fa-gem', 'posts' => 0],
        ['id' => '4', 'name' => '洞府建设', 'desc' => '站点反馈·功能建议', 'icon' => 'fa-tools', 'posts' => 0]
    ];
}
$posts = [];
$sql_posts = "SELECT id, phead, fromer, timei, poot, class FROM post ORDER BY timei DESC LIMIT 10";
$result_posts = $conn->query($sql_posts);
if ($result_posts && $result_posts->num_rows > 0) {
    while($row = $result_posts->fetch_assoc()) {
        $time = $row['timei'] ?: '未知时间';
        if (strpos($time, '-') !== false) {
            $time_parts = explode(' ', $time);
            $time = $time_parts[0] ?? $time;
        }
        
        $posts[] = [
            'id' => $row['id'],
            'title' => $row['phead'] ?: '无标题',
            'author' => $row['fromer'] ?: '匿名散修',
            'replies' => $row['poot'] ?: 0,
            'time' => $time,
            'class' => $row['class']
        ];
    }
}
if (empty($posts)) {
    $posts = [
        ['id' => '1', 'title' => '论 PHP 8.3 新特性在实际项目中的应用', 'author' => '云游道人', 'replies' => '23', 'time' => '2小时前', 'class' => ''],
        ['id' => '2', 'title' => '前端架构演进：从 jQuery 到 React 19', 'author' => '剑客阿良', 'replies' => '47', 'time' => '5小时前', 'class' => ''],
        ['id' => '3', 'title' => '散修聚会：2025 成都技术沙龙报名开启', 'author' => '无名散修', 'replies' => '89', 'time' => '昨天', 'class' => '']
    ];
}
$total_users = 0;
$sql_users = "SELECT COUNT(*) as cnt FROM user";
$result_users = $conn->query($sql_users);
if ($result_users && $result_users->num_rows > 0) {
    $user_row = $result_users->fetch_assoc();
    $total_users = $user_row['cnt'];
}

$total_posts = 0;
$sql_total_posts = "SELECT COUNT(*) as cnt FROM post";
$result_total_posts = $conn->query($sql_total_posts);
if ($result_total_posts && $result_total_posts->num_rows > 0) {
    $post_row = $result_total_posts->fetch_assoc();
    $total_posts = $post_row['cnt'];
}
$activity_rate = 98;
if ($total_users > 0) {
    $sql_active = "SELECT COUNT(DISTINCT fromer) as cnt FROM post WHERE timei >= DATE_SUB(NOW(), INTERVAL 7 DAY)";
    $result_active = $conn->query($sql_active);
    if ($result_active && $result_active->num_rows > 0) {
        $active_row = $result_active->fetch_assoc();
        $active_users = $active_row['cnt'];
        $activity_rate = round(($active_users / $total_users) * 100);
    }
}
$display_users = $total_users > 1000 ? round($total_users / 1000, 1) . 'k' : $total_users;
$display_posts = $total_posts > 1000 ? round($total_posts / 1000, 1) . 'k' : $total_posts;

$conn->close();
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="description" content="散修聚落 - 一个自由、纯粹的技术交流社区">
    <title><?php echo $setting_dexs_array['title']; ?> · 散修聚落</title>
    <link rel="stylesheet" href="/ast/fontawe/css/all.min.css">
    <link rel="stylesheet" href="/yhxplus/stable/authgame/auth1.1.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700;14..32,800&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #0a0c15;
            color: #e8edf5;
            line-height: 1.5;
        }


        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        ::-webkit-scrollbar-track {
            background: #1a1f2e;
            border-radius: 10px;
        }
        ::-webkit-scrollbar-thumb {
            background: #3b82f6;
            border-radius: 10px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #60a5fa;
        }

    
        .navbar {
            position: sticky;
            top: 0;
            z-index: 100;
            background: rgba(10, 12, 21, 0.85);
            backdrop-filter: blur(16px);
            border-bottom: 1px solid rgba(59, 130, 246, 0.2);
        }

        .nav-container {
            max-width: 1280px;
            margin: 0 auto;
            padding: 0.8rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .logo i {
            font-size: 1.8rem;
            color: #3b82f6;
        }

        .logo h1 {
            font-size: 1.5rem;
            font-weight: 700;
            background: linear-gradient(135deg, #fff, #94a3f8);
            background-clip: text;
            -webkit-background-clip: text;
            color: transparent;
        }

        .nav-links {
            display: flex;
            gap: 2rem;
            align-items: center;
        }

        .nav-links a {
            color: #9ca3af;
            text-decoration: none;
            font-weight: 500;
            transition: 0.2s;
            cursor: pointer;
            font-size: 0.95rem;
        }

        .nav-links a:hover {
            color: #60a5fa;
        }

        .nav-links a.active {
            color: #3b82f6;
            border-bottom: 2px solid #3b82f6;
            padding-bottom: 0.25rem;
        }

        .auth-buttons {
            display: flex;
            gap: 0.8rem;
        }

        .btn-outline {
            background: transparent;
            border: 1px solid #3b82f6;
            color: #3b82f6;
            padding: 0.5rem 1.2rem;
            border-radius: 2rem;
            font-weight: 600;
            cursor: pointer;
            transition: 0.2s;
        }

        .btn-outline:hover {
            background: rgba(59, 130, 246, 0.15);
            border-color: #60a5fa;
        }

        .btn-primary {
            background: linear-gradient(135deg, #3b82f6, #6366f1);
            border: none;
            color: white;
            padding: 0.5rem 1.2rem;
            border-radius: 2rem;
            font-weight: 600;
            cursor: pointer;
            transition: 0.2s;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.4);
        }

 
        .main-container {
            max-width: 1280px;
            margin: 0 auto;
            padding: 2rem;
        }

 
        .hero-banner {
            background: linear-gradient(145deg, #111827, #0f172a);
            border-radius: 1.5rem;
            padding: 3rem 2.5rem;
            margin-bottom: 2.5rem;
            border: 1px solid rgba(59, 130, 246, 0.2);
            text-align: center;
        }

        .hero-banner h2 {
            font-size: 2.2rem;
            font-weight: 800;
            margin-bottom: 1rem;
            background: linear-gradient(135deg, #f0f9ff, #bae6fd);
            background-clip: text;
            -webkit-background-clip: text;
            color: transparent;
        }

        .hero-banner p {
            color: #9ca3af;
            max-width: 600px;
            margin: 0 auto 1.5rem;
        }

        .stats-row {
            display: flex;
            justify-content: center;
            gap: 2rem;
            margin-top: 1.5rem;
        }

        .stat-item {
            text-align: center;
        }

        .stat-number {
            font-size: 1.5rem;
            font-weight: 700;
            color: #3b82f6;
        }

        .stat-label {
            font-size: 0.8rem;
            color: #6c7a91;
        }

      
        .section-title {
            font-size: 1.5rem;
            font-weight: 600;
            margin: 2rem 0 1.2rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .section-title i {
            color: #3b82f6;
        }

        .forums-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 1.2rem;
            margin-bottom: 2rem;
        }

        .forum-card {
            background: #111827;
            border-radius: 1rem;
            padding: 1.2rem;
            transition: all 0.2s;
            border: 1px solid #1f2937;
            cursor: pointer;
        }

        .forum-card:hover {
            border-color: #3b82f6;
            transform: translateY(-3px);
            background: #1a1f2e;
        }

        .forum-header {
            display: flex;
            align-items: center;
            gap: 0.8rem;
            margin-bottom: 0.8rem;
        }

        .forum-icon {
            width: 40px;
            height: 40px;
            background: linear-gradient(145deg, #1e293b, #0f172a);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .forum-icon i {
            font-size: 1.2rem;
            color: #3b82f6;
        }

        .forum-name {
            font-weight: 600;
            font-size: 1.1rem;
        }

        .forum-desc {
            font-size: 0.8rem;
            color: #9ca3af;
            margin-bottom: 0.8rem;
            line-height: 1.4;
        }

        .forum-stats {
            display: flex;
            gap: 1rem;
            font-size: 0.7rem;
            color: #6c7a91;
        }

   
        .posts-list {
            background: #111827;
            border-radius: 1rem;
            border: 1px solid #1f2937;
            overflow: hidden;
        }

        .post-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 1.2rem;
            border-bottom: 1px solid #1a1f2e;
            transition: 0.15s;
            cursor: pointer;
        }

        .post-item:hover {
            background: #1a1f2e;
        }

        .post-info {
            flex: 1;
        }

        .post-title {
            font-weight: 500;
            margin-bottom: 0.3rem;
        }

        .post-meta {
            font-size: 0.7rem;
            color: #6c7a91;
            display: flex;
            gap: 1rem;
        }

        .post-replies {
            text-align: right;
            font-size: 0.8rem;
            color: #3b82f6;
        }

    
        .footer {
            border-top: 1px solid #1f2937;
            margin-top: 3rem;
            padding: 2rem;
            text-align: center;
            color: #6c7a91;
            font-size: 0.8rem;
        }


        @media (max-width: 768px) {
            .nav-container {
                flex-direction: column;
            }
            .hero-banner h2 {
                font-size: 1.5rem;
            }
            .stats-row {
                flex-wrap: wrap;
                gap: 1rem;
            }
        }
    </style>
</head>
<body>

<nav class="navbar">
    <div class="nav-container">
        <div class="logo">
            <i class="fas fa-dragon"></i>
            <h1><?php echo $setting_dexs_array['title']; ?></h1>
        </div>
        <div class="nav-links">
            <a class="active">首页</a>
            <a id="exploreLink">发现</a>
        </div>
        <div class="auth-buttons" id="authButtons">
            <button class="btn-outline" id="loginBtn">登录</button>
            <button class="btn-primary" id="registerBtn">注册</button>
        </div>
    </div>
</nav>

<main class="main-container">
    <div class="hero-banner">
        <h2>乔迁新居十里地，从此我辈皆散修</h2>
        <p>自由、纯粹、不设限 · 技术与思想的交汇之地</p>
        <button class="btn-primary" id="enterBtn" style="padding: 0.7rem 2rem;"> 探索新世界</button>
        <div class="stats-row">
            <div class="stat-item"><div class="stat-number"><?php echo $display_users; ?></div><div class="stat-label">成员</div></div>
            <div class="stat-item"><div class="stat-number"><?php echo $display_posts; ?></div><div class="stat-label">帖子</div></div>
            <div class="stat-item"><div class="stat-number"><?php echo $activity_rate; ?>%</div><div class="stat-label">活跃度</div></div>
        </div>
    </div>

    <div class="section-title"><i class="fas fa-layer-group"></i> 讨论板块</div>
    <div class="forums-grid" id="forumsGrid">
        <?php foreach($forums as $forum): ?>
        <div class="forum-card" onclick="redirectToAuth('login')">
            <div class="forum-header">
                <div class="forum-icon"><i class="fas <?php echo $forum['icon']; ?>"></i></div>
                <div class="forum-name"><?php echo htmlspecialchars($forum['name']); ?></div>
            </div>
            <div class="forum-desc"><?php echo htmlspecialchars($forum['desc']); ?></div>
            <div class="forum-stats"><span> <?php echo $forum['posts']; ?> 帖子</span></div>
        </div>
        <?php endforeach; ?>
    </div>

    <div class="section-title"><i class="fas fa-fire"></i> 最新热议</div>
    <div class="posts-list" id="postsList">
        <?php foreach($posts as $post): ?>
        <div class="post-item" onclick="redirectToAuth('login')">
            <div class="post-info">
                <div class="post-title"><?php echo htmlspecialchars($post['title']); ?></div>
                <div class="post-meta"><span> <?php echo htmlspecialchars($post['author']); ?></span><span> <?php echo htmlspecialchars($post['time']); ?></span></div>
            </div>
            <div class="post-replies"> <?php echo $post['replies']; ?></div>
        </div>
        <?php endforeach; ?>
    </div>
</main>

<footer class="footer">
    <p><?php echo $setting_dexs_array['title']; ?> · 不与万物争锋，于此独善其身</p>
    <p style="margin-top: 0.5rem;">&copy; 2026 散修聚落 | 灵感源于旷野</p>
</footer>

<script src="/ast/layui/layui.js"></script>
<script src="/yhxplus/stable/authgame/auth1.1.js"></script>
<script>
    const loginBtn = document.getElementById('loginBtn');
    const registerBtn = document.getElementById('registerBtn');
    const enterBtn = document.getElementById('enterBtn');
    const exploreLink = document.getElementById('exploreLink');
    const currentUrl = encodeURIComponent(window.location.href);
    
    function redirectToAuth(mode) {
        window.location.href = `/user/`;
    }

    loginBtn.addEventListener('click', () => redirectToAuth('login'));
    registerBtn.addEventListener('click', () => redirectToAuth('register'));
    enterBtn.addEventListener('click', () => redirectToAuth('login'));
    exploreLink.addEventListener('click', () => redirectToAuth('login'));
</script>
</body>
</html>