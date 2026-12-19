<?php
require('../cofd/safetp.php');
require('../cofd/common.php');

$levels_user = dg_user_cultivation_level($conn, (string)$currentUser[0]);
$sessU = dg_user_session();
$uid = $sessU ? (string)$sessU['uid'] : (string)$currentUser[0];
$visibleBoardIds = $uid !== '' ? dg_perm_visible_board_ids($conn, $uid, false) : array();

$supportsTree = dg_post_class_supports_tree($conn);
$pcRows = array();
$sql = "SELECT * FROM post_class";
$result = $conn->query($sql);
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $row['type'] = isset($row['type']) ? (string)$row['type'] : 'board';
        $row['parent_id'] = isset($row['parent_id']) ? (string)$row['parent_id'] : '';
        $row['slug'] = isset($row['slug']) ? (string)$row['slug'] : '';
        $row['position'] = (int)($row['position'] ?? 0);
        $row['levels'] = (int)($row['levels'] ?? 0);
        $pcRows[] = $row;
    }
    $result->close();
}
usort($pcRows, function ($a, $b) {
    if ($a['position'] !== $b['position']) return $a['position'] - $b['position'];
    return strcmp((string)$a['names'], (string)$b['names']);
});

function pc_can_view($row, $uid, $visibleIds) {
    if ($visibleIds !== null && !in_array((string)$row['id'], $visibleIds, true)) {
        return false;
    }
    return true;
}

$cats = array();
if ($supportsTree) {
    foreach ($pcRows as $r) {
        if ($r['type'] === 'category') {
            $cats[$r['id']] = array('row' => $r, 'boards' => array());
        }
    }
}
$flatBoards = array();
foreach ($pcRows as $r) {
    if ($r['type'] === 'category') continue;
    if (!pc_can_view($r, $uid, $visibleBoardIds)) continue;
    if ($supportsTree && isset($cats[$r['parent_id']])) {
        $cats[$r['parent_id']]['boards'][] = $r;
    } else {
        $flatBoards[] = $r;
    }
}
$catList = array_values($cats);
$enterableCount = 0;
foreach ($catList as $grp) {
    foreach ($grp['boards'] as $b) {
        if ($levels_user >= $b['levels']) $enterableCount++;
    }
}
foreach ($flatBoards as $b) {
    if ($levels_user >= $b['levels']) $enterableCount++;
}
$conn->close();
$icons = ['fa-dragon', 'fa-scroll', 'fa-fire-flame-curved', 'fa-gem', 'fa-mountain-sun', 'fa-compass-drafting'];
function pc_e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function pc_card($row, $i, $levels_user, $iconClass) {
    $locked = $levels_user < $row['levels'];
    $tag = $locked ? 'div' : 'a';
    $attrs = $locked
        ? ' class="category-card dg-hover-card is-locked" aria-label="道行不足，无法进入：' . pc_e($row['names']) . '"'
        : ' class="category-card dg-hover-card" href="' . pc_e(dg_board_href($row)) . '" aria-label="进入板块：' . pc_e($row['names']) . '"';
    echo '<' . $tag . $attrs . ' tabindex="0">';
    echo '<div class="category-card__top">';
    echo '<span class="category-card__icon"><i class="fas ' . ($locked ? 'fa-lock' : pc_e($iconClass)) . '" aria-hidden="true"></i></span>';
    echo '<span class="category-card__no">No.' . str_pad((string)($i + 1), 2, '0', STR_PAD_LEFT) . '</span>';
    echo '</div>';
    echo '<h2 class="category-title">' . pc_e($row['names']) . '</h2>';
    echo '<p class="category-desc">' . pc_e($row['describeion'] ?: '暂无法门说明') . '</p>';
    echo '<div class="category-card__foot">';
    echo '<span class="level-badge"><i class="fas fa-crown" aria-hidden="true"></i> ' . ($locked ? '需道行 · Lv ' . (int)$row['levels'] : '道行要求 · Lv ' . (int)$row['levels']) . '</span>';
    echo '<span class="category-card__go"><i class="fas ' . ($locked ? 'fa-lock' : 'fa-arrow-right') . '" aria-hidden="true"></i></span>';
    echo '</div>';
    echo '</' . $tag . '>';
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#070a10">
    <title>灵境·万法阁 | 板块总览</title>
    <script src="/ast/dg/theme.js"></script>
    <link rel="stylesheet" href="/ast/dg/tokens.css">
    <link rel="stylesheet" href="/ast/dg/pages.css">
    <link rel="stylesheet" href="/ast/fontawe/css/all.min.css">
</head>
<body class="dg-page">
<div class="dg-grain" aria-hidden="true"></div>
<main class="pg">
    <header class="pg-head">
        <div class="pg-head__main">
            <span class="dg-kicker">All Methods</span>
            <h1>万法阁 <span class="badge">板块总览</span></h1>
            <p class="pg-head__sub">法门按道场分门别类；点开一处道场，即可阅览其中的帖文。</p>
        </div>
        <div class="pg-head__aside">
            <span class="dg-tag dg-tag--gold"><i class="fas fa-crown" aria-hidden="true"></i> 当前道行 · Lv <?php echo (int)$levels_user; ?></span>
            <span class="dg-tag dg-tag--muted"><?php echo $enterableCount; ?> 处可入法门</span>
        </div>
    </header>

    <?php if (count($catList) || count($flatBoards)): ?>
        <?php foreach ($catList as $grp): $cat = $grp['row']; if (!count($grp['boards'])) continue; ?>
        <section class="class-cat">
            <header class="class-cat__head">
                <div>
                    <h2 class="class-cat__title"><i class="fas fa-folder-open" aria-hidden="true"></i> <?php echo pc_e($cat['names']); ?></h2>
                    <p class="class-cat__desc"><?php echo pc_e($cat['describeion'] ?: ''); ?></p>
                </div>
                <span class="dg-tag dg-tag--muted"><?php echo count($grp['boards']); ?> 处法门</span>
            </header>
            <div class="class-grid">
                <?php foreach ($grp['boards'] as $i => $b) pc_card($b, $i, $levels_user, $icons[$i % count($icons)]); ?>
            </div>
        </section>
        <?php endforeach; ?>
        <?php if (count($flatBoards)): ?>
        <section class="class-cat">
            <header class="class-cat__head">
                <div>
                    <h2 class="class-cat__title"><i class="fas fa-folder-open" aria-hidden="true"></i> 其余法门</h2>
                    <p class="class-cat__desc">未归入分类的道场</p>
                </div>
                <span class="dg-tag dg-tag--muted"><?php echo count($flatBoards); ?> 处法门</span>
            </header>
            <div class="class-grid">
                <?php foreach ($flatBoards as $i => $b) pc_card($b, $i, $levels_user, $icons[$i % count($icons)]); ?>
            </div>
        </section>
        <?php endif; ?>
    <?php else: ?>
        <div class="dg-empty">
            <span class="dg-empty__icon"><i class="fas fa-lock" aria-hidden="true"></i></span>
            <h3>暂无可用板块</h3>
            <p>您的道行尚浅，暂无法窥见任何法门。多签到、多分享，道行自会增长。</p>
        </div>
    <?php endif; ?>
</main>
</body>
</html>
