<?php
require('../cofd/common.php');
require('../cofd/safetp.php');
?>
<!DOCTYPE html>
<html lang="zh-CN">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no">
  <title>灵境·天机阁 | 仙盟公告</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;400;500;600;700;800&family=Orbitron:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="/ast/fontawe/css/all.min.css">
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      min-height: 100vh;
      background: radial-gradient(ellipse at 20% 30%, #0a0c1a, #03050b);
      font-family: 'Inter', sans-serif;
      color: #f0f3fa;
      padding: 2rem;
      position: relative;
      overflow-x: hidden;
    }

   
    body::before {
      content: '';
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background-image:
        radial-gradient(2px 2px at 15px 25px, #fff, rgba(0, 0, 0, 0)),
        radial-gradient(1px 1px at 80px 180px, #aaf, rgba(0, 0, 0, 0)),
        radial-gradient(1.5px 1.5px at 200px 350px, #f9f, rgba(0, 0, 0, 0)),
        radial-gradient(2px 2px at 450px 120px, #ffb, rgba(0, 0, 0, 0)),
        radial-gradient(1px 1px at 600px 500px, #6af, rgba(0, 0, 0, 0)),
        radial-gradient(2px 2px at 850px 300px, #fff, rgba(0, 0, 0, 0)),
        radial-gradient(1px 1px at 1050px 620px, #cfc, rgba(0, 0, 0, 0)),
        radial-gradient(2px 2px at 1250px 150px, #f0f, rgba(0, 0, 0, 0)),
        radial-gradient(1px 1px at 1450px 450px, #ffa, rgba(0, 0, 0, 0)),
        radial-gradient(2px 2px at 1650px 720px, #3b82f6, rgba(0, 0, 0, 0));
      background-size: 200px 200px;
      background-repeat: no-repeat;
      opacity: 0.5;
      pointer-events: none;
      animation: starFloat 50s linear infinite;
    }

    @keyframes starFloat {

      0%,
      100% {
        transform: translateY(0px);
        opacity: 0.4;
      }

      50% {
        transform: translateY(-15px);
        opacity: 0.7;
      }
    }

   
    ::-webkit-scrollbar {
      width: 5px;
      height: 5px;
    }

    ::-webkit-scrollbar-track {
      background: rgba(20, 25, 45, 0.6);
      border-radius: 10px;
    }

    ::-webkit-scrollbar-thumb {
      background: linear-gradient(135deg, #3b82f6, #c084fc);
      border-radius: 10px;
    }

    ::-webkit-scrollbar-thumb:hover {
      background: linear-gradient(135deg, #60a5fa, #d8b4fe);
    }

    .notice-container {
      max-width: 1200px;
      margin: 0 auto;
      perspective: 1200px;
    }

 
    .card-glow {
      background: rgba(15, 25, 45, 0.55);
      backdrop-filter: blur(16px);
      border-radius: 2rem;
      border: 1px solid rgba(59, 130, 246, 0.3);
      box-shadow: 0 25px 45px -12px rgba(0, 0, 0, 0.5), inset 0 1px 0 rgba(255, 255, 255, 0.05);
      overflow: hidden;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      transform-style: preserve-3d;
    }

    .card-glow:hover {
      transform: translateY(-5px);
      box-shadow: 0 30px 55px -18px rgba(59, 130, 246, 0.3);
      border-color: rgba(59, 130, 246, 0.6);
    }

   
    .card-header-glow {
      padding: 1.5rem 2rem;
      border-bottom: 1px dashed rgba(59, 130, 246, 0.3);
      display: flex;
      align-items: center;
      justify-content: space-between;
      flex-wrap: wrap;
      gap: 1rem;
    }

    .header-title {
      display: flex;
      align-items: center;
      gap: 0.8rem;
    }

    .header-title i {
      font-size: 2rem;
      background: linear-gradient(135deg, #3b82f6, #c084fc);
      background-clip: text;
      -webkit-background-clip: text;
      color: transparent;
    }

    .header-title h2 {
      font-size: 1.6rem;
      font-weight: 700;
      background: linear-gradient(135deg, #fff, #b9e0ff);
      background-clip: text;
      -webkit-background-clip: text;
      color: transparent;
      letter-spacing: -0.3px;
    }

    .badge-count {
      background: rgba(59, 130, 246, 0.2);
      padding: 0.3rem 1rem;
      border-radius: 40px;
      font-size: 0.8rem;
      border: 1px solid rgba(59, 130, 246, 0.4);
    }

  
    .banner-message {
      margin: 1.5rem 2rem;
      background: linear-gradient(135deg, rgba(59, 130, 246, 0.1), rgba(168, 85, 247, 0.08));
      border-radius: 1rem;
      padding: 1rem 1.5rem;
      display: flex;
      align-items: center;
      gap: 1rem;
      border-left: 4px solid #3b82f6;
    }

    .banner-message i {
      font-size: 1.5rem;
      color: #3b82f6;
    }

    .banner-message span {
      color: #cbd5e1;
      font-size: 0.9rem;
    }

    
    .table-wrapper {
      padding: 0 2rem 2rem 2rem;
    }

    .notice-table {
      width: 100%;
      border-collapse: separate;
      border-spacing: 0 10px;
    }

    .notice-table thead tr {
      background: rgba(0, 0, 0, 0.4);
      border-radius: 1rem;
    }

    .notice-table thead th {
      padding: 1rem 1.2rem;
      text-align: left;
      font-weight: 600;
      color: #3b82f6;
      font-size: 0.85rem;
      letter-spacing: 1px;
      border-bottom: 1px solid rgba(59, 130, 246, 0.3);
    }

    .notice-table tbody tr {
      background: rgba(10, 14, 23, 0.6);
      border-radius: 1rem;
      transition: all 0.2s;
      cursor: pointer;
    }

    .notice-table tbody tr:hover {
      background: rgba(59, 130, 246, 0.12);
      transform: translateX(5px);
    }

    .notice-table tbody td {
      padding: 1.2rem 1.2rem;
      border-bottom: 1px solid rgba(255, 255, 255, 0.05);
      color: #e2e8f0;
    }

    .notice-table tbody td:first-child {
      border-radius: 1rem 0 0 1rem;
    }

    .notice-table tbody td:last-child {
      border-radius: 0 1rem 1rem 0;
    }

    .title-cell {
      font-weight: 600;
    }

 
    .btn-view {
      background: linear-gradient(95deg, #3b82f6, #6366f1);
      border: none;
      padding: 0.5rem 1.2rem;
      border-radius: 2rem;
      font-size: 0.75rem;
      font-weight: 600;
      color: white;
      cursor: pointer;
      transition: all 0.2s;
      display: inline-flex;
      align-items: center;
      gap: 0.4rem;
    }

    .btn-view:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 14px rgba(59, 130, 246, 0.4);
    }

  
    .empty-state {
      text-align: center;
      padding: 4rem;
      color: #6c7a91;
    }

    .empty-state i {
      font-size: 3rem;
      margin-bottom: 1rem;
      opacity: 0.5;
    }

    
    .modal-overlay {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(0, 0, 0, 0.85);
      backdrop-filter: blur(12px);
      z-index: 1000;
      display: none;
      align-items: center;
      justify-content: center;
      opacity: 0;
      transition: opacity 0.3s ease;
    }

    .modal-overlay.active {
      display: flex;
      opacity: 1;
    }

    .modal-content {
      max-width: 580px;
      width: 90%;
      background: linear-gradient(145deg, rgba(15, 25, 45, 0.95), rgba(8, 12, 25, 0.95));
      backdrop-filter: blur(20px);
      border-radius: 2rem;
      border: 1px solid rgba(59, 130, 246, 0.5);
      box-shadow: 0 30px 50px rgba(0, 0, 0, 0.5), 0 0 0 1px rgba(59, 130, 246, 0.2);
      transform: scale(0.9);
      transition: transform 0.2s ease;
      overflow: hidden;
    }

    .modal-overlay.active .modal-content {
      transform: scale(1);
    }

    .modal-header {
      padding: 1.2rem 1.5rem;
      border-bottom: 1px solid rgba(59, 130, 246, 0.2);
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .modal-header h3 {
      font-size: 1.2rem;
      font-weight: 600;
      display: flex;
      align-items: center;
      gap: 0.5rem;
    }

    .modal-close {
      background: rgba(255, 255, 255, 0.08);
      border: none;
      width: 32px;
      height: 32px;
      border-radius: 50%;
      color: #9ca3af;
      cursor: pointer;
      transition: all 0.2s;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .modal-close:hover {
      background: #ef4444;
      color: white;
      transform: rotate(90deg);
    }

    .modal-body {
      padding: 1.5rem;
      max-height: 60vh;
      overflow-y: auto;
      line-height: 1.7;
      color: #cbd5e1;
      font-size: 0.9rem;
      white-space: pre-wrap;
      word-break: break-word;
    }

  
    @media (max-width: 768px) {
      body {
        padding: 1rem;
      }

      .card-header-glow {
        flex-direction: column;
        align-items: flex-start;
      }

      .notice-table thead {
        display: none;
      }

      .notice-table tbody tr {
        display: block;
        margin-bottom: 1rem;
      }

      .notice-table tbody td {
        display: block;
        text-align: left;
        padding: 0.6rem 1rem;
        border-bottom: none;
      }

      .notice-table tbody td:before {
        content: attr(data-label);
        font-weight: 600;
        color: #3b82f6;
        display: inline-block;
        width: 80px;
      }

      .table-wrapper {
        padding: 0 1rem 1rem 1rem;
      }
    }
  </style>
</head>

<body>

  <div class="notice-container">
    <div class="card-glow">
      <div class="card-header-glow">
        <div class="header-title">
          <i class="fas fa-scroll"></i>
          <h2>天机阁 · 仙盟公告</h2>
        </div>
        <div class="badge-count">
          <i class="fas fa-feather-alt"></i> 灵诏·仙谕
        </div>
      </div>

      <div class="banner-message">
        <i class="fas fa-star-of-life"></i>
        <span>追光者，终将光芒万丈 · 仙道贵生，无量度人</span>
      </div>

      <div class="table-wrapper">
        <div style="max-height: 550px; overflow-y: auto; border-radius: 1rem;">
          <table class="notice-table">
            <thead>
              <tr>
                <th><i class="fas fa-tag"></i> 标题</th>
                <th><i class="fas fa-eye"></i> 详情</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $sql = "SELECT * FROM mail ORDER BY id DESC";
              $result = $conn->query($sql);
              $hasData = false;
              if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                  $userForList = $row['user_for'] ? explode('|', $row['user_for']) : [0];
                  $isVisible = in_array(0, $userForList) || in_array($currentUser[0], $userForList);
                  if ($isVisible) {
                    $hasData = true;
                    $escapedTitle = htmlspecialchars($row["title"], ENT_QUOTES, 'UTF-8');
                    $escapedContent = htmlspecialchars($row["content"], ENT_QUOTES, 'UTF-8');
                    echo '<tr data-content="' . $escapedContent . '" data-title="' . $escapedTitle . '">';
                    echo '<td class="title-cell" data-label=" 标题"><i class="fas fa-envelope-open-text" style="color:#3b82f6; margin-right:8px;"></i>' . $escapedTitle . '</td>';
                    echo '<td data-label=" 操作"><button class="btn-view"><i class="fas fa-eye"></i> 阅览</button></td>';
                    echo '</tr>';
                  }
                }
              }
              if (!$hasData) {
                echo '<tr><td colspan="2" class="empty-state"><i class="fas fa-inbox"></i><p>暂无公告 · 仙途清静</p></td></tr>';
              }
              ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>


  <div id="noticeModal" class="modal-overlay">
    <div class="modal-content">
      <div class="modal-header">
        <h3><i class="fas fa-scroll" style="color:#3b82f6;"></i> <span id="modalTitle">公告详情</span></h3>
        <button class="modal-close" id="closeModalBtn"><i class="fas fa-times"></i></button>
      </div>
      <div class="modal-body" id="modalBody">
        加载中...
      </div>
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
      modalTitle.innerHTML =  title;

      modalBody.innerHTML = content.replace(/\n/g, '<br>');
      modalOverlay.classList.add('active');
      document.body.style.overflow = 'hidden';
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
          const title = row.getAttribute('data-title') || '公告详情';
          const content = row.getAttribute('data-content') || '暂无内容';
          openModal(title, content);
        }
      });
    });


    const rows = document.querySelectorAll('.notice-table tbody tr');
    rows.forEach(row => {
      if (row.getAttribute('data-content')) {
        row.style.cursor = 'pointer';
        row.addEventListener('click', (e) => {

          if (e.target.classList.contains('btn-view') || e.target.closest('.btn-view')) return;
          const title = row.getAttribute('data-title') || '公告详情';
          const content = row.getAttribute('data-content') || '暂无内容';
          openModal(title, content);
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