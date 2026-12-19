<?php
require_once dirname(__DIR__, 1) . '/cofd/admin_guard.php';

require('../cofd/common.php');
include("./set.php");
include("../cofd/locokie.php");
$jsonString = file_get_contents('../api/config.json');
$configData = json_decode($jsonString, true);
?>
<main class="lyear-layout-content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <ul class="nav nav-tabs page-tabs">
                        <li class="active"> <a href="">聊天室配置</a> </li>
                    </ul>
                    <div class="tab-content">
                        <div class="tab-pane active">

                            <form action="./call/calllts.php" method="post" name="edit-form" class="edit-form">
                                <div class="form-group">
                                    <label class="btn-block" for="web_site_status">发言频率</label>
                                    <div class="example-box">
                                        <input class="form-control" type="text" id="web_site_icp" name="kg" value="<?php
                                                                                                                    echo dg_e($configData[0]/1000) ?>" placeholder="3">
                                        <small class="help-block">发言频率-秒</small>
                                    </div>
									<div class="form-group">
									    <label class="btn-block" for="web_site_status">公告</label>
									    <div class="example-box">
									        <input class="form-control" type="text" id="web_site_time" name="bn" value="<?php 
									                                                                                    echo dg_e($configData[1]) ?>" placeholder="善语结善缘，恶语伤人心">
									        <small class="help-block">聊天室公告</small>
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