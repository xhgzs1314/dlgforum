var nowmoney = sessionStorage.getItem('money');
var moneycut = sessionStorage.getItem('moneycut');
var categorySelect = document.getElementById('category-select');
var sessoidu = sessionStorage.getItem('user');
const now = new Date();
const formattedDate = (
    now.getFullYear().toString().padStart(4, '0') +
    (now.getMonth() + 1).toString().padStart(2, '0') + 
    now.getDate().toString().padStart(2, '0') +
    now.getHours().toString().padStart(2, '0') +
    now.getMinutes().toString().padStart(2, '0') +
    now.getSeconds().toString().padStart(2, '0')
);
const randomNumber = Math.floor(Math.random() * 900) + 100;
const dateresult = formattedDate + randomNumber.toString().padStart(3, '0');
document.addEventListener('DOMContentLoaded', function() {
    var container = document.querySelector('.container');
    function fetchProducts(flid) {
      layer.load(2); 
      var xhr = new XMLHttpRequest();
      xhr.open('GET', 'getshop.php?flid='+flid, true);
      xhr.onload = function() {
        if (this.status == 200) {
          var products = JSON.parse(this.responseText);
          container.innerHTML = ''; 
          products.forEach(function(product) {
            var productCard = document.createElement('div');
            productCard.className = 'product-card';
            productCard.innerHTML = `
              <h2>${product.name}</h2>
              <p>${product.description}</p>
              <p class="price">${product.price * moneycut}穗币/${product.price*moneycut/ 1000}人民币</p>
              <button class="button" data-price="${product.price * moneycut}" data-id="${product.ht}" data-sname="${product.name}" data-param="${product.param}">购买</button>
            `;
            container.appendChild(productCard);
            layer.closeAll('loading');
            var buyButton = productCard.querySelector('.button');
            buyButton.addEventListener('click', function() {
              purchaseProduct(this.dataset.id, this.dataset.price,this.dataset.sname,this.dataset.param);
            });
          });
        }else{
          layer.msg('网络错误，请刷新页面重试', {icon: 0, shade: 0.3});
          layer.closeAll('loading');
        }
      };
      xhr.send();
      layer.closeAll('loading');
    }
  
     categorySelect.addEventListener('change', function() {
      var selectedFlid = this.value;
      fetchProducts(selectedFlid);
  });
  // Auto-load the first available category so the shop is not blank on entry
  if (categorySelect && categorySelect.options.length > 1) {
    categorySelect.selectedIndex = 1;
    fetchProducts(categorySelect.value);
  }
});

  function purchaseProduct(productId, price,sname,param) {
      var modalContent = '<div class="modal-container">' +
          '<div class="title-bar">' +
          '<span class="title">选择支付方式</span>' +
          '<span class="close-btn" onclick="layer.closeAll();">×</span>' +
          '</div>' +
          '<button class="pay-btn wechat-btn" data-type="wxpay">微信支付</button>' +
          '<button class="pay-btn alipay-btn" data-type="alipay">支付宝支付</button>' +
          '<button class="pay-btn qqpay-btn" data-type="qqpay">QQ支付</button>' +
          '<button class="pay-btn suicoin-btn" data-type="suicoin">穗币支付(不支持发卡商品)</button>' +
          '</div>';
          layer.open({
            type: 1,
            skin: 'custom-modal', 
            title: false, 
            closeBtn: false, 
            shadeClose: true,
            area: ['600px', 'auto'],
            content: modalContent,
            success: function(layero){
              var payButtons = layero.find('.pay-btn');
              payButtons.on('click', function(){
                  var paymentType = $(this).data('type');
                    purchaseAction(productId, price, paymentType,sname,param);
                    layer.closeAll();
                });
                layero.find('.close-btn').on('click', function(){
                    layer.closeAll();
                });
            }
        });
}
function purchaseAction(productId, price, paymentType,sname,param) {
  pay_href = '/pay/epayapi.php?price='+price+'&type='+paymentType+'&sname='+sname+'&rmoney='+dateresult+'&param='+param+'|'+sessoidu;  
  if (paymentType == 'wxpay') {
        window.location.href = pay_href;
    } else if (paymentType == 'alipay') {
      window.location.href = pay_href;
    } else if (paymentType == 'qqpay') {
      window.location.href = pay_href;
    }else if(paymentType == 'suicoin'){
      if(productId === ''){
        layer.msg('此商品不支持穗币支付', {icon: 0, shade: 0.3});
      }else{
        payfor_conis(productId,price);
      }
  }
}
function payfor_conis(productId,price){
  layui.use(['layer'], function(){
    var layer = layui.layer;
    layer.load(2); 
fetch('money.php?price='+price+'&nmoney='+nowmoney, {
    method: 'GET',
    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
  }).then(response => {
    if (response.ok) {
        layer.closeAll('loading');
        layer.msg('付款成功!请不要着急刷新页面先', {icon: 1, shade: 0.3});
        setTimeout(function() {
          pay_ok(productId);
      }, 3800);
    } else {
        throw new Error('网络响应错误，状态码：' + response.status);
    }
})
.catch(error => {
    if (error.message.includes('400')) {
      layer.closeAll('loading');
        layer.msg('穗币不足，请充值', {icon: 0, shade: 0.3});
    } else {
        layer.msg('请求失败：' + error.message);
    }
});
});
}
function pay_ok(htcs){
  if(htcs == 'changename'){
    change_name();
  }else{
    layer.msg('商品参数配置有误，请联系管理员', {icon: 0, shade: 0.2});
    setTimeout(function() {
      location.reload();
  }, 1500);
  }
}
function change_name(){
  var userid = sessionStorage.getItem('user');
  layer.prompt({
    title: '更改名字',
    formType: 2
}, function (signn, index) {
    if (signn === '') {
        Qmsg.error('新的名字不能为空');
        return false;
    }
    layer.close(index);
    fetch('changename.php?newname='+signn+'&userid='+userid, {
      method: 'GET',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
    }).then(response => {
      if (response.ok) {
          sessionStorage.setItem('user_nm', signn);
          layer.msg('名字更改成功，请刷新页面查看', {icon: 1, shade: 0.3});
      } else {
          throw new Error('网络响应错误，状态码：' + response.status);
      }
  })
  .catch(error => {
      if (error.message.includes('400')) {
          layer.msg('名字更改失败，请联系管理员');
      } else {
          layer.msg('请求失败：' + error.message);
      }
  });
  });
    
}