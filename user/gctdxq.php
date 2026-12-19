<?php
require_once __DIR__ . '/../cofd/bootstrap.php';
require_once __DIR__ . '/../cofd/safetp.php';
require_once __DIR__ . '/../cofd/common.php';
if (!isset($_SERVER['REQUEST_METHOD']) || strtoupper($_SERVER['REQUEST_METHOD']) !== 'POST') {
    http_response_code(405);
    exit;
}
$auth_token = isset($_POST['token']) ? $_POST['token'] : null;
if (!dg_check_token($auth_token)) {
    http_response_code(403);
    exit;
}
$file_jscop = file_get_contents(__DIR__ . '/fok/axsi.js');
require 'getcomment.php';
$mn = isset($_POST['id']) ? trim((string)$_POST['id']) : '';
$search_content = isset($_POST['search_content']) ? (string)$_POST['search_content'] : '';
if ($mn === '' || $search_content === '') {
    require($_SERVER['DOCUMENT_ROOT'].'/notfoundpost.php');
    exit;
}
$stmt = $conn->prepare("SELECT phead, pbody, zt, fromer, likes, encourage, poot, class FROM post WHERE id = ? LIMIT 1");
$stmt->bind_param('s', $mn);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
$stmt->close();
if (!$row || (int)$row['zt'] == 0) {
    require($_SERVER['DOCUMENT_ROOT'].'/notfoundpost.php');
    exit;
}
$title = (string)$row['phead'];
$content = (string)$row['pbody'];
$mg_neuo = (string)$row['class'];
$poster = (string)$row['fromer'];
$stmt2 = $conn->prepare("SELECT tximg, uname, spkcin FROM user WHERE id = ? LIMIT 1");
$stmt2->bind_param('s', $poster);
$stmt2->execute();
$row2 = $stmt2->get_result()->fetch_assoc();
$stmt2->close();
$row2 = $row2 ?: array('tximg' => '', 'uname' => '未知用户', 'spkcin' => 0);
$i_num_comment = 0;
$list_op_waiting = [];
if($row['encourage'] == null || $row['encourage'] == ''){
    $row['encourage'] = '0';
}
if($row['poot'] == null || $row['poot'] == ''){
    $row['poot'] = '0';
}
if($row['likes'] == null || $row['likes'] == ''){
    $row['likes'] = '0';
}
$nowspkcin = $row2['spkcin'];
$stmt3 = $conn->prepare("SELECT names, levels FROM post_class WHERE id = ? LIMIT 1");
$stmt3->bind_param('s', $mg_neuo);
$stmt3->execute();
$row3 = $stmt3->get_result()->fetch_assoc();
$stmt3->close();
$mg_neuo_name = isset($row3['names']) ? (string)$row3['names'] : '未知分类';
$gogfu_level = isset($row3['levels']) ? (int)$row3['levels'] : 0;
if(floor((int)$nowspkcin / 1000) < $gogfu_level){
    require($_SERVER['DOCUMENT_ROOT'].'/notfoundpost.php');
    exit;
}
$safeTitle = dg_e($title);
$safeClass = dg_e($mg_neuo_name);
$safeAuthor = dg_e($row2['uname']);
$safeAvatar = dg_e($row2['tximg']);
$safePoster = dg_e($poster);
$safeContent = dg_sanitize_html($content);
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
    <link rel="stylesheet" href="other/jukks.css">
    <title>帖子详情</title>
    <style>
   
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body, html {
            font-family: 'Segoe UI', 'Roboto', sans-serif;
            background: #f5f7fa;
            color: #333;
            line-height: 1.6;
            min-height: 100vh;
        }

    ::-webkit-scrollbar{
        width: 8px;
        height: 8px;
    }
    ::-webkit-scrollbar-thumb{
        background-color: #aab8c2;
    }
        .gradient-bg {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            z-index: -1;
            opacity: 0.92;
        }

 
        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 16px 24px;
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(10px);
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 2px 15px rgba(0, 0, 0, 0.1);
        }

        #left-beback {
            color: #fff;
            transition: transform 0.3s ease;
            cursor: pointer;
        }

        #left-beback:hover {
            transform: translateX(-5px);
        }

        .page-title-bar {
            font-size: 1.25rem;
            font-weight: 600;
            color: #fff;
            text-shadow: 0 1px 3px rgba(0, 0, 0, 0.2);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            max-width: 60%;
        }

        .menu-button {
            color: #fff;
            cursor: pointer;
            transition: transform 0.3s ease;
        }

        .menu-button:hover {
            transform: rotate(90deg);
        }

     
        .post-container {
            max-width: 800px;
            margin: 30px auto;
            padding: 30px;
            background: rgba(255, 255, 255, 0.95);
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            transform: translateY(0);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .post-container:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15);
        }

       
        .author-info {
            display: flex;
            align-items: center;
            margin-bottom: 24px;
            padding-bottom: 16px;
            border-bottom: 1px solid #f0f0f0;
        }

        .avatar {
            width: 64px;
            height: 64px;
            border-radius: 50%;
            object-fit: cover;
            margin-right: 16px;
            border: 3px solid #f0f0f0;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }

        .avatar:hover {
            transform: scale(1.05);
        }

        .author-details {
            flex: 1;
        }

        .author-name {
            font-weight: 600;
            font-size: 1.1rem;
            margin-bottom: 4px;
            color: #2d3748;
        }

        .author-id {
            font-size: 0.9rem;
            color: #718096;
        }

      
        .post-title {
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 24px;
            color: #1a202c;
            line-height: 1.3;
            position: relative;
            padding-bottom: 12px;
        }

        .post-title::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: 0;
            width: 60px;
            height: 4px;
            background: linear-gradient(90deg, #667eea, #764ba2);
            border-radius: 2px;
        }

        .post-content {
            font-size: 1.1rem;
            line-height: 1.8;
            color: #4a5568;
            margin-bottom: 30px;
        }

        .post-content img {
            max-width: 100%;
            height: auto;
            border-radius: 8px;
            margin: 16px 0;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            transition: transform 0.3s ease;
        }

        .post-content img:hover {
            transform: scale(1.02);
        }

     
        .post-content .emoji-span img,
        #comment-input .emoji-span img,
        .comment-text .emoji-span img {
            width: 1.5em;
            height: 1.5em;
            margin: 0 2px;
            vertical-align: middle;
        }

      
        .comments-container, .other-container {
            max-width: 800px;
            margin: 20px auto;
            background: rgba(255, 255, 255, 0.95);
            border-radius: 16px;
            padding: 24px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        .comments-title, .other-title {
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: 20px;
            color: #2d3748;
            display: flex;
            align-items: center;
            padding-bottom: 12px;
            border-bottom: 1px solid #f0f0f0;
        }

        .comments-title i, .other-title i {
            margin-right: 10px;
            color: #667eea;
        }

 
        #comments-list, #other-list {
            max-height: 400px;
            overflow-y: auto;
            overflow-x: hidden;
            padding-right: 8px;
            margin-bottom: 24px;
        }

        #comments-list::-webkit-scrollbar, #other-list::-webkit-scrollbar {
            width: 6px;
        }

        #comments-list::-webkit-scrollbar-track, #other-list::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }

        #comments-list::-webkit-scrollbar-thumb, #other-list::-webkit-scrollbar-thumb {
            background: #c1c1c1;
            border-radius: 10px;
        }

        #comments-list::-webkit-scrollbar-thumb:hover, #other-list::-webkit-scrollbar-thumb:hover {
            background: #a8a8a8;
        }

        .comment {
            padding: 16px;
            background: #f9fafc;
            border-radius: 12px;
            margin-bottom: 16px;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .comment:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        }

        .comment-header {
            display: flex;
            align-items: center;
            margin-bottom: 12px;
        }

        .comment-avatar {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            object-fit: cover;
            margin-right: 12px;
            border: 2px solid #fff;
        }

        .comment-author {
            font-weight: 600;
            color: #2d3748;
        }
