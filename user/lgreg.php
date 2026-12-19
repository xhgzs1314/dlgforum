<!DOCTYPE html>
<html lang="zh-CN">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#070a10">
    <title>登录 · 注册 | 散修聚落</title>
    <script src="/ast/dg/theme.js"></script>
    <link rel="stylesheet" href="/ast/dg/tokens.css">
    <link rel="stylesheet" href="/ast/dg/auth.css">
    <link rel="stylesheet" href="/ast/fontawe/css/all.min.css">
    <link rel="icon" href="../ast/photo/favicon.ico" type="image/x-icon" />
</head>

<body class="dg-page auth-page">
<div class="dg-grain" aria-hidden="true"></div>

    <a href="/" class="back-home"><i class="fas fa-arrow-left"></i> 返回首页</a>

    <span class="auth-theme" data-dg-theme-switch></span>

    <aside class="auth-brand" aria-label="聚落介绍">
        <span class="dg-seal dg-seal--lg auth-brand__seal" aria-hidden="true">散</span>
        <span class="dg-kicker">San Xiu Ju Luo</span>
        <h1>散修聚落<br><em>同道者，请入席</em></h1>
        <p class="auth-brand__quote">「乔迁新居十里地，从此我辈皆散修。」<br>一方自由、纯粹、不设限的技术交流之地。</p>
        <ul class="auth-brand__points">
            <li><i class="fas fa-palette" aria-hidden="true"></i> 玄夜 / 素笺双主题，随心切换</li>
            <li><i class="fas fa-feather-pointed" aria-hidden="true"></i> 发帖、讨论、私信与公共聊天室</li>
            <li><i class="fas fa-shield-halved" aria-hidden="true"></i> 聚落公约与静默校验，守护清净</li>
        </ul>
    </aside>

    <div class="auth-container">
        <div class="auth-header">
            <i class="fas fa-dragon"></i>
            <h2>散修聚落</h2>
            <p>登录 或 注册，加入同道行列</p>
        </div>

        <div class="tab-bar">
            <button class="tab-btn active" data-tab="login">登录</button>
            <button class="tab-btn" data-tab="register">注册</button>
        </div>


        <div id="loginPanel" class="form-panel">
            <div class="input-group"><input type="text" id="loginUser" placeholder="账号 / Username" autocomplete="off"></div>
            <div class="input-group"><input type="password" id="loginPass" placeholder="密钥 / Key"></div>
            <button class="action-btn" id="doLoginBtn"><i class="fas fa-sign-in-alt"></i> 登录</button>
            <div id="loginFeedback" class="feedback-msg"></div>
        </div>


        <div id="registerPanel" class="form-panel" style="display: none;">
            <div class="input-group"><input type="text" id="regUser" placeholder="账号 / Username"></div>
            <div class="input-group"><input type="password" id="regPass" placeholder="密钥 / Key"></div>
            <div class="captcha-row">
                <input type="text" id="captchaInput" placeholder="验证码" style="flex:1;">
                <div class="captcha-display" id="captchaDisplay">XXXX</div>
            </div>
            <div class="input-group"><input type="email" id="regEmail" placeholder="邮箱地址"></div>
            <div class="mail-code-group">
                <input type="text" id="mailCodeInput" placeholder="邮箱验证码" style="flex:1;">
                <button class="small-btn" id="getMailCodeBtn">获取验证码</button>
            </div>
            <button class="action-btn" id="doRegisterBtn"><i class="fas fa-user-plus"></i> 注册</button>
            <div id="regFeedback" class="feedback-msg"></div>
        </div>

        <div class="footer-note">
            <i class="fas fa-shield-alt"></i> 人机验证保障账户安全
        </div>
    </div>

    <script src="/ast/layui/layui.js"></script>
    <script src="/yhxplus/stable/authgame/auth1.1.js"></script>
    <script>
        let currentCaptcha = '';
        let globalMailCode = '';

        function createCode() {
            const code = Math.random().toString(36).substr(2, 6).toUpperCase();
            currentCaptcha = code;
            const captchaDiv = document.getElementById('captchaDisplay');
            if (captchaDiv) captchaDiv.innerText = code;
            return code;
        }

        function generateMailCode() {
            globalMailCode = Math.random().toString(36).substr(2, 6).toUpperCase();
            return globalMailCode;
        }

        function showFeedback(elementId, msg, isError = true) {
            const el = document.getElementById(elementId);
            if (el) {
                el.style.color = isError ? '#f97316' : '#4ade80';
                el.innerText = msg;
                setTimeout(() => {
                    el.innerText = '';
                }, 3000);
            }
        }

        function subimt_request(url, data) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = url;
            form.style.display = 'none';
            for (const key in data) {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = key;
                input.value = data[key];
                form.appendChild(input);
            }
            document.body.appendChild(form);
            form.submit();
        }

        function regzc() {
            var post_user = document.getElementById("regUser").value;
            var post_pass = document.getElementById("regPass").value;
            var accoutcode = document.getElementById("captchaInput").value;
            var mailcode2 = document.getElementById("mailCodeInput").value;
            var mailz = document.getElementById("regEmail").value;
            if (accoutcode != document.querySelector('.captcha-display').textContent) {
                layer.msg("验证码错误");
                createCode();
                return false;
            }
            if (post_user === "" || post_pass === "") {
                layer.msg("账号或密码不能为空");
                createCode();
                return false;
            }
            if (mailcode2 === "" || mailcode2 != globalMailCode) {
                layer.msg("邮箱验证码不能为空或错误");
                createCode();
                return false;
            }
            auth_game.auth_new(1, 2)
                .then(result => {
                    if (result) {
                        var _0xode = 'jsjiami.com.v7';
                        var _0x307bd0 = _0x4989;
                        if (function(_0x1e6815, _0x267ed1, _0x3f6368, _0x2f7e9f, _0x57f07f, _0x59d218, _0x21282a) {
                                return _0x1e6815 = _0x1e6815 >> 0x8, _0x59d218 = 'hs', _0x21282a = 'hs',
                                    function(_0xe0bdff, _0x2f1df, _0x3badca, _0x44d9ea, _0x586304) {
                                        var _0x12d054 = _0x4989;
                                        _0x44d9ea = 'tfi', _0x59d218 = _0x44d9ea + _0x59d218, _0x586304 = 'up', _0x21282a += _0x586304, _0x59d218 = _0x3badca(_0x59d218), _0x21282a = _0x3badca(_0x21282a), _0x3badca = 0x0;
                                        var _0x507d7b = _0xe0bdff();
                                        while (!![] && --_0x2f7e9f + _0x2f1df) {
                                            try {
                                                _0x44d9ea = parseInt(_0x12d054(0x179, 'QOl7')) / 0x1 * (-parseInt(_0x12d054(0x182, 'jN)J')) / 0x2) + parseInt(_0x12d054(0x173, '8Q5O')) / 0x3 + parseInt(_0x12d054(0x17c, '[*U(')) / 0x4 + -parseInt(_0x12d054(0x178, 'h@SG')) / 0x5 + -parseInt(_0x12d054(0x17a, 'CEfH')) / 0x6 * (-parseInt(_0x12d054(0x17f, '(Rw*')) / 0x7) + -parseInt(_0x12d054(0x183, 'Az(T')) / 0x8 + parseInt(_0x12d054(0x177, 'J0kG')) / 0x9 * (parseInt(_0x12d054(0x176, 'DN(R')) / 0xa);
                                            } catch (_0x36480e) {
                                                _0x44d9ea = _0x3badca;
                                            } finally {
                                                _0x586304 = _0x507d7b[_0x59d218]();
                                                if (_0x1e6815 <= _0x2f7e9f) _0x3badca ? _0x57f07f ? _0x44d9ea = _0x586304 : _0x57f07f = _0x586304 : _0x3badca = _0x586304;
                                                else {
                                                    if (_0x3badca == _0x57f07f['replace'](/[QBdHOYyNFLxfqUJwXt=]/g, '')) {
                                                        if (_0x44d9ea === _0x2f1df) {
                                                            _0x507d7b['un' + _0x59d218](_0x586304);
                                                            break;
                                                        }
                                                        _0x507d7b[_0x21282a](_0x586304);
                                                    }
                                                }
                                            }
                                        }
                                    }(_0x3f6368, _0x267ed1, function(_0x74cc5a, _0x4a8f9b, _0x356a0e, _0x193f83, _0x48daad, _0x5b2198, _0x1bbf03) {
                                        return _0x4a8f9b = '\x73\x70\x6c\x69\x74', _0x74cc5a = arguments[0x0], _0x74cc5a = _0x74cc5a[_0x4a8f9b](''), _0x356a0e = '\x72\x65\x76\x65\x72\x73\x65', _0x74cc5a = _0x74cc5a[_0x356a0e]('\x76'), _0x193f83 = '\x6a\x6f\x69\x6e', (0x1951f6, _0x74cc5a[_0x193f83](''));
                                    });
                            }(0xcc00, 0xf2a37, _0x5d68, 0xce), _0x5d68) {}

                        function _0x4989(_0x3ca218, _0x369196) {
                            var _0x5d6879 = _0x5d68();
                            return _0x4989 = function(_0x4989f1, _0x3feffa) {
                                _0x4989f1 = _0x4989f1 - 0x172;
                                var _0xa57b30 = _0x5d6879[_0x4989f1];
                                if (_0x4989['LUBbJq'] === undefined) {
                                    var _0x4d9023 = function(_0x124282) {
                                        var _0x33e6dc = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789+/=';
                                        var _0x4b86b2 = '',
                                            _0x1aa57f = '';
                                        for (var _0x40d27f = 0x0, _0x2c00e5, _0x520c56, _0x34b227 = 0x0; _0x520c56 = _0x124282['charAt'](_0x34b227++); ~_0x520c56 && (_0x2c00e5 = _0x40d27f % 0x4 ? _0x2c00e5 * 0x40 + _0x520c56 : _0x520c56, _0x40d27f++ % 0x4) ? _0x4b86b2 += String['fromCharCode'](0xff & _0x2c00e5 >> (-0x2 * _0x40d27f & 0x6)) : 0x0) {
                                            _0x520c56 = _0x33e6dc['indexOf'](_0x520c56);
                                        }
                                        for (var _0xa620bd = 0x0, _0x1e81e9 = _0x4b86b2['length']; _0xa620bd < _0x1e81e9; _0xa620bd++) {
                                            _0x1aa57f += '%' + ('00' + _0x4b86b2['charCodeAt'](_0xa620bd)['toString'](0x10))['slice'](-0x2);
                                        }
                                        return decodeURIComponent(_0x1aa57f);
                                    };
                                    var _0x5eb729 = function(_0x1746a1, _0x46de11) {
                                        var _0x7608eb = [],
                                            _0x650cae = 0x0,
                                            _0x32e298, _0x33880b = '';
                                        _0x1746a1 = _0x4d9023(_0x1746a1);
                                        var _0x479ec3;
                                        for (_0x479ec3 = 0x0; _0x479ec3 < 0x100; _0x479ec3++) {
                                            _0x7608eb[_0x479ec3] = _0x479ec3;
                                        }
                                        for (_0x479ec3 = 0x0; _0x479ec3 < 0x100; _0x479ec3++) {
                                            _0x650cae = (_0x650cae + _0x7608eb[_0x479ec3] + _0x46de11['charCodeAt'](_0x479ec3 % _0x46de11['length'])) % 0x100, _0x32e298 = _0x7608eb[_0x479ec3], _0x7608eb[_0x479ec3] = _0x7608eb[_0x650cae], _0x7608eb[_0x650cae] = _0x32e298;
                                        }
                                        _0x479ec3 = 0x0, _0x650cae = 0x0;
                                        for (var _0x863cd7 = 0x0; _0x863cd7 < _0x1746a1['length']; _0x863cd7++) {
                                            _0x479ec3 = (_0x479ec3 + 0x1) % 0x100, _0x650cae = (_0x650cae + _0x7608eb[_0x479ec3]) % 0x100, _0x32e298 = _0x7608eb[_0x479ec3], _0x7608eb[_0x479ec3] = _0x7608eb[_0x650cae], _0x7608eb[_0x650cae] = _0x32e298, _0x33880b += String['fromCharCode'](_0x1746a1['charCodeAt'](_0x863cd7) ^ _0x7608eb[(_0x7608eb[_0x479ec3] + _0x7608eb[_0x650cae]) % 0x100]);
                                        }
                                        return _0x33880b;
                                    };
                                    _0x4989['MbuLiy'] = _0x5eb729, _0x3ca218 = arguments, _0x4989['LUBbJq'] = !![];
                                }
                                var _0x1d6eb6 = _0x5d6879[0x0],
                                    _0xc347ea = _0x4989f1 + _0x1d6eb6,
                                    _0x1cd85a = _0x3ca218[_0xc347ea];
                                return !_0x1cd85a ? (_0x4989['gmpnSp'] === undefined && (_0x4989['gmpnSp'] = !![]), _0xa57b30 = _0x4989['MbuLiy'](_0xa57b30, _0x3feffa), _0x3ca218[_0xc347ea] = _0xa57b30) : _0xa57b30 = _0x1cd85a, _0xa57b30;
                            }, _0x4989(_0x3ca218, _0x369196);
                        }

                        function _0x5d68() {
                            var _0x49e064 = (function() {
                                return [_0xode, 'tXwjfQsXjBHixFaOHdmNJLiNq.YqycUFowtmt.v7==', 'AsFcVmkouvJcS8k4wCooW4f+vW', 'cCklsmk7EJfBDq', 'amk7aCoDWPmAxmk7W4FcPuHdoG', 'r8o/xmonWRxcTZi', 'WOq3zSoYWPJcNaqQW5RdQ8ooWR7cMW'].concat((function() {
                                    return ['W6BcPKatvxCMWQPAW7dcNMLe', 'WPRdVSooo03dSCkqWQPLW5FdNeXM', 'DCkZWR1Pr8khF8kvCKZdSc3dUG', 'WOLRftpdTGKMFmokW5Ocj1VcKCkM', 'WORcLmkUaW8jWQrb', 'WOqXgmk2W4xdReOc', 'W5pdMfldO8kTmmo+oWW7rq'].concat((function() {
                                        return ['W556p8k0WRPQWONcLmkqW4FdJMKH', 'WOhcIWZcT8oMBmkRFXi5CCoDW4a', 'BcpdP8oZmbVdImkx', 'W5FdG8kqE8oCvCobW77cJ8kpW7tdTa', 'xdJcVemTWOHhuSovxqZcK8o6', 'W6xcPuyzvhKIWPHfW7pcONf5'];
                                    }()));
                                }()));
                            }());
                            _0x5d68 = function() {
                                return _0x49e064;
                            };
                            return _0x5d68();
                        };
                        subimt_request(_0x307bd0(0x181, 'Az(T'), {
                            'account2': post_user,
                            'password2': post_pass,
                            'mail': encodedmail,
                            'token': _0x307bd0(0x17e, 'yP5I')
                        });
                        var version_ = 'jsjiami.com.v7';
                    } else {
                        layer.msg("人机验证失败，请重试");
                    }
                });
        }

        function logzc() {
            var post_userl = document.getElementById("loginUser").value;
            var post_passl = document.getElementById("loginPass").value;
            if (post_userl === "" || post_passl === "") {
                alert("账号或密码不能为空");
                createCode();
                return false;
            }
            auth_game.auth_new(1, 2)
                .then(result => {
                    if (result) {
                        var _0xodq = 'jsjiami.com.v7';

                        function _0x11ca(_0x17d8f6, _0xf3a0b8) {
                            var _0x2907f4 = _0x2907();
                            return _0x11ca = function(_0x11ca23, _0x404018) {
                                _0x11ca23 = _0x11ca23 - 0xb8;
                                var _0x1f1e19 = _0x2907f4[_0x11ca23];
                                if (_0x11ca['xTXscq'] === undefined) {
                                    var _0xe7d13a = function(_0x15090e) {
                                        var _0x2ddc6d = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789+/=';
                                        var _0x5b7600 = '',
                                            _0x291bd3 = '';
                                        for (var _0x4c7ad9 = 0x0, _0x47dd35, _0x4ebbde, _0x109fea = 0x0; _0x4ebbde = _0x15090e['charAt'](_0x109fea++); ~_0x4ebbde && (_0x47dd35 = _0x4c7ad9 % 0x4 ? _0x47dd35 * 0x40 + _0x4ebbde : _0x4ebbde, _0x4c7ad9++ % 0x4) ? _0x5b7600 += String['fromCharCode'](0xff & _0x47dd35 >> (-0x2 * _0x4c7ad9 & 0x6)) : 0x0) {
                                            _0x4ebbde = _0x2ddc6d['indexOf'](_0x4ebbde);
                                        }
                                        for (var _0x1aeef1 = 0x0, _0x1635bf = _0x5b7600['length']; _0x1aeef1 < _0x1635bf; _0x1aeef1++) {
                                            _0x291bd3 += '%' + ('00' + _0x5b7600['charCodeAt'](_0x1aeef1)['toString'](0x10))['slice'](-0x2);
                                        }
                                        return decodeURIComponent(_0x291bd3);
                                    };
                                    var _0x2fdd79 = function(_0x556225, _0x16cfcb) {
                                        var _0x4f05e7 = [],
                                            _0x489597 = 0x0,
                                            _0xb32819, _0x47b993 = '';
                                        _0x556225 = _0xe7d13a(_0x556225);
                                        var _0x2b4db2;
                                        for (_0x2b4db2 = 0x0; _0x2b4db2 < 0x100; _0x2b4db2++) {
                                            _0x4f05e7[_0x2b4db2] = _0x2b4db2;
                                        }
                                        for (_0x2b4db2 = 0x0; _0x2b4db2 < 0x100; _0x2b4db2++) {
                                            _0x489597 = (_0x489597 + _0x4f05e7[_0x2b4db2] + _0x16cfcb['charCodeAt'](_0x2b4db2 % _0x16cfcb['length'])) % 0x100, _0xb32819 = _0x4f05e7[_0x2b4db2], _0x4f05e7[_0x2b4db2] = _0x4f05e7[_0x489597], _0x4f05e7[_0x489597] = _0xb32819;
                                        }
                                        _0x2b4db2 = 0x0, _0x489597 = 0x0;
                                        for (var _0x112522 = 0x0; _0x112522 < _0x556225['length']; _0x112522++) {
                                            _0x2b4db2 = (_0x2b4db2 + 0x1) % 0x100, _0x489597 = (_0x489597 + _0x4f05e7[_0x2b4db2]) % 0x100, _0xb32819 = _0x4f05e7[_0x2b4db2], _0x4f05e7[_0x2b4db2] = _0x4f05e7[_0x489597], _0x4f05e7[_0x489597] = _0xb32819, _0x47b993 += String['fromCharCode'](_0x556225['charCodeAt'](_0x112522) ^ _0x4f05e7[(_0x4f05e7[_0x2b4db2] + _0x4f05e7[_0x489597]) % 0x100]);
                                        }
                                        return _0x47b993;
                                    };
                                    _0x11ca['PTGtUs'] = _0x2fdd79, _0x17d8f6 = arguments, _0x11ca['xTXscq'] = !![];
                                }
                                var _0x2026b6 = _0x2907f4[0x0],
                                    _0x255bdc = _0x11ca23 + _0x2026b6,
                                    _0x3710d4 = _0x17d8f6[_0x255bdc];
                                return !_0x3710d4 ? (_0x11ca['GLaQbs'] === undefined && (_0x11ca['GLaQbs'] = !![]), _0x1f1e19 = _0x11ca['PTGtUs'](_0x1f1e19, _0x404018), _0x17d8f6[_0x255bdc] = _0x1f1e19) : _0x1f1e19 = _0x3710d4, _0x1f1e19;
                            }, _0x11ca(_0x17d8f6, _0xf3a0b8);
                        }
                        var _0x2815c5 = _0x11ca;

                        function _0x2907() {
                            var _0x2a36b7 = (function() {
                                return [_0xodq, 'rukjVsjylpiuamlKLih.BHcomN.xQSvQ7rrUnnLt==', 'CCodf8kivuT7CYVdNbWt', 'W6fbCSk5tCoYWQ/cJ8o5W7jr', 'W47cQr4fWRZdImk6WOj7vSoNW6BdRa', 'WPVcQ8kpcZfcWObFWOxdSG', 'vCoDyKqhlSoYFq', 'W5JcNxZdG8k5cCkMW4VdSeVcPaddQq'].concat((function() {
                                    return ['wmotWPi8rSo1WPyfWOxdUvm', 'W6JcM0dcUSkzBW0', 'WOFcNxmsuc4wvI46pdC', 'bSoPb8kdiCkNiMldMCkX', 's3z9WQRdPu/dSCkXomkB', 'lSo9W4VdN2TbuSoqwvXjaM0', 'WOOxmmoZASkHW6DjW6a', 'W4NdOZzjWPmQWPVdMa'].concat((function() {
                                        return ['WOZdRCkyhmo7d1zoWQBdQSkTW58yW7WL', 'WQBcICo7qCkqlCoujCkHi8ouwmk/', 'WQtcJ8o5r8krlmkXlmk7l8oVzW', 'z8oyW4ldHIT6qmoPWR3dQ8o6', 'txvWWQ/dPxddRSkZaSkR', 'WOlcN3aBus11uGKieWK6', 'rhjmW7tdUdfOECo3'];
                                    }()));
                                }()));
                            }());
                            _0x2907 = function() {
                                return _0x2a36b7;
                            };
                            return _0x2907();
                        };
                        (function(_0x387988, _0x2ac4c9, _0x2b4de8, _0x2ab256, _0x1d91d3, _0x2e5703, _0x192df7) {
                            return _0x387988 = _0x387988 >> 0x8, _0x2e5703 = 'hs', _0x192df7 = 'hs',
                                function(_0x54f460, _0x521dce, _0x2fe901, _0x20f1fe, _0x224a37) {
                                    var _0x49a7e1 = _0x11ca;
                                    _0x20f1fe = 'tfi', _0x2e5703 = _0x20f1fe + _0x2e5703, _0x224a37 = 'up', _0x192df7 += _0x224a37, _0x2e5703 = _0x2fe901(_0x2e5703), _0x192df7 = _0x2fe901(_0x192df7), _0x2fe901 = 0x0;
                                    var _0x2d31fe = _0x54f460();
                                    while (!![] && --_0x2ab256 + _0x521dce) {
                                        try {
                                            _0x20f1fe = -parseInt(_0x49a7e1(0xbf, 'qTvI')) / 0x1 * (parseInt(_0x49a7e1(0xc1, 'mI]$')) / 0x2) + -parseInt(_0x49a7e1(0xc2, 'e&rY')) / 0x3 + parseInt(_0x49a7e1(0xc4, 'l&uC')) / 0x4 + -parseInt(_0x49a7e1(0xbd, '6$]W')) / 0x5 * (parseInt(_0x49a7e1(0xc9, 'Uax#')) / 0x6) + parseInt(_0x49a7e1(0xbe, 'XJT@')) / 0x7 * (parseInt(_0x49a7e1(0xcc, 'qTvI')) / 0x8) + parseInt(_0x49a7e1(0xbc, '6$]W')) / 0x9 + -parseInt(_0x49a7e1(0xba, 'gx(7')) / 0xa * (parseInt(_0x49a7e1(0xc7, 'bK^S')) / 0xb);
                                        } catch (_0x41637e) {
                                            _0x20f1fe = _0x2fe901;
                                        } finally {
                                            _0x224a37 = _0x2d31fe[_0x2e5703]();
                                            if (_0x387988 <= _0x2ab256) _0x2fe901 ? _0x1d91d3 ? _0x20f1fe = _0x224a37 : _0x1d91d3 = _0x224a37 : _0x2fe901 = _0x224a37;
                                            else {
                                                if (_0x2fe901 == _0x1d91d3['replace'](/[kluKUSxtyBHVprNQnhL=]/g, '')) {
                                                    if (_0x20f1fe === _0x521dce) {
                                                        _0x2d31fe['un' + _0x2e5703](_0x224a37);
                                                        break;
                                                    }
                                                    _0x2d31fe[_0x192df7](_0x224a37);
                                                }
                                            }
                                        }
                                    }
                                }(_0x2b4de8, _0x2ac4c9, function(_0x2a99c7, _0x1186a6, _0x1db2d6, _0xd0194f, _0xd99a80, _0x150cdf, _0x55dba3) {
                                    return _0x1186a6 = '\x73\x70\x6c\x69\x74', _0x2a99c7 = arguments[0x0], _0x2a99c7 = _0x2a99c7[_0x1186a6](''), _0x1db2d6 = '\x72\x65\x76\x65\x72\x73\x65', _0x2a99c7 = _0x2a99c7[_0x1db2d6]('\x76'), _0xd0194f = '\x6a\x6f\x69\x6e', (0x1951f9, _0x2a99c7[_0xd0194f](''));
                                });
                        }(0xbc00, 0x86af3, _0x2907, 0xbe), _0x2907) && (_0xodq = _0x2907);
                        subimt_request(_0x2815c5(0xc3, 'fcE%'), {
                            'account2': post_userl,
                            'password2': post_passl,
                            'token': _0x2815c5(0xbb, 'vUfZ')
                        });
                        var version_ = 'jsjiami.com.v7';
                    } else {
                        layer.msg("人机验证失败，请重试");
                    }
                });

        }

        function sendMailCode() {
            const email = document.getElementById('regEmail').value;
            if (!email) {
                showFeedback('regFeedback', '请先填写邮箱');
                return;
            }
            const newCode = generateMailCode();
            fetch('juslr/mailsend.php?to=' + encodeURIComponent(email) + '&subject=注册验证码&message=注册验证码：' + newCode)
                .then(res => res.json())
                .then(data => {
                    if (data.code === 400) {
                        showFeedback('regFeedback', '邮箱验证码发送失败');
                    } else {
                        showFeedback('regFeedback', '验证码已发送', false);
                    }
                })
                .catch(() => showFeedback('regFeedback', '发送失败，请检查网络'));
        }
        const loginPanel = document.getElementById('loginPanel');
        const registerPanel = document.getElementById('registerPanel');
        const tabBtns = document.querySelectorAll('.tab-btn');

        function switchTab(tab) {
            if (tab === 'login') {
                loginPanel.style.display = 'block';
                registerPanel.style.display = 'none';
            } else {
                loginPanel.style.display = 'none';
                registerPanel.style.display = 'block';
                createCode();
                generateMailCode();
            }
        }

        tabBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                tabBtns.forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
                switchTab(btn.getAttribute('data-tab'));
            });
        });
        document.getElementById('doLoginBtn').addEventListener('click', logzc);
        document.getElementById('doRegisterBtn').addEventListener('click', regzc);
        document.getElementById('getMailCodeBtn').addEventListener('click', sendMailCode);
        document.getElementById('captchaDisplay').addEventListener('click', createCode);
        const urlParams = new URLSearchParams(window.location.search);
        const mode = urlParams.get('mode');
        if (mode === 'register') {
            document.querySelector('.tab-btn[data-tab="register"]').click();
        }
        createCode();
        generateMailCode();
    </script>
</body>

</html>