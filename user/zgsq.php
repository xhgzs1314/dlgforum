<?php
require('../cofd/safetp.php');
require('../cofd/common.php');
$post_classes = [];
$sql = "SELECT id, names FROM post_class";
$result = $conn->query($sql);
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $post_classes[] = $row;
    }
}else{
    $post_classes = [];
}
$conn->close();
?>
<!doctype html>
<html lang="zxx">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="keywords" content="发布帖子, 论坛, 社区">
  <title>发布帖子 - 分享你的想法</title>
  <link rel="stylesheet" href="/ast/fontawe/css/all.min.css">
  <link rel="stylesheet" href="/yhxplus/stable/authgame/auth1.1.css">
  <link rel='stylesheet' href='/ast/message/message.min.css'>
  <link rel="stylesheet" href="/ast/layui/css/layui.css">
  <script src="/ast/layui/layui.js"></script>
  <script src='/ast/message/message.min.js'></script>

  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<style>
  :root {
    --primary: #4F46E5; 
    --primary-light: #818CF8;
    --primary-dark: #3730A3;
    --secondary: #EC4899; 
    --neutral: #F3F4F6; 
    --neutral-dark: #1F2937;
    --text-primary: #111827; 
    --text-secondary: #6B7280; 
    --success: #10B981; 
    --danger: #EF4444; 
    --shadow-sm: 0 1px 2px rgba(0,0,0,0.05);
    --shadow-md: 0 4px 6px -1px rgba(0,0,0,0.1), 0 2px 4px -1px rgba(0,0,0,0.06);
    --shadow-lg: 0 10px 15px -3px rgba(0,0,0,0.1), 0 4px 6px -2px rgba(0,0,0,0.05);
    --radius-sm: 0.25rem;
    --radius-md: 0.5rem;
    --radius-lg: 0.75rem;
    --transition: all 0.3s ease;
  }
  ::-webkit-scrollbar{
    display: none;
  }
  * {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
  }
  
  body {
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, 'Open Sans', 'Helvetica Neue', sans-serif;
    background-color: #F9FAFB;
    color: var(--text-primary);
    line-height: 1.5;
  }
  

  header {
    background: linear-gradient(135deg, var(--primary-dark), var(--primary));
    color: white;
    padding: 1.5rem 0;
    box-shadow: var(--shadow-md);
    position: relative;
    overflow: hidden;
  }
  
  header::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.1'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
  }
  
  header .container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 1rem;
    position: relative;
  }
  
  header h1 {
    margin: 0;
    font-size: 2rem;
    font-weight: 600;
    text-align: center;
    letter-spacing: -0.5px;
  }
  

  main {
    max-width: 1200px;
    margin: 2rem auto;
    padding: 0 1rem;
  }
  

  .post-container {
    background-color: white;
    border-radius: var(--radius-lg);
    box-shadow: var(--shadow-md);
    padding: 2.5rem;
    max-width: 800px;
    margin: 0 auto;
    transition: var(--transition);
    position: relative;
    overflow: hidden;
  }
  
  .post-container::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 4px;
    background: linear-gradient(90deg, var(--primary), var(--secondary));
  }
  

  .post-container input#post-title {
    width: 100%;
    padding: 1rem 1.25rem;
    margin-bottom: 1.5rem;
    border: 1px solid #E5E7EB;
    border-radius: var(--radius-md);
    font-size: 1.1rem;
    font-weight: 500;
    transition: var(--transition);
    color: var(--text-primary);
    background-color: #FCFCFD;
  }
  
  .post-container input#post-title::placeholder {
    color: var(--text-secondary);
    font-weight: 400;
  }
  
  .post-container input#post-title:focus {
    outline: none;
    border-color: var(--primary-light);
    box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
  }
  

  .post-container label[for="post-class"] {
    display: block;
    margin-bottom: 0.75rem;
    font-weight: 500;
    color: var(--text-primary);
  }
  
  .post-container select#post-class {
    width: 100%;
    padding: 1rem 1.25rem;
    margin-bottom: 1.5rem;
    border: 1px solid #E5E7EB;
    border-radius: var(--radius-md);
    font-size: 1.1rem;
    transition: var(--transition);
    color: var(--text-primary);
    background-color: #FCFCFD;
    appearance: none;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%236B7280'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M19 9l-7 7-7-7' /%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 1rem center;
    background-size: 1em;
  }
  
  .post-container select#post-class:focus {
    outline: none;
    border-color: var(--primary-light);
    box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
  }
  

  .divider {
    border-bottom: 1px solid #E5E7EB;
    margin: 1.5rem 0;
  }
  

  .toolbar {
    display: flex;
    gap: 0.75rem;
    margin-bottom: 1rem;
    padding: 0.5rem;
    background-color: var(--neutral);
    border-radius: var(--radius-md);
  }
  
  .toolbar button {
    background-color: white;
    border: 1px solid #E5E7EB;
    border-radius: var(--radius-sm);
    padding: 0.5rem 1rem;
    cursor: pointer;
    transition: var(--transition);
    font-size: 0.9rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    color: var(--text-primary);
  }
  
  .toolbar button:hover {
    background-color: var(--primary);
    border-color: var(--primary);
    color: white;
    transform: translateY(-2px);
    box-shadow: var(--shadow-sm);
  }
  
  .toolbar button i {
    font-size: 1rem;
  }
  

  #post-content {
    width: 100%;
    min-height: 250px;
    padding: 1.25rem;
    margin-bottom: 1.5rem;
    border: 1px solid #E5E7EB;
    border-radius: var(--radius-md);
    font-size: 1.1rem;
    resize: vertical;
    transition: var(--transition);
    line-height: 1.8;
    background-color: #FCFCFD;
  }
  
  #post-content:focus {
    outline: none;
    border-color: var(--primary-light);
    box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
  }
  
  #post-content .emoji-span img {
    width: 1.8em; 
    height: 1.8em; 
    vertical-align: middle; 
    margin: 0 0.25em;
  }
  
  #post-content img {
    max-width: 100%;
    height: auto;
    border-radius: var(--radius-sm);
    margin: 0.5rem 0;
    box-shadow: var(--shadow-sm);
  }
  
  #post-content .emoji-span {
    display: inline; 
    vertical-align: middle; 
  }
  

  .post-container button#publish-btn {
    display: block;
    width: 100%;
    padding: 1rem 1.5rem;
    background-color: var(--primary);
    color: white;
    border: none;
    border-radius: var(--radius-md);
    font-size: 1.1rem;
    font-weight: 500;
    cursor: pointer;
    transition: var(--transition);
    position: relative;
    overflow: hidden;
  }
  
  .post-container button#publish-btn::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
    transition: 0.5s;
  }
  
  .post-container button#publish-btn:hover {
    background-color: var(--primary-dark);
    transform: translateY(-2px);
    box-shadow: var(--shadow-md);
  }
  
  .post-container button#publish-btn:hover::before {
    left: 100%;
  }
  

  #emoji-putinthecontiner {
    display: none;
    position: absolute;
    background-color: white;
    border-radius: var(--radius-md);
    box-shadow: var(--shadow-lg);
    padding: 1rem;
    z-index: 100;
    max-width: 300px;
    max-height: 200px;
    overflow-y: auto;
    border: 1px solid #E5E7EB;
  }
  
  .emoji-container {
    display: flex;
    flex-wrap: wrap;
    gap: 0.5rem; 
  }
  
  .emoji-item {
    display: inline-block;
    cursor: pointer;
    padding: 0.25rem;
    border-radius: var(--radius-sm);
    transition: var(--transition);
    width: 36px;
    height: 36px;
    object-fit: contain;
  }
  
  .emoji-item:hover {
    background-color: var(--neutral);
    transform: scale(1.1);
  }
  

  @media (max-width: 768px) {
    .post-container {
      padding: 1.5rem;
    }
    
    header h1 {
      font-size: 1.75rem;
    }
    
    .toolbar {
      flex-wrap: wrap;
    }
    
    .toolbar button {
      padding: 0.4rem 0.75rem;
      font-size: 0.85rem;
    }
    
    #post-content {
      min-height: 200px;
    }
  }
  
  
  @keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
  }
  
  .post-container {
    animation: fadeIn 0.5s ease-out;
  }
  
 
  @keyframes pulse {
    0% { box-shadow: 0 0 0 0 rgba(79, 70, 229, 0.4); }
    70% { box-shadow: 0 0 0 10px rgba(79, 70, 229, 0); }
    100% { box-shadow: 0 0 0 0 rgba(79, 70, 229, 0); }
  }
  
  .post-container input:focus,
  .post-container select:focus,
  #post-content:focus {
    animation: pulse 1.5s infinite;
  }
