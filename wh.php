<?php
require('./admin/xuplwzxy/ccywm.php');
if($arr[0] == "1"){
	echo "<script>alert('网站维护完毕'); window.location.href = './user/index.php';</script>";
}
?>
<!DOCTYPE html>  
<html>  
<head>  
    <title>网站维护中</title>  
    <style>  
        body {  
            font-family: Arial, sans-serif;  
            text-align: center;  
            padding-top: 200px;  
        }  
        h1 {  
            color: #333;  
        }  
        p {  
            color: #666;  
            font-size: 18px;  
        }  
    </style>  
</head>  
<body>  
    <h1>网站维护中</h1>  
    <p>我们正在对网站进行定期维护，以确保为您提供更好的服务。</p>  
    <p>预计维护完成时间：<?php echo date('Y年m月d日 H:i:s', strtotime('+'.$arr[1].' hours')); ?></p> 
    <p>请稍后再访问我们的网站，对此给您带来的不便，我们深感抱歉。</p>  
</body>  
</html>