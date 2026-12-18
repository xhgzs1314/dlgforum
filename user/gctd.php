<?php
require('../cofd/safetp.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>大厅-搜索你想要的结果</title>
    <link rel="stylesheet" href="../ast/css/gctd.css">
</head>

<body>
    <h1>轻量论坛<br/><span>帖子搜索</span></span></h1>
    </h1>
    <div class="container">
        <div class="search-container">
            <input type="text" id="search_p">
            <button onclick="search()">搜索</button>
        </div>
    </div>
</body>
<script>
function search(){
    var search_content = document.getElementById("search_p").value; 
    if(search_content === ''){
        alert("搜索标题不能空");
        return 0;
    }
    var query = 'search_p=' + search_content;
    location = 'callsearch.php?' + query;
}
</script>
</html>