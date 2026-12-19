<?php
require_once dirname(__DIR__, 3) . '/cofd/admin_guard.php';

header("Content-type:text/html;charset=utf-8");
require('../../../cofd/common.php');
include("set.php");
include("cookie.php");
$dellkey=$_GET['delkey'];
?>
 <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/layui-src@latest/dist/css/layui.css">  
 <script src="https://cdn.jsdelivr.net/npm/layui-src@latest/dist/layui.all.js"></script>  
 <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script> 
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
                                        <th>商品名</th>
										  <th>商品介绍</th>
										    <th>商品价格</th>
										 <th>操作/修改</th>
                                    </tr>
                                </thead>
                                <tbody>
                                <tbody>
                                    <?php
                                      $stmt = $conn->prepare("SELECT * FROM shop WHERE flid = ?");  
                                      $stmt->bind_param("s", $dellkey); 
                                      $stmt->execute();  
                                      $result = $stmt->get_result();  
                                      while ($row = $result->fetch_assoc()) {                                   
                                             echo '<tr>
                <td> ' . $row["spname"] . ' </td>
				  <td> ' . $row["spjs"] . ' </td>
				    <td> ' . $row["spprice"] . ' </td>
                <td>
                <div class="btn-group">
				  <a class="btn btn-xs btn-default" href="kami.php?delkey=' . $row["spkm"] . '&mno=gl'  .'" title="卡密及管理" data-toggle="tooltip"><i class="mdi mdi-lock"></i></a>
                            <a class="btn btn-xs btn-default" href="callscdel4.php?delkey=' . $row["spkm"] .'&delkeym='. $row['flid'] .'" title="删除" data-toggle="tooltip"><i class="mdi mdi-window-close"></i></a>
							
							                
                </div>
                
            </tr>';
                                                
                                            }
                                           
                                    

                                     
                                    ?>
                                </tbody>
                            </table>
                        </div>

                    </div>
                </div>
            </div>
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <ul class="nav nav-tabs page-tabs">
                        <li class="active"> <a href="#">添加商品</a> </li>
                    </ul>
                    <div class="tab-content">
                        <div class="tab-pane active">

                          <form action="callallsp.php?dellkey=<?php echo htmlspecialchars($dellkey); ?>" method="post" name="edit-form" class="edit-form">
                                <div class="form-group">
                                    <label for="yzfym">商品Name</label>
                                    <input class="form-control" type="text" id="named" name="named" value="" placeholder="商品Name">
                                
                                </div>
                                
                                <div class="form-group">
                                    <label for="web_site_description">商品介绍</label>
                                    <textarea class="form-control" id="jsd" rows="1" name="jsd" placeholder="商品介绍"></textarea>
                
                                </div>
                                
                              <div class="form-group">  
                                  <label for="web_site_copyright">商品价格</label>  
                                  <textarea class="form-control" id="priced" name="priced" rows="1" placeholder="商品价格"></textarea>  
                              </div>
                                
                            
                                    <div class="form-group">
                                        <button id="gxdm" type="submit" class="btn btn-primary m-r-5">添 加</button>
										</form>
                                    </div>
									
                

                        </div>
                    </div>

                </div>
            </div>

        </div>

    </div>

</main>
</div>
</div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>  
</body>

        </div>

    </div>
	
</main>

