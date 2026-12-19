<?php
require_once __DIR__ . '/../cofd/bootstrap.php';
require_once __DIR__ . '/../cofd/safetp.php';
require_once __DIR__ . '/../cofd/common.php';
$sess = dg_user_session();
if ($sess) {
    $stmt_u = $conn->prepare("SELECT id, uname, tximg FROM user WHERE id = ? LIMIT 1");
    $stmt_u->bind_param('s', $sess['uid']);
    $stmt_u->execute();
    $row_u = $stmt_u->get_result()->fetch_assoc();
    $stmt_u->close();
    if ($row_u) {
        $myColor = dg_role_color_for($conn, $sess['uid']);
        echo "<script>sessionStorage.setItem('user', " . dg_js((string)$row_u['id']) . ");";
        echo "sessionStorage.setItem('user_nm', " . dg_js((string)$row_u['uname']) . ");";
        echo "sessionStorage.setItem('sspng', " . dg_js((string)$row_u['tximg']) . ");";
        echo "sessionStorage.setItem('user_color', " . dg_js($myColor) . ");</script>";
    }
}
require($_SERVER['DOCUMENT_ROOT'] . '/admin/xuplwzxy/ccywm.php');
if ($arr[0] == "2") {
	echo "<script>alert('网站维护中'); window.location.href = '/wh.php';</script>";
}
require('safe.php');
require($_SERVER['DOCUMENT_ROOT'] . '/setting.php');
$site_title = htmlspecialchars($setting_dexs_array['title'], ENT_QUOTES, 'UTF-8');

