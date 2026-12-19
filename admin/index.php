<?php
require_once dirname(__DIR__, 1) . '/cofd/admin_guard.php';

include("./set.php");
include("../cofd/locokie.php");
include('../setting.php');
$filegetcontent = file_get_contents("../Readme.md");

?>
<main class="lyear-layout-content">
  <div class="container-fluid">
    <div class="row">
      <div class="col-sm-6 col-lg-3">
        <div class="card bg-purple">
          <div class="card-body clearfix">
            <div class="pull-right">
              <p class="h6 text-white m-t-0">程序版本</p>
              <p class="h3 text-white m-b-0 fa-1-5x"><?php echo $version_array['version'];?></p>
            </div>
            <div class="pull-left"> <span class="img-avatar img-avatar-48 bg-translucent"><i class="mdi mdi-sync fa-1-5x"></i></span> </div>
          </div>
        </div>
      </div>
	  <div class="col-sm-6 col-lg-3">
	    <div class="card bg-primary">
	      <div class="card-body clearfix">
	        <div class="pull-right">
	          <p class="h6 text-white m-t-0">追光者</p>
	          <p class="h3 text-white m-b-0 fa-1-5x">终将光芒万丈</p>
	        </div>
	        <div class="pull-left"> <span class="img-avatar img-avatar-48 bg-translucent"><i class="mdi mdi-sync fa-1-5x"></i></span> </div>
	      </div>
	    </div>
	  </div>
    </div>
  </div>
 
			<div class="container-fluid">
			<div class="panel panel-primary">
			        <div class="panel-heading" role="tab" id="headingOne">
			        <h4 class="panel-title">
			        程序·公告
			        </h4>
			        </div>
			        <div id="collapseOne" class="panel-collapse collapse in" role="tabpanel" aria-labelledby="headingOne">
			        <div class="panel-body">   			   
精简版！<br>
<?php
echo nl2br($filegetcontent);
?>
										
									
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
</body>
</html>