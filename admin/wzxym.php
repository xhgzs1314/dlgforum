<?php
require_once dirname(__DIR__, 1) . '/cofd/admin_guard.php';

require('../cofd/common.php');
include("./set.php");
include("../cofd/locokie.php");
?>
<main class="lyear-layout-content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <ul class="nav nav-tabs page-tabs">
                        <li class="active"> <a href="#!">网站配置</a> </li>
                    </ul>
                    <div class="tab-content">
                        <div class="tab-pane active">

                            <form action="./call/callxywz.php" method="post" name="edit-form" class="edit-form">
                                <div class="form-group">
                                    <label class="btn-block" for="web_site_status">维护开关</label>
                                    <div class="example-box">
                                        <input class="form-control" type="text" id="web_site_icp" name="kg" value="<?php include_once("./xuplwzxy/ccywm.php");
                                                                                                                    echo dg_e($arr[0]) ?>" placeholder="请输入1或2">
                                        <small class="help-block">如果输入1则正常使用,如果输入2则站点维护,无法正常使用</small>
                                    </div>
									<div class="form-group">
									    <label class="btn-block" for="web_site_status">维护时间</label>
									    <div class="example-box">
									        <input class="form-control" type="text" id="web_site_time" name="bn" value="<?php include_once("./xuplwzxy/ccywm.php");
									                                                                                    echo dg_e($arr[1]) ?>" placeholder="预估维护时间，将显示给用户">
									        <small class="help-block">预估维护时间[单位:小时]</small>
									    </div>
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