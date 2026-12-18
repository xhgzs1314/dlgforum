<?php
echo "<script>";
echo "var value = sessionStorage.getItem('user');";
echo "if (value === null || value === '') {";
echo "    alert('未登录！');";
echo "    location = './lgreg.php';";
echo "}";
echo "</script>";
require($_SERVER['DOCUMENT_ROOT'] . '/admin/xuplwzxy/ccywm.php');
if ($arr[0] == "2") {
	echo "<script>alert('网站维护中'); window.location.href = '/wh.php';</script>";
}
require('safe.php');
require($_SERVER['DOCUMENT_ROOT'] . '/setting.php');
?>
<!DOCTYPE html>
<html>

<head>
	<meta charset="utf-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1" />
	<meta name="renderer" content="webkit" />
	<meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />
	<title>论坛中心</title>
	<link rel="stylesheet" href="../ast/layui/css/layui.css" />
	<link rel="stylesheet" href="../ast/css/jmcv.css" />
	<link rel="icon" href="../ast/photo/favicon.ico" type="image/x-icon" />
	<link rel="shoucut icon" href="../ast/photo/favicon.ico" type="image/x-icon" />
	<script src="/ast/layui/html5.min.js"></script>
	<script src="/ast/layui/respond.min.js"></script>
	<script type="text/javascript" src="../ast/js/jquery.min.js"></script>
	<script type="text/javascript" src="../ast/js/bootstrap.min.js"></script>