.layui-layer-dialog{
    top: 0 !important;
}
.layui-layer-page{
    top: 0 !important;
}
        .comment-text {
            color: #4a5568;
            margin-bottom: 12px;
            line-height: 1.6;
        }

        .comment-date {
            font-size: 0.85rem;
            color: #718096;
            margin-bottom: 10px;
        }

        .comment-actions {
            display: flex;
            gap: 16px;
        }

        .comment-commentlikes, .comment-likes {
            display: flex;
            align-items: center;
            color: #718096;
            cursor: pointer;
            transition: color 0.2s ease;
        }

        .comment-commentlikes:hover, .comment-likes:hover {
            color: #667eea;
        }

        .comment-commentlikes i, .comment-likes i {
            margin-right: 6px;
        }

 
        .comment-form, .other-form {
            margin-top: 20px;
        }

        .toolbar {
            display: flex;
            gap: 10px;
            margin-bottom: 12px;
        }

        .toolbar button {
            background-color: #f0f4f8;
            border: none;
            border-radius: 6px;
            padding: 8px 12px;
            cursor: pointer;
            display: flex;
            align-items: center;
            transition: all 0.2s ease;
            color: #4a5568;
        }

        .toolbar button:hover {
            background-color: #e2e8f0;
            color: #667eea;
        }

        .toolbar button i {
            margin-right: 6px;
        }

        #comment-input, #other-input {
            width: 100%;
            padding: 14px;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            background: #fff;
            color: #2d3748;
            font-size: 1rem;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        #comment-input {
            min-height: 100px;
            resize: vertical;
        }

        #comment-input:focus, #other-input:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .comment-form button, .other-form button {
            background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 8px;
            padding: 12px 24px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .comment-form button i, .other-form button i {
            margin-right: 8px;
        }

        .comment-form button:hover, .other-form button:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
        }

        .comment-form button:active, .other-form button:active {
            transform: translateY(0);
        }

       
        .post-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
            gap: 16px;
            margin-bottom: 20px;
            text-align: center;
        }

        .stat-item {
            padding: 12px;
            background: #f9fafc;
            border-radius: 10px;
            transition: transform 0.2s ease;
        }

        .stat-item:hover {
            transform: translateY(-3px);
        }

        .stat-item i {
            font-size: 1.5rem;
            color: #667eea;
            margin-bottom: 8px;
            display: block;
        }

        .stat-item span {
            font-weight: 600;
            color: #2d3748;
        }

        .stat-item p {
            font-size: 0.85rem;
            color: #718096;
            margin-top: 4px;
        }

   
        #emoji-putinthecontiner {
            display: none;
            position: absolute;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.15);
            padding: 16px;
            z-index: 1000;
            max-width: 300px;
            overflow-y: auto;
            max-height: 250px;
        }

        .emoji-item {
            width: 36px;
            height: 36px;
            margin: 4px;
            cursor: pointer;
            border-radius: 6px;
            transition: transform 0.2s ease;
        }

        .emoji-item:hover {
            transform: scale(1.2);
        }

  
        @media (max-width: 768px) {
            .post-container, .comments-container, .other-container {
                margin: 15px;
                padding: 20px;
            }
            
            .post-title {
                font-size: 1.5rem;
            }
            
            .page-title-bar {
                font-size: 1rem;
                max-width: 50%;
            }
            
            .post-stats {
                grid-template-columns: repeat(2, 1fr);
            }
        }

   
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .post-container, .comments-container, .other-container {
            animation: fadeIn 0.5s ease forwards;
        }

        .comment {
            animation: fadeIn 0.3s ease forwards;
        }

       
        .no-comments {
            text-align: center;
            padding: 40px 20px;
            color: #718096;
            background: #f9fafc;
            border-radius: 12px;
        }

        .no-comments i {
            font-size: 3rem;
            margin-bottom: 16px;
            color: #cbd5e0;
        }
    </style>
    <script src="/ast/dg/theme.js"></script>
    <link rel="stylesheet" href="/ast/dg/tokens.css">
    <link rel="stylesheet" href="/ast/dg/post-detail.css">
