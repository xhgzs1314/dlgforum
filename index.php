<?php
require('setting.php');
require('cofd/common.php');
$forums = [];
$forumNames = [];
$sql_forums = "SELECT * FROM post_class";
$result_forums = $conn->query($sql_forums);
$forumRows = [];
if ($result_forums && $result_forums->num_rows > 0) {
    while($row = $result_forums->fetch_assoc()) {
        if ((isset($row['type']) ? (string)$row['type'] : 'board') === 'category') {
            continue;
        }
        $forumRows[] = $row;
    }
    $result_forums->close();
}
usort($forumRows, function ($a, $b) {
    $pa = (int)($a['position'] ?? 0);
    $pb = (int)($b['position'] ?? 0);
    if ($pa !== $pb) return $pa - $pb;
    return strcmp((string)$a['names'], (string)$b['names']);
});
foreach ($forumRows as $row) {
        $forum_id = (string)$row['id'];
        $stmt_count = $conn->prepare("SELECT COUNT(*) as cnt FROM post WHERE class = ?");
        $stmt_count->bind_param('s', $forum_id);
        $stmt_count->execute();
        $count_result = $stmt_count->get_result();
        $post_count = 0;
        if ($count_result && $count_result->num_rows > 0) {
            $count_row = $count_result->fetch_assoc();
            $post_count = $count_row['cnt'];
        }
        $stmt_count->close();
        $icon = 'fa-comments';
        if (strpos($row['names'], '技术') !== false || strpos($row['names'], '秘籍') !== false || strpos($row['names'], '功法') !== false) {
            $icon = 'fa-code';
        } elseif (strpos($row['names'], '交易') !== false || strpos($row['names'], '资源') !== false || strpos($row['names'], '灵宝') !== false) {
            $icon = 'fa-gem';
        } elseif (strpos($row['names'], '反馈') !== false || strpos($row['names'], '建设') !== false || strpos($row['names'], '洞府') !== false) {
            $icon = 'fa-tools';
        }

        $forumNames[$forum_id] = $row['names'];
        $forums[] = [
            'id' => $row['id'],
            'name' => $row['names'],
            'desc' => $row['describeion'] ?: '暂无描述',
            'icon' => $icon,
            'posts' => $post_count
        ];
}
$posts = [];
$sql_posts = "SELECT p.id, p.phead, p.fromer, p.timei, p.poot, p.class,
              (SELECT u.uname FROM user u WHERE u.id = p.fromer LIMIT 1) AS uname
              FROM post p
              ORDER BY p.timei DESC LIMIT 10";
$result_posts = $conn->query($sql_posts);
if ($result_posts && $result_posts->num_rows > 0) {
    while($row = $result_posts->fetch_assoc()) {
        $rawTime = $row['timei'] ?: '';
        $ts = $rawTime ? strtotime($rawTime) : false;
        $displayTime = $ts ? date('Y-m-d', $ts) : ($rawTime ?: '未知时间');
        $posts[] = [
            'id' => $row['id'],
            'title' => $row['phead'] ?: '无标题',
            'author' => $row['uname'] ?: ($row['fromer'] ?: '匿名散修'),
            'author_id' => (string)$row['fromer'],
            'color' => '',
            'replies' => (int)($row['poot'] ?: 0),
            'time' => $displayTime,
            'class' => $row['class'],
            'board' => $forumNames[$row['class']] ?? ''
        ];
    }
}
$total_users = 0;
$sql_users = "SELECT COUNT(*) as cnt FROM user";
$result_users = $conn->query($sql_users);
if ($result_users && $result_users->num_rows > 0) {
    $user_row = $result_users->fetch_assoc();
    $total_users = (int)$user_row['cnt'];
}