</style>
<body>
  <header>
    <div class="container">
      <h1>发布帖子</h1>
    </div>
  </header>
  <main>
    <div class="post-container">
      <input type="text" placeholder="分享你的想法..." id="post-title" autocomplete="off">
      
      <label for="post-class">选择发布板块：</label>
      <select id="post-class">
        <?php foreach ($post_classes as $class): ?>
          <option value="<?php echo htmlspecialchars($class['id']); ?>" data-id="<?php echo htmlspecialchars($class['id']); ?>">
            <?php echo htmlspecialchars($class['names']); ?>
          </option>
        <?php endforeach; ?>
      </select>

      <div class="divider"></div>
      
      <div class="toolbar">
        <button id="image_place" aria-label="插入图片">
          <i class="fas fa-image"></i> 图片
        </button>
        <button id="video_place" aria-label="插入视频">
          <i class="fas fa-video"></i> 视频
        </button>
        <button id="emoji_place" aria-label="插入表情">
          <i class="fas fa-smile"></i> 表情
        </button>
      </div>
      
      <div id="post-content" contenteditable="true" placeholder="在这里写下详细内容..."></div>
      
      <button id="publish-btn">
        <i class="fas fa-paper-plane mr-2"></i> 发布帖子
      </button>
    </div>
  </main>
  
  <div id="emoji-putinthecontiner">
    <?php
    $directory = $_SERVER['DOCUMENT_ROOT'] . '/yhxplus/stable/emoji/one';
    if (is_dir($directory)) {
        if ($handle = opendir($directory)) {
            echo '<div class="emoji-container">';
            while (($file = readdir($handle)) !== false) {
                if (pathinfo($file, PATHINFO_EXTENSION) === 'png') {
                    echo '<img src="' . htmlspecialchars('../yhxplus/stable/emoji/one' . '/' . $file) . '" class="emoji-item" alt="' . htmlspecialchars($file) . '">';
                }
            }
            echo '</div>';
            closedir($handle);
        }
    } else {
        echo '<p>表情库加载失败</p>';
    }
    ?>
  </div>

  <script src="/yhxplus/stable/authgame/auth1.1.js"></script>
  <script src="other/j4.js"></script>
  <script>
    
    document.addEventListener('DOMContentLoaded', function() {
      const postContent = document.getElementById('post-content');
      const placeholderText = '在这里写下详细内容...';
      
      
      if (postContent.innerHTML.trim() === '') {
        postContent.innerHTML = `<div class="placeholder" style="color: var(--text-secondary);">${placeholderText}</div>`;
      }
      
      postContent.addEventListener('focus', function() {
        const placeholder = this.querySelector('.placeholder');
        if (placeholder) {
          this.removeChild(placeholder);
        }
      });
      
      postContent.addEventListener('blur', function() {
        if (this.innerHTML.trim() === '') {
          this.innerHTML = `<div class="placeholder" style="color: var(--text-secondary);">${placeholderText}</div>`;
        }
      });
      
      
      const emojiBtn = document.getElementById('emoji_place');
      const emojiContainer = document.getElementById('emoji-putinthecontiner');
      
      emojiBtn.addEventListener('click', function(e) {
        e.stopPropagation();
        
        const rect = this.getBoundingClientRect();
        emojiContainer.style.display = emojiContainer.style.display === 'block' ? 'none' : 'block';
        emojiContainer.style.top = `${rect.bottom + window.scrollY + 10}px`;
        emojiContainer.style.left = `${rect.left + window.scrollX}px`;
      });
      
      
      document.addEventListener('click', function() {
        emojiContainer.style.display = 'none';
      });
      
      
      emojiContainer.addEventListener('click', function(e) {
        e.stopPropagation();
      });
    
    });
    
    if (window === window.top) {
      alert("服务器异常");
      location.href = "/ban.php";
    }
  </script>
</body>
</html>