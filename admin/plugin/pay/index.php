<?php
require_once dirname(__DIR__, 3) . '/cofd/admin_guard.php';

include("set.php");
?>
<main class="lyear-layout-content">
  <div class="container-fluid">
    <div class="row">
      
  <div class="container-fluid">

                <div class="panel panel-primary">
                    <div class="panel-heading" role="tab" id="headingOne">
                    <h4 class="panel-title">
                    说明
                    </h4>
                    </div>
                    <div id="collapseOne" class="panel-collapse collapse in" role="tabpanel" aria-labelledby="headingOne">
                    <div class="panel-body">
            <ul>
                <li><span style="color:black">人生无常，心平气和吧</b></li>
            </ul>

                    </div>
                </div>
                
            </div>
            </div>
  <div class="col-md-12">
    <div class="card">
      <div class="list-group">
        <h4>
          <p class="list-group-item ">服务器信息</p>
        </h4>
        <p class="list-group-item">PHP 版本：<?php echo phpversion() ?> <?php if (ini_get('safe_mode')) {
                                                                        echo '线程安全';
                                                                      } else {
                                                                        echo '非线程安全';
                                                                      } ?></p>
        <p class="list-group-item">服务器软件：<?php echo $_SERVER['SERVER_SOFTWARE'] ?></p>
      </div>
    </div>
  </div>
</main>
</div>
</div>
</body>

</html>