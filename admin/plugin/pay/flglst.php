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
                                        <th>分类名</th>
										 <th>操作/修改</th>
                                    </tr>
                                </thead>
                                <tbody>
                                <tbody>
                                    <?php
                                        $sql = "SELECT * FROM shopspfllist";
                                        $result = $conn->query($sql);
                                        if ($result->num_rows > 0) {
                                            while($row = $result->fetch_assoc()) {
                                                
                                             echo '<tr>
                <td> ' . dg_e($row["flm"]) . ' </td>
                <td>
                <div class="btn-group">
				  <a class="btn btn-xs btn-default" href="fsshopd.php?delkey=' . $row["flkey"] . '" title="分类附属商品" data-toggle="tooltip"><i class="mdi mdi-shopping"></i></a>
				  <a class="btn btn-xs btn-default" href="callxg.php?delkey=' . $row["id"] . '" title="编辑" data-toggle="tooltip"><i class="mdi mdi-pencil"></i></a>
                            <a class="btn btn-xs btn-default" href="callscdel2.php?delkey=' . $row["id"] . '" title="删除" data-toggle="tooltip"><i class="mdi mdi-window-close"></i></a>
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
<!--End 页面主要内容-->
</div>
</div>

</body>

</html>