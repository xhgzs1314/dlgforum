<?php
/**
 * 收件箱（H-01 / IA-05）：聚合 @提及 + 我收到的新回复，支持筛选、一键已读、跳转原文
 */
require_once __DIR__ . '/../cofd/common.php';
require_once __DIR__ . '/../cofd/safetp.php';
require_once __DIR__ . '/../cofd/unread.php';

$sess = dg_user_session();
$meUid = $sess ? (string)$sess['uid'] : '';
if ($meUid === '') {
    header('Location: /user/lgreg.php');
    exit;
}

$meStmt = $conn->prepare("SELECT uname, tximg FROM `user` WHERE id = ? LIMIT 1");
$meStmt->bind_param('s', $meUid);
$meStmt->execute();
$meRow = $meStmt->get_result()->fetch_assoc();
$meStmt->close();
$meName = $meRow ? (string)$meRow['uname'] : '散修';

$badges = dg_unread_badges($conn, $meUid);
// 回复流已读水位：按帖子粒度（每帖各自的 last_read_at），
// 从未打开过的帖子用 7 天窗口兜底，保证首次使用也能看到近期回复
$since = date('Y-m-d H:i:s', strtotime('-7 days'));

function inbox_trim_text($text, $len = 64)
{
    $plain = trim(preg_replace('/\s+/u', ' ', strip_tags((string)$text)));
    if ($plain === '') {
        return '';
    }
    return mb_strlen($plain) > $len ? mb_substr($plain, 0, $len) . '…' : $plain;
}

function inbox_time_label($dt)
{
    $ts = strtotime((string)$dt);
    if (!$ts) {
        return '';
    }
    $diff = time() - $ts;
    if ($diff < 60) {
        return '刚刚';
    }
    if ($diff < 3600) {
        return floor($diff / 60) . ' 分钟前';
    }
    if ($diff < 86400) {
        return floor($diff / 3600) . ' 小时前';
    }
    if ($diff < 86400 * 30) {
        return floor($diff / 86400) . ' 天前';
    }
    return date('Y-m-d', $ts);
}

$items = array();

/* 流 1：@提及（mention 表） */
$stmt = $conn->prepare(
    "SELECT m.id, m.post_id, m.comment_cid, m.actor_id, m.is_read, m.created_at,
            p.phead, c.comment AS ctext,
            au.uname AS actor_name, au.tximg AS actor_img
     FROM `mention` m
     LEFT JOIN `post` p ON p.id = m.post_id
     LEFT JOIN `comments` c ON c.cid = m.comment_cid
     LEFT JOIN `user` au ON au.id = m.actor_id
     WHERE m.mentioned_user_id = ?
     ORDER BY m.created_at DESC
     LIMIT 50"
);
if ($stmt) {
    $stmt->bind_param('s', $meUid);
    $stmt->execute();
    $res = $stmt->get_result();
    while ($r = $res->fetch_assoc()) {
        $text = $r['ctext'] !== null ? (string)$r['ctext'] : '';
        $items[] = array(
            'kind' => 'mention',
            'key' => 'm' . $r['id'],
            'unread' => ((int)$r['is_read']) === 0,
            'actor' => $r['actor_name'] ?: '某位散修',
            'actor_id' => (string)$r['actor_id'],
            'actor_img' => (string)$r['actor_img'],
            'verb' => '在讨论中提到了你',
            'snippet' => inbox_trim_text($text) ?: '@' . $meName,
            'post_id' => (string)$r['post_id'],
            'post_title' => (string)$r['phead'],
            'time' => (string)$r['created_at'],
        );
    }
    $stmt->close();
}

