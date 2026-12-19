<?php
require_once __DIR__ . '/../cofd/bootstrap.php';
require_once __DIR__ . '/../cofd/safetp.php';
require_once __DIR__ . '/../cofd/common.php';
require_once __DIR__ . '/../cofd/unread.php';
require_once __DIR__ . '/../cofd/mention.php';
require_once __DIR__ . '/../cofd/tags.php';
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
// H-01：登录用户进入详情页即清除该帖未读与该帖提及的未读标记
$sessReader = dg_user_session();
if ($sessReader && !empty($sessReader['uid'])) {
    dg_unread_mark_read($conn, (string)$sessReader['uid'], 'post', $mn);
    dg_mentions_mark_post_read($conn, (string)$sessReader['uid'], $mn);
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
$posterColor = dg_role_color_for($conn, $poster);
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
/* G-01：板块查看权限拒绝 → 与无帖同样处理（不泄露内容） */
if ($mg_neuo !== '' && $mg_neuo !== 'noclass') {
    if (!dg_perm_board($conn, (string)$sessReader['uid'], $mg_neuo, 'view', false)) {
        dg_log('perm', 'post_view_denied', array('uid' => (string)$sessReader['uid'], 'post_id' => $mn, 'board' => $mg_neuo));
        require($_SERVER['DOCUMENT_ROOT'].'/notfoundpost.php');
        exit;
    }
}
$safeTitle = dg_e($title);
$safeClass = dg_e($mg_neuo_name);
$safeAuthor = dg_e($row2['uname']);
$safeAvatar = dg_e($row2['tximg']);
$safePoster = dg_e($poster);
$safeContent = dg_sanitize_html($content);
$tagSlugDetail = isset($_POST['tag']) ? trim((string)$_POST['tag']) : '';
$postTags = dg_post_tags($conn, $mn);
$backBoard = $mg_neuo;
if ($tagSlugDetail !== '' && preg_match('/^[A-Za-z0-9_-]{1,64}$/', $tagSlugDetail)) {
    $backBoard .= '?tag=' . rawurlencode($tagSlugDetail);
}
// 详情页内联 SVG 图标（替代 FontAwesome，避免字体图标违和）
$dg_icons = array(
    'back' => '<svg viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 12H5"/><path d="M12 19l-7-7 7-7"/></svg>',
    'bars' => '<svg viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16"/></svg>',
    'comment' => '<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 11.5a8.4 8.4 0 0 1-9 8.4 9 9 0 0 1-3.9-.9L3 20l1.1-4.2A8.4 8.4 0 0 1 12 3.1a8.4 8.4 0 0 1 9 8.4z"/></svg>',
    'like' => '<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 10v11H3V10z"/><path d="M7 10l5-7a2 2 0 0 1 3 2l-1 5h6a2 2 0 0 1 2 2.4l-2 8a2 2 0 0 1-2 1.6H7"/></svg>',
    'comment_slash' => '<svg viewBox="0 0 24 24" width="38" height="38" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 3l18 18"/><path d="M10.5 4.2A8.4 8.4 0 0 1 12 4a8.4 8.4 0 0 1 9 7.5"/><path d="M21 11.5a8.4 8.4 0 0 1-1.2 4.1M8 5.3a8.4 8.4 0 0 0-5 6.2L3 20l4.2-1.5"/></svg>',
    'smile' => '<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M8 14s1.5 2 4 2 4-2 4-2"/><path d="M9 9h.01M15 9h.01"/></svg>',
    'send' => '<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 2L11 13"/><path d="M22 2l-7 20-4-9-9-4z"/></svg>',
    'info' => '<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 11v5M12 8h.01"/></svg>',
    'file' => '<svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6"/></svg>',
    'bookmark' => '<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 3h12v18l-6-4-6 4z"/></svg>',
    'coin' => '<svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M9 9h6M9 13h6M12 6v12"/></svg>',
    'gift' => '<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="8" width="18" height="4" rx="1"/><path d="M5 12v9h14v-9M12 8v13M12 8S9 3 7 5s5 3 5 3zM12 8s3-5 5-3-5 3-5 3z"/></svg>'
);
function dg_icon($name) {
    global $dg_icons;
    return isset($dg_icons[$name]) ? $dg_icons[$name] : '';
}
/** E-04：递归渲染一条评论及其子树 */
function dg_render_comment_branch($cid, $tree, $depth = 0)
{
    $node = $tree['nodes'][$cid];
    $parentKey = isset($node['parent_key']) ? (string)$node['parent_key'] : '';
    $replyName = '';
    if ($parentKey !== '' && isset($tree['nodes'][$parentKey])) {
        $replyName = (string)$tree['nodes'][$parentKey]['uname'];
    }
    echo '<div class="comment comment-depth-' . (int)$depth . '" data-cool="' . dg_e((string)$node['cid']) . '"'
        . ' data-parent-id="' . dg_e($parentKey) . '" id="' . dg_e((string)$node['user_id']) . '">';
    echo '<div class="comment-header">';
    echo '<img src="' . htmlspecialchars((string)$node['tximg']) . '" class="comment-avatar" alt="用户头像">';
    $colors = isset($GLOBALS['dg_comment_colors']) ? $GLOBALS['dg_comment_colors'] : array();
    $uid = (string)$node['user_id'];
    $authorColor = isset($colors[$uid]) ? $colors[$uid] : '';
    $authorStyle = $authorColor !== '' ? ' style="--dg-role-color:' . dg_e($authorColor) . '"' : '';
    echo '<span class="comment-author dg-role-color"' . $authorStyle . '>' . htmlspecialchars((string)$node['uname']) . '</span>';
    if ($replyName !== '') {
        $parentUid = isset($tree['nodes'][$parentKey]) ? (string)$tree['nodes'][$parentKey]['user_id'] : '';
        $replyColor = isset($colors[$parentUid]) ? $colors[$parentUid] : '';
        $replyStyle = $replyColor !== '' ? ' style="--dg-role-color:' . dg_e($replyColor) . '"' : '';
        echo '<span class="comment-author2 dg-role-color"' . $replyStyle . '>(回复->' . htmlspecialchars($replyName) . ')</span>';
    }
    if (count($node['children'])) {
        echo '<button type="button" class="comment-toggle" aria-expanded="true" title="折叠/展开回复">−</button>';
    }
    echo '</div>';
    echo '<div class="comment-body">';
    echo '<div class="comment-text">' . htmlentities((string)$node['comment']) . '</div>';
    echo '<div class="comment-date">' . htmlspecialchars((string)$node['created_at']) . '</div>';
    echo '<div class="comment-actions">';
    echo '<div id="comment-btn-coms" class="comment-commentlikes">' . dg_icon('comment') . ' 回复</div>';
    echo '<div class="comment-likes">' . dg_icon('like') . ' <span id="span_giveposterlikes">' . dg_e((string)$node['likes']) . '</span></div>';
    echo '<button type="button" class="dg-report-btn" data-target-type="comment" data-target-id="' . dg_e((string)$node['cid']) . '">举报</button>';
    echo '</div></div>';
    if (count($node['children'])) {
        echo '<div class="comment-children">';
        foreach ($node['children'] as $childCid) {
            dg_render_comment_branch($childCid, $tree, $depth + 1);
        }
        echo '</div>';
    }
    echo '</div>';
}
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
        /* B-02a：角色色优先于详情页默认字色 */
        .dg-detail .author-name.dg-role-color,
        .dg-detail .comment-author.dg-role-color,
        .dg-detail .comment-author2.dg-role-color {
            color: var(--dg-role-color, #2d3748) !important;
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

        .comments-title svg, .other-title svg {
            margin-right: 10px;
            color: #667eea;
            vertical-align: -2px;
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

        .stat-item > svg, .stat-item > .dg-stat-icon {
            color: #667eea;
            margin-bottom: 8px;
            display: block;
        }
        .stat-item > .dg-stat-icon svg { display: block; margin: 0 auto; }

        .stat-item > span:not(.dg-stat-icon) {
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

        .no-comments svg {
            display: block;
            margin: 0 auto 16px;
            color: #cbd5e0;
        }
    </style>
    <script src="/ast/dg/theme.js"></script>
    <link rel="stylesheet" href="/ast/dg/tokens.css">
    <link rel="stylesheet" href="/ast/dg/post-detail.css">
    <link rel="stylesheet" href="/ast/dg/pages.css">
    <script src="/ast/dg/md.js"></script>
    <script src="/ast/dg/mention.js"></script>
</head>
<body class="dg-page dg-detail">
    <div class="gradient-bg"></div>
    
    <div class="top-bar">
        <div style="color:#333" id="left-beback" data-dg-back="/user/c/<?php echo dg_e($backBoard); ?>" role="button" tabindex="0" aria-label="返回上一页"><?php echo dg_icon('back'); ?></div>
        <span style="color:#333" class="page-title-bar"><?php echo $safeClass;?>/<?php echo $safeTitle;?></span>
        <div style="color: #333;" class="menu-button" aria-label="菜单"><?php echo dg_icon('bars'); ?></div>
    </div>
    
    <div class="post-container">
        <div class="author-info">
            <a href="javascript:void(0);">  
                <img onerror="this.src='https://cdn-icons-png.flaticon.com/512/3135/3135715.png'" src="<?php echo $safeAvatar; ?>" id="avatar-img-clickme" class="avatar">  
            </a>
            <div class="author-details">
                <div class="author-name dg-role-color"<?php if ($posterColor !== ''): ?> style="--dg-role-color:<?php echo dg_e($posterColor); ?>"<?php endif; ?>><?php echo $safeAuthor; ?></div>
                <div class="author-id">ID：<?php echo $safePoster; ?></div>
            </div>
        </div>
        <div class="dg-report-post"><button type="button" class="dg-report-btn" data-target-type="post" data-target-id="<?php echo dg_e($mn); ?>">举报此帖</button></div>
        
        <div class="post-title"><?php echo $safeTitle;?></div>
        <?php if (count($postTags)): ?>
        <div class="post-tags" aria-label="帖子标签"><?php echo dg_tags_label($postTags, true); ?></div>
        <?php endif; ?>
        
        <div class="post-content">
            <?php echo $safeContent; ?>
        </div>
    </div>
    
    <div class="comments-container">
        <div class="comments-title"><?php echo dg_icon('comment'); ?> 评论区</div>
        
        <div id="comments-list">
            <?php
            $result_comments = getComments($mn, $conn);
            $commentRows = array();
            while ($row_comment = $result_comments->fetch_assoc()) {
                $commentRows[] = $row_comment;
            }
            $i_num_comment = count($commentRows);
            if (count($commentRows)) {
                $GLOBALS['dg_comment_colors'] = dg_role_color_map($conn, array_column($commentRows, 'user_id'));
                $commentTree = dg_comment_tree($commentRows, 6);
                foreach ($commentTree['roots'] as $rootCid) {
                    dg_render_comment_branch($rootCid, $commentTree, 0);
                }
                // 兼容旧脚本变量：树形评论已在服务端落位，无需客户端二次拼接
                $list_op_waiting = array();
            } else {
                echo '<div class="no-comments">';
                echo dg_icon('comment_slash');
                echo '<p>还没有评论，快来抢沙发吧~</p>';
                echo '</div>';
            }
            $conn->close();
            ?>
        </div>
        
        <div class="comment-form">
            <div class="toolbar">
                <button id="emoji_place"><?php echo dg_icon('smile'); ?> 表情</button>
            </div>
            <div id="comment-input" contenteditable="true"></div>
            <button onclick="postconment()"><?php echo dg_icon('send'); ?> 提交评论</button>
        </div>
    </div>
    
    <div class="other-container">
        <div class="other-title"><?php echo dg_icon('info'); ?> 帖子信息</div>
        
        <div class="post-stats">
            <div class="stat-item">
                <?php echo dg_icon('file'); ?>
                <span><?php echo strlen($content); ?></span>
                <p>字数</p>
            </div>
            <div class="stat-item">
                <?php echo dg_icon('comment'); ?>
                <span><?php echo $i_num_comment; ?></span>
                <p>评论</p>
            </div>
            <div class="stat-item">
                <span id="likes_gives_gooder" class="dg-stat-icon"><?php echo dg_icon('like'); ?></span>
                <span id="postgiveencourage"><?php echo $row['encourage']; ?></span>
                <p>点赞</p>
            </div>
            <div class="stat-item">
                <span id="likes_gives_saveer" class="dg-stat-icon"><?php echo dg_icon('bookmark'); ?></span>
                <span id="postgivesaveer"><?php echo $row['likes']; ?></span>
                <p>收藏</p>
            </div>
            <div class="stat-item">
                <?php echo dg_icon('coin'); ?>
                <span id="span_givepostercoin"><?php echo $row['poot']; ?></span>
                <p>穗币打赏</p>
            </div>
        </div>
        
        <div class="other-form">
            <textarea id="other-input" placeholder="输入你想要打赏的穗币数值" rows="3"></textarea>
            <button onclick="post_givecoin()"><?php echo dg_icon('gift'); ?> 打赏作者</button>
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
<script>
/* L-02：帖子/评论举报入口 —— 主题化弹窗，不使用原生 prompt/alert */
(function () {
  function toast(msg, type) {
    if (window.DG && typeof window.DG.toast === 'function') window.DG.toast(msg, type || 'info');
  }
  function openReport(btn) {
    var lastFocus = document.activeElement;
    var backdrop = document.createElement('div');
    backdrop.className = 'dg-modal-backdrop';
    backdrop.innerHTML =
      '<div class="dg-modal dg-report-modal" role="dialog" aria-modal="true" aria-labelledby="dg-report-title">' +
      '<h3 id="dg-report-title">举报内容</h3>' +
      '<p>请说明举报原因，便于管理员快速复核。</p>' +
      '<textarea class="dg-report-modal__field" maxlength="500" placeholder="例如：包含人身攻击、广告灌水或无关内容……"></textarea>' +
      '<div class="dg-report-modal__hint"><span>举报理由 2~500 字</span><span data-count>0/500</span></div>' +
      '<div class="dg-modal__actions">' +
      '<button type="button" class="dg-btn dg-btn--ghost dg-btn--sm" data-act="cancel">取消</button>' +
      '<button type="button" class="dg-btn dg-btn--primary dg-btn--sm" data-act="submit">提交举报</button>' +
      '</div></div>';
    var field = backdrop.querySelector('.dg-report-modal__field');
    var hint = backdrop.querySelector('.dg-report-modal__hint');
    var hintDefault = hint.firstElementChild.textContent;
    var counter = backdrop.querySelector('[data-count]');
    var cancelBtn = backdrop.querySelector('[data-act="cancel"]');
    var submitBtn = backdrop.querySelector('[data-act="submit"]');
    function close() {
      document.removeEventListener('keydown', onKey, true);
      if (backdrop.parentNode) backdrop.parentNode.removeChild(backdrop);
      try { if (lastFocus && lastFocus.focus) lastFocus.focus(); } catch (e) {}
    }
    function submit() {
      var reason = field.value.trim();
      if (reason.length < 2) {
        hint.classList.add('is-error');
        hint.firstElementChild.textContent = '请至少填写 2 个字';
        field.focus();
        return;
      }
      submitBtn.disabled = true;
      var body = new URLSearchParams();
      body.append('token', window.DG_TOKEN || '');
      body.append('target_type', btn.getAttribute('data-target-type') || '');
      body.append('target_id', btn.getAttribute('data-target-id') || '');
      body.append('reason', reason);
      fetch('/user/api_report.php', { method: 'POST', credentials: 'same-origin', body: body })
        .then(function (r) { return r.json().catch(function () { return {}; }); })
        .then(function (j) {
          close();
          toast(j.type === 'success' ? '举报已提交，感谢反馈' : (j.message || '举报提交失败'), j.type === 'success' ? 'success' : 'error');
        })
        .catch(function () { close(); toast('举报提交失败，请稍后重试', 'error'); });
    }
    function onKey(e) {
      if (e.key === 'Escape') { e.preventDefault(); close(); }
      if (e.key === 'Enter' && (e.ctrlKey || e.metaKey)) { e.preventDefault(); submit(); }
    }
    field.addEventListener('input', function () {
      counter.textContent = field.value.length + '/500';
      if (field.value.trim().length >= 2) {
        hint.classList.remove('is-error');
        hint.firstElementChild.textContent = hintDefault;
      }
    });
    cancelBtn.addEventListener('click', close);
    submitBtn.addEventListener('click', submit);
    backdrop.addEventListener('mousedown', function (e) { if (e.target === backdrop) close(); });
    document.addEventListener('keydown', onKey, true);
    document.body.appendChild(backdrop);
    setTimeout(function () { field.focus(); }, 30);
  }
  document.addEventListener('click', function (ev) {
    var btn = ev.target.closest('.dg-report-btn');
    if (!btn) return;
    ev.preventDefault();
    openReport(btn);
  });
})();
</script>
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
/* J-01/J-04/F-03：正文代码块高亮、@提及高亮、评论框 @ 补全（含动态评论） */
(function () {
  function initPostEnhance() {
    try {
      var contentEl = document.querySelector('.post-content');
      if (contentEl && window.DGMD) DGMD.highlightRoot(contentEl);
      if (window.DGMention) {
        if (contentEl) DGMention.highlight(contentEl);
        var listEl = document.getElementById('comments-list');
        if (listEl) {
          DGMention.highlight(listEl);
          DGMention.observe(listEl);
        }
        var commentInput = document.getElementById('comment-input');
        if (commentInput) DGMention.attach(commentInput);
      }
    } catch (e) {}
  }
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initPostEnhance);
  } else {
    initPostEnhance();
  }
})();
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

    
    var backBtn = document.getElementById('left-beback');
    if (backBtn) {
        var doBack = function () {
            var fallback = backBtn.getAttribute('data-dg-back') || '/user/';
            if (window.DGShell && window.DGShell.back) window.DGShell.back(fallback);
            else if (window.history.length > 1) history.back();
            else window.location.href = fallback;
        };
        backBtn.addEventListener('click', doBack);
        backBtn.addEventListener('keydown', function (e) {
            if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); doBack(); }
        });
    }
</script>