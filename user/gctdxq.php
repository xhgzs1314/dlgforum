<?php
require('../cofd/safetp.php');
error_reporting(0);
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
$file_jscop = file_get_contents('./fok/axsi.js');
require 'getcomment.php';
$mn = $_POST['id'];
$search_content = $_POST['search_content'];
if($mn == null || $search_content == null){
    echo '<script>location.href="/ban.php"</script>';
    exit;
}
$sql = "SELECT phead, pbody,zt,fromer,likes,encourage,poot FROM post WHERE id = $mn";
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
$i_num_comment = 0;
$list_op_waiting = [];
?>
<!DOCTYPE html>
<html lang="zh">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/ast/layui/css/layui.css">
    <script src="/ast/layui/layui.js"></script>
    <link rel='stylesheet' href='/ast/message/message.min.css'>
    <script src='/ast/message/message.min.js'></script>
    <link rel='stylesheet' href='/yhxplus/stable/authgame/auth1.1.css'>
    <script src='/yhxplus/stable/authgame/auth1.1.js'></script>
    <link rel="stylesheet" href="/ast/fontawe/css/all.min.css">

    <title>帖子详情</title>
    <style>
        
/* cyrillic-ext */
@font-face {
  font-family: 'Roboto Mono';
  font-style: normal;
  font-weight: 400;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/robotomono/v23/L0xuDF4xlVMF-BfR8bXMIhJHg45mwgGEFl0_3vq_SeW4Ep0.woff2) format('woff2');
  unicode-range: U+0460-052F, U+1C80-1C8A, U+20B4, U+2DE0-2DFF, U+A640-A69F, U+FE2E-FE2F;
}
/* cyrillic */
@font-face {
  font-family: 'Roboto Mono';
  font-style: normal;
  font-weight: 400;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/robotomono/v23/L0xuDF4xlVMF-BfR8bXMIhJHg45mwgGEFl0_3vq_QOW4Ep0.woff2) format('woff2');
  unicode-range: U+0301, U+0400-045F, U+0490-0491, U+04B0-04B1, U+2116;
}
/* greek */
@font-face {
  font-family: 'Roboto Mono';
  font-style: normal;
  font-weight: 400;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/robotomono/v23/L0xuDF4xlVMF-BfR8bXMIhJHg45mwgGEFl0_3vq_R-W4Ep0.woff2) format('woff2');
  unicode-range: U+0370-0377, U+037A-037F, U+0384-038A, U+038C, U+038E-03A1, U+03A3-03FF;
}
/* vietnamese */
@font-face {
  font-family: 'Roboto Mono';
  font-style: normal;
  font-weight: 400;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/robotomono/v23/L0xuDF4xlVMF-BfR8bXMIhJHg45mwgGEFl0_3vq_S-W4Ep0.woff2) format('woff2');
  unicode-range: U+0102-0103, U+0110-0111, U+0128-0129, U+0168-0169, U+01A0-01A1, U+01AF-01B0, U+0300-0301, U+0303-0304, U+0308-0309, U+0323, U+0329, U+1EA0-1EF9, U+20AB;
}
/* latin-ext */
@font-face {
  font-family: 'Roboto Mono';
  font-style: normal;
  font-weight: 400;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/robotomono/v23/L0xuDF4xlVMF-BfR8bXMIhJHg45mwgGEFl0_3vq_SuW4Ep0.woff2) format('woff2');
  unicode-range: U+0100-02BA, U+02BD-02C5, U+02C7-02CC, U+02CE-02D7, U+02DD-02FF, U+0304, U+0308, U+0329, U+1D00-1DBF, U+1E00-1E9F, U+1EF2-1EFF, U+2020, U+20A0-20AB, U+20AD-20C0, U+2113, U+2C60-2C7F, U+A720-A7FF;
}
/* latin */
@font-face {
  font-family: 'Roboto Mono';
  font-style: normal;
  font-weight: 400;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/robotomono/v23/L0xuDF4xlVMF-BfR8bXMIhJHg45mwgGEFl0_3vq_ROW4.woff2) format('woff2');
  unicode-range: U+0000-00FF, U+0131, U+0152-0153, U+02BB-02BC, U+02C6, U+02DA, U+02DC, U+0304, U+0308, U+0329, U+2000-206F, U+20AC, U+2122, U+2191, U+2193, U+2212, U+2215, U+FEFF, U+FFFD;
}

