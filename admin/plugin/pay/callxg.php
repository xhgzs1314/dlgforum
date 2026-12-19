<?php
require_once dirname(__DIR__, 3) . '/cofd/admin_guard.php';

header("Content-type:text/html;charset=utf-8");
require('../../../cofd/common.php');
include("set.php");
include("cookie.php");
$dellkey=$_GET['delkey'];
?>
    <main class="lyear-layout-content">
    <div class="container-fluid">
        
        <div class="row">
        <div class="col-md-12">
            <div class="card">
            <div class="card-body">

                
                
            <div class="tab-content">
                <div class="tab-pane active">
        <form action="callflname.php" method="POST" name="edit-form" class="edit-form">
		<input type="hidden" name="id" value="<?php echo htmlspecialchars($dellkey); ?>">  
                    <div class="form-group">
                    <label for="web_site_title">分类名</label>
                    <input class="form-control" type="text" id="web_site_title" name="name" value="" placeholder="请输入分类名" >
                    </div>
                    <div class="form-group">
                    <button type="submit" class="btn btn-primary m-r-5">确 定</button>
                    <button type="button" class="btn btn-default" onclick="javascript:history.back(-1);return false;">返 回</button>
                    </div>
                </form>
                </div>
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
   
