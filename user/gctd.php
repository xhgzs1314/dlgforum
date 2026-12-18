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
    <link rel="stylesheet" href="/yhxplus/stable/authgame/auth1.1.css">
    <script src='/yhxplus/stable/authgame/auth1.1.js'></script>
    <link rel='stylesheet' href='/ast/message/message.min.css'>
    <script src='/ast/message/message.min.js'></script>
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
    function subimt_request(url, data) {
    const form = document.createElement('form');
    form.setAttribute('method', 'POST');
    form.setAttribute('action', url);
    form.setAttribute('style', 'display:none;'); 
    for (const key in data) {
        const input = document.createElement('input');
        input.setAttribute('type', 'hidden');
        input.setAttribute('name', key);
        input.setAttribute('value', data[key]);
        form.appendChild(input);
    }
    document.body.appendChild(form);
    form.submit();
}
function search(){
    var search_content = document.getElementById("search_p").value; 
    if(search_content == '' || search_content.length < 1) return Qmsg.error('请输入搜索内容');
        if(Math.random() < 0.5){
            auth_game.auth_new(1,2)
            .then(result=>{
            if(result){
                subimt_request('callsearch.php', { search_p: search_content,token:"yhalpomxhys0183" });
            }       
            else{
                Qmsg.error('人机验证失败')
            }
            })
        }else{
            subimt_request('callsearch.php', { search_p: search_content,token:"yhalpomxhys0183" });
    }
}
</script>
</html>
<script>
    if (window === window.top) {
        alert("服务器异常");
        location.href = "/ban.php";
    }
</script>