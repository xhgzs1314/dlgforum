<?php
require_once dirname(__DIR__, 1) . '/cofd/admin_guard.php';

include("./set.php");
include("../cofd/locokie.php");
require('../setting.php');
?>

<main class="lyear-layout-content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <ul class="nav nav-tabs page-tabs">
                        <li class="active"> <a href="?s=mail">邮箱发送配置</a> </li>
                        <li class="active"> <a href="?s=simple">网站基础信息配置</a> </li>
                    </ul>
                    <?php
                    if (isset($_GET['s']) && $_GET['s'] == 'mail') {
                        require('./plugin/mail.php');
                    }elseif (isset($_GET['s']) && $_GET['s'] == 'simple') {
                        require('./plugin/simple.php');
                    }
                    ?>

                </div>
            </div>

        </div>

    </div>

</main>
</div>
</div>
</body>

</html>