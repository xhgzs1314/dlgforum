<?php
require_once dirname(__DIR__, 3) . '/cofd/admin_guard.php';

require('../../../cofd/common.php');
include("set.php");
include("cookie.php");
?>
<main class="lyear-layout-content">
    <div class="container-fluid">

        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <div class="alert alert-info" role="alert">祝您身体健康,万事如意</div>
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>订单号</th>
                                        <th>商品名称</th>
                                        <th>用户联系方式(id)</th>
										 <th>操作/修改</th>
                                    </tr>
                                </thead>
                                <tbody>
                                <tbody>
                                    <?php
                                        $sql = "SELECT * FROM shopsplist";
                                        $result = $conn->query($sql);
                                        if ($result->num_rows > 0) {
                                            while($row = $result->fetch_assoc()) {
                                                
                                             echo '<tr>
                <td> ' . $row["ddh"] . ' </td>
                <td>' . dg_e($row["ddname"]) . ' </td>
				    <td> ' . dg_e($row["lxfs"]) . ' </td>
                <td>
                <div class="btn-group">
                            <a class="btn btn-xs btn-default" href="callscdel.php?delkey=' . $row["ddh"] . '" title="删除" data-toggle="tooltip"><i class="mdi mdi-window-close"></i></a>
                </div>
                
            </tr>';
                                                
                                            }
                                           
                                        }

                                     
                                    ?>
                                </tbody>
                            </table>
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