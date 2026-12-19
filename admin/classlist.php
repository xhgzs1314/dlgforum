<?php
require_once dirname(__DIR__, 1) . '/cofd/admin_guard.php';

require('set.php');
include("../cofd/locokie.php");
require("../cofd/common.php");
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
            <div class="alert alert-info" role="alert">所有的板块</div>
            <div class="scrollable-table-container">
              <table class="table table-bordered">
                <thead>
                  <tr>
                    <th>板块名</th>
                    <th>板块描述</th>
                    <th>等级限制</th>
                    <th>操作</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                    $sql = "SELECT * FROM post_class";
                    $result = $conn->query($sql);
                    if ($result->num_rows > 0) {
                      while ($row = $result->fetch_assoc()) {
                        echo '<tr>';
                        echo '<td>' . dg_e($row['names']) . '</td>';
                        echo '<td>';
                        $escapedContent = htmlentities($row["describeion"], ENT_QUOTES, 'UTF-8');
echo '<button class="button-jump" data-content="' . $escapedContent . '">查看</button>';
echo '</td>';
echo '<td>'.$row['levels'].'</td>';
                        echo '<td>';
                        echo '<div class="btn-group">';
                        echo '<a class="btn btn-xs btn-default" href="callpostfromclass.php?skey=' . $row["id"] . '"title="帖子筛选" data-toggle="tooltip"><i class="fas fa-info-circle"></i></a>';
                        echo '<a class="btn btn-xs btn-default" href="callnoticeclassnew.php?skey=' . $row["id"] . '"title="设置告示" data-toggle="tooltip"><i class="mdi mdi-note-text"></i></a>';
                        echo '<a class="btn btn-xs btn-default" href="callclass.php?delkey=' . $row["id"] . '&bt=' . urlencode($row["names"]) . '&nr=' . urlencode($row["describeion"]) .'&jld='.urlencode($row['levels']).'" title="编辑" data-toggle="tooltip"><i class="mdi mdi-pencil"></i></a>';
                        echo '<a class="btn btn-xs btn-default" href="callclassdel.php?delkey=' . $row["id"] . '"title="删除" data-toggle="tooltip"><i class="mdi mdi-window-close"></i></a>';

                        echo '</div>';
                        echo '</td>';
                        echo '</tr>';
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

  <form action="./call/callclassgg.php" method="post" name="edit-form" class="edit-form">
																							    
																							   <div class="form-group">
																					                   <label for="web_site_title">板块名称</label>
																					                   <input class="form-control" type="text" id="web_site_title" name="title" value="" placeholder="请输入板块名称">
																					               
																					               </div>
																					               
																					               <div class="form-group">
																					                   <label for="web_site_description">板块描述</label>
																					                   <textarea class="form-control" id="web_site_description" rows="3" name="zygg" placeholder="请输入板块介绍"></textarea>
																					  	             
																					               </div>              
                                                         <div class="form-group">
																					                   <label for="web_site_description">等级限制</label>
																					                   <input class="form-control" id="web_site_description" rows="3" name="level" placeholder="请输入板块等级限制(等级未达标者将无法访问此板块)"></input>
																					  	             
																					               </div>    
																								   <div class="custom-form-group">
 
</div>
																					                   <div class="form-group">
																					                       <button type="submit" class="btn btn-primary m-r-5">添 加</button>
																					                   </div>
																					  				
																					           </form>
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