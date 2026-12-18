<main class="lyear-layout-content">
    <div class="container-fluid">
			 <html>  
			 <head>  
			     <title>后台登录 - Agrt</title>  
			     <style>  
			        body {
			      	  background: linear-gradient(to right, #495bbd, #c75b66) fixed;
			        	background-size: cover;
			        	font-family: Arial, sans-serif;
			        }
			        .login-container {
			        	position: relative;
			        	width: 300px;
			        	height: 360px;
			        	background-color: rgba(255, 255, 255, 0.7);
			        	border-radius: 10px;
			        	box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.5);
			        	padding: 20px;
			        	margin: 100px auto;
			        }
			        h2 {
			        	color: #333;
			        	text-align: center;
			        }
			        form {
			        	display: flex;
			        	flex-direction: column;
			        	align-items: center;
			        	justify-content: center;
			        }
			        label {
			        	display: block;
			        	margin-bottom: 10px;
			        }
			        input[type="text"], input[type="password"] {
			        	width: 100%;
			        	padding: 10px;
			        	border: 1px solid #ccc;
			        	border-radius: 5px;
			        }
			        input[type="submit"] {
			        	width: 100%;
			        	padding: 10px;
			        	background-color: #4CAF50;
			        	color: white;
			        	border: none;
			        	border-radius: 5px;
			        	cursor: pointer;
			        }
			        input[type="submit"]:hover {
			        	background-color: #45a049;
			        }  
			     </style>  
			 </head>  
			 <body>  
			     <div class="login-container">  
			         <h2>用户登录</h2>  
					   <form action="./call/calllog.php" method="post">
			         <form id="loginForm" method="POST" action="login.php"> 
			             <label for="username">用户名:</label>  
			             <input type="text" id="username" name="username" required><br><br>  
			             <label for="password">密码:</label>  
			             <input type="password" id="password" name="password" required><br><br>  
			             <input type="submit" value="登录"> 
			         </form>  
			     </div>  
			   
			   
				 <script>
					var value = sessionStorage.getItem('users');
					if (value === null || value === '') {
					}else{
						alert("已登录")
						location = 'index.php'
					}
				 </script>
			 </body>  
			 </html>
			 </main>
			 </div>