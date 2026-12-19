<?php
require('../cofd/safetp.php');
require('../cofd/common.php');
require_once __DIR__ . '/../cofd/tags.php';
/* IA-01/G-01：发布板块下拉 = 分类分组 + 权限/等级过滤 */
$uidZ = (string)$currentUser[0];
$userLevelZ = dg_user_cultivation_level($conn, $uidZ);
$visibleZ = dg_perm_visible_board_ids($conn, $uidZ, false);
$supportsTreeZ = dg_post_class_supports_tree($conn);
$rowsZ = array();
$resZ = $conn->query("SELECT * FROM post_class");
if ($resZ) {
    while ($r = $resZ->fetch_assoc()) {
        $r['type'] = isset($r['type']) ? (string)$r['type'] : 'board';
        $r['parent_id'] = isset($r['parent_id']) ? (string)$r['parent_id'] : '';
        $r['slug'] = isset($r['slug']) ? (string)$r['slug'] : '';
        $r['position'] = (int)($r['position'] ?? 0);
        $r['levels'] = (int)($r['levels'] ?? 0);
        $rowsZ[] = $r;
    }
    $resZ->close();
}
usort($rowsZ, function ($a, $b) {
    if ($a['position'] !== $b['position']) return $a['position'] - $b['position'];
    return strcmp((string)$a['names'], (string)$b['names']);
});
$catsZ = array();
if ($supportsTreeZ) {
    foreach ($rowsZ as $r) {
        if ($r['type'] === 'category') {
            $catsZ[$r['id']] = array('name' => (string)$r['names'], 'boards' => array());
        }
    }
}
$flatZ = array();
foreach ($rowsZ as $r) {
    if ($r['type'] === 'category') continue;
    if ($visibleZ !== null && !in_array((string)$r['id'], $visibleZ, true)) continue;
    $canPost = dg_perm_board($conn, $uidZ, (string)$r['id'], 'post', false);
    $levelOk = $userLevelZ >= $r['levels'];
    $item = array(
        'id' => (string)$r['id'],
        'name' => (string)$r['names'],
        'can_post' => $canPost,
        'level_ok' => $levelOk,
        'levels' => $r['levels'],
    );
    if ($supportsTreeZ && isset($catsZ[$r['parent_id']])) {
        $catsZ[$r['parent_id']]['boards'][] = $item;
    } else {
        $flatZ[] = $item;
    }
}
$groupZ = array_values($catsZ);
$tagsZ = dg_tags_all($conn);
$conn->close();
function zq_option($item) {
    $disabled = (!$item['can_post'] || !$item['level_ok']) ? ' disabled' : '';
    $suffix = !$item['level_ok']
        ? ' · 道行不足 Lv' . (int)$item['levels']
        : (!$item['can_post'] ? ' · 无发帖权限' : '');
    return '<option value="' . htmlspecialchars($item['id'], ENT_QUOTES, 'UTF-8') . '"' . $disabled . ' data-id="'
        . htmlspecialchars($item['id'], ENT_QUOTES, 'UTF-8') . '">'
        . htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8') . htmlspecialchars($suffix, ENT_QUOTES, 'UTF-8')
        . '</option>';
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
  <meta name="theme-color" content="#070a10">
  <title>发布帖子 · 散修聚落</title>
  <script src="/ast/dg/theme.js"></script>
  <link rel="stylesheet" href="/ast/dg/tokens.css">
  <link rel="stylesheet" href="/ast/dg/pages.css">
  <link rel="stylesheet" href="/ast/fontawe/css/all.min.css">
  <link rel="stylesheet" href="/yhxplus/stable/authgame/auth1.1.css">
  <link rel="stylesheet" href="/ast/message/message.min.css">
  <link rel="stylesheet" href="/ast/layui/css/layui.css">
  <script src="/ast/layui/layui.js"></script>
  <script src="/ast/message/message.min.js"></script>
  <style>
    .composer-tabs {
      display: inline-flex;
      gap: 4px;
      padding: 4px;
      border-radius: var(--dg-r-pill);
      border: 1px solid var(--dg-border);
      background: color-mix(in srgb, var(--dg-surface) 72%, transparent);
    }
    .composer-tabs button {
      height: 30px;
      padding: 0 14px;
      border: 0;
      border-radius: var(--dg-r-pill);
      background: transparent;
      color: var(--dg-text-2);
      font-size: 12.5px;
      font-weight: 600;
      cursor: pointer;
      display: inline-flex;
      align-items: center;
      gap: 6px;
      transition: background var(--dg-dur-2) var(--dg-ease), color var(--dg-dur-2) var(--dg-ease);
    }
    .composer-tabs button:hover { color: var(--dg-text); }
    .composer-tabs button.is-active {
      color: var(--dg-on-accent);
      background: var(--dg-accent);
      box-shadow: var(--dg-glow);
    }
    .toolbar button {
      display: inline-flex;
      align-items: center;
      gap: 5px;
      height: 32px;
      padding: 0 10px;
      border-radius: 8px;
      border: 1px solid var(--dg-border);
      background: color-mix(in srgb, var(--dg-surface) 70%, transparent);
      color: var(--dg-text-2);
      font-size: 12.5px;
      cursor: pointer;
      transition: all var(--dg-dur-1) var(--dg-ease);
    }
    .toolbar button:hover {
      color: var(--dg-accent);
      border-color: var(--dg-accent-line);
      background: var(--dg-accent-soft);
    }
    .toolbar .tb-sep {
      width: 1px;
      height: 18px;
      margin: 0 4px;
      background: var(--dg-border-strong);
    }
    .md-split {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 12px;
      align-items: stretch;
    }
    #post-md {
      width: 100%;
      min-height: 320px;
      padding: 14px;
      border-radius: var(--dg-r-sm);
      border: 1px solid var(--dg-border-strong);
      background: color-mix(in srgb, var(--dg-surface) 82%, transparent);
      color: var(--dg-text);
      font-family: var(--dg-font-mono);
      font-size: 13.5px;
      line-height: 1.7;
      resize: vertical;
      tab-size: 4;
    }
    #post-md:focus {
      outline: none;
      border-color: var(--dg-accent);
      box-shadow: 0 0 0 3px var(--dg-accent-soft);
    }
    .md-preview {
      min-height: 320px;
      max-height: 560px;
      overflow: auto;
      padding: 14px 16px;
      border-radius: var(--dg-r-sm);
      border: 1px solid var(--dg-border);
      background: color-mix(in srgb, var(--dg-surface) 55%, transparent);
      font-size: 14px;
      line-height: 1.75;
      overflow-wrap: break-word;
    }
    .md-preview__empty { color: var(--dg-text-3); font-size: 13px; }
    .md-preview h3, .md-preview h4, .md-preview h5 { margin: 14px 0 8px; }
    .md-preview blockquote {
      margin: 10px 0;
      padding: 8px 14px;
      border-left: 3px solid var(--dg-accent-line);
      background: var(--dg-accent-soft);
      border-radius: 0 8px 8px 0;
      color: var(--dg-text-2);
    }
    .md-preview ul, .md-preview ol { padding-left: 22px; margin: 8px 0; }
    .md-preview img { max-width: 100%; border-radius: 8px; }
    .md-preview .dg-inline-code {
      padding: 1px 6px;
      border-radius: 5px;
      background: var(--dg-surface-2);
      border: 1px solid var(--dg-border);
      font-family: var(--dg-font-mono);
      font-size: .9em;
      color: var(--dg-gold);
    }
    @media (max-width: 800px) {
      .md-split { grid-template-columns: 1fr; }
      .md-preview { min-height: 180px; }
    }
  </style>
