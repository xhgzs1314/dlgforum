<?php
require('./admin/xuplwzxy/ccywm.php');
if ($arr[0] == "1") {
    echo "<script>alert('网站维护完毕'); window.location.href = './user/index.php';</script>";
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>网站维护中</title>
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
        h1 {
            color: #333;
            font-size: 28px;
            margin-bottom: 20px;
        }
        p {
            color: #666;
            font-size: 18px;
            line-height: 1.6;
            margin-bottom: 20px;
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
        <div class="icon">🔧</div>
        <h1>网站维护中</h1>
        <p>我们正在对网站进行定期维护，以确保为您提供更好的服务。</p>
        <p>预计维护完成时间：<?php echo date('Y年m月d日 H:i:s', strtotime('+' . $arr[1] . ' hours')); ?></p>
        <p>请稍后再访问我们的网站，对此给您带来的不便，我们深感抱歉。</p>
    </div>
</body>
</html>