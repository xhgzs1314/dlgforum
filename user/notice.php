<?php
require('../cofd/common.php');
require('../cofd/safetp.php');
?>
<link href="../ast/css/bootstrap.min.css" rel="stylesheet">
<link href="../ast/css/materialdesignicons.min.css" rel="stylesheet">
<link href="../ast/css/style.min.css" rel="stylesheet">
<script type="text/javascript" src="../ast/js/jquery.min.js"></script>
<link rel="stylesheet" href="../ast/layui/css/layui.css" />
<script type="text/javascript" src="../ast/js/bootstrap.min.js"></script>
<script type="text/javascript" src="../ast/layui/layui.js"></script>
<script type="text/javascript" src="../ast/js/perfect-scrollbar.min.js"></script>
<script type="text/javascript" src="../ast/js/main.min.js"></script>
<script src="/ast/layui/html5.min.js"></script>
<script type="text/javascript" src="../ast/js/yhgg.js"></script>
<script src="/ast/layui/respond.min.js"></script>
<style>
  * {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Roboto Mono', monospace;
  }

  @font-face {
    font-family: 'Roboto Mono';
    font-style: normal;
    font-weight: 400;
    font-display: swap;
    src: url(https://fonts.gstatic.com/s/robotomono/v23/L0xuDF4xlVMF-BfR8bXMIhJHg45mwgGEFl0_3vq_SeW4Ep0.woff2) format('woff2');
    unicode-range: U+0460-052F, U+1C80-1C8A, U+20B4, U+2DE0-2DFF, U+A640-A69F, U+FE2E-FE2F;
  }

  @font-face {
    font-family: 'Roboto Mono';
    font-style: normal;
    font-weight: 400;
    font-display: swap;
    src: url(https://fonts.gstatic.com/s/robotomono/v23/L0xuDF4xlVMF-BfR8bXMIhJHg45mwgGEFl0_3vq_QOW4Ep0.woff2) format('woff2');
    unicode-range: U+0301, U+0400-045F, U+0490-0491, U+04B0-04B1, U+2116;
  }

  @font-face {
    font-family: 'Roboto Mono';
    font-style: normal;
    font-weight: 400;
    font-display: swap;
    src: url(https://fonts.gstatic.com/s/robotomono/v23/L0xuDF4xlVMF-BfR8bXMIhJHg45mwgGEFl0_3vq_R-W4Ep0.woff2) format('woff2');
    unicode-range: U+0370-0377, U+037A-037F, U+0384-038A, U+038C, U+038E-03A1, U+03A3-03FF;
  }

  @font-face {
    font-family: 'Roboto Mono';
    font-style: normal;
    font-weight: 400;
    font-display: swap;
    src: url(https://fonts.gstatic.com/s/robotomono/v23/L0xuDF4xlVMF-BfR8bXMIhJHg45mwgGEFl0_3vq_S-W4Ep0.woff2) format('woff2');
    unicode-range: U+0102-0103, U+0110-0111, U+0128-0129, U+0168-0169, U+01A0-01A1, U+01AF-01B0, U+0300-0301, U+0303-0304, U+0308-0309, U+0323, U+0329, U+1EA0-1EF9, U+20AB;
  }

  @font-face {
    font-family: 'Roboto Mono';
    font-style: normal;
    font-weight: 400;
    font-display: swap;
    src: url(https://fonts.gstatic.com/s/robotomono/v23/L0xuDF4xlVMF-BfR8bXMIhJHg45mwgGEFl0_3vq_SuW4Ep0.woff2) format('woff2');
    unicode-range: U+0100-02BA, U+02BD-02C5, U+02C7-02CC, U+02CE-02D7, U+02DD-02FF, U+0304, U+0308, U+0329, U+1D00-1DBF, U+1E00-1E9F, U+1EF2-1EFF, U+2020, U+20A0-20AB, U+20AD-20C0, U+2113, U+2C60-2C7F, U+A720-A7FF;
  }

  @font-face {
    font-family: 'Roboto Mono';
    font-style: normal;
    font-weight: 400;
    font-display: swap;
    src: url(https://fonts.gstatic.com/s/robotomono/v23/L0xuDF4xlVMF-BfR8bXMIhJHg45mwgGEFl0_3vq_ROW4.woff2) format('woff2');
    unicode-range: U+0000-00FF, U+0131, U+0152-0153, U+02BB-02BC, U+02C6, U+02DA, U+02DC, U+0304, U+0308, U+0329, U+2000-206F, U+20AC, U+2122, U+2191, U+2193, U+2212, U+2215, U+FEFF, U+FFFD;
  }

  body {
    margin: 0;
    min-height: 100vh;
    background: 
      radial-gradient(circle at top right, rgba(0, 255, 153, 0.15) 0%, transparent 40%),
      radial-gradient(circle at bottom left, rgba(0, 119, 255, 0.15) 0%, transparent 40%),
      #050a1a;
    color: #fff;
    overflow-x: hidden;
    position: relative;
  }

  
  .stars {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    z-index: 0;
    pointer-events: none;
  }

  .star {
    position: absolute;
    background-color: #fff;
    border-radius: 50%;
    animation: twinkle 2s infinite ease-in-out;
  }

  @keyframes twinkle {
    0%, 100% { opacity: 1; transform: scale(1); }
    50% { opacity: 0.3; transform: scale(0.8); }
  }


  ::-webkit-scrollbar {
    width: 8px;
    height: 8px;
  }

  ::-webkit-scrollbar-thumb {
    background: rgba(0, 255, 153, 0.5);
    border-radius: 4px;
    transition: all 0.3s ease;
  }

  ::-webkit-scrollbar-thumb:hover {
    background: rgba(0, 255, 153, 0.8);
  }

  ::-webkit-scrollbar-track {
    background: rgba(255, 255, 255, 0.05);
  }

  
  .modal-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.85);
    backdrop-filter: blur(5px);
    display: none;
    z-index: 1001;
    opacity: 0;
    transition: opacity 0.5s cubic-bezier(0.4, 0, 0.2, 1);
  }

  .modal-overlay.show {
    opacity: 1;
  }

  .modal-content {
    position: fixed;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%) scale(0.9);
    background: linear-gradient(135deg, rgba(10, 10, 32, 0.95), rgba(27, 50, 82, 0.95));
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 10px 30px rgba(0, 255, 153, 0.2);
    z-index: 1002;
    display: none;
    text-align: center;
    max-width: 90%;
    width: 600px;
    border: 1px solid rgba(0, 255, 153, 0.3);
    transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
    opacity: 0;
  }

  .modal-content.show {
    transform: translate(-50%, -50%) scale(1);
    opacity: 1;
    animation: glow 3s infinite alternate;
  }

  @keyframes glow {
    from {
      box-shadow: 0 0 15px rgba(0, 255, 153, 0.2);
    }
    to {
      box-shadow: 0 0 25px rgba(0, 255, 153, 0.5);
    }
  }

  .modal-content-wb {
    color: #f0f0f0;
    line-height: 1.8;
    font-size: 16px;
    text-align: left;
    max-height: 70vh;
    overflow-y: auto;
    padding-right: 10px;
  }


  .card {
    background: linear-gradient(135deg, rgba(13, 27, 42, 0.8), rgba(27, 50, 82, 0.8));
    border: 1px solid rgba(0, 255, 153, 0.2);
    border-radius: 12px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
    color: #fff;
    margin: 30px auto;
    max-width: 1200px;
    overflow: hidden;
    backdrop-filter: blur(10px);
    transform: translateY(0);
    transition: transform 0.5s ease, box-shadow 0.5s ease;
    position: relative;
    z-index: 1;
  }

  .card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 35px rgba(0, 255, 153, 0.15);
  }

  .card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 4px;
    background: linear-gradient(90deg, #00ff99, #0077ff);
  }

  .card-body {
    padding: 30px;
  }


  .alert-info {
    background: linear-gradient(90deg, rgba(0, 255, 153, 0.1), rgba(0, 119, 255, 0.1));
    color: #00ff99;
    border: 1px solid rgba(0, 255, 153, 0.3);
    border-radius: 8px;
    padding: 15px 20px;
    margin-bottom: 25px;
    font-size: 18px;
    font-weight: 500;
    text-align: center;
    position: relative;
    overflow: hidden;
  }

  .alert-info::after {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(
      90deg,
      rgba(0, 255, 153, 0) 0%,
      rgba(0, 255, 153, 0.1) 50%,
      rgba(0, 255, 153, 0) 100%
    );
    transform: translateX(-100%);
    animation: shine 3s infinite;
  }

  @keyframes shine {
    100% {
      transform: translateX(100%);
    }
  }


  .table {
    background: rgba(255, 255, 255, 0.05);
    color: #e0e0e0;
    border-radius: 8px;
    overflow: hidden;
    width: 100%;
  }

  .table-bordered td,
  .table-bordered th {
    border: 1px solid rgba(255, 255, 255, 0.1);
    padding: 15px 20px;
    transition: all 0.3s ease;
  }

  .table thead th {
    background: rgba(0, 255, 153, 0.1);
    color: #00ff99;
    font-weight: 600;
    text-align: center;
  }

  .table tbody tr:hover {
    background: rgba(0, 255, 153, 0.05);
    transform: translateX(5px);
  }

  .table tbody tr {
    transition: all 0.3s ease;
  }


  .button-jump {
    background: linear-gradient(90deg, #00ff99, #00cc88);
    color: #000;
    border: none;
    border-radius: 6px;
    padding: 10px 25px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    box-shadow: 0 4px 10px rgba(0, 255, 153, 0.2);
    position: relative;
    overflow: hidden;
  }

  .button-jump::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(
      90deg,
      rgba(255, 255, 255, 0) 0%,
      rgba(255, 255, 255, 0.2) 50%,
      rgba(255, 255, 255, 0) 100%
    );
    transition: all 0.5s ease;
  }

  .button-jump:hover {
    background: linear-gradient(90deg, #0077ff, #0055cc);
    color: #fff;
    transform: translateY(-2px);
    box-shadow: 0 6px 15px rgba(0, 119, 255, 0.3);
  }

  .button-jump:hover::before {
    left: 100%;
  }


  .scrollable-table-container {
    overflow-y: scroll;
    height: 500px;
    padding-right: 10px;
    position: relative;
  }


  .row, .col-lg-12 {
    padding: 0;
    margin: 0;
  }


  @keyframes fadeIn {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
  }

  .table tbody tr {
    animation: fadeIn 0.5s ease forwards;
    opacity: 0;
  }

  .table tbody tr:nth-child(1) { animation-delay: 0.1s; }
  .table tbody tr:nth-child(2) { animation-delay: 0.2s; }
  .table tbody tr:nth-child(3) { animation-delay: 0.3s; }
  .table tbody tr:nth-child(4) { animation-delay: 0.4s; }
  .table tbody tr:nth-child(5) { animation-delay: 0.5s; }
 

 
  .close-modal {
    background: rgba(255, 255, 255, 0.1);
    color: #fff;
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: 50%;
    width: 36px;
    height: 36px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    position: absolute;
    top: 15px;
    right: 15px;
    transition: all 0.3s ease;
  }

  .close-modal:hover {
    background: rgba(255, 255, 255, 0.2);
    transform: rotate(90deg);
  }
</style>
<link rel="stylesheet" href="../ast/notice.css" media="all">
<div class="stars" id="stars"></div>
<div id="modalOverlay" class="modal-overlay"></div>
<div id="myModal" class="modal-content">
  <div class="close-modal" id="closeModal">×</div>
  <p id="modalText" class="modal-content-wb">文本描述</p>
</div>
<div class="row">
  <div class="col-lg-12">
    <div class="card">
      <div class="card-body">
        <div class="alert alert-info" role="alert">追光者-终将光芒万丈</div>
        <div style="overflow-y: scroll;height:500px" class="scrollable-table-container">
          <table class="table table-bordered">
            <thead>
              <tr>
                <th>标题</th>
                <th>内容</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $sql = "SELECT * FROM mail ORDER BY id DESC";
              $result = $conn->query($sql);
              if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                  $userForList = $row['user_for'] ? explode('|', $row['user_for']) : [0];
                  $isVisible = in_array(0, $userForList) || in_array($currentUser[0], $userForList);
                  if ($isVisible) {
                    echo '<tr>';
                    echo '<td>' . htmlspecialchars($row["title"]) . '</td>';
                    echo '<td>';
                    $escapedContent = htmlentities($row["content"], ENT_QUOTES, 'UTF-8');
                    echo '<button class="button-jump" data-content="' . $escapedContent . '">查看</button>';
                    echo '</td>';
                    echo '</tr>';
                  }
                }
              }
              echo '</tbody>';
              ?>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
</main>
<script type="text/javascript" src="../ast/js/yhgg.js"></script>
<script>

  function createStars() {
    const starsContainer = document.getElementById('stars');
    const starCount = 200;
    
    for (let i = 0; i < starCount; i++) {
      const star = document.createElement('div');
      star.classList.add('star');
      

      const size = Math.random() * 3 + 1;
      star.style.width = `${size}px`;
      star.style.height = `${size}px`;
      
  
      star.style.top = `${Math.random() * 100}%`;
      star.style.left = `${Math.random() * 100}%`;
      
      
      const delay = Math.random() * 5;
      const duration = Math.random() * 3 + 2;
      star.style.animationDelay = `${delay}s`;
      star.style.animationDuration = `${duration}s`;
      
      starsContainer.appendChild(star);
    }
  }

  
  document.addEventListener('DOMContentLoaded', function() {
    createStars();
    
    const modalOverlay = document.getElementById('modalOverlay');
    const modal = document.getElementById('myModal');
    const modalText = document.getElementById('modalText');
    const closeModal = document.getElementById('closeModal');
    const buttons = document.querySelectorAll('.button-jump');
    
    buttons.forEach(button => {
      button.addEventListener('click', function() {
        modalText.innerHTML = this.getAttribute('data-content').replace(/\n/g, '<br>');
        modalOverlay.style.display = 'block';
        modal.style.display = 'block';
        
        
        setTimeout(() => {
          modalOverlay.classList.add('show');
          modal.classList.add('show');
        }, 10);
        
        
        document.body.style.overflow = 'hidden';
      });
    });
    
    function hideModal() {
      modalOverlay.classList.remove('show');
      modal.classList.remove('show');
      
      setTimeout(() => {
        modalOverlay.style.display = 'none';
        modal.style.display = 'none';
        document.body.style.overflow = '';
      }, 500);
    }
    
    closeModal.addEventListener('click', hideModal);
    modalOverlay.addEventListener('click', hideModal);
    
    
    document.addEventListener('keydown', function(e) {
      if (e.key === 'Escape' && modalOverlay.classList.contains('show')) {
        hideModal();
      }
    });
  });

  if (window === window.top) {
    alert("服务器异常");
    location.href = "/ban.php";
  }
</script>