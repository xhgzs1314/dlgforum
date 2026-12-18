<?php
if(!is_dir(__ROOT__.'install')){
    die('恶意的访问尝试被阻止了！');
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Safe-Helper</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f0f0f0;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .container {
            background-color: #fff;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
            text-align: center;
            max-width: 600px;
            width: 100%;
        }
        h2 {
            color: #333;
            margin-bottom: 20px;
            font-size: 24px;
        }
        h3 {
            color: #666;
            line-height: 1.8;
            font-size: 18px;
            margin-bottom: 30px;
        }
        .button {
            display: inline-block;
            padding: 12px 24px;
            background-color: #007bff;
            color: #fff;
            text-decoration: none;
            border-radius: 8px;
            transition: background-color 0.3s;
            font-size: 16px;
        }
        .button:hover {
            background-color: #0056b3;
        }
        .icon {
            font-size: 48px;
            color: #007bff;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="icon">⚠️</div>
        <h2>安全警告</h2>
        <h3>
        检测到安装目录存在,为了不必要的安全隐患，请先删除安装目录后再使用本套程序。
        </h3>
        <a id="btn-safedel"  class="button">删除INSTALL目录</a>
    </div>
</body>
</html>
<script>
    document.getElementById('btn-safedel').addEventListener('click', function() {
        fetch('/safe-keep/install.php', {
            method: 'POST',
        })
        .then(response => response.json())
        .then(data => {
            if (data.type === 'succ') {
                alert('INSTALL目录已删除');
                window.location.reload();
            } else {
                alert('删除失败,请手动删除INSTALL目录后重试。');
            }
        })
    });
</script>