$total_posts = 0;
$sql_total_posts = "SELECT COUNT(*) as cnt FROM post";
$result_total_posts = $conn->query($sql_total_posts);
if ($result_total_posts && $result_total_posts->num_rows > 0) {
    $post_row = $result_total_posts->fetch_assoc();
    $total_posts = (int)$post_row['cnt'];
}
$activity_rate = 0;
if ($total_users > 0) {
    $sql_active = "SELECT COUNT(DISTINCT fromer) as cnt FROM post WHERE timei >= DATE_SUB(NOW(), INTERVAL 7 DAY)";
    $result_active = $conn->query($sql_active);
    if ($result_active && $result_active->num_rows > 0) {
        $active_row = $result_active->fetch_assoc();
        $active_users = (int)$active_row['cnt'];
        $activity_rate = (int)round(($active_users / $total_users) * 100);
    }
}
$display_users = $total_users > 1000 ? round($total_users / 1000, 1) . 'k' : $total_users;
$display_posts = $total_posts > 1000 ? round($total_posts / 1000, 1) . 'k' : $total_posts;
// B-02a：作者角色色批量解析（连接关闭前完成）
$authorColors = dg_role_color_map($conn, array_column($posts, 'author_id'));
foreach ($posts as $pk => $pv) {
    $posts[$pk]['color'] = isset($authorColors[$pv['author_id']]) ? $authorColors[$pv['author_id']] : '';
}
$spotlight = $posts[0] ?? null;
$conn->close();
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="description" content="散修聚落 - 一个自由、纯粹的技术交流社区">
    <meta name="theme-color" content="#070a10">
    <title><?php echo dg_e($setting_dexs_array['title']); ?> · 散修聚落</title>
    <script src="/ast/dg/theme.js"></script>
    <link rel="stylesheet" href="/ast/dg/tokens.css">
    <link rel="stylesheet" href="/ast/dg/home.css">
    <link rel="stylesheet" href="/ast/fontawe/css/all.min.css">
</head>
<body class="dg-page home">
<a class="skip-link" href="#main">跳到正文</a>
<div class="dg-grain" aria-hidden="true"></div>

<header class="site-nav" id="siteNav">
    <div class="site-nav__inner">
        <a class="brand" href="/" aria-label="散修聚落首页">
            <span class="dg-seal" aria-hidden="true">散</span>
            <span class="brand__text">
                <strong>散修聚落</strong>
                <small><?php echo dg_e($setting_dexs_array['title']); ?></small>
            </span>
        </a>

        <nav class="site-nav__links" id="navLinks" aria-label="主导航">
            <a href="#boards">修行法门</a>
            <a href="#latest">最新热议</a>
            <a href="#latest">聚落速览</a>
            <a href="/user/">进入大厅</a>
        </nav>

        <div class="site-nav__actions">
            <span data-dg-theme-switch></span>
            <a class="dg-btn dg-btn--ghost" href="/user/">登录</a>
            <a class="dg-btn dg-btn--primary" href="/user/">注册</a>
            <button class="dg-icon-btn nav-burger" type="button" id="navBurger" aria-label="打开导航菜单" aria-expanded="false" aria-controls="navLinks">
                <i class="fas fa-bars" aria-hidden="true"></i>
            </button>
        </div>
    </div>
</header>

