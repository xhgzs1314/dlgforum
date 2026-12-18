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
        
@import url('https://fonts.googleapis.com/css?family=Roboto+Mono&display=swap');

body, html {
    font-family: 'Roboto Mono', monospace;
    background: linear-gradient(-45deg, #ee7752, #e73c7e, #23a6d5, #23d5ab);
    background-size: 400% 400%;
    animation: gradientBG 15s ease infinite;
    color: #fff;
}

@keyframes gradientBG {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
}


.post-container {
    margin: 70px auto;
    padding: 50px;
    border: 1px solid rgba(255, 255, 255, 0.5);
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
    text-align: center;
}


.post-title {
    font-size: 2em;
    margin-bottom: 30px;
    letter-spacing: 2px;
    text-shadow: 0 2px 4px rgba(0, 0, 0, 0.5);
}

.post-content {
    font-size: 1em;
    line-height: 1.6;
    margin-bottom: 30px;
    max-width: 800px;
    margin-left: auto;
    margin-right: auto;
}


.post-content img {
    display: block;
    max-width: 100%;
    height: auto;
    margin: 20px auto;
    border: 1px solid rgba(255, 255, 255, 0.5);
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.3);
}


.xhxwn {
    margin-bottom: 20px;
    padding-bottom: 10px;
    border-bottom: 1px solid rgba(255, 255, 255, 0.5);
}


.avatar {
    width: 100px;
    height: 100px;
    margin: 0 auto 20px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
}


#element-id-233 {
    position: absolute;
    bottom: 30px;
    right: 30px;
    background: rgba(0, 0, 0, 0.5);
    padding: 15px 20px;
    border-radius: 10px;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.5);
    transition: transform 0.3s ease;
}

#element-id-233:hover {
    transform: translateY(-5px);
}


#hiddenInput {
    display: none;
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