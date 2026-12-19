<?php
/**
 * 编辑自动审核规则（G-03）
 */
require_once dirname(__DIR__, 1) . '/cofd/admin_guard.php';
dg_require_admin_perm('admin.settings');

require('set.php');
include("../cofd/locokie.php");
require("../cofd/common.php");

$id = isset($_GET['skey']) ? (int)$_GET['skey'] : 0;
$stmt = $conn->prepare("SELECT * FROM automod_rule WHERE id = ? LIMIT 1");
if (!$stmt) {
    echo "<script>alert('请先执行数据库迁移');location='automod.php';</script>";
    exit;
}
$stmt->bind_param('i', $id);
$stmt->execute();
$rule = $stmt->get_result()->fetch_assoc();
$stmt->close();
if (!$rule) {
    echo "<script>alert('规则不存在');location='automod.php';</script>";
    exit;
}
$types = dg_automod_types();
$scopes = dg_automod_scopes();
$actions = dg_automod_actions();
?>
<link rel="stylesheet" href="../ast/notice2.css" media="all">
<main class="lyear-layout-content">
  <div class="container-fluid">
    <div class="row">
      <div class="col-lg-8">
        <div class="card">
          <div class="card-body">
            <div class="alert alert-info" role="alert">编辑审核规则 · #<?php echo (int)$rule['id']; ?></div>
            <form action="./call/callautomodupdate.php" method="post" class="edit-form">
              <input type="hidden" name="id" value="<?php echo (int)$rule['id']; ?>">
              <div class="form-group">
                <label>规则名称</label>
                <input class="form-control" type="text" name="name" value="<?php echo dg_e($rule['name']); ?>" required>
              </div>
              <div class="row">
                <div class="col-md-4">
                  <div class="form-group">
                    <label>类型</label>
                    <select class="form-control" name="type">
                      <?php foreach ($types as $k => $v): ?>
                        <option value="<?php echo dg_e($k); ?>"<?php echo $rule['type'] === $k ? ' selected' : ''; ?>><?php echo dg_e($v); ?></option>
                      <?php endforeach; ?>
                    </select>
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="form-group">
                    <label>作用范围</label>
                    <select class="form-control" name="scope">
                      <?php foreach ($scopes as $k => $v): ?>
                        <option value="<?php echo dg_e($k); ?>"<?php echo $rule['scope'] === $k ? ' selected' : ''; ?>><?php echo dg_e($v); ?></option>
                      <?php endforeach; ?>
                    </select>
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="form-group">
                    <label>处置动作</label>
                    <select class="form-control" name="action">
                      <?php foreach ($actions as $k => $v): ?>
                        <option value="<?php echo dg_e($k); ?>"<?php echo $rule['action'] === $k ? ' selected' : ''; ?>><?php echo dg_e($v); ?></option>
                      <?php endforeach; ?>
                    </select>
                  </div>
                </div>
              </div>
              <div class="form-group">
                <label>匹配内容</label>
                <textarea class="form-control" name="pattern" rows="4"><?php echo dg_e($rule['pattern']); ?></textarea>
              </div>
              <div class="row">
                <div class="col-md-4">
                  <div class="form-group">
                    <label>替换文本</label>
                    <input class="form-control" type="text" name="replacement" value="<?php echo dg_e($rule['replacement']); ?>">
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="form-group">
                    <label>禁言分钟</label>
                    <input class="form-control" type="number" min="1" max="525600" name="duration_minutes" value="<?php echo (int)$rule['duration_minutes']; ?>">
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="form-group">
                    <label>状态</label>
                    <select class="form-control" name="enabled">
                      <option value="1"<?php echo !empty($rule['enabled']) ? ' selected' : ''; ?>>启用</option>
                      <option value="0"<?php echo empty($rule['enabled']) ? ' selected' : ''; ?>>停用</option>
                    </select>
                  </div>
                </div>
              </div>
              <div class="form-group">
                <button type="submit" class="btn btn-primary m-r-5">保存规则</button>
                <a class="btn btn-default" href="automod.php">返 回</a>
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
