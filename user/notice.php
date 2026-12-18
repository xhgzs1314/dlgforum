<?php
require('../cofd/common.php');
require('../cofd/safetp.php');
?>
<link href="../ast/css/bootstrap.min.css" rel="stylesheet">
<link href="../ast/css/materialdesignicons.min.css" rel="stylesheet">
<link href="../ast/css/style.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css?family=Roboto+Mono&display=swap" rel="stylesheet">
<script type="text/javascript" src="../ast/js/jquery.min.js"></script>
<link rel="stylesheet" href="../ast/layui/css/layui.css" />
<script type="text/javascript" src="../ast/js/bootstrap.min.js"></script>
<script type="text/javascript" src="../ast/layui/layui.js"></script>
<script type="text/javascript" src="../ast/js/perfect-scrollbar.min.js"></script>
<script type="text/javascript" src="../ast/js/main.min.js"></script>
<script src="https://cdn.bootcss.com/html5shiv/r29/html5.min.js"></script>
<script type="text/javascript" src="../ast/js/yhgg.js"></script>
	<script src="https://cdn.bootcss.com/respond.js/1.4.2/respond.min.js"></script>
  <style>
  * {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
  font-family: 'Roboto Mono', monospace;
}

body {
  background:
    radial-gradient(circle, #000000 98%, #00ff99 2%),
    linear-gradient(135deg, #000000, #1f1c2c);
  color: #fff;
  background-image: url('../ast/photo/star.png');
  overflow: hidden; 
}

@keyframes twinkle {
  0% {
    opacity: 1;
  }
  50% {
    opacity: 0.5;
  }
  100% {
    opacity: 1;
  }
}

.star {
  position: absolute;
  background-color: #fff;
  border-radius: 50%;
  opacity: 1;
  animation: twinkle 2s infinite ease-in-out;
}


::-webkit-scrollbar {
  width: 10px;
}

::-webkit-scrollbar-thumb {
  background: rgba(255, 255, 255, 0.2);
  border-radius: 5px;
}

::-webkit-scrollbar-track {
  background: transparent;
}


.modal-overlay {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: rgba(0, 0, 0, 0.8);
  display: none;
  z-index: 1001;
}

.modal-content {
  position: fixed;
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%);
  background: rgba(10, 10, 32, 0.9);
  padding: 20px;
  border-radius: 8px;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.5);
  z-index: 1002;
  display: none;
  text-align: center;
}


.card {
  background: linear-gradient(45deg, #0d1b2a, #1b3252);
  border: none;
  border-radius: 8px;
  box-shadow: 0 8px 16px rgba(0, 0, 0, 0.5);
  color: #fff;
  margin-bottom: 20px;
  overflow: hidden;
}

.card-body {
  padding: 20px;
}

.alert-info {
  background: #00ff99;
  color: #000;
  border-radius: 0;
  border: 1px solid #00ff99;
}

.table {
  background: rgba(255, 255, 255, 0.1);
  color: #fff;
  border-radius: 8px;
  overflow: hidden;
}

.table-bordered td, .table-bordered th {
  border: 1px solid rgba(255, 255, 255, 0.2);
}


.button-jump {
  background: #00ff99;
  color: #000;
  border: none;
  border-radius: 5px;
  padding: 8px 20px;
  font-weight: bold;
  cursor: pointer;
  transition: all 0.3s ease;
}

.button-jump:hover {
  background: #0077ff;
  color: #fff;
}


.row, .col-lg-12 {
  padding: 0;
}


@keyframes fadeIn {
  from { opacity: 0; }
  to { opacity: 1; }
}


.modal-content.show {
  animation: fadeIn 0.5s;
}

        
  </style>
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
              <div class="star" style="top: 10%; left: 20%;"></div>
<div class="star" style="top: 30%; left: 50%;"></div>
<div class="star" style="top: 70%; left: 80%;"></div>
            </div>
          </div>
		  
        </div>
      </div>
    </div>
    </div>
  
</main>
<script type="text/javascript" src="../ast/js/yhgg.js"></script>
