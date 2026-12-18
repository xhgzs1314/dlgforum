<?php
define('token','yhalpomxhys0183');
if ($_SERVER['REQUEST_METHOD']!== 'POST') {
    header('HTTP/1.0 404 Forbidden');
    exit;
}
$auth_token = isset($_POST['token'])? $_POST['token'] : null;
if ($auth_token === null) {
    header('HTTP/1.0 404 Forbidden');
    exit;
}
if($auth_token != token) {
    header('HTTP/1.0 405 Forbidden');
    exit;
}
require_once $_SERVER['DOCUMENT_ROOT'].'/cofd/common.php';
$userid = $_POST['userid'];
$sql = "SELECT * FROM user WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $userid);
$result_personal = null;
if($stmt->execute()){
    $result = $stmt->get_result();
    if($row = $result->fetch_assoc()){
        $result_personal = $row;
    }else{
        $stmt->close();
        $conn->close();
        require('../404.php');
        exit;
    }
}else{
    $stmt->close();
    $conn->close();
    require('../404.php');
    exit;
}
$level = floor($result_personal['spkcin']/1000);
$bars_json = json_decode($result_personal['bars'], true);
$tlist = array();
if($bars_json != null){
foreach ($bars_json as $key => $value) {
    $stmt = $conn->prepare("SELECT names,describeion FROM bar WHERE id = ?");
    $stmt->bind_param("s", $key); 
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $tlist[$key] = array('names' => $row['names'], 'describeion' => $row['describeion']);
    }
}
}
$stmt->close();
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>个人面板</title>
    <style>
        body {
            background-color: #8A2BE2;
            color: white;
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }
        body::-webkit-scrollbar{
            display: none;
        }
        header {
            background-color: #9370DB;
            text-align: center;
            padding: 20px;
        }
        #profile {
            display: flex;
            flex-direction: column;
            align-items: center;
            margin-bottom: 30px;
        }
        #profile img {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            margin-bottom: 10px;
        }
        #profile h2 {
            margin: 0;
        }
        #modules {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            padding: 20px;
        }
       .module {
            background-color: #9400D3;
            border-radius: 10px;
            padding: 20px;
            text-align: center;
        }
      .module h3 {
            margin-top: 0;
        }
        .badge-container {
            display: grid;
            grid-template-columns: repeat(3, 150px);
            gap: 20px;
        }
        .badge {
            background: linear-gradient(145deg, #4e4e4e, #7a7a7a);
            color: white;
            padding: 10px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.5);
            position: relative;
            overflow: hidden;
            transition: transform 0.3s;
        }
        .badge::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(45deg, #333, transparent);
            z-index: 1;
            transform: skew(-20deg);
        }
        .badge:hover {
            transform: translateY(-5px);
        }
        .badge-title {
            font-size: 16px;
            margin-bottom: 5px;
            color: #ffd700; 
            font-weight: bold;
            white-space: normal;
        }
        .badge-info {
            font-size: 12px;
        }
        .badge-container h3{
            justify-content: center;
            align-items: center;

        }
    </style>
</head>
<body>
    <header>
        <div id="profile">
            <img id="personnal_img" src='<?php echo $result_personal['tximg']?>' alt="Profile Picture">
            <h2><?php echo $result_personal['uname'];?></h2>
        </div>
    </header>
    <div id="modules">
    <div class="module">
            <h2>等级</h2>
            <h3><?php echo $level;?></h3>
        </div>
    <div class="module">
            <h2>勋谓</h2>
            <?php 
            if($tlist == null)
{
    echo "<h3>暂无勋谓</h3>";
}
            ?>
            <div class="badge-container">
            <?php 
            if($tlist != null){
            foreach ($tlist as $key => $value) {
                echo "<div data-info='".$value['describeion']."' class='badge'>";
                echo "<div class='badge-title'>" . $value['names'] . "</div>";
                echo "<div class='badge-info'>" . $bars_json[$key] . " <span class='badge-star'>★★★</span></div>";
                echo "</div>";
            }
        }
            ?>
       
        </div>
        </div>
        <div class="module">
            <h2>穗币</h2>
            <h3><?php echo $result_personal['spkcin'];?> </h3>
        </div>
        <div class="module">
            <h2>邮箱</h2>
            <h3><?php echo $result_personal['bdmail'];?></h3>
        </div>
        
        
    </div>
</body>
</html>
<script>
if (window === window.top) {
    alert("服务器异常");
    location.href = "/ban.php";
}
const allquerty = document.querySelectorAll('.badge');
allquerty.forEach(function (item) {
    item.addEventListener('click', function () {
        const info = item.getAttribute('data-info');
        window.parent.layer.alert(info, {title: '勋章信息', icon: 1});
    })
});
</script>