/* IA-01/G-01：侧栏板块树（分类折叠 + 权限/等级过滤） */
$sideBoardsHtml = '';
$sideCats = array();
$sideFlatBoards = array();
$sideSupportsTree = dg_post_class_supports_tree($conn);
$sideUid = $sess ? (string)$sess['uid'] : '';
$sideLevel = $sideUid !== '' ? dg_user_cultivation_level($conn, $sideUid) : 0;
$sideVisible = $sideUid !== '' ? dg_perm_visible_board_ids($conn, $sideUid, false) : array();
{
    $pcRows = array();
    $res = $conn->query("SELECT * FROM post_class");
    if ($res) {
        while ($r = $res->fetch_assoc()) {
            $r['type'] = isset($r['type']) ? (string)$r['type'] : 'board';
            $r['parent_id'] = isset($r['parent_id']) ? (string)$r['parent_id'] : '';
            $r['slug'] = isset($r['slug']) ? (string)$r['slug'] : '';
            $r['position'] = (int)($r['position'] ?? 0);
            $r['levels'] = (int)($r['levels'] ?? 0);
            $pcRows[] = $r;
        }
        $res->close();
    }
    usort($pcRows, function ($a, $b) {
        if ($a['position'] !== $b['position']) return $a['position'] - $b['position'];
        return strcmp((string)$a['names'], (string)$b['names']);
    });
    $sideBoardAllowed = function ($row) use ($sideUid, $sideLevel, $sideVisible) {
        if ($sideVisible !== null && !in_array((string)$row['id'], $sideVisible, true)) {
            return false; // 权限不可见
        }
        return $sideLevel >= $row['levels']; // 等级达标
    };
    $sideCatsById = array();
    if ($sideSupportsTree) {
        foreach ($pcRows as $r) {
            if ($r['type'] === 'category') {
                $sideCatsById[$r['id']] = array('row' => $r, 'boards' => array());
            }
        }
    }
    foreach ($pcRows as $r) {
        if ($r['type'] === 'category') continue;
        if (!$sideBoardAllowed($r)) continue;
        if ($sideSupportsTree && isset($sideCatsById[$r['parent_id']])) {
            $sideCatsById[$r['parent_id']]['boards'][] = $r;
        } else {
            $sideFlatBoards[] = $r;
        }
    }
    foreach ($sideCatsById as $grp) {
        if (count($grp['boards']) || trim((string)$grp['row']['describeion']) !== '') {
            $sideCats[] = $grp;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
	<meta charset="utf-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover" />
	<meta name="theme-color" content="#070a10" />
	<base href="/user/" />
	<title>聚落大厅 · <?php echo $site_title; ?></title>
	<link rel="icon" href="/ast/photo/favicon.ico" type="image/x-icon" />
	<script src="/ast/dg/theme.js"></script>
	<link rel="stylesheet" href="/ast/dg/tokens.css" />
	<link rel="stylesheet" href="/ast/dg/shell.css" />
	<link rel="stylesheet" href="/ast/fontawe/css/all.min.css" />
</head>
<body class="dg-page shell">
<div class="dg-grain" aria-hidden="true"></div>

<div class="app" id="app">
	<!-- Server rail -->
	<aside class="rail" aria-label="快捷入口">
		<a class="rail__brand" href="/" aria-label="返回首页"><span class="dg-seal" aria-hidden="true">散</span></a>
		<nav class="rail__nav" aria-label="聚落快捷导航">
			<a class="rail__item" href="/user/" data-route="/user/" data-href="recpostf.php" data-tip="帖子推荐"><i class="fas fa-scroll" aria-hidden="true"></i></a>
			<a class="rail__item" href="/user/channels" data-route="/user/channels" data-href="post_class.php" data-tip="板块总览"><i class="fas fa-layer-group" aria-hidden="true"></i></a>
			<a class="rail__item" href="/user/chat" data-route="/user/chat" data-href="lts.php" data-tip="公共聊天室"><i class="fas fa-comments" aria-hidden="true"></i></a>
			<a class="rail__item" href="/user/compose" data-route="/user/compose" data-href="zgsq.php" data-tip="发布帖子"><i class="fas fa-feather-pointed" aria-hidden="true"></i></a>
		</nav>
		<div class="rail__spacer"></div>
		<a class="rail__item" href="/user/me" data-route="/user/me" data-action="personnals" data-href="personnalinfo.php" data-tip="个人面板"><i class="fas fa-id-badge" aria-hidden="true"></i></a>
		<span class="rail__avatar" id="railAvatar" aria-hidden="true"></span>
	</aside>

	<!-- Channel sidebar -->
	<aside class="side" id="sidebar" aria-label="导航栏">
		<div class="side__head">
			<span class="dg-seal dg-seal--sm" aria-hidden="true">散</span>
			<div class="side__head-text">
				<strong>散修聚落</strong>
				<small><?php echo $site_title; ?> · 大厅</small>
			</div>
			<button class="side__close" id="sideClose" type="button" aria-label="收起导航"><i class="fas fa-xmark" aria-hidden="true"></i></button>
		</div>

		<nav class="side__scroll" aria-label="页面导航">
			<div class="nav-group">
				<div class="nav-group__label"><i class="fas fa-book-open" aria-hidden="true"></i>修行 · 内容</div>
				<a class="nav-item" href="/user/" data-route="/user/" data-href="recpostf.php" data-group="帖子中心" data-title="帖子推荐"><i class="fas fa-scroll" aria-hidden="true"></i>帖子推荐</a>
				<a class="nav-item" href="/user/channels" data-route="/user/channels" data-href="post_class.php" data-group="帖子中心" data-title="板块总览"><i class="fas fa-layer-group" aria-hidden="true"></i>板块总览</a>
				<a class="nav-item" href="/user/search" data-route="/user/search" data-href="gctd.php" data-group="帖子中心" data-title="搜索帖子"><i class="fas fa-magnifying-glass" aria-hidden="true"></i>搜索帖子</a>
			</div>

			<?php if (count($sideCats) || count($sideFlatBoards)): ?>
			<div class="nav-group nav-group--boards">
				<div class="nav-group__label"><i class="fas fa-layer-group" aria-hidden="true"></i>万法阁 · 板块</div>
				<?php foreach ($sideCats as $grp): ?>
					<details class="nav-cat" open>
						<summary class="nav-cat__head">
							<i class="fas fa-chevron-right nav-cat__chev" aria-hidden="true"></i>
							<span class="nav-cat__name"><?php echo htmlspecialchars((string)$grp['row']['names'], ENT_QUOTES, 'UTF-8'); ?></span>
							<span class="nav-cat__count"><?php echo count($grp['boards']); ?></span>
						</summary>
						<?php foreach ($grp['boards'] as $b): ?>
							<a class="nav-item nav-item--sub" href="<?php echo dg_e(dg_board_href($b)); ?>"><i class="fas fa-hashtag" aria-hidden="true"></i><?php echo htmlspecialchars((string)$b['names'], ENT_QUOTES, 'UTF-8'); ?></a>
						<?php endforeach; ?>
					</details>
				<?php endforeach; ?>
				<?php foreach ($sideFlatBoards as $b): ?>
					<a class="nav-item nav-item--sub" href="<?php echo dg_e(dg_board_href($b)); ?>"><i class="fas fa-hashtag" aria-hidden="true"></i><?php echo htmlspecialchars((string)$b['names'], ENT_QUOTES, 'UTF-8'); ?></a>
				<?php endforeach; ?>
			</div>
			<?php endif; ?>

			<div class="nav-group">
				<div class="nav-group__label"><i class="fas fa-user-astronaut" aria-hidden="true"></i>洞府 · 个人</div>
				<a class="nav-item" href="/user/inbox" data-route="/user/inbox" data-href="inbox.php" data-group="个人中心" data-title="收件箱"><i class="fas fa-inbox" aria-hidden="true"></i>收件箱<span class="nav-item__badge nav-unread" id="inboxBadge" hidden>0</span></a>
				<a class="nav-item" id="btn_personnals" href="/user/me" data-route="/user/me" data-action="personnals" data-href="personnalinfo.php" data-group="个人中心" data-title="个人面板"><i class="fas fa-id-badge" aria-hidden="true"></i>个人面板</a>
				<a class="nav-item" href="/user/profile" data-route="/user/profile" data-href="forme.php" data-group="个人中心" data-title="资料修改"><i class="fas fa-user-pen" aria-hidden="true"></i>资料修改</a>
				<a class="nav-item" href="/user/notices" data-route="/user/notices" data-href="notice.php" data-group="个人中心" data-title="消息通知"><i class="fas fa-bell" aria-hidden="true"></i>消息通知</a>
				<a class="nav-item" href="/user/messages" data-route="/user/messages" data-href="sxp.php" data-group="个人中心" data-title="个人私信"><i class="fas fa-envelope-open-text" aria-hidden="true"></i>个人私信</a>
				<a class="nav-item" href="/user/checkin" data-route="/user/checkin" data-href="daydate.php" data-group="个人中心" data-title="个人签到"><i class="fas fa-calendar-check" aria-hidden="true"></i>个人签到</a>
			</div>

			<div class="nav-group">
				<div class="nav-group__label"><i class="fas fa-bolt" aria-hidden="true"></i>灵犀 · 互动</div>
				<a class="nav-item" href="/user/chat" data-route="/user/chat" data-href="lts.php" data-group="聊天室" data-title="公共聊天室"><i class="fas fa-comments" aria-hidden="true"></i>公共聊天室<span class="nav-item__badge">LIVE</span></a>
			</div>

			<div class="nav-group">
				<div class="nav-group__label"><i class="fas fa-wand-magic-sparkles" aria-hidden="true"></i>造物 · 坊市</div>
				<a class="nav-item" href="/user/compose" data-route="/user/compose" data-href="zgsq.php" data-group="创作" data-title="发布帖子"><i class="fas fa-feather-pointed" aria-hidden="true"></i>发布帖子</a>
				<a class="nav-item" href="/user/shop" data-route="/user/shop" data-href="spcoins.php" data-group="坊市" data-title="论坛商城"><i class="fas fa-store" aria-hidden="true"></i>论坛商城</a>
			</div>
		</nav>

		<div class="side__user">
			<div class="user-card">
				<span class="avatar" id="userAvatar" aria-hidden="true"><span class="avatar__status"></span></span>
				<div class="user-card__meta">
					<strong id="userName" class="dg-role-color">散修</strong>
					<span>在线 · 修行中</span>
				</div>
				<button class="user-card__logout" id="logoutBtn" type="button" title="退出登录" aria-label="退出登录">
					<i class="fas fa-right-from-bracket" aria-hidden="true"></i>
				</button>
			</div>
		</div>
	</aside>

	<!-- Main -->
	<section class="main">
		<header class="topbar">
			<button class="dg-icon-btn topbar__burger" id="topBurger" type="button" aria-label="打开导航" aria-expanded="false" aria-controls="sidebar">
				<i class="fas fa-bars" aria-hidden="true"></i>
			</button>
			<div class="crumb" aria-label="当前位置">
				<span id="crumbGroup">帖子中心</span>
				<i class="fas fa-chevron-right" aria-hidden="true"></i>
				<strong id="crumbPage">帖子推荐</strong>
			</div>

			<form class="quick-search" id="quickSearchForm" role="search" autocomplete="off">
				<i class="fas fa-magnifying-glass" aria-hidden="true"></i>
				<input type="search" id="quickInput" placeholder="搜索帖子，回车直达…" aria-label="快速搜索帖子" />
				<kbd>Ctrl K</kbd>
			</form>

			<div class="topbar__actions">
				<button class="dg-icon-btn" id="refreshBtn" type="button" title="刷新当前页面" aria-label="刷新当前页面">
					<i class="fas fa-rotate-right" aria-hidden="true"></i>
				</button>
				<span data-dg-theme-switch></span>
			</div>
		</header>

		<div class="frame-wrap" id="frameWrap">
			<div class="frame-shell">
				<div class="frame-loader" aria-hidden="true"></div>
				<div class="content-host" id="contentHost" role="main" tabindex="-1"></div>
			</div>
		</div>
	</section>

	<div class="scrim" id="scrim" aria-hidden="true"></div>
</div>

<script src="/ast/dg/shell.js"></script>
</body>
</html>
