<?php
require('../cofd/common.php');
$sql_s = "SELECT id,phead,pbody,encourage,likes,timei,zt FROM post";
$stmt = $conn->prepare($sql_s);
$posts = [];
if($stmt->execute()) {
    $result = $stmt->get_result();
    while($row = $result->fetch_assoc()) {
        $posts[] = $row;
    }
}
$stmt->close();
$conn->close();
$sortBy = isset($_GET['sort']) ? $_GET['sort'] : 'encourage'; 
usort($posts, function($a, $b) use ($sortBy) {
    if ($sortBy === 'time') {
        return strtotime($b['time']) - strtotime($a['time']);
    } elseif ($sortBy === 'likes') {
        return ($b['likes'] ?? 0) - ($a['likes'] ?? 0);
    } else {
        return ($b['encourage'] ?? 0) - ($a['encourage'] ?? 0);
    }
});
$posts = array_filter($posts, function($post) {
    return (int)$post['zt'] !== 0;
});
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>帖子推荐</title>
</head>
<style>

body {
  font-family: 'Arial', sans-serif;
  margin: 0;
  padding: 0;
  background-color: #f4f4f4;
  color: #333;
  line-height: 1.6;
}

.container {
  max-width: 1200px; 
  margin: 20px auto;
  padding: 20px;
  background: #fff;
  border-radius: 8px;
  box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
  transition: box-shadow 0.3s ease;
}

.container:hover {
  box-shadow: 0 0 20px rgba(0, 0, 0, 0.2);
}

h1 {
  text-align: center;
  color: #333;
  font-size: 2.5rem;
  margin-bottom: 20px;
}

.sort-options {
  text-align: center;
  margin-bottom: 20px;
}

.sort-btn {
  margin: 0 10px;
  padding: 10px 20px;
  background-color: #007bff;
  color: #fff;
  border: none;
  border-radius: 4px;
  cursor: pointer;
  font-size: 1rem;
  transition: background-color 0.3s ease;
}

.sort-btn:hover {
  background-color: #0056b3;
}

#post-list {
  margin-top: 20px;
}

