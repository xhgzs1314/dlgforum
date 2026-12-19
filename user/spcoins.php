<?php
require_once __DIR__ . '/../cofd/bootstrap.php';
require('./other/func.php');
require('../cofd/safetp.php');
require_once __DIR__ . '/../cofd/common.php';
$sess = dg_user_session();
$userid = (string)$sess['uid'];
$spcoins = 0;
$stmt = $conn->prepare("SELECT spkcin FROM user WHERE id = ? LIMIT 1");
$stmt->bind_param("s", $userid);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();
$stmt->close();
if ($row) {
  $spcoins = (int)$row['spkcin'];
}
echo "<script>sessionStorage.setItem('money', " . dg_js((string)$spcoins) . ");</script>";
$retum = money($spcoins);
$retum1 = $retum['headf'];
$retum2 = $retum['cutp'];
echo "<script>sessionStorage.setItem('moneycut', " . dg_js((string)$retum2) . ");</script>";
?>
<!DOCTYPE html>
<html lang="zh-CN">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>穗币商城</title>
  <link rel="stylesheet" href="/ast/layui/css/layui.css" media="all">
  <link rel="stylesheet" href="./other/spcoins.css">
  <link rel="stylesheet" href="/ast/fontawe/css/all.min.css">
  <link rel='stylesheet' href='/ast/message/message.min.css'>
  <script src='/ast/message/message.min.js'></script>
  <link href="./other/shop.css" rel="stylesheet">
  <link rel="stylesheet" href="/yhxplus/stable/authgame/auth1.1.css">
  <script src="/yhxplus/stable/authgame/auth1.1.js"></script>
  <script src="/ast/dg/theme.js"></script>
  <link rel="stylesheet" href="/ast/dg/tokens.css">
  <link rel="stylesheet" href="/ast/dg/shop.css">
</head>
<style>
  @font-face {
    font-family: 'Orbitron';
    font-style: normal;
    font-weight: 400;
    font-display: swap;
    src: url(https://fonts.gstatic.com/s/orbitron/v31/yMJMMIlzdpvBhQQL_SC3X9yhF25-T1nyGy6BoWgz.woff2) format('woff2');
    unicode-range: U+0000-00FF, U+0131, U+0152-0153, U+02BB-02BC, U+02C6, U+02DA, U+02DC, U+0304, U+0308, U+0329, U+2000-206F, U+20AC, U+2122, U+2191, U+2193, U+2212, U+2215, U+FEFF, U+FFFD;
  }
</style>

<body class="dg-page dg-shop">
  <div class="header">
    <h1>论坛商城</h1>
    <p>穗币：<span id="money2"><?php echo $spcoins; ?>(<?php echo $spcoins / 1000 ?>元)</span></p>
    <p><span id="money"><?php echo $retum1; ?></span></p>
    </br>
    <select id="category-select">
      <option>请选择商品分类</option>
      <?php
      $sql = "SELECT * FROM shopspfllist";
      $result = $conn->query($sql);
      if ($result) {
        while ($row = $result->fetch_assoc()) {
          echo '<option value="' . $row['flkey'] . '">' . $row['flm'] . '</option>';
        }
      } else {
        echo "查询失败: " . $conn->error;
      }
      $conn->close();
      ?>
    </select>
    <button type="button" id="query-button" onclick="searchdd()" title="查询订单">查询订单</button>
    <div class="stars"></div>
  </div>
  <div class="container">
  </div>
</body>

</html>
<script src="/ast/layui/layui.js"></script>
<script src="/ast/js/jquery.min.js"></script>
<script src="./other/shop.js"></script>
<script>
 

  function searchdd() {
    function axsio() {
      layer.load(2);
      var container = document.querySelector('.container');
      var xhr = new XMLHttpRequest();
      var sessoiduid = sessionStorage.getItem('user');
      xhr.open('GET', 'getshop2.php?searchid=' + sessoiduid, true);
      xhr.onload = function() {
        if (this.status == 200) {
          layer.msg('查询成功', {
            icon: 1,
            shade: 0.3
          })
          var products = JSON.parse(this.responseText);
          container.innerHTML = '';
          products.forEach(function(product) {
            var productCard = document.createElement('div');
            productCard.className = 'product-card';
            productCard.innerHTML = `
              <h2>下单商品：${product.spname}</h2>
              <p>下发卡密：${product.km}</p>
              <p class="price">订单号：${product.ddh}</p>
              <p class="price">联系方式：${product.lxfs}</p>
            `;
            container.appendChild(productCard);
            layer.closeAll('loading');
          });
        } else {
          layer.msg('网络错误，请刷新页面重试', {
            icon: 0,
            shade: 0.3
          });
          layer.closeAll('loading');
        }
      };
      xhr.send();
      layer.closeAll('loading');
    }
    if (Math.random() < 0.5) {
      auth_game.auth_new(1, 2)
        .then(result => {
          if (!result) {
            Qmsg.error("人机验证失败，请重试");
            return false;
          } else {
            axsio();
          }
        });
    } else {
      axsio();
    }
  }
</script>