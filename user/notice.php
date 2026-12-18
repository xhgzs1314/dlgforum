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
<script src="https://cdn.bootcss.com/html5shiv/r29/html5.min.js"></script>
<script type="text/javascript" src="../ast/js/yhgg.js"></script>
	<script src="https://cdn.bootcss.com/respond.js/1.4.2/respond.min.js"></script>
<link rel="stylesheet" href="../ast/notice.css" media="all">
<div id="modalOverlay" class="modal-overlay"></div>
<div id="myModal" class="modal-content">
    <p id="modalText" class="modal-content-wb">文本描述</p>
</div>
    <div class="row">
      <div class="col-lg-12">
        <div class="card">
          <div class="card-body">
            <div class="alert alert-info" role="alert">追光者-终将光芒万丈</div>
            <div class="scrollable-table-container">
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
        $isVisible = in_array(0, $userForList) || in_array($currentUser, $userForList);
        if ($isVisible) {
            echo '<tr>';
            echo '<td>'.htmlspecialchars($row["title"]).'</td>';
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
    </div>
  
</main>
<script type="text/javascript" src="../ast/js/yhgg.js"></script>
