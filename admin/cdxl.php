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
          <div class="card-body">

            <div class="edit-avatar">
              <img src="http://q1.qlogo.cn/g?b=qq&nk=<?php include_once("./xuplwzxy/xydoc.php");
                                                      echo dg_e($arr[1]); ?>&s=100" alt="熙鹤" class="img-avatar" />
              <div class="avatar-divider"></div>
              <div class="edit-avatar-content">
                <br>
                <p class="m-0">博学而笃志,切问而近思,仁在其中矣</p>
              </div>
            </div>
            <hr>
            <form method="post" action="./call/callbo.php" class="site-form">
              <div class="form-group">
                <label for="nickname">Your Name</label>
                <input type="text" class="form-control" name="nickname" id="nickname" placeholder="输入大名" value="<?php include_once("./xuplwzxy/xydoc.php");
                                                                                                                  echo $arr[0]; ?>">
              </div>
              <div class="form-group">
                <label for="email">Your QQ number</label>
                <input type="text" class="form-control" name="qq" id="qq" placeholder="输入QQ" value="<?php include_once("./xuplwzxy/xydoc.php");
                                                                                                        echo dg_e($arr[1]); ?>">
              </div>
              <div class="form-group">
                <label for="remark">Your motto</label>
                <input type="text" class="form-control" name="grjj" id="text" placeholder="尊者过，不留签名" value="<?php include_once("./xuplwzxy/xydoc.php");
                                                                                                            echo $arr[2]; ?>">
              </div>
              <button type="submit" class="btn btn-primary">保 存</button>
            </form>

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