body, html {
    font-family: 'Roboto Mono', monospace;
    background: linear-gradient(-45deg, #ee7752, #e73c7e, #23a6d5, #23d5ab);
    background-size: 400% 400%;
    animation: gradientBG 15s ease infinite;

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
#comments-list {
    max-height: 300px; 
    overflow-y: auto; 
    overflow-x: hidden; 
}

#comments-list::-webkit-scrollbar {
    width: 0; 
    height: 0;
}
.comments-container {
    margin-top: 30px;
    background: rgba(255, 255, 255, 0.1);
    border-radius: 8px;
    padding: 20px;
    color: #fff;
}

.comment-form textarea {
    width: 100%;
    padding: 10px;
    margin-bottom: 10px;
    border: 1px solid rgba(255, 255, 255, 0.5);
    border-radius: 5px;
    background: transparent;
    color: #fff;
    resize: none;
}
.comments-title {
    font-size: 1.5em;
    margin-bottom: 15px;
    text-align: center;
}
.comments-list {
    margin-bottom: 10px;
}
.comment-form button {
    padding: 14px 20px;
    border: none;
    background: rgba(255, 255, 255, 0.5);
    color: #000;
    border-radius: 5px;
    cursor: pointer;
}
.comment {
    display: flex;
    flex-direction: column;
    position: relative;
    align-items: center;
    margin-bottom: 20px;
    padding: 10px;
    background: rgba(255, 255, 255, 0.05);
    border-radius: 5px;
    width: 100%;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.3);
}

.comment-header {
    display: flex;
    align-items: center;
    margin-bottom: 10px;
    text-align: center;
}

.comment-avatar {
    width: 50px;
    height: 50px;
    margin-right: 15px;
    display: flex;
    align-items: center;
    text-align: center;

    border-radius: 50%;
}

.comment-author {
    font-size: 1.2em;
    font-weight: bold;
    display: flex;
    align-items: center;
    text-align: center;


}

.comment-text {
    font-size: 1.05em;
    text-align: center;
    margin-bottom: 10px;
    word-wrap: break-word;
}

.comment-date {
    font-size: 0.8em;
    text-align: center;
    color: rgba(255, 255, 255, 0.7);
    display: flex;
    justify-content: center;
}

.no-comments {
    text-align: center;
    color: rgba(255, 255, 255, 0.7);
}

#other-list {
    max-height: 300px; 
    overflow-y: auto; 
    overflow-x: hidden; 
}

#other-list::-webkit-scrollbar {
    width: 0; 
    height: 0;
}
.other-container {
    margin-top: 30px;
    background: rgba(255, 255, 255, 0.1);
    border-radius: 8px;
    padding: 20px;
    color: #fff;
}

.other-form textarea {
    width: 100%;
    padding: 10px;
    margin-bottom: 10px;
    border: 1px solid rgba(255, 255, 255, 0.5);
    border-radius: 5px;
    background: transparent;
    color: #fff;
    resize: none;
}
.other-title {
    font-size: 1.5em;
    margin-bottom: 15px;
    text-align: center;
}
.other-list {
    margin-bottom: 10px;
}
.other-form button {
    padding: 24px 20px;
    border: none;
    background: rgba(255, 255, 255, 0.5);
    color: #000;
    border-radius: 5px;
    cursor: pointer;
}
body::-webkit-scrollbar{
   display: none;
}


.comment-reply {
    padding: 8px 12px;
    border: none;
    background: rgba(255, 255, 255, 0.5);
    color: #000;
    border-radius: 5px;
    cursor: pointer;
    

}
.comment-reply2 {
    margin-left: 36px;
    padding: 8px 12px;
    border: none;
    background: rgba(255, 255, 255, 0.5);
    color: #000;
    border-radius: 5px;


    cursor: pointer;
}
.comment-likes {
    display: flex;
    justify-content: center;

    
}
.comment-commentlikes {
    display: flex;
    justify-content: center;

    
}
#comment-son-input{
    width: 80%;
    padding: 10px;
    margin-bottom: 10px;
    border: 1px solid rgba(255, 255, 255, 0.5);
    border-radius: 5px;
    background: transparent;
    color: #fff;
    resize: none;
}
.right-hasagood{
    position: absolute;
    top: 10px;
    right: 40px;
}

    </style>
