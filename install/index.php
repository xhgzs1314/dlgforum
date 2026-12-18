<!DOCTYPE html>  
<html lang="zh">  
<head>  
    <meta charset="UTF-8">  
    <meta name="viewport" content="width=device-width, initial-scale=1.0">  
    <title>Install</title>  
    <style>  
        body {  
            font-family: Arial, sans-serif;  
            background-color: #f5f5f5;  
            display: flex;  
            justify-content: center;  
            align-items: center;  
            height: 100vh;  
            margin: 0;  
        }  
        .container {  
            display: flex;  
            justify-content: center;  
            align-items: center;  
            height: 100vh;  
        }  
        .content {  
           background-color: #fff;    
               padding: 30px;    
               border-radius: 10px;    
               box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);    
               display: flex;    
               flex-direction: column;  
               align-items: center;    
               text-align: center;      
        }  
        h1 {  
            color: #333;  
            font-size: 24px;  
            margin-bottom: 30px;  
        }  
        button {  
            background-color: #2196F3;  
            color: #fff;  
            border: none;  
            border-radius: 5px;  
            padding: 12px 24px;  
            cursor: pointer;  
            font-size: 16px;  
        }  
        button:hover {  
            background-color: #1E88E5;  
        }  
        .logo {  
              display: block;    
                  margin-top: auto;  
                  margin-bottom: 20px;
        }  
        .steps {  
            display: flex;  
            justify-content: center;  
            margin-top: 20px;  
        }  
        .step {  
            margin-right: 10px;  
        }  
    </style>  
</head>  
<body>  
    <div class="container">  
        <div class="content">  
            <img class="logo" src="../ast/photo/logo.png" alt="Logo">  
            <h1>Install</h1>  
            <p>Click the button below to prepare for installation</p>  
            <button onclick="startInstall()">Start Install</button>  
        </div>  
    </div>  
    <script>  
        function startInstall() {  
            
            location='./install.php';  
        }  
    </script>  
</body>  
</html>