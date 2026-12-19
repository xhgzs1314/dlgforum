<?php
/**
 * 编辑角色（G-01）：名称 / 颜色 / 排序
 */
require_once dirname(__DIR__, 1) . '/cofd/admin_guard.php';
dg_require_admin_perm('admin.roles');

require('set.php');
include("../cofd/locokie.php");
require("../cofd/common.php");

$rid = isset($_GET['skey']) ? (int)$_GET['skey'] : 0;
if ($rid <= 0) {
    echo "<script>alert('缺少参数');location='rolelist.php';</script>";
    exit;
}
$stmt = $conn->prepare("SELECT * FROM role WHERE id = ? LIMIT 1");
$stmt->bind_param('i', $rid);
$stmt->execute();
$role = $stmt->get_result()->fetch_assoc();
$stmt->close();
if (!$role) {
    echo "<script>alert('没有找到该角色');location='rolelist.php';</script>";
    exit;
}
?>
<link rel="stylesheet" href="../ast/notice2.css" media="all">
<main class="lyear-layout-content">
  <div class="container-fluid">
    <div class="row">
      <div class="col-md-6 col-md-offset-3">
        <div class="card">
          <div class="card-body">
            <div class="alert alert-info" role="alert">编辑角色：<?php echo dg_e($role['name']); ?>（slug <?php echo dg_e($role['slug']); ?> 固定不可改）</div>
            <form action="./call/callroleupdate.php?id=<?php echo (int)$role['id']; ?>" method="post" class="edit-form">
              <div class="form-group">
                <label>角色名称</label>
                <input class="form-control" type="text" name="name" value="<?php echo dg_e($role['name']); ?>" required>
              </div>
              <div class="form-group">
                <label>身份颜色（#十六进制，留空为无色）</label>
                <input class="form-control" type="text" name="color" value="<?php echo dg_e((string)$role['color']); ?>" placeholder="#5865F2">
              </div>
              <div class="form-group">
                <label>排序（小在前）</label>
                <input class="form-control" type="number" name="position" value="<?php echo (int)$role['position']; ?>">
              </div>
              <div class="form-group">
                <label>
                  <input type="checkbox" name="is_default" value="1"<?php echo !empty($role['is_default']) ? ' checked' : ''; ?>>
                  设为默认角色（所有成员自动持有；保留一个默认角色以保证基线授权）
                </label>
              </div>
              <div class="form-group">
                <button type="submit" class="btn btn-primary m-r-5">确 定</button>
                <a class="btn btn-default" href="rolelist.php">返 回</a>
              </div>
            </form>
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
