<?php
require_once dirname(__DIR__, 1) . '/cofd/admin_guard.php';

require('../cofd/common.php');
include("./set.php");
include("../cofd/locokie.php");
?>
<link rel="stylesheet" href="../ast/notice2.css" media="all">
<div id="modalOverlay" class="modal-overlay"></div>
<div id="myModal" class="modal-content">
    <span class="close">&times;</span>
    <p id="modalText" class="modal-content-wb">1</p>
</div>
<main class="lyear-layout-content">
  <div class="container-fluid">
    <div class="row">
      <div class="col-lg-12">
        <div class="card">
          <div class="card-body">
            <div class="alert alert-info" role="alert">注意规范操作</div>
            <div class="scrollable-table-container">
              <table class="table table-bordered">
                <thead>
                  <tr>
                    <th>分类</th>
                    <th>标题</th>
                    <th>内容</th>
                    <th>发布时间</th>
                    <th>操作</th>
                  </tr>
                </thead>
                <tbody>
                <?php
// L-02：旧审核页只保留待审帖子，驳回/删除由审核工作台处理
$sql = "SELECT id,phead,pbody,fromer,timei,zt,class FROM post" . (dg_table_has_column($conn, 'post', 'status') ? " WHERE status = 'pending'" : "");
$result = $conn->query($sql);
if ($result->num_rows > 0) {
    echo '<tbody>';
    while ($row = $result->fetch_assoc()) {
        if ($row['zt'] == '0') {
          $classRoww = null;
          if($row['class'] != 'noclass'){
            $classSql = "SELECT names FROM post_class WHERE id = ?";
            $classStmt = $conn->prepare($classSql);
            $classStmt->bind_param("s", $row['class']);
            $classStmt->execute();
            $classResult = $classStmt->get_result();
            $classRow = $classResult->fetch_assoc();
            $classRoww = $classRow['names'];
          }else{
            $classRoww = '未分类';
          }
            echo '<tr>';
            echo '<td>' . htmlspecialchars($classRoww) . '</td>'; 
            echo '<td>' . htmlspecialchars($row["phead"]) . '</td>';
            echo '<td>';
            $escapedContent = htmlentities($row["pbody"], ENT_QUOTES, 'UTF-8');
            echo '<button class="button-jump" data-content="' . $escapedContent . '">查看</button>';
            echo '</td>';
            echo '<td>' . htmlspecialchars($row["timei"]) . '</td>';
            echo '<td>';
            echo '<div class="btn-group">';
            echo '<a class="btn btn-xs btn-default" href="callsh.php?delkey=' . $row["id"] . '&zt=' . urlencode($row["fromer"]) . '&chose=1&bt=' . $row['phead'] . '" title="通过" data-toggle="tooltip"><i class="mdi mdi-check"></i></a>';
            echo '<a class="btn btn-xs btn-default" href="callsh.php?delkey=' . $row["id"] . '&zt=' . $row['fromer'] . '&chose=0&bt=' . $row['phead'] . '" title="不通过（删除）" data-toggle="tooltip"><i class="mdi mdi-window-close"></i></a>';
            echo '</div>';
            echo '</td>';
            echo '</tr>';
            try {
              if ($classRoww != '未分类') {
                  $classStmt->close();
              }
          } catch (Exception $e) {
          }
        }
    }
    echo '</tbody>';
}
?>
              </table>
            </div>
          </div>
		  
        </div>
      </div>
    </div>
  </div>
  
</main>
<link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>
<script>
var modal = document.getElementById("myModal");
var modalText = modal.querySelector(".modal-content p"); 
var modalOverlay = document.getElementById("modalOverlay"); 
var buttons = document.querySelectorAll('.button-jump');
buttons.forEach(function(button) {
    button.onclick = function() {
        var detailContent = this.getAttribute('data-content'); 
        showModal(detailContent); 
    };
});
function showModal(detailContent) {
  modal.style.display = "block"; 
    modalOverlay.style.display = "block"; 
    modalText.textContent = detailContent; 
    modal.style.top = '50%';
    modal.style.left = '50%';
    modal.style.transform = 'translate(-50%, -50%)';
    var noticePopupContent = modal.querySelector('.modal-content img');
    if (noticePopupContent.scrollHeight > modal.scrollHeight) {
        noticePopupContent.style.overflowY = 'scroll';
        noticePopupContent.style.maxHeight = '80vh';
    }
}
var closeBtns = modal.querySelectorAll('.close');
closeBtns.forEach(function(closeBtn) {
    closeBtn.onclick = function() {
        hideModal(); 
    };
});
function hideModal() {
    modal.style.display = "none";
    modalOverlay.style.display = "none"; 
}
modalOverlay.onclick = function() {
    hideModal();
}
modal.addEventListener('click', function(event) {
    event.stopPropagation(); 
});

    </script>