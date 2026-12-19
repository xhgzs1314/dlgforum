<?php
require('../cofd/common.php');
require('../cofd/safetp.php');
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
  <meta name="theme-color" content="#070a10">
  <title>灵境·天机阁 | 仙盟公告</title>
  <script src="/ast/dg/theme.js"></script>
  <link rel="stylesheet" href="/ast/dg/tokens.css">
  <link rel="stylesheet" href="/ast/dg/pages.css">
  <link rel="stylesheet" href="/ast/fontawe/css/all.min.css">
</head>
<body class="dg-page">
<div class="dg-grain" aria-hidden="true"></div>

<main class="notice-wrap">
  <header class="notice-hero">
    <div>
      <span class="dg-kicker">Announcements</span>
      <h1>天机阁 <span class="badge">仙盟公告</span></h1>
      <p class="pg-head__sub">聚落的公约、活动与站点通知都会在这里发布。</p>
    </div>
    <span class="dg-tag dg-tag--gold"><i class="fas fa-feather-alt" aria-hidden="true"></i> 灵诏 · 仙谕</span>
  </header>

  <div class="banner-message">
    <i class="fas fa-star-of-life" aria-hidden="true"></i>
    <span>追光者，终将光芒万丈 · 仙道贵生，无量度人</span>
  </div>

  <div class="notice-card">
    <table class="notice-table">
      <thead>
        <tr>
          <th style="width:70%;"><i class="fas fa-tag" aria-hidden="true"></i> 标题</th>
          <th style="width:30%;"><i class="fas fa-eye" aria-hidden="true"></i> 详情</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $sql = "SELECT * FROM mail ORDER BY id DESC";
        $result = $conn->query($sql);
        $hasData = false;
        if ($result && $result->num_rows > 0) {
          while ($row = $result->fetch_assoc()) {
            $userForList = $row['user_for'] ? explode('|', $row['user_for']) : [0];
            $isVisible = in_array(0, $userForList) || in_array($currentUser[0], $userForList);
            if ($isVisible) {
              $hasData = true;
              $escapedTitle = htmlspecialchars($row["title"], ENT_QUOTES, 'UTF-8');
              $escapedContent = htmlspecialchars($row["content"], ENT_QUOTES, 'UTF-8');
              echo '<tr data-content="' . $escapedContent . '" data-title="' . $escapedTitle . '">';
              echo '<td class="title-cell" data-label="标题"><i class="fas fa-envelope-open-text" aria-hidden="true"></i>' . $escapedTitle . '</td>';
              echo '<td data-label="操作"><button class="btn-view" type="button"><i class="fas fa-eye" aria-hidden="true"></i> 阅览</button></td>';
              echo '</tr>';
            }
          }
        }
        if (!$hasData) {
          echo '<tr><td colspan="2" class="empty-state"><i class="fas fa-inbox" aria-hidden="true"></i><p>暂无公告 · 仙途清静</p></td></tr>';
        }
        ?>
      </tbody>
    </table>
  </div>
</main>

<div id="noticeModal" class="modal-overlay" role="dialog" aria-modal="true" aria-labelledby="modalTitle">
  <div class="modal-content">
    <div class="modal-header">
      <h3><i class="fas fa-scroll" aria-hidden="true"></i> <span id="modalTitle">公告详情</span></h3>
      <button class="modal-close" id="closeModalBtn" type="button" aria-label="关闭"><i class="fas fa-times" aria-hidden="true"></i></button>
    </div>
    <div class="modal-body" id="modalBody">加载中...</div>
  </div>
</div>

<script>
  if (window === window.top) {
    alert("服务器异常");
    location.href = "/ban.php";
  }

  const modalOverlay = document.getElementById('noticeModal');
  const modalTitle = document.getElementById('modalTitle');
  const modalBody = document.getElementById('modalBody');
  const closeBtn = document.getElementById('closeModalBtn');
  const viewButtons = document.querySelectorAll('.btn-view');

  function openModal(title, content) {
    modalTitle.textContent = title;
    modalBody.textContent = content;
    modalBody.style.whiteSpace = 'pre-wrap';
    modalOverlay.classList.add('active');
    document.body.style.overflow = 'hidden';
    closeBtn.focus();
  }

  function closeModal() {
    modalOverlay.classList.remove('active');
    document.body.style.overflow = '';
  }

  viewButtons.forEach(btn => {
    btn.addEventListener('click', (e) => {
      e.stopPropagation();
      const row = btn.closest('tr');
      if (row) {
        openModal(row.getAttribute('data-title') || '公告详情', row.getAttribute('data-content') || '暂无内容');
      }
    });
  });

  const rows = document.querySelectorAll('.notice-table tbody tr');
  rows.forEach(row => {
    if (row.getAttribute('data-content')) {
      row.addEventListener('click', (e) => {
        if (e.target.closest('.btn-view')) return;
        openModal(row.getAttribute('data-title') || '公告详情', row.getAttribute('data-content') || '暂无内容');
      });
    }
  });

  closeBtn.addEventListener('click', closeModal);
  modalOverlay.addEventListener('click', (e) => {
    if (e.target === modalOverlay) closeModal();
  });

  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && modalOverlay.classList.contains('active')) {
      closeModal();
    }
  });
</script>
</body>
</html>
