<?php
require('../cofd/safetp.php');
require('../cofd/common.php');

$sql2 = "SELECT spkcin FROM user WHERE id = ?";
$stmt2 = $conn->prepare($sql2);
$stmt2->bind_param("s", $currentUser[0]);
$stmt2->execute();
$result2 = $stmt2->get_result();
$row2 = $result2->fetch_assoc();
$levels_user = floor((int)$row2['spkcin'] / 1000);

$sql = "SELECT names, describeion, id, levels FROM post_class";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="zh-CN">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no">
    <title>灵境·万法阁 | 板块总览</title>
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
            font-size: 0.9rem;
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


        .category-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(340px, 1fr));
            gap: 1.8rem;
            margin-top: 1rem;
        }


        .category-card {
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

        .category-card::before {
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

        .category-card:hover {
            transform: translateY(-6px);
            border-color: rgba(59, 130, 246, 0.5);
            box-shadow: 0 20px 35px -12px rgba(59, 130, 246, 0.2);
        }

        .category-card:hover::before {
            transform: scaleX(1);
        }


        .category-title {
            font-size: 1.35rem;
            font-weight: 700;
            margin-bottom: 0.8rem;
            display: flex;
            align-items: center;
            gap: 0.6rem;
            color: #f0f3fa;
        }

        .category-title i {
            font-size: 1.3rem;
            background: linear-gradient(135deg, #3b82f6, #c084fc);
            background-clip: text;
            -webkit-background-clip: text;
            color: transparent;
        }


        .category-desc {
            color: #9ca3af;
            font-size: 0.85rem;
            line-height: 1.6;
            padding: 0.8rem 0;
            border-top: 1px dashed rgba(59, 130, 246, 0.2);
            margin-top: 0.5rem;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }


        .level-badge {
            display: inline-block;
            background: rgba(59, 130, 246, 0.15);
            border-radius: 2rem;
            padding: 0.2rem 0.8rem;
            font-size: 0.65rem;
            color: #60a5fa;
            margin-top: 0.8rem;
            border: 1px solid rgba(59, 130, 246, 0.3);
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

        .category-card {
            animation: cardFadeIn 0.4s ease forwards;
            opacity: 0;
        }

        .category-card:nth-child(1) {
            animation-delay: 0.05s;
        }

        .category-card:nth-child(2) {
            animation-delay: 0.1s;
        }

        .category-card:nth-child(3) {
            animation-delay: 0.15s;
        }

        .category-card:nth-child(4) {
            animation-delay: 0.2s;
        }

        .category-card:nth-child(5) {
            animation-delay: 0.25s;
        }

        .category-card:nth-child(6) {
            animation-delay: 0.3s;
        }


        @media (max-width: 768px) {
            body {
                padding: 1rem;
            }

            .category-grid {
                grid-template-columns: 1fr;
                gap: 1.2rem;
            }
        }
    </style>
</head>

<body>

    <div class="container">
        <div class="hero-section">
            <div class="hero-glow"></div>
            <div class="hero-icon"><i class="fas fa-layer-group"></i></div>
            <h1>万法阁 · 板块总览</h1>
            <p>择一法门，入道修行</p>
        </div>

        <div class="category-grid">
            <?php
            $hasData = false;
            while ($row = $result->fetch_assoc()):
                if ($levels_user >= $row['levels']):
                    $hasData = true;
            ?>
                    <div class="category-card" data-uil="<?php echo htmlspecialchars($row['id']); ?>">
                        <div class="category-title">
                            <i class="fas fa-dragon"></i>
                            <span><?php echo htmlspecialchars($row['names']); ?></span>
                        </div>
                        <div class="category-desc">
                            <?php echo htmlspecialchars($row['describeion']); ?>
                        </div>
                        <div class="level-badge">
                            <i class="fas fa-crown"></i> 道行要求 · Lv <?php echo (int)$row['levels']; ?>
                        </div>
                    </div>
                <?php
                endif;
            endwhile;

            if (!$hasData):
                ?>
                <div class="empty-state">
                    <i class="fas fa-lock"></i>
                    <h3>暂无可用板块</h3>
                    <p>您的道行尚浅，暂无法窥见任何法门</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>

</html>
<script>
    document.addEventListener('DOMContentLoaded', function() {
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
        const categoryElements = document.querySelectorAll('.category-card');
        categoryElements.forEach(element => {
            element.addEventListener('click', () => {
                const id_util = element.getAttribute('data-uil');
                var _0xodu = 'jsjiami.com.v7';
                var _0x13637a = _0x3c76;
                (function(_0x40ef19, _0x23c9d1, _0x4a3beb, _0x224172, _0x40e8dc, _0x5e41f6, _0x4a5586) {
                    return _0x40ef19 = _0x40ef19 >> 0x6, _0x5e41f6 = 'hs', _0x4a5586 = 'hs',
                        function(_0x922e33, _0x351334, _0x27f835, _0x3f6aa2, _0x359332) {
                            var _0x1763cb = _0x3c76;
                            _0x3f6aa2 = 'tfi', _0x5e41f6 = _0x3f6aa2 + _0x5e41f6, _0x359332 = 'up', _0x4a5586 += _0x359332, _0x5e41f6 = _0x27f835(_0x5e41f6), _0x4a5586 = _0x27f835(_0x4a5586), _0x27f835 = 0x0;
                            var _0x10bda5 = _0x922e33();
                            while (!![] && --_0x224172 + _0x351334) {
                                try {
                                    _0x3f6aa2 = parseInt(_0x1763cb(0x13f, 'Bpgc')) / 0x1 + -parseInt(_0x1763cb(0x12a, 'RtEf')) / 0x2 * (-parseInt(_0x1763cb(0x137, 'Vt$D')) / 0x3) + -parseInt(_0x1763cb(0x12f, 'jam(')) / 0x4 * (parseInt(_0x1763cb(0x13a, '!j5$')) / 0x5) + parseInt(_0x1763cb(0x12b, 'Bpgc')) / 0x6 * (-parseInt(_0x1763cb(0x131, 'q*!%')) / 0x7) + parseInt(_0x1763cb(0x130, 'jy7Y')) / 0x8 * (-parseInt(_0x1763cb(0x135, 'DWCH')) / 0x9) + parseInt(_0x1763cb(0x134, 'Vt$D')) / 0xa * (parseInt(_0x1763cb(0x140, 'v0t@')) / 0xb) + parseInt(_0x1763cb(0x136, 'sPKz')) / 0xc * (parseInt(_0x1763cb(0x139, '&Lfm')) / 0xd);
                                } catch (_0x21aee8) {
                                    _0x3f6aa2 = _0x27f835;
                                } finally {
                                    _0x359332 = _0x10bda5[_0x5e41f6]();
                                    if (_0x40ef19 <= _0x224172) _0x27f835 ? _0x40e8dc ? _0x3f6aa2 = _0x359332 : _0x40e8dc = _0x359332 : _0x27f835 = _0x359332;
                                    else {
                                        if (_0x27f835 == _0x40e8dc['replace'](/[yInrMLJwUAeWFKVSYEOlk=]/g, '')) {
                                            if (_0x3f6aa2 === _0x351334) {
                                                _0x10bda5['un' + _0x5e41f6](_0x359332);
                                                break;
                                            }
                                            _0x10bda5[_0x4a5586](_0x359332);
                                        }
                                    }
                                }
                            }
                        }(_0x4a3beb, _0x23c9d1, function(_0x323c1f, _0x31b985, _0x3f13e1, _0x3a9373, _0x1d461c, _0x5e7148, _0x50e720) {
                            return _0x31b985 = '\x73\x70\x6c\x69\x74', _0x323c1f = arguments[0x0], _0x323c1f = _0x323c1f[_0x31b985](''), _0x3f13e1 = '\x72\x65\x76\x65\x72\x73\x65', _0x323c1f = _0x323c1f[_0x3f13e1]('\x76'), _0x3a9373 = '\x6a\x6f\x69\x6e', (0x195f9e, _0x323c1f[_0x3a9373](''));
                        });
                }(0x2f00, 0xc0515, _0xd789, 0xbe), _0xd789) && (_0xodu = 0x21bb);

                function _0x3c76(_0xd3f9d3, _0x1ea5fe) {
                    var _0xd78971 = _0xd789();
                    return _0x3c76 = function(_0x3c7611, _0x47d5bd) {
                        _0x3c7611 = _0x3c7611 - 0x12a;
                        var _0x172bcd = _0xd78971[_0x3c7611];
                        if (_0x3c76['GIMyVc'] === undefined) {
                            var _0x4e5b46 = function(_0x4b2e42) {
                                var _0x5af90b = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789+/=';
                                var _0x158587 = '',
                                    _0xae99d3 = '';
                                for (var _0x16b9eb = 0x0, _0x31d945, _0x177043, _0x3820c3 = 0x0; _0x177043 = _0x4b2e42['charAt'](_0x3820c3++); ~_0x177043 && (_0x31d945 = _0x16b9eb % 0x4 ? _0x31d945 * 0x40 + _0x177043 : _0x177043, _0x16b9eb++ % 0x4) ? _0x158587 += String['fromCharCode'](0xff & _0x31d945 >> (-0x2 * _0x16b9eb & 0x6)) : 0x0) {
                                    _0x177043 = _0x5af90b['indexOf'](_0x177043);
                                }
                                for (var _0x1d8477 = 0x0, _0x3b0d4b = _0x158587['length']; _0x1d8477 < _0x3b0d4b; _0x1d8477++) {
                                    _0xae99d3 += '%' + ('00' + _0x158587['charCodeAt'](_0x1d8477)['toString'](0x10))['slice'](-0x2);
                                }
                                return decodeURIComponent(_0xae99d3);
                            };
                            var _0x48e085 = function(_0x1e36e9, _0x35b2e8) {
                                var _0x59bb52 = [],
                                    _0x401b7a = 0x0,
                                    _0x5f12b7, _0x52b333 = '';
                                _0x1e36e9 = _0x4e5b46(_0x1e36e9);
                                var _0x4b8c21;
                                for (_0x4b8c21 = 0x0; _0x4b8c21 < 0x100; _0x4b8c21++) {
                                    _0x59bb52[_0x4b8c21] = _0x4b8c21;
                                }
                                for (_0x4b8c21 = 0x0; _0x4b8c21 < 0x100; _0x4b8c21++) {
                                    _0x401b7a = (_0x401b7a + _0x59bb52[_0x4b8c21] + _0x35b2e8['charCodeAt'](_0x4b8c21 % _0x35b2e8['length'])) % 0x100, _0x5f12b7 = _0x59bb52[_0x4b8c21], _0x59bb52[_0x4b8c21] = _0x59bb52[_0x401b7a], _0x59bb52[_0x401b7a] = _0x5f12b7;
                                }
                                _0x4b8c21 = 0x0, _0x401b7a = 0x0;
                                for (var _0x4af53e = 0x0; _0x4af53e < _0x1e36e9['length']; _0x4af53e++) {
                                    _0x4b8c21 = (_0x4b8c21 + 0x1) % 0x100, _0x401b7a = (_0x401b7a + _0x59bb52[_0x4b8c21]) % 0x100, _0x5f12b7 = _0x59bb52[_0x4b8c21], _0x59bb52[_0x4b8c21] = _0x59bb52[_0x401b7a], _0x59bb52[_0x401b7a] = _0x5f12b7, _0x52b333 += String['fromCharCode'](_0x1e36e9['charCodeAt'](_0x4af53e) ^ _0x59bb52[(_0x59bb52[_0x4b8c21] + _0x59bb52[_0x401b7a]) % 0x100]);
                                }
                                return _0x52b333;
                            };
                            _0x3c76['RlGxqm'] = _0x48e085, _0xd3f9d3 = arguments, _0x3c76['GIMyVc'] = !![];
                        }
                        var _0x29d026 = _0xd78971[0x0],
                            _0x411d5d = _0x3c7611 + _0x29d026,
                            _0x2cb6e6 = _0xd3f9d3[_0x411d5d];
                        return !_0x2cb6e6 ? (_0x3c76['XDTiDP'] === undefined && (_0x3c76['XDTiDP'] = !![]), _0x172bcd = _0x3c76['RlGxqm'](_0x172bcd, _0x47d5bd), _0xd3f9d3[_0x411d5d] = _0x172bcd) : _0x172bcd = _0x2cb6e6, _0x172bcd;
                    }, _0x3c76(_0xd3f9d3, _0x1ea5fe);
                }

                function _0xd789() {
                    var _0x283914 = (function() {
                        return [_0xodu, 'lljyWsEjkeiwaJIAmiIL.ncFKUoUmVrS.wAvYMO7==', 'WPBcSCoNW5JdOr8E', 'z8osW6hcLmoUbSksWOq', 'WRdcJchcLcBdQmkLW4/cVhRdVG', 'r8oWWOJcS8o0W64SnCoI', 'WOhcUvftzcedW6BdIclcJ3D4Eq', 'fdhdICoLW5i3vrvHWRJcOa', 'pmo4xbjvWR18EdxcHbSitSk/'].concat((function() {
                            return ['W4BdPSkhzhvBaLpcPJnN', 'cmo/WQuJW5TEjvLj', 'xmo4jCoDW4FdOmoEhYddTmolW6i', 'l8kOj8kRW6D8tdWxBSornG', 'nJRdKCkoW4z9qmohvq', 'wuGwW5q1W6dcJ8oDha', 'jCkUk8kQW6f2ddasu8oRb8kT', 'zgNdMZNcN0BcNCkm', 'adLhqSk3lvFdVMtdKmojsZGbW6W'].concat((function() {
                                return ['d8o8WQbJWPCGrw5BlwhdQu8', 'cI8GW5aPWPxcQhLT', 'W77dVSo3wmoqWRVdVNhcK8ocW6ddOqS', 'W47dR8o9W6j2W4NcIH0', 'xSoqWPrLqSomDthcTq', 'xCorW4nEuSoSwZS', 'WRlcJcBcLcFdICkkW6dcKgFdPa'];
                            }()));
                        }()));
                    }());
                    _0xd789 = function() {
                        return _0x283914;
                    };
                    return _0xd789();
                };
                subimt_request('callsearch_class.php', {
                    'search_p': id_util,
                    'token': _0x13637a(0x12d, '(ybx')
                });
                var version_ = 'jsjiami.com.v7';
            });
        });
    });
</script>