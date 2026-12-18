<?php
require('../cofd/safetp.php');
require('../cofd/common.php');

$sql_s = "SELECT id,phead,pbody,encourage,likes,timei,zt FROM post";
$stmt = $conn->prepare($sql_s);
$posts = [];
if ($stmt->execute()) {
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $posts[] = $row;
    }
}
$stmt->close();
$conn->close();

$sortBy = isset($_GET['sort']) ? $_GET['sort'] : 'encourage';
usort($posts, function ($a, $b) use ($sortBy) {
    if ($sortBy === 'time') {
        return strtotime($b['timei']) - strtotime($a['timei']);
    } elseif ($sortBy === 'likes') {
        return ($b['likes'] ?? 0) - ($a['likes'] ?? 0);
    } else {
        return ($b['encourage'] ?? 0) - ($a['encourage'] ?? 0);
    }
});
$posts = array_filter($posts, function ($post) {
    return (int)$post['zt'] !== 0;
});
?>

<!DOCTYPE html>
<html lang="zh-CN">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no">
    <title>灵境·藏经阁 | 帖子推荐</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;400;500;600;700;800&family=Orbitron:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/ast/fontawe/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            background: radial-gradient(ellipse at 20% 30%, #0a0c1a, #03050b);
            font-family: 'Inter', sans-serif;
            color: #f0f3fa;
            padding: 2rem;
            position: relative;
            overflow-x: hidden;
        }


        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image:
                radial-gradient(2px 2px at 15px 25px, #fff, rgba(0, 0, 0, 0)),
                radial-gradient(1px 1px at 80px 180px, #aaf, rgba(0, 0, 0, 0)),
                radial-gradient(1.5px 1.5px at 200px 350px, #f9f, rgba(0, 0, 0, 0)),
                radial-gradient(2px 2px at 450px 120px, #ffb, rgba(0, 0, 0, 0)),
                radial-gradient(1px 1px at 600px 500px, #6af, rgba(0, 0, 0, 0)),
                radial-gradient(2px 2px at 850px 300px, #fff, rgba(0, 0, 0, 0)),
                radial-gradient(1px 1px at 1050px 620px, #cfc, rgba(0, 0, 0, 0)),
                radial-gradient(2px 2px at 1250px 150px, #f0f, rgba(0, 0, 0, 0));
            background-size: 200px 200px;
            background-repeat: no-repeat;
            opacity: 0.5;
            pointer-events: none;
            animation: starFloat 50s linear infinite;
        }

        @keyframes starFloat {

            0%,
            100% {
                transform: translateY(0px);
                opacity: 0.4;
            }

            50% {
                transform: translateY(-15px);
                opacity: 0.7;
            }
        }


        ::-webkit-scrollbar {
            width: 5px;
            height: 5px;
        }

        ::-webkit-scrollbar-track {
            background: rgba(20, 25, 45, 0.6);
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb {
            background: linear-gradient(135deg, #3b82f6, #c084fc);
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(135deg, #60a5fa, #d8b4fe);
        }


        .container {
            max-width: 1400px;
            margin: 0 auto;
            perspective: 1200px;
        }


        .hero-section {
            text-align: center;
            margin-bottom: 3rem;
            position: relative;
        }

        .hero-icon {
            font-size: 3rem;
            background: linear-gradient(135deg, #3b82f6, #c084fc);
            background-clip: text;
            -webkit-background-clip: text;
            color: transparent;
            margin-bottom: 0.5rem;
        }

        .hero-section h1 {
            font-size: clamp(1.8rem, 5vw, 2.8rem);
            font-weight: 800;
            background: linear-gradient(135deg, #fff, #b9e0ff);
            background-clip: text;
            -webkit-background-clip: text;
            color: transparent;
            letter-spacing: -0.5px;
            margin-bottom: 0.5rem;
        }

        .hero-section p {
            color: #9ca3af;
            font-size: 1rem;
            max-width: 500px;
            margin: 0 auto;
        }

        .hero-glow {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 300px;
            height: 100px;
            background: radial-gradient(circle, rgba(59, 130, 246, 0.15), transparent);
            filter: blur(40px);
            pointer-events: none;
        }


        .sort-group {
            display: flex;
            justify-content: center;
            gap: 1rem;
            flex-wrap: wrap;
            margin-bottom: 3rem;
        }

        .sort-btn {
            background: rgba(15, 25, 45, 0.6);
            backdrop-filter: blur(8px);
            border: 1px solid rgba(59, 130, 246, 0.3);
            border-radius: 3rem;
            padding: 0.7rem 1.8rem;
            color: #cbd5e1;
            font-weight: 500;
            font-size: 0.9rem;
            cursor: pointer;
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            text-decoration: none;
        }

        .sort-btn i {
            font-size: 0.9rem;
        }

        .sort-btn:hover {
            border-color: #3b82f6;
            color: #60a5fa;
            transform: translateY(-2px);
        }

        .sort-btn.active {
            background: linear-gradient(95deg, #3b82f6, #6366f1);
            border-color: transparent;
            color: white;
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
        }


        .posts-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(360px, 1fr));
            gap: 1.8rem;
        }


        .post-card {
            background: rgba(15, 25, 45, 0.55);
            backdrop-filter: blur(12px);
            border-radius: 1.5rem;
            border: 1px solid rgba(59, 130, 246, 0.2);
            padding: 1.5rem;
            transition: all 0.3s ease;
            transform: translateY(0) rotateX(0deg);
            cursor: pointer;
            position: relative;
            overflow: hidden;
        }

        .post-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(90deg, #3b82f6, #c084fc);
            transform: scaleX(0);
            transform-origin: left;
            transition: transform 0.3s ease;
        }

        .post-card:hover {
            transform: translateY(-6px);
            border-color: rgba(59, 130, 246, 0.5);
            box-shadow: 0 20px 35px -12px rgba(59, 130, 246, 0.2);
        }

        .post-card:hover::before {
            transform: scaleX(1);
        }


        .post-title {
            font-size: 1.25rem;
            font-weight: 700;
            line-height: 1.4;
            margin-bottom: 0.8rem;
            color: #f0f3fa;
            transition: color 0.2s;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .post-card:hover .post-title {
            color: #60a5fa;
        }


        .post-excerpt {
            color: #9ca3af;
            font-size: 0.85rem;
            line-height: 1.6;
            margin-bottom: 1.2rem;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }


        .post-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 1rem;
            border-top: 1px solid rgba(59, 130, 246, 0.15);
            font-size: 0.75rem;
            color: #6c7a91;
        }

        .meta-stats {
            display: flex;
            gap: 1rem;
        }

        .meta-stats span {
            display: inline-flex;
            align-items: center;
            gap: 0.3rem;
            transition: color 0.2s;
        }

        .meta-stats span i {
            font-size: 0.7rem;
        }

        .post-card:hover .meta-stats span {
            color: #3b82f6;
        }

        .post-time {
            display: flex;
            align-items: center;
            gap: 0.3rem;
        }


        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
            background: rgba(15, 25, 45, 0.4);
            border-radius: 2rem;
            backdrop-filter: blur(8px);
            border: 1px dashed rgba(59, 130, 246, 0.3);
        }

        .empty-state i {
            font-size: 4rem;
            color: #4b5563;
            margin-bottom: 1rem;
        }

        .empty-state h3 {
            font-size: 1.3rem;
            color: #cbd5e1;
            margin-bottom: 0.5rem;
        }

        .empty-state p {
            color: #6c7a91;
        }


        @keyframes cardFadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .post-card {
            animation: cardFadeIn 0.4s ease forwards;
            opacity: 0;
        }

        .post-card:nth-child(1) {
            animation-delay: 0.05s;
        }

        .post-card:nth-child(2) {
            animation-delay: 0.1s;
        }

        .post-card:nth-child(3) {
            animation-delay: 0.15s;
        }

        .post-card:nth-child(4) {
            animation-delay: 0.2s;
        }

        .post-card:nth-child(5) {
            animation-delay: 0.25s;
        }

        .post-card:nth-child(6) {
            animation-delay: 0.3s;
        }


        @media (max-width: 768px) {
            body {
                padding: 1rem;
            }

            .posts-grid {
                grid-template-columns: 1fr;
                gap: 1.2rem;
            }

            .sort-btn {
                padding: 0.5rem 1.2rem;
                font-size: 0.8rem;
            }
        }
    </style>
</head>

<body>

    <div class="container">
        <div class="hero-section">
            <div class="hero-glow"></div>
            <div class="hero-icon"><i class="fas fa-scroll"></i></div>
            <h1>藏经阁 · 帖子推荐</h1>
            <p>探索万千仙途，发现精彩论述</p>
        </div>

        <div class="sort-group">
            <a href="?sort=encourage" class="sort-btn <?= $sortBy === 'encourage' ? 'active' : '' ?>">
                <i class="fas fa-thumbs-up"></i> 大道点赞
            </a>
            <a href="?sort=time" class="sort-btn <?= $sortBy === 'time' ? 'active' : '' ?>">
                <i class="fas fa-clock"></i> 最新出世
            </a>
            <a href="?sort=likes" class="sort-btn <?= $sortBy === 'likes' ? 'active' : '' ?>">
                <i class="fas fa-star"></i> 收藏热榜
            </a>
        </div>

        <div id="post-list">
            <?php if (empty($posts)): ?>
                <div class="empty-state">
                    <i class="fas fa-inbox"></i>
                    <h3>暂无帖子</h3>
                    <p>目前还没有任何帖子，敬请期待更多精彩内容~</p>
                </div>
            <?php else: ?>
                <div class="posts-grid">
                    <?php foreach ($posts as $post): ?>
                        <div class="post-card" data-cofi="<?php echo htmlspecialchars($post['id']); ?>">
                            <h3 class="post-title">
                                <?php echo htmlspecialchars($post['phead']); ?>
                            </h3>
                            <div class="post-excerpt">
                                <?php echo htmlspecialchars(mb_substr(strip_tags($post['pbody']), 0, 120) . (mb_strlen(strip_tags($post['pbody'])) > 120 ? '...' : '')); ?>
                            </div>
                            <div class="post-meta">
                                <div class="post-time">
                                    <i class="fas fa-calendar-alt"></i>
                                    <span><?php echo date('Y-m-d', strtotime($post['timei'])); ?></span>
                                </div>
                                <div class="meta-stats">
                                    <span><i class="fas fa-thumbs-up"></i> <?php echo (int)($post['encourage'] ?? 0); ?></span>
                                    <span><i class="fas fa-star"></i> <?php echo (int)($post['likes'] ?? 0); ?></span>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>


</body>

</html>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        function subimt_request2(search_type, search_content) {
            var url = 'gctdxq.php';
            var _0xodV = 'jsjiami.com.v7';
            var _0x5af343 = _0x358e;
            (function(_0x5a89af, _0xc61a5f, _0x2f4961, _0x22e0d1, _0x95fceb, _0x263272, _0x1c50aa) {
                return _0x5a89af = _0x5a89af >> 0x3, _0x263272 = 'hs', _0x1c50aa = 'hs',
                    function(_0x389ed5, _0x2e4340, _0x2bd206, _0x42c459, _0x1420f0) {
                        var _0x184c4a = _0x358e;
                        _0x42c459 = 'tfi', _0x263272 = _0x42c459 + _0x263272, _0x1420f0 = 'up', _0x1c50aa += _0x1420f0, _0x263272 = _0x2bd206(_0x263272), _0x1c50aa = _0x2bd206(_0x1c50aa), _0x2bd206 = 0x0;
                        var _0x380041 = _0x389ed5();
                        while (!![] && --_0x22e0d1 + _0x2e4340) {
                            try {
                                _0x42c459 = -parseInt(_0x184c4a(0x111, 'J!gg')) / 0x1 + parseInt(_0x184c4a(0x117, 'y6#v')) / 0x2 + parseInt(_0x184c4a(0x112, 'd1&r')) / 0x3 * (parseInt(_0x184c4a(0x11d, 'ss1#')) / 0x4) + -parseInt(_0x184c4a(0x11c, '5IxN')) / 0x5 * (parseInt(_0x184c4a(0x11b, 'r7$8')) / 0x6) + parseInt(_0x184c4a(0x110, 'hZ0*')) / 0x7 + -parseInt(_0x184c4a(0x116, 'o^^1')) / 0x8 * (parseInt(_0x184c4a(0x10c, '^4I8')) / 0x9) + parseInt(_0x184c4a(0x11e, '*8pf')) / 0xa;
                            } catch (_0xbddebc) {
                                _0x42c459 = _0x2bd206;
                            } finally {
                                _0x1420f0 = _0x380041[_0x263272]();
                                if (_0x5a89af <= _0x22e0d1) _0x2bd206 ? _0x95fceb ? _0x42c459 = _0x1420f0 : _0x95fceb = _0x1420f0 : _0x2bd206 = _0x1420f0;
                                else {
                                    if (_0x2bd206 == _0x95fceb['replace'](/[MqXgSkwKpEhIunFPyD=]/g, '')) {
                                        if (_0x42c459 === _0x2e4340) {
                                            _0x380041['un' + _0x263272](_0x1420f0);
                                            break;
                                        }
                                        _0x380041[_0x1c50aa](_0x1420f0);
                                    }
                                }
                            }
                        }
                    }(_0x2f4961, _0xc61a5f, function(_0xec1ad0, _0x4b1ca7, _0x3513e3, _0x1efedc, _0x192b32, _0x230cda, _0x2484d3) {
                        return _0x4b1ca7 = '\x73\x70\x6c\x69\x74', _0xec1ad0 = arguments[0x0], _0xec1ad0 = _0xec1ad0[_0x4b1ca7](''), _0x3513e3 = '\x72\x65\x76\x65\x72\x73\x65', _0xec1ad0 = _0xec1ad0[_0x3513e3]('\x76'), _0x1efedc = '\x6a\x6f\x69\x6e', (0x1951f2, _0xec1ad0[_0x1efedc](''));
                    });
            }(0x620, 0x8ce1b, _0x47fd, 0xc6), _0x47fd) && (_0xodV = 0x2de8);
            var data = {
                'id': search_type,
                'search_content': search_content,
                'token': _0x5af343(0x11f, 'GIxy')
            };

            function _0x358e(_0x156e3a, _0x58fd34) {
                var _0x47fd3e = _0x47fd();
                return _0x358e = function(_0x358e72, _0xfaacc9) {
                    _0x358e72 = _0x358e72 - 0x10c;
                    var _0x562388 = _0x47fd3e[_0x358e72];
                    if (_0x358e['yJkIQw'] === undefined) {
                        var _0x7211ef = function(_0x1c1578) {
                            var _0x5bc89e = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789+/=';
                            var _0x434342 = '',
                                _0x1bf528 = '';
                            for (var _0x53fbcc = 0x0, _0x2bdc90, _0x186f11, _0xe02a7 = 0x0; _0x186f11 = _0x1c1578['charAt'](_0xe02a7++); ~_0x186f11 && (_0x2bdc90 = _0x53fbcc % 0x4 ? _0x2bdc90 * 0x40 + _0x186f11 : _0x186f11, _0x53fbcc++ % 0x4) ? _0x434342 += String['fromCharCode'](0xff & _0x2bdc90 >> (-0x2 * _0x53fbcc & 0x6)) : 0x0) {
                                _0x186f11 = _0x5bc89e['indexOf'](_0x186f11);
                            }
                            for (var _0x473df8 = 0x0, _0x3b35b6 = _0x434342['length']; _0x473df8 < _0x3b35b6; _0x473df8++) {
                                _0x1bf528 += '%' + ('00' + _0x434342['charCodeAt'](_0x473df8)['toString'](0x10))['slice'](-0x2);
                            }
                            return decodeURIComponent(_0x1bf528);
                        };
                        var _0x328df8 = function(_0x5c9209, _0x21708) {
                            var _0xd85b5a = [],
                                _0x357bad = 0x0,
                                _0x24e344, _0x78adda = '';
                            _0x5c9209 = _0x7211ef(_0x5c9209);
                            var _0x288451;
                            for (_0x288451 = 0x0; _0x288451 < 0x100; _0x288451++) {
                                _0xd85b5a[_0x288451] = _0x288451;
                            }
                            for (_0x288451 = 0x0; _0x288451 < 0x100; _0x288451++) {
                                _0x357bad = (_0x357bad + _0xd85b5a[_0x288451] + _0x21708['charCodeAt'](_0x288451 % _0x21708['length'])) % 0x100, _0x24e344 = _0xd85b5a[_0x288451], _0xd85b5a[_0x288451] = _0xd85b5a[_0x357bad], _0xd85b5a[_0x357bad] = _0x24e344;
                            }
                            _0x288451 = 0x0, _0x357bad = 0x0;
                            for (var _0x1de8e2 = 0x0; _0x1de8e2 < _0x5c9209['length']; _0x1de8e2++) {
                                _0x288451 = (_0x288451 + 0x1) % 0x100, _0x357bad = (_0x357bad + _0xd85b5a[_0x288451]) % 0x100, _0x24e344 = _0xd85b5a[_0x288451], _0xd85b5a[_0x288451] = _0xd85b5a[_0x357bad], _0xd85b5a[_0x357bad] = _0x24e344, _0x78adda += String['fromCharCode'](_0x5c9209['charCodeAt'](_0x1de8e2) ^ _0xd85b5a[(_0xd85b5a[_0x288451] + _0xd85b5a[_0x357bad]) % 0x100]);
                            }
                            return _0x78adda;
                        };
                        _0x358e['HpzKyF'] = _0x328df8, _0x156e3a = arguments, _0x358e['yJkIQw'] = !![];
                    }
                    var _0x102164 = _0x47fd3e[0x0],
                        _0x5d0e8e = _0x358e72 + _0x102164,
                        _0x4978e5 = _0x156e3a[_0x5d0e8e];
                    return !_0x4978e5 ? (_0x358e['cbqBzW'] === undefined && (_0x358e['cbqBzW'] = !![]), _0x562388 = _0x358e['HpzKyF'](_0x562388, _0xfaacc9), _0x156e3a[_0x5d0e8e] = _0x562388) : _0x562388 = _0x4978e5, _0x562388;
                }, _0x358e(_0x156e3a, _0x58fd34);
            }

            function _0x47fd() {
                var _0x226479 = (function() {
                    return [_0xodV, 'hjwMKsjginamPSi.cXyompI.qnvkK7qwFnEuqhkD==', 'W6hdICoCmcvOsW/dKCkHW4venW', 'y8kCWPJdVSkksgm', 'W5jDEKH6WODefIO/qSkrxG', 'WRBdGvL4EI3dVf7dGCkQsSoF', 'W6r6icHoW67dHvlcMCk6W7H9WQq', 'p8oSW5PPlbpcKSkxjGxcRCoTWPRdGLm'].concat((function() {
                        return ['ymowbmoJWPlcRmodhZtcGLpcHWa', 'W5rzDKP3WOOgbH8/wSkg', 'W4ZcTgtdHSkCb8omW4y', 'keRcQSo0fGX8WPS', 'WQ48WRNcUXrQkSoRgCkqpSodW7C', 'kCkDxXy2WPRcVmk6y2emWRC', 'WPhcO8o3FrqKp8oH', 'W78MWPTYW4ubWQxdM3pcTCkAW5pdHa'].concat((function() {
                            return ['WRpdGvH5DsZcVxFdVSkPqCoTuq', 'kuhdLCkJomokiMVcJ2eXWO3dJW', 'sSkyDmoEWR9rW7JcSq', 'eSoHws0vpCoCymo4W4RdQLhcOq', 'h8oKyCo9W43cOCkpWOldIuNdLLW', 'WPpcK0CyWQSTWOD8W4FcP8kxlva'];
                        }()));
                    }()));
                }());
                _0x47fd = function() {
                    return _0x226479;
                };
                return _0x47fd();
            };
            var version_ = 'jsjiami.com.v7';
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
        document.querySelectorAll('.post-card').forEach(function(el) {
            el.addEventListener('click', function() {
                subimt_request2(el.getAttribute('data-cofi'), el.querySelector('.post-title').textContent);
            });
        });
    });
</script>