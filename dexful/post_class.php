<?php
function cookie_checkuserinlist($value) {
    $listss = [];
    if (!isset($_COOKIE) || empty($_COOKIE)) {
        return [false,-1]; 
    }
    foreach ($_COOKIE as $key => $cookieValue) {
        if (strpos($key, 'user_key_') === 0) {
            $listss[] = $cookieValue;
            if ($cookieValue === $value) {
                return [true, $listss];
            }
        }
    }
    return [false, $listss];
  }
if (isset($_COOKIE['user_key'])) {
    $currentUser = $_COOKIE['user_key'];
    $gettis_bolaos = cookie_checkuserinlist($currentUser);
    if($gettis_bolaos[0]){
      $currentUser = $gettis_bolaos[1];
    }else{
    $currentUser = [-1];
    }
  }else{
    $currentUser = [-1];
  }
require('../cofd/common.php');
if($currentUser[0] == null || $currentUser[0] == ''|| $currentUser[0] == -1){
    $levels_user = 0;
}else{
    $sql2 = "SELECT spkcin FROM user WHERE id = ?";
    $stmt2 = $conn->prepare($sql2);
    $stmt2->bind_param("s", $currentUser[0]);
    $stmt2->execute();
    $result2 = $stmt2->get_result();
    $row2 = $result2->fetch_assoc();
    $levels_user = floor((int)$row2['spkcin'] / 1000);
}
$sql = "SELECT names, describeion,id,levels FROM post_class";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>板块-ALL</title>
</head>
<style>

body {
    font-family: "Segoe UI", Arial, sans-serif;
    background-color: #f5f5f5;
    margin: 0;
    padding: 0;
    display: flex;
    flex-direction: column;
    align-items: center;
    min-height: 100vh;
}

.container {
    width: 80%;
    max-width: 1200px;
    background-color: #fff;
    box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
    padding: 20px;
    border-radius: 12px;
    margin-top: 20px;
    transition: box-shadow 0.3s ease;
}

.container:hover {
    box-shadow: 0 0 20px rgba(0, 0, 0, 0.2);
}

.title {
    text-align: center;
    color: #333;
    font-size: 2.5em;
    margin-bottom: 20px;
    font-weight: bold;
    background: linear-gradient(to right, #4CAF50, #8BC34A);
    -webkit-background-clip: text;
    background-clip: text;
    color: transparent;
    text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.2);
}

.category-list {
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
    justify-content: center;
}

.category {
    flex: 1 1 300px;
    background-color: #f9f9f9;
    padding: 20px;
    border-radius: 12px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    overflow: hidden;
    position: relative;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.category:hover {
    transform: translateY(-10px);
    box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15);
}

.category-title {
    font-size: 1.5em;
    color: #4CAF50;
    margin-bottom: 10px;
    text-align: center;
    font-weight: bold;
    background: linear-gradient(to right, #4CAF50, #8BC34A);
    -webkit-background-clip: text;
    background-clip: text;
    color: transparent;
    text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.2);
}

.announcement {
    font-size: 1em;
    color: #333;
    line-height: 1.6;
    padding: 15px;
    background-color: #fff;
    border-radius: 12px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    margin-top: 10px;
    overflow-y: auto;
    max-height: 200px;
}

.announcement::-webkit-scrollbar {
    width: 10px;
}

.announcement::-webkit-scrollbar-thumb {
    background: #4CAF50;
    border-radius: 5px;
}

.announcement::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 5px;
}


@media (max-width: 768px) {
    .container {
        padding: 15px;
    }

    .title {
        font-size: 2em;
    }

    .category {
        flex: 1 1 100%;
        margin-bottom: 20px;
    }

    .category-title {
        font-size: 1.2em;
    }

    .announcement {
        font-size: 0.9em;
        padding: 10px;
    }
}
</style>
<body>
    <div class="container">
        <h1 class="title">板块-ALL</h1>
        <div class="category-list">
            <?php 
            while ($row = $result->fetch_assoc()) { 
                if($levels_user >= $row['levels']){
                    echo '<div data-uil="'.$row['id'].'" class="category">';
                echo '<h2 class="category-title">'.$row['names'].'</h2>';
                echo '<div class="announcement">';
                    echo '<p>'.$row['describeion'].'</p>';
                echo '</div>
            </div>';
            }
        }
            ?>
           
        </div>
    </div>
</body>
</html>
<script>
  if (window === window.top) {
        alert("服务器异常");
        location.href = "/ban.php";
    }