<main id="main">
    <section class="hero" aria-labelledby="hero-title">
        <div class="hero__copy">
            <span class="dg-kicker">Version <?php echo dg_e($version_array['version'] ?? 'V1.52'); ?> · 星夜聚落</span>
            <h1 id="hero-title">乔迁新居十里地，<br><em>从此我辈皆散修</em></h1>
            <p class="hero__lead">自由、纯粹、不设限 —— 一方给独立思考者的技术聚落。在这里煮茶论道、写下心得，交换灵宝，也一起把洞府建得更好。</p>
            <div class="hero__cta">
                <a class="dg-btn dg-btn--primary dg-btn--lg" href="/user/">
                    踏入聚落 <i class="fas fa-arrow-right" aria-hidden="true"></i>
                </a>
                <a class="dg-btn dg-btn--outline dg-btn--lg" href="#boards">先看看法门</a>
            </div>
            <dl class="hero__stats">
                <div class="hero__stat">
                    <dt>聚落成员</dt>
                    <dd><?php echo dg_e($display_users); ?></dd>
                </div>
                <div class="hero__stat">
                    <dt>累计帖文</dt>
                    <dd><?php echo dg_e($display_posts); ?></dd>
                </div>
                <div class="hero__stat">
                    <dt>七日活跃</dt>
                    <dd><?php echo (int)$activity_rate; ?>%</dd>
                </div>
            </dl>
        </div>

        <aside class="hero__panel" aria-label="聚落速览">
            <div class="panel__top">
                <span class="panel__title"><span class="panel__pulse" aria-hidden="true"></span>此刻聚落</span>
                <span class="dg-tag dg-tag--muted"><?php echo count($forums); ?> 处法门</span>
            </div>
            <?php if ($spotlight): ?>
            <div>
                <div class="panel__issue"><?php echo dg_e($spotlight['title']); ?></div>
                <div class="panel__meta" style="margin-top:10px;">
                    <?php if ($spotlight['board']): ?><span class="dg-tag"><?php echo dg_e($spotlight['board']); ?></span><?php endif; ?>
                    <span class="dg-role-color"<?php if ($spotlight['color']): ?> style="--dg-role-color:<?php echo dg_e($spotlight['color']); ?>"<?php endif; ?>><?php echo dg_e($spotlight['author']); ?></span>
                    <span>·</span>
                    <span><?php echo dg_e($spotlight['time']); ?></span>
                </div>
            </div>
            <?php else: ?>
            <div class="panel__issue">聚落刚刚点亮，静候第一篇帖文。</div>
            <?php endif; ?>
            <div class="panel__quote">不与万物争锋，于此独善其身。</div>
            <div class="panel__foot">
                <span>今日宜 · 分享所得</span>
                <a class="panel__link" href="/user/">进入大厅 <i class="fas fa-chevron-right fa-xs" aria-hidden="true"></i></a>
            </div>
        </aside>
    </section>

    <section class="section" id="boards" aria-labelledby="boards-title">
        <div class="section__head">
            <div>
                <span class="dg-kicker">Boards</span>
                <h2 class="section__title" id="boards-title">修行法门<span>讨论板块</span></h2>
            </div>
            <p class="section__desc">择一门深入，或四处逛逛。每个板块都有自己的规矩与脾气。</p>
        </div>

        <?php if (!empty($forums)): ?>
        <div class="boards">
            <?php foreach ($forums as $i => $forum): ?>
            <a class="board dg-hover-card" href="/user/" aria-label="<?php echo dg_e($forum['name']); ?>，<?php echo (int)$forum['posts']; ?> 篇帖子">
                <span class="board__index"><?php echo str_pad((string)($i + 1), 2, '0', STR_PAD_LEFT); ?></span>
                <span class="board__icon"><i class="fas <?php echo dg_e($forum['icon']); ?>" aria-hidden="true"></i></span>
                <h3 class="board__name"><?php echo dg_e($forum['name']); ?></h3>
                <p class="board__desc"><?php echo dg_e($forum['desc']); ?></p>
                <span class="board__foot">
                    <span class="board__count"><?php echo (int)$forum['posts']; ?> 篇帖子</span>
                    <span class="board__go"><i class="fas fa-arrow-right" aria-hidden="true"></i></span>
                </span>
            </a>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
        <div class="dg-empty">
            <span class="dg-empty__icon"><i class="fas fa-layer-group" aria-hidden="true"></i></span>
            <h3>还没有开设任何法门</h3>
            <p>管理员在后台创建讨论板块后，这里会自动点亮。</p>
        </div>
        <?php endif; ?>
    </section>

    <section class="section" id="latest" aria-labelledby="latest-title">
        <div class="section__head">
            <div>
                <span class="dg-kicker">Latest</span>
                <h2 class="section__title" id="latest-title">最新热议<span>近期帖文</span></h2>
            </div>
            <p class="section__desc">聚落里正在发生的事，按时间由近及远排列。</p>
        </div>

        <div class="latest">
            <div>
                <?php if (!empty($posts)): ?>
                <ol class="threads">
                    <?php foreach ($posts as $i => $post): ?>
                    <li class="thread" tabindex="0" role="link" data-href="/user/" data-title="<?php echo dg_e($post['title']); ?>" aria-label="<?php echo dg_e($post['title']); ?>，作者 <?php echo dg_e($post['author']); ?>">
                        <span class="thread__no"><?php echo str_pad((string)($i + 1), 2, '0', STR_PAD_LEFT); ?></span>
                        <div class="thread__main">
                            <div class="thread__title">
                                <?php if ($post['board']): ?><span class="dg-tag"><?php echo dg_e($post['board']); ?></span><?php endif; ?>
                                <span><?php echo dg_e($post['title']); ?></span>
                            </div>
                            <div class="thread__meta">
                                <span class="thread__author">
                                    <span class="thread__avatar" aria-hidden="true"><?php echo dg_e(mb_substr($post['author'], 0, 1)); ?></span>
                                    <span class="dg-role-color"<?php if ($post['color']): ?> style="--dg-role-color:<?php echo dg_e($post['color']); ?>"<?php endif; ?>><?php echo dg_e($post['author']); ?></span>
                                </span>
                                <span><i class="far fa-clock" aria-hidden="true" style="margin-right:4px;opacity:.7;"></i><?php echo dg_e($post['time']); ?></span>
                            </div>
                        </div>
                        <span class="thread__replies"><i class="far fa-comment-dots" aria-hidden="true"></i><?php echo (int)$post['replies']; ?></span>
                        <div class="thread__actions" aria-label="快捷操作">
                            <button type="button" data-copy-title title="复制标题" aria-label="复制标题"><i class="far fa-copy" aria-hidden="true"></i></button>
                            <button type="button" data-go-thread title="进入帖文" aria-label="进入帖文"><i class="fas fa-arrow-right" aria-hidden="true"></i></button>
                        </div>
                    </li>
                    <?php endforeach; ?>
                </ol>
                <?php else: ?>
                <div style="padding:24px;">
                    <div class="dg-empty">
                        <span class="dg-empty__icon"><i class="fas fa-feather-alt" aria-hidden="true"></i></span>
                        <h3>暂无帖文</h3>
                        <p>第一批散修正在路上。登录后，你可以成为点亮这里的人。</p>
                        <a class="dg-btn dg-btn--primary dg-btn--sm" href="/user/" style="margin-top:8px;">去发第一帖</a>
                    </div>
                </div>
                <?php endif; ?>
            </div>

            <aside class="latest__aside" aria-label="聚落数据">
                <div class="aside__block">
                    <h3>活跃指数</h3>
                    <div class="aside__figure">
                        <strong><?php echo (int)$activity_rate; ?>%</strong>
                        <span>七日活跃成员占比</span>
                    </div>
                    <div class="aside__bar" aria-hidden="true"><i style="width:<?php echo max(2, min(100, (int)$activity_rate)); ?>%;"></i></div>
                    <p class="aside__note">数据来自最近 7 天有发帖记录的成员。</p>
                </div>
                <div class="aside__block">
                    <h3>聚落档案</h3>
                    <ul class="aside__list">
                        <li><span>成员</span><b><?php echo (int)$total_users; ?> 人</b></li>
                        <li><span>帖文</span><b><?php echo (int)$total_posts; ?> 篇</b></li>
                        <li><span>法门</span><b><?php echo count($forums); ?> 处</b></li>
                    </ul>
                </div>
                <div class="aside__cta">
                    <strong>初来乍到？</strong>
                    <p>登录后即可发帖、参与讨论、进入公共聊天室。</p>
                    <a class="dg-btn dg-btn--primary dg-btn--sm dg-btn--block" href="/user/">进入修行大厅</a>
                </div>
            </aside>
        </div>
    </section>