/* 流 2：我发布的帖子收到的新评论（回复与活动，按帖粒度已读水位） */
$stmt2 = $conn->prepare(
    "SELECT c.cid, c.post_id, c.user_id, c.comment, c.created_at,
            p.phead, cu.uname, cu.tximg
     FROM `comments` c
     INNER JOIN `post` p ON p.id = c.post_id
     INNER JOIN `user` cu ON cu.id = c.user_id
     LEFT JOIN `unread` u ON u.user_id = ? AND u.scope_type = 'post' AND u.scope_id = c.post_id
     WHERE p.fromer = ? AND c.user_id <> ? AND c.created_at > COALESCE(u.last_read_at, ?)
     ORDER BY c.created_at DESC
     LIMIT 50"
);
if ($stmt2) {
    $stmt2->bind_param('ssss', $meUid, $meUid, $meUid, $since);
    $stmt2->execute();
    $res2 = $stmt2->get_result();
    while ($r = $res2->fetch_assoc()) {
        $items[] = array(
            'kind' => 'reply',
            'key' => 'r' . $r['cid'],
            'unread' => true,
            'actor' => (string)$r['uname'] ?: '某位散修',
            'actor_id' => (string)$r['user_id'],
            'actor_img' => (string)$r['tximg'],
            'verb' => '评论了你的帖子',
            'snippet' => inbox_trim_text($r['comment']) ?: '（表情或图片回复）',
            'post_id' => (string)$r['post_id'],
            'post_title' => (string)$r['phead'],
            'time' => (string)$r['created_at'],
        );
    }
    $stmt2->close();
}

usort($items, function ($a, $b) {
    return strcmp($b['time'], $a['time']);
});
$items = array_slice($items, 0, 80);
$unreadShown = 0;
foreach ($items as $it) {
    if ($it['unread']) {
        $unreadShown++;
    }
}
$inboxColors = dg_role_color_map($conn, array_column($items, 'actor_id'));
$conn->close();
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
  <meta name="theme-color" content="#070a10">
  <title>收件箱 · 散修聚落</title>
  <script src="/ast/dg/theme.js"></script>
  <link rel="stylesheet" href="/ast/dg/tokens.css">
  <link rel="stylesheet" href="/ast/dg/pages.css">
  <link rel="stylesheet" href="/ast/dg/inbox.css">
  <link rel="stylesheet" href="/ast/fontawe/css/all.min.css">
</head>
<body class="dg-page dg-page-inbox">
<div class="dg-grain" aria-hidden="true"></div>

