<?php
require('../cofd/safetp.php');
require('../cofd/common.php');

$sql2 = "SELECT spkcin FROM user WHERE id = ?";
$stmt2 = $conn->prepare($sql2);
$stmt2->bind_param("s", $currentUser[0]);
$stmt2->execute();
$result2 = $stmt2->get_result();
$row2 = $result2->fetch_assoc();
$levels_user = floor((int)($row2['spkcin'] ?? 0) / 1000);

$sql = "SELECT names, describeion, id, levels FROM post_class";
$result = $conn->query($sql);
$categories = [];
$hasData = false;
if ($result) {
    while ($row = $result->fetch_assoc()) {
        if ($levels_user >= (int)$row['levels']) {
            $categories[] = $row;
        }
    }
}
$conn->close();
$icons = ['fa-dragon', 'fa-scroll', 'fa-fire-flame-curved', 'fa-gem', 'fa-mountain-sun', 'fa-compass-drafting'];
function pc_e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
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
            <p class="pg-head__sub">择一法门，入道修行。点击任意板块，即可阅览其中的帖文。</p>
        </div>
        <div class="pg-head__aside">
            <span class="dg-tag dg-tag--gold"><i class="fas fa-crown" aria-hidden="true"></i> 当前道行 · Lv <?php echo (int)$levels_user; ?></span>
            <span class="dg-tag dg-tag--muted"><?php echo count($categories); ?> 处法门</span>
        </div>
    </header>

    <?php if (!empty($categories)): ?>
    <div class="class-grid">
        <?php foreach ($categories as $i => $row): ?>
            <article class="category-card dg-hover-card" data-uil="<?php echo pc_e($row['id']); ?>" tabindex="0" role="button" aria-label="进入板块：<?php echo pc_e($row['names']); ?>">
                <div class="category-card__top">
                    <span class="category-card__icon"><i class="fas <?php echo $icons[$i % count($icons)]; ?>" aria-hidden="true"></i></span>
                    <span class="category-card__no">No.<?php echo str_pad((string)($i + 1), 2, '0', STR_PAD_LEFT); ?></span>
                </div>
                <h2 class="category-title"><?php echo pc_e($row['names']); ?></h2>
                <p class="category-desc"><?php echo pc_e($row['describeion'] ?: '暂无法门说明'); ?></p>
                <div class="category-card__foot">
                    <span class="level-badge"><i class="fas fa-crown" aria-hidden="true"></i> 道行要求 · Lv <?php echo (int)$row['levels']; ?></span>
                    <span class="category-card__go"><i class="fas fa-arrow-right" aria-hidden="true"></i></span>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
    <?php else: ?>
        <div class="dg-empty">
            <span class="dg-empty__icon"><i class="fas fa-lock" aria-hidden="true"></i></span>
            <h3>暂无可用板块</h3>
            <p>您的道行尚浅，暂无法窥见任何法门。多签到、多分享，道行自会增长。</p>
        </div>
    <?php endif; ?>
</main>

<script>
(function () {
    var TOKEN = window.DG_TOKEN || '';
    function enterClass(id) {
        var form = document.createElement('form');
        form.method = 'POST';
        form.action = 'callsearch_class.php';
        form.style.display = 'none';
        [['token', TOKEN], ['search_p', id]].forEach(function (pair) {
            var input = document.createElement('input');
            input.type = 'hidden';
            input.name = pair[0];
            input.value = pair[1];
            form.appendChild(input);
        });
        document.body.appendChild(form);
        form.submit();
    }
    document.querySelectorAll('.category-card').forEach(function (card) {
        var id = card.getAttribute('data-uil');
        card.addEventListener('click', function () { enterClass(id); });
        card.addEventListener('keydown', function (e) {
            if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); enterClass(id); }
        });
    });
})();
</script>
</body>
</html>
