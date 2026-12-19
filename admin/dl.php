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
    <p id="modalText" class="modal-content-wb">这里是详细内容</p>
</div>
<main class="lyear-layout-content">
  <div class="container-fluid">
    <div class="row">
      <div class="col-lg-12">
        <div class="card">
          <div class="card-body">
            <div class="alert alert-info" role="alert">ID越小序列越前</div>
            <div class="scrollable-table-container">
              <table class="table table-bordered">
                <thead>
                  <tr>
                    <th>ID</th>
                    <th>标题</th>
                    <th>内容</th>
                    <th>操作/修改</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                    $sql = "SELECT * FROM mail";
                    $result = $conn->query($sql);
                    if ($result->num_rows > 0) {
                      while ($row = $result->fetch_assoc()) {
                        echo '<tr>';
                        echo '<td>'.($row["user_for"] == '0' ? '全体用户' : $row["id"]).'</td>';
                        echo '<td>'.htmlspecialchars($row["title"]).'</td>';
                        echo '<td>';
                        $escapedContent = htmlentities($row["content"], ENT_QUOTES, 'UTF-8');
echo '<button class="button-jump" data-content="' . $escapedContent . '">查看</button>';
echo '</td>';
                        echo '<td>';
                        echo '<div class="btn-group">';
                        echo '<a class="btn btn-xs btn-default" href="callxggglist.php?delkey=' . $row["id"] . '&bt=' . urlencode($row["title"]) . '&nr=' . urlencode($row["content"]) . '&dx=' . urlencode($row["user_for"]) . '" title="编辑" data-toggle="tooltip"><i class="mdi mdi-pencil"></i></a>';
                        echo '<a class="btn btn-xs btn-default" href="./call/callggdell.php?delkey=' . $row["id"] . '" title="删除" data-toggle="tooltip"><i class="mdi mdi-window-close"></i></a>';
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
	<form action="./call/calldlgg.php" method="post" name="edit-form" class="edit-form">
																							   <div class="form-group">
																							   <label for="web_site_id">公告ID</label>
																							   <input class="form-control" type="text" id="web_site_id" name="ggid" value="" placeholder="请输入公告ID">
																						   
																						   </div>     
																							   <div class="form-group">
																					                   <label for="web_site_title">公告标题</label>
																					                   <input class="form-control" type="text" id="web_site_title" name="title" value="" placeholder="请输入公告标题">
																					               
																					               </div>
																					               
																					               <div class="form-group">
																					                   <label for="web_site_description">公告内容</label>
																					                   <textarea class="form-control" id="web_site_description" rows="3" name="zygg" placeholder="请输入公告内容"></textarea>
																					  	             
																					               </div>              
																								   <div class="custom-form-group">
  <label for="web_site_dx">公告发送对象</label>
  <select class="form-control sci-fi" id="web_site_dx" name="fsdx[]" multiple></select>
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
$(document).ready(function() {
    $("#web_site_dx").append('<option value="0">全体用户</option>');
    $('#web_site_dx').select2({
        placeholder: "选择用户",
        allowClear: true,
        multiple: true, 
        ajax: {
            url: 'ssearch.php',
            dataType: 'json',
            delay: 250,
            data: function (params) {
                return {
                    search: params.term
                };
            },
            processResults: function (data) {
                var results = [{
                    id: '0',
                    text: '全体用户'
                }];
                results = results.concat($.map(data.results, function (item) {
                    return {
                        id: item.id, 
                        text: item.username 
                    };
                }));
                return {
                    results: results
                };
            },
            cache: true
        },
        templateResult: function (data) {
            return data.text || '全体用户';
        },
        templateSelection: function (data) {
            return data.text || '全体用户';
        }
    });


});
    </script>