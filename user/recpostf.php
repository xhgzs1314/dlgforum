<?php
require('../cofd/safetp.php');
require('../cofd/common.php');

$sql_s = "SELECT id,phead,pbody,encourage,likes,timei,zt FROM post";
$stmt = $conn->prepare($sql_s);
$posts = [];
if ($stmt->execute()) {
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $posts[] = $row;
    }
}
$stmt->close();
$conn->close();

$sortBy = isset($_GET['sort']) ? $_GET['sort'] : 'encourage';
if (!in_array($sortBy, ['encourage', 'time', 'likes'], true)) {
    $sortBy = 'encourage';
}
usort($posts, function ($a, $b) use ($sortBy) {
    if ($sortBy === 'time') {
        return strtotime((string)$b['timei']) - strtotime((string)$a['timei']);
    } elseif ($sortBy === 'likes') {
        return ($b['likes'] ?? 0) - ($a['likes'] ?? 0);
    } else {
        return ($b['encourage'] ?? 0) - ($a['encourage'] ?? 0);
    }
});
$posts = array_values(array_filter($posts, function ($post) {
    return (int)$post['zt'] !== 0;
}));
function rp_e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#070a10">
    <title>灵境·藏经阁 | 帖子推荐</title>
    <script src="/ast/dg/theme.js"></script>
    <link rel="stylesheet" href="/ast/dg/tokens.css">
    <link rel="stylesheet" href="/ast/dg/pages.css">
    <link rel="stylesheet" href="/ast/fontawe/css/all.min.css">
</head>
<body class="dg-page">
<div class="dg-grain" aria-hidden="true"></div>
<main class="pg">
    <section class="scroll-stage">
        <div class="scroll-stage__main">
            <span class="dg-kicker">Scroll Pavilion</span>
            <h1>藏经阁 <span class="badge">帖子推荐</span></h1>
            <p>探索万千仙途，发现精彩论述 · 共 <?php echo count($posts); ?> 篇可读帖文</p>
        </div>
        <nav class="sort-bar" aria-label="排序方式">
            <a href="?sort=encourage" class="<?= $sortBy === 'encourage' ? 'is-active' : '' ?>">
                <i class="fas fa-thumbs-up" aria-hidden="true"></i> 大道点赞
            </a>
            <a href="?sort=time" class="<?= $sortBy === 'time' ? 'is-active' : '' ?>">
                <i class="fas fa-clock" aria-hidden="true"></i> 最新出世
            </a>
            <a href="?sort=likes" class="<?= $sortBy === 'likes' ? 'is-active' : '' ?>">
                <i class="fas fa-star" aria-hidden="true"></i> 收藏热榜
            </a>
        </nav>
    </section>

    <div id="post-list">
        <?php if (empty($posts)): ?>
            <div class="dg-empty">
                <span class="dg-empty__icon"><i class="fas fa-inbox" aria-hidden="true"></i></span>
                <h3>暂无帖子</h3>
                <p>目前还没有任何帖子，去「发布帖子」写下第一篇修行笔记吧。</p>
            </div>
        <?php else: ?>
            <div class="thread-grid">
                <?php foreach ($posts as $i => $post):
                    $plain = strip_tags((string)$post['pbody']);
                    $excerpt = function_exists('mb_substr') ? mb_substr($plain, 0, 130) : substr($plain, 0, 130);
                    $ts = strtotime((string)$post['timei']);
                    $date = $ts ? date('Y-m-d', $ts) : rp_e($post['timei']);
                ?>
                    <article class="post-card dg-hover-card" data-cofi="<?php echo rp_e($post['id']); ?>" tabindex="0" role="link" aria-label="<?php echo rp_e($post['phead']); ?>">
                        <span class="post-card__no">No.<?php echo str_pad((string)($i + 1), 2, '0', STR_PAD_LEFT); ?></span>
                        <div class="dg-hover-actions" aria-label="快捷操作">
                            <button type="button" data-act="copy" title="复制标题" aria-label="复制标题"><i class="far fa-copy" aria-hidden="true"></i></button>
                            <button type="button" data-act="read" title="阅读全文" aria-label="阅读全文"><i class="fas fa-arrow-up-right-from-square" aria-hidden="true"></i></button>
                        </div>
                        <h3 class="post-title"><?php echo rp_e($post['phead']); ?></h3>
                        <p class="post-excerpt"><?php echo rp_e($excerpt); ?><?php echo mb_strlen($plain) > 130 ? '…' : ''; ?></p>
                        <div class="post-meta">
                            <span class="post-time"><i class="far fa-calendar" aria-hidden="true"></i><span><?php echo $date; ?></span></span>
                            <span class="meta-stats">
                                <span title="点赞"><i class="fas fa-thumbs-up" aria-hidden="true"></i> <?php echo (int)($post['encourage'] ?? 0); ?></span>
                                <span title="收藏"><i class="fas fa-star" aria-hidden="true"></i> <?php echo (int)($post['likes'] ?? 0); ?></span>
                            </span>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</main>

<script>
(function () {
    var TOKEN = window.DG_TOKEN || '';
    function openPost(id, title) {
        var form = document.createElement('form');
        form.method = 'POST';
        form.action = 'gctdxq.php';
        form.style.display = 'none';
        [
            ['token', TOKEN],
            ['id', id],
            ['search_content', title]
        ].forEach(function (pair) {
            var input = document.createElement('input');
            input.type = 'hidden';
            input.name = pair[0];
            input.value = pair[1];
            form.appendChild(input);
        });
        document.body.appendChild(form);
        form.submit();
    }
    document.querySelectorAll('.post-card').forEach(function (card) {
        var title = (card.querySelector('.post-title') || {}).textContent || '';
        var id = card.getAttribute('data-cofi');
        card.addEventListener('click', function (e) {
            if (e.target.closest('.dg-hover-actions')) return;
            openPost(id, title);
        });
        card.addEventListener('keydown', function (e) {
            if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); openPost(id, title); }
        });
        var copyBtn = card.querySelector('[data-act="copy"]');
        if (copyBtn) copyBtn.addEventListener('click', function (e) {
            e.stopPropagation();
            if (window.DG) DG.copy(title);
            else if (navigator.clipboard) navigator.clipboard.writeText(title);
        });
        var readBtn = card.querySelector('[data-act="read"]');
        if (readBtn) readBtn.addEventListener('click', function (e) {
            e.stopPropagation();
            openPost(id, title);
        });
    });
})();
</script>
</body>
</html>