</main>

<footer class="site-footer">
    <div class="site-footer__inner">
        <span class="site-footer__brand"><span class="dg-seal dg-seal--sm" aria-hidden="true">散</span><?php echo dg_e($setting_dexs_array['title']); ?></span>
        <span>不与万物争锋，于此独善其身 · &copy; 2026 散修聚落</span>
        <span class="site-footer__links">
            <a href="#boards">板块</a>
            <a href="#latest">热议</a>
            <a href="/user/">大厅</a>
        </span>
    </div>
</footer>

<script>
(function () {
    var nav = document.getElementById('siteNav');
    var burger = document.getElementById('navBurger');
    if (burger) {
        burger.addEventListener('click', function () {
            var open = nav.classList.toggle('is-open');
            burger.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
        document.getElementById('navLinks').addEventListener('click', function (e) {
            if (e.target.tagName === 'A') {
                nav.classList.remove('is-open');
                burger.setAttribute('aria-expanded', 'false');
            }
        });
    }

    document.querySelectorAll('.thread').forEach(function (row) {
        function go() { window.location.href = row.getAttribute('data-href') || '/user/'; }
        row.addEventListener('click', function (e) {
            if (e.target.closest('.thread__actions')) return;
            go();
        });
        row.addEventListener('keydown', function (e) {
            if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); go(); }
        });
        var copyBtn = row.querySelector('[data-copy-title]');
        if (copyBtn) copyBtn.addEventListener('click', function (e) {
            e.stopPropagation();
            if (window.DG) DG.copy(row.getAttribute('data-title') || '');
            else window.location.href = '/user/';
        });
        var goBtn = row.querySelector('[data-go-thread]');
        if (goBtn) goBtn.addEventListener('click', function (e) { e.stopPropagation(); go(); });
    });
})();
</script>
</body>
</html>