</head>
<body class="dg-page dg-detail">
    <div class="gradient-bg"></div>
    
    <div class="top-bar">
        <div style="color:#333" id="left-beback"><i class="fas fa-arrow-left fa-2x"></i></div>
        <span style="color:#333" class="page-title-bar"><?php echo $safeClass;?>/<?php echo $safeTitle;?></span>
        <div style="color: #333;" class="menu-button"><i class="fas fa-bars fa-2x"></i></div>
    </div>
    
    <div class="post-container">
        <div class="author-info">
            <a href="javascript:void(0);">  
                <img onerror="this.src='https://cdn-icons-png.flaticon.com/512/3135/3135715.png'" src="<?php echo $safeAvatar; ?>" id="avatar-img-clickme" class="avatar">  
            </a>
            <div class="author-details">
                <div class="author-name"><?php echo $safeAuthor; ?></div>
                <div class="author-id">ID：<?php echo $safePoster; ?></div>
            </div>
        </div>
        
        <div class="post-title"><?php echo $safeTitle;?></div>
        
        <div class="post-content">
            <?php echo $safeContent; ?>
        </div>
    </div>
    
    <div class="comments-container">
        <div class="comments-title"><i class="fas fa-comment"></i> 评论区</div>
        
        <div id="comments-list">
            <?php
            $result_comments = getComments($mn, $conn);
            if ($result_comments->num_rows > 0) {
                while($row_comment = $result_comments->fetch_assoc()) {
                    $i_num_comment+=1;
                    if($row_comment['from'] == 'null'){
                        echo '<div data-cool="' . dg_e($row_comment['cid']) . '" id="' . dg_e($row_comment['user_id']) . '" class="comment">';            
                        echo '<div class="comment-header">';
                        echo '<img src="' . htmlspecialchars($row_comment['tximg']) . '" class="comment-avatar" alt="用户头像">';
                        echo '<span class="comment-author">' . htmlspecialchars($row_comment['uname']) . '</span>';
                        echo '</div>';
                        echo '<div class="comment-body">';
                        echo '<div class="comment-text">' . htmlentities($row_comment['comment']) . '</div>';
                        echo '<div class="comment-date">' . htmlspecialchars($row_comment['created_at']) . '</div>';
                        echo '<div class="comment-actions">';
                        echo '<div id="comment-btn-coms" class="comment-commentlikes"><i class="fas fa-comment"></i> 回复</div>';
                        echo '<div class="comment-likes"><i class="fas fa-thumbs-up"></i> <span id="span_giveposterlikes">'.$row_comment['likes'].'</span></div>';
                        echo '</div></div></div>';
                    }else{
                        $list_op_waiting[] = $row_comment;
                    }
                }
            } else {
                echo '<div class="no-comments">';
                echo '<i class="fas fa-comment-slash"></i>';
                echo '<p>还没有评论，快来抢沙发吧~</p>';
                echo '</div>';
            }
            $conn->close();
            ?>
        </div>
        
        <div class="comment-form">
            <div class="toolbar">
                <button id="emoji_place"><i class="fas fa-smile"></i> 表情</button>
            </div>
            <div id="comment-input" contenteditable="true"></div>
            <button onclick="postconment()"><i class="fas fa-paper-plane"></i> 提交评论</button>
        </div>
    </div>
    
    <div class="other-container">
        <div class="other-title"><i class="fas fa-info-circle"></i> 帖子信息</div>
        
        <div class="post-stats">
            <div class="stat-item">
                <i class="fas fa-file-alt"></i>
                <span><?php echo strlen($content); ?></span>
                <p>字数</p>
            </div>
            <div class="stat-item">
                <i class="fas fa-comment"></i>
                <span><?php echo $i_num_comment; ?></span>
                <p>评论</p>
            </div>
            <div class="stat-item">
                <i id="likes_gives_gooder" class="fas fa-thumbs-up"></i>
                <span id="postgiveencourage"><?php echo $row['encourage']; ?></span>
                <p>点赞</p>
            </div>
            <div class="stat-item">
                <i id="likes_gives_saveer" class="fas fa-bookmark"></i>
                <span id="postgivesaveer"><?php echo $row['likes']; ?></span>
                <p>收藏</p>
            </div>
            <div class="stat-item">
                <i class="fas fa-money-bill"></i>
                <span id="span_givepostercoin"><?php echo $row['poot']; ?></span>
                <p>穗币打赏</p>
            </div>
        </div>
        
        <div class="other-form">
            <textarea id="other-input" placeholder="输入你想要打赏的穗币数值" rows="3"></textarea>
            <button onclick="post_givecoin()"><i class="fas fa-gift"></i> 打赏作者</button>
        </div>
    </div>
    
    <div id="emoji-putinthecontiner">
        <?php
        $directory = $_SERVER['DOCUMENT_ROOT'] . '/yhxplus/stable/emoji/one';
        if (is_dir($directory)) {
            if ($handle = opendir($directory)) {
                while (($file = readdir($handle)) !== false) {
                    if (pathinfo($file, PATHINFO_EXTENSION) === 'png') {
                        echo '<img src="' . htmlspecialchars('../yhxplus/stable/emoji/one' . '/' . $file) . '" class="emoji-item" alt="' . htmlspecialchars($file) . '">';
                    }
                }
                closedir($handle);
            }
        } else {
            echo '<p>目录不存在！</p>';
        }
        ?>
    </div>