</head>
<body>
    <div id="left-beback"><i class="fas fa-arrow-left fa-3x"></i></div>
    <div class="post-container">
    <a href="javascript:void(0);" onclick="">  
    <img src="<?php echo $row2['tximg']; ?>" class="avatar">  
</a>
        <div class="xhxwn">作者：<?php
        echo $row2['uname'];
        ?>(ID：<?php echo $poster; ?>)
        </div>
        <div class="post-title"><?php echo $title;?></div>
        <div class="post-content">
            <?php echo $content; ?>
        </div>
        
    </div>
    <div class="comments-container">
        <div class="comments-title">评论区<i class="fas fa-comment"></i></div>
        <div id="comments-list">
            <?php
            $result_comments = getComments($_POST['id'], $conn);
            if ($result_comments->num_rows > 0) {
                while($row_comment = $result_comments->fetch_assoc()) {
                    if($row_comment['from'] == 'null'){
                        echo '<div data-cool="'.$row_comment['cid'].'" id="'.$row_comment['user_id'].'" class="comment">';   
                        
                        echo '<div class="comment-header">';
        echo '<img src="' . htmlspecialchars($row_comment['tximg']) . '" class="comment-avatar" alt="用户头像">';
        echo '<span class="comment-author">' . htmlspecialchars($row_comment['uname']) . '</span>';
        echo '</div>';
        echo '<div class="comment-body">';
        echo '<div class="comment-text">' . nl2br(htmlspecialchars($row_comment['comment'])) . '</div>';
        echo '<div class="comment-date">' . htmlspecialchars($row_comment['created_at']) . '</div>';
        echo '<div id="comment-btn-coms" class="comment-commentlikes"><i class="fas fa-comment fa-2x"></i></div>';
        echo '<div class="comment-likes"><i class="fas fa-thumbs-up fa-2x"></i> '.$row_comment['likes'].'</div>';
        echo '</div>';
        echo '</div>';
                }else{
                    $list_op_waiting[] = $row_comment;
                }
            }
            } else {
                echo '<p>一个评论也没有哦</p>';
            }
            $conn->close();
            ?>
        </div>
        <div class="comment-form">
            <textarea id="comment-input" placeholder="写下你对这帖子的见解"></textarea>
            <button  onclick="postconment()">提交评论</button>
        </div>
    </div>
    <div class="other-container">
        <div class="other-title">其它</div>
        <div class="other-form">
            <p>本帖字数<i class="fas fa-file-alt fa-2x"></i>：<?php echo strlen($content); ?> 本帖评论数<i class="fas fa-comment fa-2x"></i>：<?php echo $i_num_comment; ?> 本帖点赞数<i class="fas fa-thumbs-up fa-2x"></i>：<?php echo $row['encourage']; ?> 本帖收藏数<i class="fas fa-bookmark fa-2x"></i>：<?php echo $row['likes']; ?> 本帖打赏(穗币)<i class="fas fa-money-bill fa-2x"></i>：<?php echo $i_num_comment; ?></p>
            <textarea id="other-input" placeholder="输入你想要打赏的穗币数值"></textarea>
            <button  onclick="postconment()">打赏</button>
        </div>
    </div>
</body>
</html>
<script src="/ast/crypto-js/crypto-js.js"></script>
<script id="scripuio">
    document.getElementById('scripuio').remove();
    var getencods = <?php echo json_encode($file_jscop); ?>;
    var post_idd = <?php echo json_encode($_POST['id']); ?>;
    var search_content_beok = <?php echo json_encode($search_content); ?>;
    var __json_about__notshowcomment = <?php echo json_encode($list_op_waiting); ?>;
    eval(getencods);
</script>
<script>
   
    
   </script>