<?php
require_once dirname(__DIR__, 1) . '/cofd/admin_guard.php';

include("../cofd/locokie.php");
$skey = $_GET['skey'];
?>
<?php
require('../cofd/common.php');
include("./set.php");
include("../cofd/locokie.php");
?>
<link rel="stylesheet" href="../ast/notice2.css" media="all">
<div id="modalOverlay" class="modal-overlay"></div>
<div id="myModal" class="modal-content">
    <span class="close">&times;</span>
    <p id="modalText" class="modal-content-wb">这里是详细内容</p>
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
                    <th>标题</th>
                    <th>内容</th>
                    <th>点赞数</th>
                    <th>收藏数</th>
                    <th>打赏数</th>
                    <th>操作</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                    $stmt_list = $conn->prepare("SELECT * FROM post WHERE class = ?");
                    $stmt_list->bind_param('s', $skey);
                    $stmt_list->execute();
                    $result = $stmt_list->get_result();
                    $stmt_list->close();
                    if ($result->num_rows > 0) {
                      while ($row = $result->fetch_assoc()) {
                        if($row['zt'] == '1'){
                          $encourage = $row['encourage'];
                          $likes = $row['likes'];
                          $poot = $row['poot'];
                          if($encourage == null){
                            $encourage = 0;
                          }
                          if($likes == null){
                            $likes = 0;
                          }
                          if($poot == null){
                            $poot = 0;
                          }
                        echo '<tr>';
                        echo '<td>' . dg_e($row['phead']) . '</td>';
                        echo '<td>';
                        $escapedContent = htmlentities($row["pbody"], ENT_QUOTES, 'UTF-8');
echo '<button class="button-jump" data-content="' . $escapedContent . '">查看</button>';
echo '</td>';
                        echo '<td>'.$encourage.'</td>';
                        echo '<td>'.$likes.'</td>';
                        echo '<td>'.$poot.'</td>';
                        echo '<td>';
                        echo '<div class="btn-group">';
                        echo '<a class="btn btn-xs btn-default" href="callpost.php?delkey=' . urlencode($row["id"]) . '&bt=' . urlencode($row["phead"]) . '&nr=' . urlencode($row["pbody"]) .'" title="编辑" data-toggle="tooltip"><i class="mdi mdi-pencil"></i></a>';
                        echo '<a class="btn btn-xs btn-default" href="callpostdel.php?delkey=' . urlencode($row["id"]) . '&userid=' . urlencode($row['fromer']) . '&utitle=' . urlencode($row['phead']) . '" title="删除" data-toggle="tooltip"><i class="mdi mdi-window-close"></i></a>';
                        echo '</div>';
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
  </div>
  
</main>
<link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />
<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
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