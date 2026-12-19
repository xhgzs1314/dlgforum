<?php
require('../cofd/safetp.php');
require('../cofd/common.php');
$post_classes = [];
$sql = "SELECT id, names FROM post_class";
$result = $conn->query($sql);
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $post_classes[] = $row;
    }
}
$conn->close();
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
        <?php foreach ($post_classes as $class): ?>
          <option value="<?php echo htmlspecialchars($class['id']); ?>" data-id="<?php echo htmlspecialchars($class['id']); ?>">
            <?php echo htmlspecialchars($class['names']); ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>

    <div class="divider"></div>

    <div class="toolbar" role="toolbar" aria-label="编辑工具">
      <button id="image_place" type="button" aria-label="插入图片">
        <i class="fas fa-image" aria-hidden="true"></i> 图片
      </button>
      <button id="video_place" type="button" aria-label="插入视频">
        <i class="fas fa-video" aria-hidden="true"></i> 视频
      </button>
      <button id="emoji_place" type="button" aria-label="插入表情">
        <i class="fas fa-face-smile" aria-hidden="true"></i> 表情
      </button>
    </div>

    <div id="post-content" contenteditable="true" role="textbox" aria-multiline="true" aria-label="帖子内容" data-placeholder="在这里写下详细内容…"></div>

    <div class="composer__foot">
      <span class="composer__tip"><i class="far fa-circle-check" aria-hidden="true"></i> 发布前请确认内容符合聚落公约</span>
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
<script src="other/j4.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
  var postContent = document.getElementById('post-content');
  var placeholderText = '在这里写下详细内容…';

  function setPlaceholder() {
    if (postContent.innerHTML.trim() === '') {
      postContent.innerHTML = '<div class="placeholder">' + placeholderText + '</div>';
    }
  }
  setPlaceholder();

  postContent.addEventListener('focus', function() {
    var placeholder = this.querySelector('.placeholder');
    if (placeholder) this.removeChild(placeholder);
  });
  postContent.addEventListener('blur', function() {
    if (this.innerHTML.trim() === '' || this.innerHTML.trim() === '<br>') {
      setPlaceholder();
    }
  });

  var emojiBtn = document.getElementById('emoji_place');
  var emojiContainer = document.getElementById('emoji-putinthecontiner');
  emojiBtn.addEventListener('click', function(e) {
    e.stopPropagation();
    var rect = this.getBoundingClientRect();
    emojiContainer.style.display = emojiContainer.style.display === 'block' ? 'none' : 'block';
    emojiContainer.style.top = (rect.bottom + window.scrollY + 10) + 'px';
    emojiContainer.style.left = (rect.left + window.scrollX) + 'px';
  });
  document.addEventListener('click', function() {
    emojiContainer.style.display = 'none';
  });
  emojiContainer.addEventListener('click', function(e) {
    e.stopPropagation();
  });
});
</script>
</body>
</html>