</body>
</html>
<script src="/ast/localforage/localforage.js"></script>
<script src="/ast/crypto-js/crypto-js.js"></script>
<script id="scripuio">
    var _scripuio = document.getElementById('scripuio');
    if (_scripuio) _scripuio.remove();
    var getencods = <?php echo json_encode($file_jscop); ?>;
    var post_idd = <?php echo dg_js($mn); ?>;
    var poster_idd = <?php echo json_encode($poster); ?>;
    var search_content_beok = <?php echo json_encode($search_content); ?>;
    var __json_about__notshowcomment = <?php echo json_encode($list_op_waiting); ?>;
    eval(getencods);
</script>
<script>
    
    document.getElementById('emoji_place').addEventListener('click', function(e) {
        e.stopPropagation();
        const emojiContainer = document.getElementById('emoji-putinthecontiner');
        emojiContainer.style.display = emojiContainer.style.display === 'block' ? 'none' : 'block';
        const rect = this.getBoundingClientRect();
        emojiContainer.style.top = `${rect.bottom + window.scrollY + 10}px`;
        emojiContainer.style.left = `${rect.left + window.scrollX}px`;
    });

    
    document.addEventListener('click', function() {
        document.getElementById('emoji-putinthecontiner').style.display = 'none';
    });

    
    document.querySelectorAll('.emoji-item').forEach(emoji => {
        emoji.addEventListener('click', function(e) {
            e.stopPropagation();
            const commentInput = document.getElementById('comment-input');
            const img = document.createElement('img');
            img.src = this.src;
            img.className = 'emoji-span';
            
        
            const selection = window.getSelection();
            if (selection.rangeCount) {
                const range = selection.getRangeAt(0);
                range.deleteContents();
                range.insertNode(img);
                range.setStartAfter(img);
                range.setEndAfter(img);
                selection.removeAllRanges();
                selection.addRange(range);
            }
            
            commentInput.focus();
        });
    });

    
    document.getElementById('left-beback').addEventListener('click', function() {
        history.back();
    });
</script>