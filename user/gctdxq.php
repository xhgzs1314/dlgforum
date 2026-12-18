<?php
require '../cofd/common.php';
$mn = $_GET['id'];
$sql = "SELECT phead, pbody,zt,fromer FROM post WHERE id = $mn";
$result = $conn->query($sql);
if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $title = $row['phead'];
    $content = $row['pbody'];
    if($row['zt'] == '0'){
        die("帖子审核未通过");
    }
}else{
die("此帖子不存在或已被删除");
}
$poster = $row['fromer'];
$sql2 = "SELECT tximg,uname FROM user WHERE id = $poster ";
$result2 = $conn->query($sql2);
$row2 = $result2->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="zh">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>详情</title>
    <style>
        body, html {
            height: 100%;
            margin: 0;
            padding: 0;
            overflow-x: hidden; 
            background: linear-gradient(-45deg,#ee7752,#e73c7e,#23a6d5,#23d5ab);
            color: #fff; 
            font-family: 'Arial', sans-serif;
        }
        .post-container {
            width: 80%; 
            max-width: 1200px; 
            margin: 50px auto 20px; 
            padding: 40px; 
            box-sizing: border-box;
            background: linear-gradient(135deg, #6e45e2 0%, #88d3ce 100%); 
            border-radius: 10px;
            overflow: hidden; 
            display: flex;
            position: relative;
            flex-direction: column;
            min-height: calc(100vh - 120px); 
        }
        .post-title {
            margin: 0 0 20px; 
            font-size: 2.5em;
            font-weight: bold;
            text-align: left;
        }
        .post-content {
            font-size: 1.3em;
            line-height: 0;
        }
        .post-content img {
            max-width: 100%;  
    max-height: 100%;
    height: auto;     
    width: auto;
        }
        .avatar {
  width: 80px; 
  height: 80px; 
  border-radius: 50%;
  overflow: hidden; 
  border: 2px solid #fff; 
  box-shadow: 0 2px 4px rgba(0,0,0,0.1); 
}
.xhxwn {
    border-bottom: 1px solid rgba(255, 255, 255, 0.5); 
}
#element-id-233 {
    position: absolute;
    bottom: 20px; 
    right: 20px; 
    background: #333;
    color: #fff;
    padding: 10px;
    border-radius: 5px;
    cursor: pointer;
}

    </style>
</head>
<body>

    <div class="post-container">
    <a href="javascript:void(0);" onclick="img_message();">  
    <img src="<?php echo $row2['tximg']; ?>" class="avatar">  
</a>
        <div class="xhxwn">作者：<?php
        echo $row2['uname'];
        ?>
        </div>
        <div class="post-title"><?php echo $title;?></div>
        <div class="post-content">
            <?php echo $content; ?>
        </div>
        <div id="element-id-233">用户ID：<?php echo $poster; ?> </div>
    </div>
    <input type="hidden" id="hiddenInput" value=<?php echo $poster; ?>>
</body>
</html>
<script>
    document.getElementById('element-id-233').addEventListener('click', function() {
    var posterId = this.textContent.split('用户ID：')[1].trim();
    var tempTextarea = document.createElement('textarea');
    tempTextarea.value = posterId; 
    tempTextarea.style.position = 'absolute'; 
    tempTextarea.style.left = '-9999px';
    document.body.appendChild(tempTextarea);
    tempTextarea.focus();
    tempTextarea.select();
    try {
        var successful = document.execCommand('copy');
        if (successful) {
            alert('用户ID已复制到剪贴板，现在可以私聊了！');
        } else {
            alert('复制失败，请手动复制');
        }
    } catch (err) {
        console.error('复制失败，请手动复制');
    }
    document.body.removeChild(tempTextarea);
}); 
    
   </script>