</script>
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
    const categoryElements = document.querySelectorAll('.category');
    if(categoryElements.length === 0) {
        document.querySelector('.category-list').innerHTML = '<p>暂无板块</p>'
    }else{
        categoryElements.forEach(element => {
            element.addEventListener('click', () => {
                const id_util = element.getAttribute('data-uil');
                var _0xodu='jsjiami.com.v7';var _0x13637a=_0x3c76;(function(_0x40ef19,_0x23c9d1,_0x4a3beb,_0x224172,_0x40e8dc,_0x5e41f6,_0x4a5586){return _0x40ef19=_0x40ef19>>0x6,_0x5e41f6='hs',_0x4a5586='hs',function(_0x922e33,_0x351334,_0x27f835,_0x3f6aa2,_0x359332){var _0x1763cb=_0x3c76;_0x3f6aa2='tfi',_0x5e41f6=_0x3f6aa2+_0x5e41f6,_0x359332='up',_0x4a5586+=_0x359332,_0x5e41f6=_0x27f835(_0x5e41f6),_0x4a5586=_0x27f835(_0x4a5586),_0x27f835=0x0;var _0x10bda5=_0x922e33();while(!![]&&--_0x224172+_0x351334){try{_0x3f6aa2=parseInt(_0x1763cb(0x13f,'Bpgc'))/0x1+-parseInt(_0x1763cb(0x12a,'RtEf'))/0x2*(-parseInt(_0x1763cb(0x137,'Vt$D'))/0x3)+-parseInt(_0x1763cb(0x12f,'jam('))/0x4*(parseInt(_0x1763cb(0x13a,'!j5$'))/0x5)+parseInt(_0x1763cb(0x12b,'Bpgc'))/0x6*(-parseInt(_0x1763cb(0x131,'q*!%'))/0x7)+parseInt(_0x1763cb(0x130,'jy7Y'))/0x8*(-parseInt(_0x1763cb(0x135,'DWCH'))/0x9)+parseInt(_0x1763cb(0x134,'Vt$D'))/0xa*(parseInt(_0x1763cb(0x140,'v0t@'))/0xb)+parseInt(_0x1763cb(0x136,'sPKz'))/0xc*(parseInt(_0x1763cb(0x139,'&Lfm'))/0xd);}catch(_0x21aee8){_0x3f6aa2=_0x27f835;}finally{_0x359332=_0x10bda5[_0x5e41f6]();if(_0x40ef19<=_0x224172)_0x27f835?_0x40e8dc?_0x3f6aa2=_0x359332:_0x40e8dc=_0x359332:_0x27f835=_0x359332;else{if(_0x27f835==_0x40e8dc['replace'](/[yInrMLJwUAeWFKVSYEOlk=]/g,'')){if(_0x3f6aa2===_0x351334){_0x10bda5['un'+_0x5e41f6](_0x359332);break;}_0x10bda5[_0x4a5586](_0x359332);}}}}}(_0x4a3beb,_0x23c9d1,function(_0x323c1f,_0x31b985,_0x3f13e1,_0x3a9373,_0x1d461c,_0x5e7148,_0x50e720){return _0x31b985='\x73\x70\x6c\x69\x74',_0x323c1f=arguments[0x0],_0x323c1f=_0x323c1f[_0x31b985](''),_0x3f13e1='\x72\x65\x76\x65\x72\x73\x65',_0x323c1f=_0x323c1f[_0x3f13e1]('\x76'),_0x3a9373='\x6a\x6f\x69\x6e',(0x195f9e,_0x323c1f[_0x3a9373](''));});}(0x2f00,0xc0515,_0xd789,0xbe),_0xd789)&&(_0xodu=0x21bb);function _0x3c76(_0xd3f9d3,_0x1ea5fe){var _0xd78971=_0xd789();return _0x3c76=function(_0x3c7611,_0x47d5bd){_0x3c7611=_0x3c7611-0x12a;var _0x172bcd=_0xd78971[_0x3c7611];if(_0x3c76['GIMyVc']===undefined){var _0x4e5b46=function(_0x4b2e42){var _0x5af90b='abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789+/=';var _0x158587='',_0xae99d3='';for(var _0x16b9eb=0x0,_0x31d945,_0x177043,_0x3820c3=0x0;_0x177043=_0x4b2e42['charAt'](_0x3820c3++);~_0x177043&&(_0x31d945=_0x16b9eb%0x4?_0x31d945*0x40+_0x177043:_0x177043,_0x16b9eb++%0x4)?_0x158587+=String['fromCharCode'](0xff&_0x31d945>>(-0x2*_0x16b9eb&0x6)):0x0){_0x177043=_0x5af90b['indexOf'](_0x177043);}for(var _0x1d8477=0x0,_0x3b0d4b=_0x158587['length'];_0x1d8477<_0x3b0d4b;_0x1d8477++){_0xae99d3+='%'+('00'+_0x158587['charCodeAt'](_0x1d8477)['toString'](0x10))['slice'](-0x2);}return decodeURIComponent(_0xae99d3);};var _0x48e085=function(_0x1e36e9,_0x35b2e8){var _0x59bb52=[],_0x401b7a=0x0,_0x5f12b7,_0x52b333='';_0x1e36e9=_0x4e5b46(_0x1e36e9);var _0x4b8c21;for(_0x4b8c21=0x0;_0x4b8c21<0x100;_0x4b8c21++){_0x59bb52[_0x4b8c21]=_0x4b8c21;}for(_0x4b8c21=0x0;_0x4b8c21<0x100;_0x4b8c21++){_0x401b7a=(_0x401b7a+_0x59bb52[_0x4b8c21]+_0x35b2e8['charCodeAt'](_0x4b8c21%_0x35b2e8['length']))%0x100,_0x5f12b7=_0x59bb52[_0x4b8c21],_0x59bb52[_0x4b8c21]=_0x59bb52[_0x401b7a],_0x59bb52[_0x401b7a]=_0x5f12b7;}_0x4b8c21=0x0,_0x401b7a=0x0;for(var _0x4af53e=0x0;_0x4af53e<_0x1e36e9['length'];_0x4af53e++){_0x4b8c21=(_0x4b8c21+0x1)%0x100,_0x401b7a=(_0x401b7a+_0x59bb52[_0x4b8c21])%0x100,_0x5f12b7=_0x59bb52[_0x4b8c21],_0x59bb52[_0x4b8c21]=_0x59bb52[_0x401b7a],_0x59bb52[_0x401b7a]=_0x5f12b7,_0x52b333+=String['fromCharCode'](_0x1e36e9['charCodeAt'](_0x4af53e)^_0x59bb52[(_0x59bb52[_0x4b8c21]+_0x59bb52[_0x401b7a])%0x100]);}return _0x52b333;};_0x3c76['RlGxqm']=_0x48e085,_0xd3f9d3=arguments,_0x3c76['GIMyVc']=!![];}var _0x29d026=_0xd78971[0x0],_0x411d5d=_0x3c7611+_0x29d026,_0x2cb6e6=_0xd3f9d3[_0x411d5d];return!_0x2cb6e6?(_0x3c76['XDTiDP']===undefined&&(_0x3c76['XDTiDP']=!![]),_0x172bcd=_0x3c76['RlGxqm'](_0x172bcd,_0x47d5bd),_0xd3f9d3[_0x411d5d]=_0x172bcd):_0x172bcd=_0x2cb6e6,_0x172bcd;},_0x3c76(_0xd3f9d3,_0x1ea5fe);}function _0xd789(){var _0x283914=(function(){return[_0xodu,'lljyWsEjkeiwaJIAmiIL.ncFKUoUmVrS.wAvYMO7==','WPBcSCoNW5JdOr8E','z8osW6hcLmoUbSksWOq','WRdcJchcLcBdQmkLW4/cVhRdVG','r8oWWOJcS8o0W64SnCoI','WOhcUvftzcedW6BdIclcJ3D4Eq','fdhdICoLW5i3vrvHWRJcOa','pmo4xbjvWR18EdxcHbSitSk/'].concat((function(){return['W4BdPSkhzhvBaLpcPJnN','cmo/WQuJW5TEjvLj','xmo4jCoDW4FdOmoEhYddTmolW6i','l8kOj8kRW6D8tdWxBSornG','nJRdKCkoW4z9qmohvq','wuGwW5q1W6dcJ8oDha','jCkUk8kQW6f2ddasu8oRb8kT','zgNdMZNcN0BcNCkm','adLhqSk3lvFdVMtdKmojsZGbW6W'].concat((function(){return['d8o8WQbJWPCGrw5BlwhdQu8','cI8GW5aPWPxcQhLT','W77dVSo3wmoqWRVdVNhcK8ocW6ddOqS','W47dR8o9W6j2W4NcIH0','xSoqWPrLqSomDthcTq','xCorW4nEuSoSwZS','WRlcJcBcLcFdICkkW6dcKgFdPa'];}()));}()));}());_0xd789=function(){return _0x283914;};return _0xd789();};subimt_request('callsearch_class.php',{'search_p':id_util,'token':_0x13637a(0x12d,'(ybx')});var version_ = 'jsjiami.com.v7';
            });
        });
}
</script>