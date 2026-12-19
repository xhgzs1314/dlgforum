<?php
require('../cofd/safetp.php');
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#070a10">
    <title>大厅 - 搜索你想要的结果</title>
    <script src="/ast/dg/theme.js"></script>
    <link rel="stylesheet" href="/ast/dg/tokens.css">
    <link rel="stylesheet" href="/ast/dg/pages.css">
    <link rel="stylesheet" href="/ast/fontawe/css/all.min.css">
    <link rel="stylesheet" href="/yhxplus/stable/authgame/auth1.1.css">
    <script src="/yhxplus/stable/authgame/auth1.1.js"></script>
    <link rel="stylesheet" href="/ast/message/message.min.css">
    <script src="/ast/message/message.min.js"></script>
</head>
<body class="dg-page">
<div class="dg-grain" aria-hidden="true"></div>
<main class="search-page">
    <div class="search-box">
        <span class="search-box__seal" aria-hidden="true"><i class="fas fa-magnifying-glass"></i></span>
        <span class="dg-kicker" style="justify-content:center;">Search</span>
        <h1>藏经阁检索</h1>
        <p class="search-box__sub">输入帖文标题中的关键词，在万千法门里找到你想读的那一卷。</p>
        <form class="search-container" id="searchForm" role="search" autocomplete="off">
            <i class="fas fa-feather-pointed" aria-hidden="true"></i>
            <input type="search" id="search_p" placeholder="输入帖子标题关键词…" aria-label="搜索帖子标题">
            <button type="submit"><i class="fas fa-magnifying-glass" aria-hidden="true"></i><span>搜索</span></button>
        </form>
        <div class="search-hints">
            <span><i class="fas fa-lightbulb" aria-hidden="true"></i> 按标题匹配</span>
            <span>试试：PHP</span>
            <span>试试：架构</span>
            <span>试试：聚落</span>
        </div>
    </div>
</main>

<script>
(function () {
    var TOKEN = window.DG_TOKEN || '';
    var input = document.getElementById('search_p');

    function submitSearch(content) {
        var form = document.createElement('form');
        form.setAttribute('method', 'POST');
        form.setAttribute('action', 'callsearch.php');
        form.setAttribute('style', 'display:none;');
        [['search_p', content], ['token', TOKEN]].forEach(function (pair) {
            var el = document.createElement('input');
            el.type = 'hidden';
            el.name = pair[0];
            el.value = pair[1];
            form.appendChild(el);
        });
        document.body.appendChild(form);
        form.submit();
    }

    window.search = function () {
        var content = (input.value || '').trim();
        if (!content) {
            if (window.Qmsg) Qmsg.error('请输入搜索内容');
            input.focus();
            return;
        }
        if (window.auth_game && typeof auth_game.auth_new === 'function') {
            auth_game.auth_new(1, 2).then(function (result) {
                if (result) submitSearch(content);
                else if (window.Qmsg) Qmsg.error('人机验证失败');
            }).catch(function () {
                if (window.Qmsg) Qmsg.error('人机验证失败');
            });
        } else {
            submitSearch(content);
        }
    };

    document.getElementById('searchForm').addEventListener('submit', function (e) {
        e.preventDefault();
        window.search();
    });

    // Prefill from shell quick search (?q=keyword or legacy #q=keyword)
    try {
        var sp = new URLSearchParams(location.search || '');
        var q = sp.get('q');
        if (!q) {
            var m = (location.hash || '').match(/[#&?]q=([^&]+)/);
            if (m) q = decodeURIComponent(m[1].replace(/\+/g, ' '));
        }
        if (q) {
            input.value = q;
            setTimeout(function () { input.focus(); }, 120);
        }
    } catch (e) {}
})();
</script>
</body>
</html>