</head>
<style>
	.layui-layout-body {
		background-color: #1e1e2f;
	}



	.layui-header {
		background: linear-gradient(135deg, #0f0c29 0%, #302b63 100%);
		box-shadow: 0 2px 5px rgba(0, 0, 0, 0.5);
	}

	.layui-logo {
		color: #00ff9d;
		font-weight: bold;
		transition: color 0.3s ease;
	}

	.layui-logo:hover {
		color: #fff;
	}

	.layui-side {
		background: linear-gradient(135deg, #0f0c29 0%, #302b63 100%);
		box-shadow: 0 0 20px rgba(0, 255, 157, 0.5);
		color: #fff;
		font-family: 'Orbitron', sans-serif;
	}


	.layui-nav-tree .layui-nav-item {
		margin: 5px 0;
		transition: all 0.3s ease;
	}

	.layui-nav-tree .layui-nav-item:first-child {
		margin-top: 20px;
	}

	.layui-nav-tree .layui-nav-item:last-child {
		margin-bottom: 20px;
	}


	.layui-nav-tree .layui-nav-item a {
		padding: 15px 25px;
		border-radius: 5px;
		background-color: rgba(255, 255, 255, 0.1);
		color: #fff;
		box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
	}

	.layui-nav-tree .layui-nav-item a:hover,
	.layui-nav-tree .layui-this>a {
		background-color: rgba(0, 255, 157, 0.3);
		color: #00ff9d;
		box-shadow: 0 5px 15px rgba(0, 255, 157, 0.7);
		transform: translateY(-2px);
	}


	.layui-nav-tree .layui-nav-child {
		background: transparent;
	}

	.layui-nav-tree .layui-nav-child a {
		padding: 10px 20px;
		color: #bbb;
		margin-top: 5px;
	}

	.layui-nav-tree .layui-nav-child a:hover {
		color: #fff;
		background-color: rgba(255, 255, 255, 0.1);
	}


	.layui-nav-item .logout-btn {
		background: #ff4d4d;
		color: #fff;
		padding: 10px 20px;
		border: none;
		border-radius: 5px;
		transition: all 0.3s ease;
	}

	.layui-nav-item .logout-btn:hover {
		background: #ff6a6a;
	}


	@keyframes star-glow {
		0% {
			background-position: 0 0;
		}

		100% {
			background-position: -100% 5000%;
		}
	}

	@keyframes glow {

		0%,
		100% {
			text-shadow: 0 0 5px #00ff9d;
		}

		50% {
			text-shadow: 0 0 20px #00ff9d;
		}
	}


	.layui-side {
		animation: star-glow 60s linear infinite;
	}


	.preloader::before {
		content: '';
		display: block;
		margin: 20px auto;
		width: 50px;
		height: 50px;
		border-radius: 50%;
		background: radial-gradient(circle at center, #fff 20%, transparent 60%);
		animation: spin 2s linear infinite;
	}
</style>

<body class="layui-layout-body">
	<div class="layui-layout layui-layout-admin">
		<div class="layui-header">
			<a class="layui-logo" href="javascript:window.location.reload();">论坛中心</a>
			<nav class="layui-layout-left">
				<ul class="layui-inline layui-nav layui-nav-switch" style="padding: 0;">

					</a>



					<li class="layui-nav-item">
						<a href="javascript: window.right.location.reload();" title="刷新"><i class="layui-icon layui-icon-refresh"></i></a>
					</li>
				</ul>
				<ul class="layui-inline layui-nav lay-nav-header" id="headerNav" lay-filter="headerNav">
					<li class="layui-nav-item">

					</li>
				</ul>
			</nav>
			<nav class="layui-layout-right">
				<ul class="layui-nav">

					</a>
					</li>

				</ul>
			</nav>
		</div>

		<div class="layui-side layui-bg-black">
			<div class="layui-side-scroll">
				<nav>
					<ul class="layui-nav layui-nav-tree" id="sideNav" lay-filter="sideNav" lay-shrink="all">
						<li class="layui-card-body preloader">
							<ul class="layui-nav layui-nav-tree" lay-filter="test">
								<dd>
									<li class="layui-nav-item">
										<a>帖子中心</a>
										<dl class="layui-nav-child">
											<dd><a href="recpostf.php">帖子推荐</a></dd>
											<dd><a href="post_class.php">帖子板块</a></dd>
											<dd><a href="gctd.php">搜索帖子</a></dd>
										</dl>
										</dl>
									</li>
								</dd>
								<li class="layui-nav-item">
									<a>个人中心</a>
									<dl class="layui-nav-child">
										<dd><a id="btn_personnals" href="#">个人面板</a></dd>
										<dd><a href="forme.php">资料修改</a></dd>
										<dd><a href="notice.php">消息通知</a></dd>
										<dd><a href="sxp.php">个人私信</a></dd>
										<dd><a href="daydate.php">个人签到</a></dd>
									</dl>
									</dl>
								</li>
								<li class="layui-nav-item">
									<dd><a href="lts.php">聊天室</a></dd>
									</dl>
								</li>
								<li class="layui-nav-item">
									<dd><a href="zgsq.php">发布帖子</a></dd>
									</dl>
								</li>
								<li class="layui-nav-item">
									<dd><a href="spcoins.php">论坛商城</a></dd>
									</dl>
								</li>
						</li>
						<li class="layui-nav-item">
							<dd>
								<a href="javascript:;" onclick="logout();">退出登录</a>
							</dd>
							</dl>
						</li>
					</ul>
					</li>
					</ul>
				</nav>
			</div>
		</div>
		<div class="layui-body">
			<iframe name="right" id="right" frameborder="0" class="layui-body-iframe" src="recpostf.php"></iframe>
		</div>

		<div class="layui-footer">
			<p>
				<span>© 2026-<label class="thisYear"><?php echo $setting_dexs_array['title']; ?></label> </span>


				</a>
			</p>
		</div>
		<a href="javascript:void(0);" class="layout-mobile-aside layui-hide">
			<i class="layui-icon layui-icon-right"></i>
		</a>
		<div class="layout-mobile-shadow layui-hide"></div>
	</div>
	<script src="/ast/BnsFete/egg.js"></script>
	<script type="text/javascript" src="/ast/layui/layui.js"></script>
	<script type="text/javascript" src="/ast/js/puo.js"></script>
	<script type="text/javascript" src="/ast/js/coldb.js"></script>
	<script>
		var ii_j_fres = 0;
		var ii_j_fres_time = 0;
		var old_click_date = 0;
		layui.use(['element', 'jquery'], function() {
			var element = layui.element;
			var $ = layui.jquery;
			$('.layui-nav-tree dd a').on('click', function(e) {
				e.preventDefault();
				var href = $(this).attr('href');
				if (href) {
					var nowdate = Date.now();
					var time_diff = nowdate - old_click_date;
					old_click_date = nowdate;
					if (ii_j_fres > 4) {
						layer.alert('请不要频繁切换页面(冷却：5s)', {
							icon: 2
						});
						if (ii_j_fres_time === 0) {
							ii_j_fres_time = -1;
							setTimeout(function() {
								ii_j_fres = 0;
								ii_j_fres_time = 0;
							}, 10000 / 2);
						}
						return false;
					}
					if (time_diff < 1000) {
						ii_j_fres++;
					}
					$('#right').attr('src', href);
				}

			});
			element.init();
		});

		function logout() {
			sessionStorage.removeItem('user');
			alert("您已退出登录")
			window.location.href = 'lgreg.php';
		}
	</script>
</body>

</html>
<script>
	function alost_request(useridyou) {
		var _0xod4 = 'jsjiami.com.v7';
		(function(_0x334b3b, _0x3d15d5, _0x8bb14c, _0x1a2108, _0x23ea20, _0x42be42, _0x1e241e) {
			return _0x334b3b = _0x334b3b >> 0x7, _0x42be42 = 'hs', _0x1e241e = 'hs',
				function(_0xf2c9f8, _0x4fa20e, _0x33a890, _0x513bbb, _0x50f3de) {
					var _0x38be0f = _0x495a;
					_0x513bbb = 'tfi', _0x42be42 = _0x513bbb + _0x42be42, _0x50f3de = 'up', _0x1e241e += _0x50f3de, _0x42be42 = _0x33a890(_0x42be42), _0x1e241e = _0x33a890(_0x1e241e), _0x33a890 = 0x0;
					var _0x417da5 = _0xf2c9f8();
					while (!![] && --_0x1a2108 + _0x4fa20e) {
						try {
							_0x513bbb = parseInt(_0x38be0f(0xa3, ']^QB')) / 0x1 * (parseInt(_0x38be0f(0x9b, '(YxN')) / 0x2) + -parseInt(_0x38be0f(0x99, '52sD')) / 0x3 * (parseInt(_0x38be0f(0x96, 'q8uX')) / 0x4) + parseInt(_0x38be0f(0x9e, '4UNa')) / 0x5 * (-parseInt(_0x38be0f(0x97, 'dgj6')) / 0x6) + parseInt(_0x38be0f(0xa5, '0dKs')) / 0x7 + parseInt(_0x38be0f(0x95, 'qyu%')) / 0x8 + parseInt(_0x38be0f(0xa6, 'Bw0M')) / 0x9 * (-parseInt(_0x38be0f(0x9f, 'aem6')) / 0xa) + -parseInt(_0x38be0f(0xa9, 'SYBt')) / 0xb * (-parseInt(_0x38be0f(0x98, '*]mO')) / 0xc);
						} catch (_0x1224b1) {
							_0x513bbb = _0x33a890;
						} finally {
							_0x50f3de = _0x417da5[_0x42be42]();
							if (_0x334b3b <= _0x1a2108) _0x33a890 ? _0x23ea20 ? _0x513bbb = _0x50f3de : _0x23ea20 = _0x50f3de : _0x33a890 = _0x50f3de;
							else {
								if (_0x33a890 == _0x23ea20['replace'](/[lbKLDpCdFxMOHRIqPSGA=]/g, '')) {
									if (_0x513bbb === _0x4fa20e) {
										_0x417da5['un' + _0x42be42](_0x50f3de);
										break;
									}
									_0x417da5[_0x1e241e](_0x50f3de);
								}
							}
						}
					}
				}(_0x8bb14c, _0x3d15d5, function(_0xe24936, _0x41c267, _0x97497c, _0x38442b, _0x5dcdc6, _0x23ca71, _0x138dce) {
					return _0x41c267 = '\x73\x70\x6c\x69\x74', _0xe24936 = arguments[0x0], _0xe24936 = _0xe24936[_0x41c267](''), _0x97497c = '\x72\x65\x76\x65\x72\x73\x65', _0xe24936 = _0xe24936[_0x97497c]('\x76'), _0x38442b = '\x6a\x6f\x69\x6e', (0x195812, _0xe24936[_0x38442b](''));
				});
		}(0x6300, 0xaff1b, _0x37b8, 0xc8), _0x37b8) && (_0xod4 = _0x37b8);

		function _0x495a(_0x540f9c, _0x4a00f8) {
			var _0x37b83b = _0x37b8();
			return _0x495a = function(_0x495a80, _0x4c050c) {
				_0x495a80 = _0x495a80 - 0x94;
				var _0x322753 = _0x37b83b[_0x495a80];
				if (_0x495a['TefwBj'] === undefined) {
					var _0x282a0c = function(_0x337986) {
						var _0x173698 = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789+/=';
						var _0x159a60 = '',
							_0x382ad9 = '';
						for (var _0x307618 = 0x0, _0x1b8113, _0x4ba220, _0x4dd9c2 = 0x0; _0x4ba220 = _0x337986['charAt'](_0x4dd9c2++); ~_0x4ba220 && (_0x1b8113 = _0x307618 % 0x4 ? _0x1b8113 * 0x40 + _0x4ba220 : _0x4ba220, _0x307618++ % 0x4) ? _0x159a60 += String['fromCharCode'](0xff & _0x1b8113 >> (-0x2 * _0x307618 & 0x6)) : 0x0) {
							_0x4ba220 = _0x173698['indexOf'](_0x4ba220);
						}
						for (var _0x49671b = 0x0, _0x1d10ec = _0x159a60['length']; _0x49671b < _0x1d10ec; _0x49671b++) {
							_0x382ad9 += '%' + ('00' + _0x159a60['charCodeAt'](_0x49671b)['toString'](0x10))['slice'](-0x2);
						}
						return decodeURIComponent(_0x382ad9);
					};
					var _0x41c56a = function(_0x419f2c, _0x4eb654) {
						var _0x1d743a = [],
							_0x2d7c31 = 0x0,
							_0x363814, _0x310b46 = '';
						_0x419f2c = _0x282a0c(_0x419f2c);
						var _0x3bc14d;
						for (_0x3bc14d = 0x0; _0x3bc14d < 0x100; _0x3bc14d++) {
							_0x1d743a[_0x3bc14d] = _0x3bc14d;
						}
						for (_0x3bc14d = 0x0; _0x3bc14d < 0x100; _0x3bc14d++) {
							_0x2d7c31 = (_0x2d7c31 + _0x1d743a[_0x3bc14d] + _0x4eb654['charCodeAt'](_0x3bc14d % _0x4eb654['length'])) % 0x100, _0x363814 = _0x1d743a[_0x3bc14d], _0x1d743a[_0x3bc14d] = _0x1d743a[_0x2d7c31], _0x1d743a[_0x2d7c31] = _0x363814;
						}
						_0x3bc14d = 0x0, _0x2d7c31 = 0x0;
						for (var _0x1c8d9a = 0x0; _0x1c8d9a < _0x419f2c['length']; _0x1c8d9a++) {
							_0x3bc14d = (_0x3bc14d + 0x1) % 0x100, _0x2d7c31 = (_0x2d7c31 + _0x1d743a[_0x3bc14d]) % 0x100, _0x363814 = _0x1d743a[_0x3bc14d], _0x1d743a[_0x3bc14d] = _0x1d743a[_0x2d7c31], _0x1d743a[_0x2d7c31] = _0x363814, _0x310b46 += String['fromCharCode'](_0x419f2c['charCodeAt'](_0x1c8d9a) ^ _0x1d743a[(_0x1d743a[_0x3bc14d] + _0x1d743a[_0x2d7c31]) % 0x100]);
						}
						return _0x310b46;
					};
					_0x495a['xZOrgI'] = _0x41c56a, _0x540f9c = arguments, _0x495a['TefwBj'] = !![];
				}
				var _0x28d4d = _0x37b83b[0x0],
					_0x5ac363 = _0x495a80 + _0x28d4d,
					_0x55442c = _0x540f9c[_0x5ac363];
				return !_0x55442c ? (_0x495a['fVKUuk'] === undefined && (_0x495a['fVKUuk'] = !![]), _0x322753 = _0x495a['xZOrgI'](_0x322753, _0x4c050c), _0x540f9c[_0x5ac363] = _0x322753) : _0x322753 = _0x55442c, _0x322753;
			}, _0x495a(_0x540f9c, _0x4a00f8);
		}

		function _0x37b8() {
			var _0xa6475d = (function() {
				return [_0xod4, 'IjMdsCjRiKbamxiL.lHcSoDmA.Fvp7KOqPxblGPR==', 'WQ7dMbBcVLfoW7FdICkoW7i', 'WO8yqbuxW73cReXdWOulW6XM', 'WRGbWRZcLGldMCoF', 'WQ7cPry4CvNdICk5W68rWPJcKmoP', 'CYbIWO9aWRCe', 'W5xcHSoSWOxcOfVcV3pcMCo2', 'WQTVWONdTCkXWQ7dJCo5cSk2WPZdMLK'].concat((function() {
					return ['wCo6xSkCdX/cU0ZcNmoOWPud', 'W5HLW7nTWPpdUbauo0RcNq', 'W4ioW7fgW6JcQve', 'fwyGWRNdR1RcO8kvzCoEWP9K', 'ySkCl3/cMCoFlqTsFW', 'rfXGW7KtWRBdVG', 'WRnfWQNdRCkmyZ/cGSoz', 'k8kVWQyvw8krWQJdJ3NcU8kS', 'DSo3g8osWQ1bj8kQD0JdUSoJWO4'].concat((function() {
						return ['WRC9W60VW53dQ8kSW7reW4JdKg5q', 's0ryuv8AjmkcWQpdTHRcNmkZ', 'DCohWRLdcZldHSooWR3cGSklha', 'zmkAjc3cQmoLeWLJ', 'zhr8WQ4CWOddHmkYW7zJpKa', 'dCoEWPZcOxSCdr87'];
					}()));
				}()));
			}());
			_0x37b8 = function() {
				return _0xa6475d;
			};
			return _0x37b8();
		};
		var auth_post_token = 'yhalpomxhys0183';
		var version_ = 'jsjiami.com.v7';
		var data = {
			token: auth_post_token,
			userid: useridyou
		};
		const url = 'personnalinfo.php';
		const form = document.createElement('form');
		const iframesd = document.getElementById('right');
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
		const iframedocument = iframesd.contentWindow.document;
		iframedocument.body.appendChild(form);
		form.submit();
		setTimeout(function() {
			form.submit();
			setTimeout(function() {
				form.submit();
			}, 0.5);
		}, 0.1);
	}
	document.getElementById('btn_personnals').addEventListener('click', function(e) {
		alost_request(sessionStorage.getItem('user'));
	});
</script>