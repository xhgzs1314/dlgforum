<?php
require('../cofd/safetp.php');
?>
<!DOCTYPE html>
<html lang="zh">
<head>
    <meta charset="UTF-8">
    <title>发布帖子</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f4f9;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .form-container {
            background-color: white;
            padding: 50px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
            width: 600px; 
        }
        .form-group {
    margin-bottom: 20px;
}
        .form-group label {
            display: block;
            margin-bottom: 5px;
            color: #333;
        }
        .form-group input[type="text"],
        .form-group textarea {
            width: 100%; 
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box;
        }
        .form-group textarea {
            resize: vertical; 
        }
        .form-group button {
    padding: 10px 20px;
    border: none;
    border-radius: 5px;
    background-color: #007bff;
    color: white;
    font-size: 16px;
    cursor: pointer;
    transition: background-color 0.3s ease;
}
.form-group button:hover {
    background-color: #0056b3;
}
    </style>
</head>
<body>
    <div class="form-container">
        <form id="myForm" >
            <div class="form-group">
                <label for="title">标题</label>
                <input type="text" id="title" placeholder="输入帖子标题" name="title" required>
            </div>
            <div class="form-group">
                <label for="content">内容</label>
                <textarea id="editor_id" name="content" rows="6" placeholder="输入帖子内容" required></textarea>
            </div>
            <div class="form-group">
                <textarea id="wid"  name="id" style="display: none;" rows="6" required></textarea>
            </div>
            <div class="form-group">
                <button onclick="regzc()">提交</button>
            </div>
        </form>
    </div>
</body>
<script>
function regzc(){
    var post_user = document.getElementById("title").value;  
    var post_pass = document.getElementById("editor_id").value;  
    var post_id = sessionStorage.getItem('user');
    var encodedUser = encodeURIComponent(post_user);
    var encodedPass = encodeURIComponent(post_pass);
    var encodedid = encodeURIComponent(post_id);
    var query = 'title=' + encodedUser + '&content=' + encodedPass + '&id=' + encodedid;
    location = 'callplus.php?' + query;
}
</script>
</html>