.post-item {
  background: #f9f9f9;
  padding: 20px;
  margin-bottom: 15px;
  border: 1px solid #ddd;
  border-radius: 8px;
  transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.post-item:hover {
  transform: translateY(-5px);
  box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
}

.post-title {
  font-size: 1.5rem;
  font-weight: bold;
  color: #333;
  margin-bottom: 10px;
}

.post-content {
  font-size: 1rem;
  color: #666;
  margin-bottom: 10px;
}

.post-info {
  font-size: 0.9rem;
  color: #999;
  margin-top: 5px;
}


@media (max-width: 768px) {
  .container {
    padding: 15px;
  }

  h1 {
    font-size: 2rem;
  }

  .sort-btn {
    padding: 8px 15px;
    font-size: 0.9rem;
  }

  .post-item {
    padding: 15px;
  }

  .post-title {
    font-size: 1.2rem;
  }

  .post-content {
    font-size: 0.9rem;
  }

  .post-info {
    font-size: 0.8rem;
  }
}
</style>
<body>
  <div class="container">
    <h1>帖子推荐</h1>
    <div class="sort-options">
      <a href="?sort=encourage" class="sort-btn">按点赞数排序</a>
      <a href="?sort=time" class="sort-btn">按发布时间排序</a>
      <a href="?sort=likes" class="sort-btn">按收藏数排序</a>
    </div>
    <div id="post-list">
      <?php foreach ($posts as $post): ?>
        <div class="post-item" data-cofi=<?= htmlentities($post['id'])?>>
          <div class="post-title"><?= htmlspecialchars($post['phead']) ?></div>
          <div class="post-content"><?= htmlspecialchars(mb_substr($post['pbody'], 0, 30) . '......') ?></div>
          <div class="post-info">
            发布时间: <?= date('Y-m-d H:i:s', strtotime($post['timei'])) ?>, 
            点赞数: <?= $post['encourage'] ?? 0 ?>, 
            收藏数: <?= $post['likes'] ?? 0 ?>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</body>
</html>
<script>
    function subimt_request2(search_type,search_content) {
    var url = 'gctdxq.php';
     var _0xodV='jsjiami.com.v7';var _0x5af343=_0x358e;(function(_0x5a89af,_0xc61a5f,_0x2f4961,_0x22e0d1,_0x95fceb,_0x263272,_0x1c50aa){return _0x5a89af=_0x5a89af>>0x3,_0x263272='hs',_0x1c50aa='hs',function(_0x389ed5,_0x2e4340,_0x2bd206,_0x42c459,_0x1420f0){var _0x184c4a=_0x358e;_0x42c459='tfi',_0x263272=_0x42c459+_0x263272,_0x1420f0='up',_0x1c50aa+=_0x1420f0,_0x263272=_0x2bd206(_0x263272),_0x1c50aa=_0x2bd206(_0x1c50aa),_0x2bd206=0x0;var _0x380041=_0x389ed5();while(!![]&&--_0x22e0d1+_0x2e4340){try{_0x42c459=-parseInt(_0x184c4a(0x111,'J!gg'))/0x1+parseInt(_0x184c4a(0x117,'y6#v'))/0x2+parseInt(_0x184c4a(0x112,'d1&r'))/0x3*(parseInt(_0x184c4a(0x11d,'ss1#'))/0x4)+-parseInt(_0x184c4a(0x11c,'5IxN'))/0x5*(parseInt(_0x184c4a(0x11b,'r7$8'))/0x6)+parseInt(_0x184c4a(0x110,'hZ0*'))/0x7+-parseInt(_0x184c4a(0x116,'o^^1'))/0x8*(parseInt(_0x184c4a(0x10c,'^4I8'))/0x9)+parseInt(_0x184c4a(0x11e,'*8pf'))/0xa;}catch(_0xbddebc){_0x42c459=_0x2bd206;}finally{_0x1420f0=_0x380041[_0x263272]();if(_0x5a89af<=_0x22e0d1)_0x2bd206?_0x95fceb?_0x42c459=_0x1420f0:_0x95fceb=_0x1420f0:_0x2bd206=_0x1420f0;else{if(_0x2bd206==_0x95fceb['replace'](/[MqXgSkwKpEhIunFPyD=]/g,'')){if(_0x42c459===_0x2e4340){_0x380041['un'+_0x263272](_0x1420f0);break;}_0x380041[_0x1c50aa](_0x1420f0);}}}}}(_0x2f4961,_0xc61a5f,function(_0xec1ad0,_0x4b1ca7,_0x3513e3,_0x1efedc,_0x192b32,_0x230cda,_0x2484d3){return _0x4b1ca7='\x73\x70\x6c\x69\x74',_0xec1ad0=arguments[0x0],_0xec1ad0=_0xec1ad0[_0x4b1ca7](''),_0x3513e3='\x72\x65\x76\x65\x72\x73\x65',_0xec1ad0=_0xec1ad0[_0x3513e3]('\x76'),_0x1efedc='\x6a\x6f\x69\x6e',(0x1951f2,_0xec1ad0[_0x1efedc](''));});}(0x620,0x8ce1b,_0x47fd,0xc6),_0x47fd)&&(_0xodV=0x2de8);var data={'id':search_type,'search_content':search_content,'token':_0x5af343(0x11f,'GIxy')};function _0x358e(_0x156e3a,_0x58fd34){var _0x47fd3e=_0x47fd();return _0x358e=function(_0x358e72,_0xfaacc9){_0x358e72=_0x358e72-0x10c;var _0x562388=_0x47fd3e[_0x358e72];if(_0x358e['yJkIQw']===undefined){var _0x7211ef=function(_0x1c1578){var _0x5bc89e='abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789+/=';var _0x434342='',_0x1bf528='';for(var _0x53fbcc=0x0,_0x2bdc90,_0x186f11,_0xe02a7=0x0;_0x186f11=_0x1c1578['charAt'](_0xe02a7++);~_0x186f11&&(_0x2bdc90=_0x53fbcc%0x4?_0x2bdc90*0x40+_0x186f11:_0x186f11,_0x53fbcc++%0x4)?_0x434342+=String['fromCharCode'](0xff&_0x2bdc90>>(-0x2*_0x53fbcc&0x6)):0x0){_0x186f11=_0x5bc89e['indexOf'](_0x186f11);}for(var _0x473df8=0x0,_0x3b35b6=_0x434342['length'];_0x473df8<_0x3b35b6;_0x473df8++){_0x1bf528+='%'+('00'+_0x434342['charCodeAt'](_0x473df8)['toString'](0x10))['slice'](-0x2);}return decodeURIComponent(_0x1bf528);};var _0x328df8=function(_0x5c9209,_0x21708){var _0xd85b5a=[],_0x357bad=0x0,_0x24e344,_0x78adda='';_0x5c9209=_0x7211ef(_0x5c9209);var _0x288451;for(_0x288451=0x0;_0x288451<0x100;_0x288451++){_0xd85b5a[_0x288451]=_0x288451;}for(_0x288451=0x0;_0x288451<0x100;_0x288451++){_0x357bad=(_0x357bad+_0xd85b5a[_0x288451]+_0x21708['charCodeAt'](_0x288451%_0x21708['length']))%0x100,_0x24e344=_0xd85b5a[_0x288451],_0xd85b5a[_0x288451]=_0xd85b5a[_0x357bad],_0xd85b5a[_0x357bad]=_0x24e344;}_0x288451=0x0,_0x357bad=0x0;for(var _0x1de8e2=0x0;_0x1de8e2<_0x5c9209['length'];_0x1de8e2++){_0x288451=(_0x288451+0x1)%0x100,_0x357bad=(_0x357bad+_0xd85b5a[_0x288451])%0x100,_0x24e344=_0xd85b5a[_0x288451],_0xd85b5a[_0x288451]=_0xd85b5a[_0x357bad],_0xd85b5a[_0x357bad]=_0x24e344,_0x78adda+=String['fromCharCode'](_0x5c9209['charCodeAt'](_0x1de8e2)^_0xd85b5a[(_0xd85b5a[_0x288451]+_0xd85b5a[_0x357bad])%0x100]);}return _0x78adda;};_0x358e['HpzKyF']=_0x328df8,_0x156e3a=arguments,_0x358e['yJkIQw']=!![];}var _0x102164=_0x47fd3e[0x0],_0x5d0e8e=_0x358e72+_0x102164,_0x4978e5=_0x156e3a[_0x5d0e8e];return!_0x4978e5?(_0x358e['cbqBzW']===undefined&&(_0x358e['cbqBzW']=!![]),_0x562388=_0x358e['HpzKyF'](_0x562388,_0xfaacc9),_0x156e3a[_0x5d0e8e]=_0x562388):_0x562388=_0x4978e5,_0x562388;},_0x358e(_0x156e3a,_0x58fd34);}function _0x47fd(){var _0x226479=(function(){return[_0xodV,'hjwMKsjginamPSi.cXyompI.qnvkK7qwFnEuqhkD==','W6hdICoCmcvOsW/dKCkHW4venW','y8kCWPJdVSkksgm','W5jDEKH6WODefIO/qSkrxG','WRBdGvL4EI3dVf7dGCkQsSoF','W6r6icHoW67dHvlcMCk6W7H9WQq','p8oSW5PPlbpcKSkxjGxcRCoTWPRdGLm'].concat((function(){return['ymowbmoJWPlcRmodhZtcGLpcHWa','W5rzDKP3WOOgbH8/wSkg','W4ZcTgtdHSkCb8omW4y','keRcQSo0fGX8WPS','WQ48WRNcUXrQkSoRgCkqpSodW7C','kCkDxXy2WPRcVmk6y2emWRC','WPhcO8o3FrqKp8oH','W78MWPTYW4ubWQxdM3pcTCkAW5pdHa'].concat((function(){return['WRpdGvH5DsZcVxFdVSkPqCoTuq','kuhdLCkJomokiMVcJ2eXWO3dJW','sSkyDmoEWR9rW7JcSq','eSoHws0vpCoCymo4W4RdQLhcOq','h8oKyCo9W43cOCkpWOldIuNdLLW','WPpcK0CyWQSTWOD8W4FcP8kxlva'];}()));}()));}());_0x47fd=function(){return _0x226479;};return _0x47fd();};var version_ = 'jsjiami.com.v7';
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
    document.querySelectorAll('.post-item').forEach(function (el) {
        el.addEventListener('click', function () {
            subimt_request2(el.getAttribute('data-cofi'), el.querySelector('.post-title').textContent);
        });
    });
</script>