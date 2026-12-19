<?php
require_once dirname(__DIR__, 3) . '/cofd/admin_guard.php';

require 'set.php';
include_once("./ccywm.php");
require('../../../cofd/functions.php');
$web = encrypt($arr[0],'D',DG_PAY_KEY);
$id_y = encrypt($arr[1],'D',DG_PAY_KEY);
$key_y = encrypt($arr[2],'D',DG_PAY_KEY);
?>
<main class="lyear-layout-content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <ul class="nav nav-tabs page-tabs">
                        <li class="active"> <a href="#">Pay配置</a> </li>
                    </ul>
                    <div class="tab-content">
                        <div class="tab-pane active">

                            <form action="callxywz.php" method="post" name="edit-form" class="edit-form">
                                <div class="form-group">
                                    <label for="yzfym">易支付网站域名</label>
                                    <input class="form-control" type="text" id="yzfym" name="title" value="<?php 
                                                                                                                    echo dg_e($web) ?>" placeholder="易支付网站域名">
                                
                                </div>
                                
                                <div class="form-group">
                                    <label for="web_site_description">易支付ID</label>
                                    <textarea class="form-control" id="yzfid" rows="1" name="zygg" placeholder="易支付商户ID"><?php  echo dg_e($id_y); ?></textarea>
                
                                </div>
                                
                              <div class="form-group">  
                                  <label for="web_site_copyright">易支付Key</label>  
                                  <textarea class="form-control" id="yzfkey" name="copyright" rows="1" placeholder="易支付商户Key"><?php echo dg_e($key_y); ?></textarea>  
                              </div>
                                
                            
                                    <div class="form-group">
                                        <button type="submit" class="btn btn-primary m-r-5">保 存</button>
                                    </div>
									
                            </form>

                        </div>
                    </div>

                </div>
            </div>

        </div>

    </div>

</main>
</div>
</div>
</body>

</html>