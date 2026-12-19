<?php
/**
 * 角色权限矩阵（G-01）：单个角色的全局权限勾选
 * 保存 = 重置该角色的 permission 行为当前勾选集合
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

$granted = array();
$pstmt = $conn->prepare("SELECT perm_key FROM permission WHERE role_id = ? AND allowed = 1");
$pstmt->bind_param('i', $rid);
$pstmt->execute();
$res = $pstmt->get_result();
while ($r = $res->fetch_assoc()) {
    $granted[$r['perm_key']] = true;
}
$pstmt->close();
$catalog = dg_perm_catalog();
?>
<link rel="stylesheet" href="../ast/notice2.css" media="all">
<main class="lyear-layout-content">
  <div class="container-fluid">
    <div class="row">
      <div class="col-md-8 col-md-offset-2">
        <div class="card">
          <div class="card-body">
            <div class="alert alert-info" role="alert">
              角色权限矩阵 · <b><?php echo dg_e($role['name']); ?></b>
              （<?php echo dg_e($role['slug']); ?><?php echo !empty($role['is_default']) ? ' · 默认角色，人人持有' : ''; ?>）
            </div>
            <?php if ($role['slug'] === 'admin'): ?>
              <div class="alert alert-warning" role="alert">
                「管理员」为后台隐式超管角色：后台会话默认拥有全部权限；此矩阵仅影响<b>前台用户</b>被授予该角色时的能力（admin.* 对前台用户始终无效）。
              </div>
            <?php endif; ?>
            <form action="./call/callroleperm.php" method="post" class="edit-form">
              <input type="hidden" name="role_id" value="<?php echo (int)$role['id']; ?>">
              <table class="table table-bordered">
                <thead>
                  <tr>
                    <th>权限项</th>
                    <th style="width:110px">键名</th>
                    <th style="width:90px;text-align:center">授予</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($catalog as $key => $label): ?>
                    <tr>
                      <td><?php echo dg_e($label); ?></td>
                      <td><code><?php echo dg_e($key); ?></code></td>
                      <td style="text-align:center">
                        <input type="checkbox" name="perms[]" value="<?php echo dg_e($key); ?>"<?php echo isset($granted[$key]) ? ' checked' : ''; ?>>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
              <div class="form-group">
                <button type="submit" class="btn btn-primary m-r-5">保存权限矩阵</button>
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