</head>
<body class="dg-page">
<div class="dg-grain" aria-hidden="true"></div>

<main class="composer-wrap">
  <section class="composer">
    <div class="composer__head">
      <div>
        <span class="dg-kicker">Compose</span>
        <h1><i class="fas fa-feather-pointed" aria-hidden="true"></i> 发布帖子</h1>
        <p>把此刻的想法写下来，让更多同修看见。</p>
      </div>
      <span class="dg-tag dg-tag--muted">悬赏 · 心得 · 讨论</span>
    </div>

    <input type="text" placeholder="给这篇帖文起个好标题…" id="post-title" autocomplete="off" aria-label="帖子标题">

    <div class="composer__row">
      <label for="post-class"><i class="fas fa-layer-group" aria-hidden="true"></i> 发布板块</label>
      <select id="post-class" aria-label="选择发布板块">
        <?php $zHasOption = false; ?>
        <?php foreach ($groupZ as $grp): if (!count($grp['boards'])) continue; $zHasOption = true; ?>
          <optgroup label="<?php echo htmlspecialchars($grp['name'], ENT_QUOTES, 'UTF-8'); ?>">
            <?php foreach ($grp['boards'] as $item) echo zq_option($item); ?>
          </optgroup>
        <?php endforeach; ?>
        <?php foreach ($flatZ as $item) { echo zq_option($item); $zHasOption = true; } ?>
        <?php if (!$zHasOption): ?>
          <option value="" disabled>暂无可发帖的板块</option>
        <?php endif; ?>
      </select>
    </div>

    <div class="composer__row composer__row--tags">
      <label id="post-tags-label"><i class="fas fa-tags" aria-hidden="true"></i> 帖子标签 <span class="composer__tags-hint">（最多 5 个）</span></label>
      <div class="composer__tags" id="post-tags" role="group" aria-labelledby="post-tags-label">
        <?php if (count($tagsZ)): ?>
          <?php foreach ($tagsZ as $t): ?>
            <?php $color = trim((string)$t['color']); $style = preg_match('/^#[0-9A-Fa-f]{3}([0-9A-Fa-f]{3})?$/', $color) ? ' style="--tag-color:' . htmlspecialchars($color, ENT_QUOTES, 'UTF-8') . '"' : ''; ?>
            <label class="composer__tag"<?php echo $style; ?>>
              <input type="checkbox" name="tag_ids[]" value="<?php echo (int)$t['id']; ?>">
              <span>#<?php echo htmlspecialchars((string)$t['name'], ENT_QUOTES, 'UTF-8'); ?></span>
            </label>
          <?php endforeach; ?>
        <?php else: ?>
          <span class="composer__tags-empty">暂无可选标签，可在后台「内容管理 → 标签管理」创建。</span>
        <?php endif; ?>
      </div>
    </div>

    <div class="divider"></div>

    <div class="composer-tabs" role="tablist" aria-label="编辑模式">
      <button type="button" id="composerTabRtf" class="is-active" role="tab" aria-selected="true"><i class="fas fa-pen-nib" aria-hidden="true"></i> 富文本</button>
      <button type="button" id="composerTabMd" role="tab" aria-selected="false"><i class="fas fa-code" aria-hidden="true"></i> Markdown</button>
    </div>

    <div class="toolbar" id="composerToolbarRtf" role="toolbar" aria-label="富文本编辑工具">
      <button data-cmd="bold" type="button" title="粗体"><i class="fas fa-bold" aria-hidden="true"></i></button>
      <button data-cmd="italic" type="button" title="斜体"><i class="fas fa-italic" aria-hidden="true"></i></button>
      <button data-cmd="strike" type="button" title="删除线"><i class="fas fa-strikethrough" aria-hidden="true"></i></button>
      <span class="tb-sep" aria-hidden="true"></span>
      <button data-cmd="h" type="button" title="标题">H</button>
      <button data-cmd="quote" type="button" title="引用"><i class="fas fa-quote-left" aria-hidden="true"></i></button>
      <button data-cmd="ul" type="button" title="列表"><i class="fas fa-list-ul" aria-hidden="true"></i></button>
      <span class="tb-sep" aria-hidden="true"></span>
      <button data-cmd="inlinecode" type="button" title="行内代码">&lt;/&gt;</button>
      <button data-cmd="codeblock" type="button" title="代码块"><i class="fas fa-code" aria-hidden="true"></i> 代码块</button>
      <button data-cmd="link" type="button" title="链接"><i class="fas fa-link" aria-hidden="true"></i></button>
      <span class="tb-sep" aria-hidden="true"></span>
      <button data-cmd="image" type="button" aria-label="插入图片"><i class="fas fa-image" aria-hidden="true"></i> 图片</button>
      <button data-cmd="video" type="button" aria-label="插入视频"><i class="fas fa-video" aria-hidden="true"></i> 视频</button>
      <button id="emoji_place" type="button" aria-label="插入表情"><i class="fas fa-face-smile" aria-hidden="true"></i> 表情</button>
    </div>

    <div class="toolbar" id="composerToolbarMd" role="toolbar" aria-label="Markdown 编辑工具" style="display:none">
      <button data-cmd="bold" type="button" title="粗体"><i class="fas fa-bold" aria-hidden="true"></i></button>
      <button data-cmd="italic" type="button" title="斜体"><i class="fas fa-italic" aria-hidden="true"></i></button>
      <button data-cmd="strike" type="button" title="删除线"><i class="fas fa-strikethrough" aria-hidden="true"></i></button>
      <span class="tb-sep" aria-hidden="true"></span>
      <button data-cmd="h" type="button" title="标题">H</button>
      <button data-cmd="quote" type="button" title="引用"><i class="fas fa-quote-left" aria-hidden="true"></i></button>
      <button data-cmd="ul" type="button" title="列表"><i class="fas fa-list-ul" aria-hidden="true"></i></button>
      <span class="tb-sep" aria-hidden="true"></span>
      <button data-cmd="inlinecode" type="button" title="行内代码">&lt;/&gt;</button>
      <button data-cmd="codeblock" type="button" title="代码块"><i class="fas fa-code" aria-hidden="true"></i> 代码块</button>
      <button data-cmd="link" type="button" title="链接"><i class="fas fa-link" aria-hidden="true"></i></button>
      <span class="tb-sep" aria-hidden="true"></span>
      <button data-cmd="image" type="button" aria-label="插入图片"><i class="fas fa-image" aria-hidden="true"></i> 图片</button>
      <button data-cmd="video" type="button" aria-label="插入视频"><i class="fas fa-video" aria-hidden="true"></i> 视频</button>
    </div>

    <div id="composerPaneRtf">
      <div id="post-content" contenteditable="true" role="textbox" aria-multiline="true" aria-label="帖子内容" data-placeholder="在这里写下详细内容…"></div>
    </div>

    <div id="composerPaneMd" style="display:none">
      <div class="md-split">
        <textarea id="post-md" placeholder="支持 Markdown：&#10;# 标题&#10;**粗体** *斜体* ~~删除~~&#10;`行内代码` 与 ```代码块```&#10;> 引用、- 列表、[链接](url)、![图片](url)&#10;输入 @ 可提及同修" aria-label="Markdown 正文"></textarea>
        <div class="md-preview" id="mdPreview" aria-live="polite"></div>
      </div>
    </div>

    <div class="composer__foot">
      <span class="composer__tip"><i class="far fa-circle-check" aria-hidden="true"></i> 发布前请确认内容符合聚落公约 · 输入 @ 可提及同修</span>
      <button id="publish-btn" type="button">
        <i class="fas fa-paper-plane" aria-hidden="true"></i> 发布帖子
      </button>
    </div>
  </section>
</main>

<div id="emoji-putinthecontiner">
  <?php
  $directory = $_SERVER['DOCUMENT_ROOT'] . '/yhxplus/stable/emoji/one';
  if (is_dir($directory)) {
      if ($handle = opendir($directory)) {
          echo '<div class="emoji-container">';
          while (($file = readdir($handle)) !== false) {
              if (pathinfo($file, PATHINFO_EXTENSION) === 'png') {
                  echo '<img src="' . htmlspecialchars('../yhxplus/stable/emoji/one/' . $file) . '" class="emoji-item" alt="' . htmlspecialchars($file) . '">';
              }
          }
          echo '</div>';
          closedir($handle);
      }
  } else {
      echo '<p>表情库加载失败</p>';
  }
  ?>
</div>

<script src="/yhxplus/stable/authgame/auth1.1.js"></script>
<script>window.auth_game = { auth_new: function () { return Promise.resolve(true); } };</script>
<script src="/ast/dg/md.js"></script>
<script src="/ast/dg/mention.js"></script>
<script src="/ast/dg/composer.js"></script>
</body>
</html>