<main class="inbox-wrap">
  <header class="inbox-hero">
    <div>
      <span class="dg-kicker">Inbox</span>
      <h1><i class="fas fa-inbox" aria-hidden="true"></i> 收件箱 <span class="badge" id="inboxUnreadBadge"><?php echo (int)$badges['total']; ?></span></h1>
      <p class="pg-head__sub">@提及与回复会在这里聚合，点击任意条目直达原帖。</p>
    </div>
    <span class="dg-tag dg-tag--gold"><i class="fas fa-feather-alt" aria-hidden="true"></i> 灵讯 · 汇总</span>
  </header>

  <div class="inbox-toolbar">
    <div class="inbox-tabs" role="tablist" aria-label="收件箱筛选">
      <button type="button" class="inbox-tab is-active" data-filter="all" role="tab" aria-selected="true">全部</button>
      <button type="button" class="inbox-tab" data-filter="mention" role="tab" aria-selected="false">@提及</button>
      <button type="button" class="inbox-tab" data-filter="reply" role="tab" aria-selected="false">回复与活动</button>
    </div>
    <button type="button" class="inbox-markall" id="inboxMarkAll">
      <i class="fas fa-check-double" aria-hidden="true"></i> 全部已读
    </button>
  </div>

  <section class="inbox-list" id="inboxList" aria-label="收件箱列表">
    <?php if (!$items): ?>
      <div class="dg-empty inbox-empty">
        <i class="fas fa-envelope-open" aria-hidden="true"></i>
        <h3>收件箱空空如也</h3>
        <p>被 @ 或帖子收到回复时，灵讯会第一时间送到这里。</p>
      </div>
    <?php else: ?>
      <?php foreach ($items as $it): ?>
        <a class="inbox-row<?php echo $it['unread'] ? ' is-unread' : ''; ?>"
           data-kind="<?php echo dg_e($it['kind']); ?>"
           href="/user/t/<?php echo rawurlencode($it['post_id']); ?><?php echo $it['post_title'] !== '' ? '?title=' . rawurlencode($it['post_title']) : ''; ?>">
          <span class="inbox-row__avatar">
            <?php if ($it['actor_img'] !== ''): ?>
              <img src="<?php echo dg_e($it['actor_img']); ?>" alt="" onerror="this.style.display='none'">
            <?php else: ?>
              <i class="fas fa-user-astronaut" aria-hidden="true"></i>
            <?php endif; ?>
          </span>
          <span class="inbox-row__body">
            <span class="inbox-row__line">
              <strong class="dg-role-color"<?php if (isset($inboxColors[$it['actor_id']])): ?> style="--dg-role-color:<?php echo dg_e($inboxColors[$it['actor_id']]); ?>"<?php endif; ?>><?php echo dg_e($it['actor']); ?></strong>
              <span class="inbox-row__verb"><?php echo dg_e($it['verb']); ?></span>
              <?php if ($it['unread']): ?><span class="inbox-row__dot" aria-label="未读"></span><?php endif; ?>
            </span>
            <span class="inbox-row__snippet"><?php echo dg_e($it['snippet']); ?></span>
            <span class="inbox-row__meta">
              <?php if ($it['post_title'] !== ''): ?><i class="fas fa-scroll" aria-hidden="true"></i> <?php echo dg_e($it['post_title']); ?> · <?php endif; ?>
              <?php echo dg_e(inbox_time_label($it['time'])); ?>
            </span>
          </span>
          <i class="fas fa-chevron-right inbox-row__go" aria-hidden="true"></i>
        </a>
      <?php endforeach; ?>
    <?php endif; ?>
  </section>
</main>

<script>
(function () {
  var list = document.getElementById('inboxList');
  var tabs = document.querySelectorAll('.inbox-tab');
  tabs.forEach(function (tab) {
    tab.addEventListener('click', function () {
      tabs.forEach(function (t) {
        t.classList.remove('is-active');
        t.setAttribute('aria-selected', 'false');
      });
      tab.classList.add('is-active');
      tab.setAttribute('aria-selected', 'true');
      var f = tab.getAttribute('data-filter');
      var rows = list.querySelectorAll('.inbox-row');
      rows.forEach(function (row) {
        row.style.display = (f === 'all' || row.getAttribute('data-kind') === f) ? '' : 'none';
      });
    });
  });

  var markAll = document.getElementById('inboxMarkAll');
  if (markAll) {
    markAll.addEventListener('click', function () {
      markAll.disabled = true;
      var body = new URLSearchParams();
      body.append('token', window.DG_TOKEN || '');
      fetch('/user/api_inbox_read.php', {
        method: 'POST',
        credentials: 'same-origin',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8', 'X-Requested-With': 'XMLHttpRequest' },
        body: body.toString()
      }).then(function (r) { return r.json(); }).then(function (j) {
        if (window.Qmsg) Qmsg[j.type === 'success' ? 'success' : 'error'](j.message || '');
        if (j.type === 'success') {
          document.querySelectorAll('.inbox-row.is-unread').forEach(function (row) {
            row.classList.remove('is-unread');
            var dot = row.querySelector('.inbox-row__dot');
            if (dot) dot.remove();
          });
          var badge = document.getElementById('inboxUnreadBadge');
          if (badge) badge.textContent = '0';
          if (window.DGShell && DGShell.refreshUnread) DGShell.refreshUnread();
        }
        markAll.disabled = false;
      }).catch(function () {
        if (window.Qmsg) Qmsg.error('网络异常，请稍后重试');
        markAll.disabled = false;
      });
    });
  }
})();
</script>
</body>
</html>
