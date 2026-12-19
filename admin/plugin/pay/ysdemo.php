<?php
require_once dirname(__DIR__, 3) . '/cofd/admin_guard.php';

require('set.php');
require('./cookie.php');
?>
<main class="lyear-layout-content">
    <div class="container-fluid">
<div class="bg-light lter b-b wrapper-md hidden-print" style=" background: #F6FAFD;">
  <h1 class="m-n font-thin h3">支付演示</h1>
</div>
<div class="wrapper-md control">
	<div class="row">
	<div class="col-xs-12 col-sm-10 col-md-8 col-lg-12 center-block" style="float: none;">
		<div class="alert alert-info text-df">
		<p>By.熙鹤</p>
		<p>接口默认为自备接口</p>
	</div>
	<div class="panel panel-default">
		<!--<div class="panel-heading font-bold">-->
		<!--	<i class="fa fa-cny"></i>&nbsp;支付演示-->
		<!--</div>-->
		 <form method="post" action="epayapi.php" class="form-horizontal devform">
		<div class="panel-body">
			<div class="form-group">
				<label class="col-sm-1 control-label">接口选择</label>
				<div class="radio">
				 <label><input type="radio"   name="type2" value="gfjk" checked="">自备接口</label>&nbsp; 
				</div>
			</div>
				<div class="form-group">
					<label class="col-sm-1 control-label">订单号</label>
					<div class="col-sm-5">
						<input class="form-control" type="text" name="rmoney" value="<?php echo date("YmdHis").mt_rand(100,999); ?>" readonly="">
					</div>
				</div>
				<div class="form-group">
					<label class="col-sm-1 control-label">充值金额</label>
					<div class="col-sm-5">
						<input class="form-control" type="text" name="money" value="" autocomplete="off">
					</div>
				</div>
				<div class="form-group">
					<label class="col-sm-1 control-label">支付方式</label>
					<div class="col-sm-5">
						<div class="radio">
												 <label><input type="radio" name="type" value="alipay" checked="">支付宝</label>&nbsp; <label><input type="radio" name="type" value="qqpay">QQ钱包</label>&nbsp;<label><input type="radio" name="type" value="wxpay">微信支付</label>&nbsp; <label><input type="radio" name="type" value="ustd">USTD</label>&nbsp;

												</div>
					</div>
				</div>
			
				<div class="form-group">
				    <label class="col-sm-1 control-label"></label>
				  <div class="col-sm-5"><input type="submit" id="submit" value="充值" style="border-radius: 5px; border: none; padding-right: 12px; padding-left: 12px; padding: 10px 16px; width: 105px;    background-color: #1F7FE2;height: 38px;" class="btn btn-success form-control"/><br/>
				 </div>
				</div>
			</form>
		</div>
	</div>
	</div>
	</div>
</div>
    </div>
  </div>

  <!-- / content -->

  <!-- footer -->
  <footer id="footer" class="app-footer" role="footer">
        <div class="wrapper b-t bg-light">
    </div>
  </footer>
  <!-- / footer -->

</div>

    </div>

</main>
