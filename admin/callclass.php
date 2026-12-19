<?php
/**
 * 编辑分类/板块（IA-01）：按 id 读取行并渲染完整编辑表单
 */
require_once dirname(__DIR__, 1) . '/cofd/admin_guard.php';
dg_require_admin_perm('admin.boards');

require('set.php');
include("../cofd/locokie.php");
require("../cofd/common.php");

$id = isset($_GET['delkey']) ? trim((string)$_GET['delkey']) : '';
if ($id === '') {
    echo "<script>alert('缺少参数');location='classlist.php';</script>";
    exit;
}
$stmt = $conn->prepare("SELECT * FROM post_class WHERE id = ? LIMIT 1");
$stmt->bind_param('s', $id);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();
$stmt->close();
if (!$row) {
    echo "<script>alert('没有找到该条目');location='classlist.php';</script>";
    exit;
}
$supportsTree = dg_post_class_supports_tree($conn);
$row['type'] = isset($row['type']) ? (string)$row['type'] : 'board';
$row['parent_id'] = isset($row['parent_id']) ? (string)$row['parent_id'] : '';
$row['slug'] = isset($row['slug']) ? (string)$row['slug'] : '';
$row['position'] = (int)($row['position'] ?? 0);
$isCat = $supportsTree && $row['type'] === 'category';

$cats = array();
if ($supportsTree) {
    $s2 = $conn->prepare("SELECT id, names FROM post_class WHERE type = 'category' AND id <> ? ORDER BY position ASC, names ASC");
    $s2->bind_param('s', $id);
    $s2->execute();
    $res = $s2->get_result();
    while ($r = $res->fetch_assoc()) { $cats[] = $r; }
    $s2->close();
}
?>
<style>
.custom-form-group { position: relative; margin-bottom: 20px; }
.custom-form-group .form-control { padding: 10px 15px; font-size: 1em; color: #fff; background: #222; border: none; border-radius: 8px; outline: none; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); }
.custom-form-group label { font-size: 1.2em; color: #09c; cursor: pointer; }
.custom-form-group label:hover { color: #7df; }
</style>
<main class="lyear-layout-content">
  <div class="container-fluid">
    <div class="row">
      <div class="col-md-12">
        <div class="card">
          <div class="card-body">
            <div class="alert alert-info" role="alert">
              编辑<?php echo $isCat ? '分类' : '板块'; ?>：<?php echo dg_e($row['names']); ?>
              （ID <?php echo dg_e($row['id']); ?>）
            </div>
            <form action="callclassupdate.php?id=<?php echo dg_e($row['id']); ?>" method="post" name="edit-form" class="edit-form">
              <div class="form-group">
                <label>名称</label>
                <input class="form-control" type="text" name="name" value="<?php echo dg_e($row['names']); ?>" required>
              </div>
              <?php if (!$isCat): ?>
              <div class="form-group">
                <label>所属分类</label>
                <select class="form-control" name="parent_id">
                  <option value="">（顶级，不归组）</option>
                  <?php foreach ($cats as $cat): ?>
                    <option value="<?php echo dg_e($cat['id']); ?>"<?php echo $cat['id'] === $row['parent_id'] ? ' selected' : ''; ?>><?php echo dg_e($cat['names']); ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="form-group">
                <label>slug（前台链接 /user/c/&lt;slug&gt;，留空自动以 ID 兜底）</label>
                <input class="form-control" type="text" name="slug" value="<?php echo dg_e($row['slug']); ?>" placeholder="小写字母、数字、连字符">
              </div>
              <?php else: ?>
              <input type="hidden" name="parent_id" value="">
              <input type="hidden" name="slug" value="<?php echo dg_e($row['slug']); ?>">
              <?php endif; ?>
              <div class="form-group">
                <label>介绍</label>
                <textarea class="form-control" rows="2" name="jl" placeholder="请输入新的介绍"><?php echo dg_e($row['describeion']); ?></textarea>
              </div>
              <?php if (!$isCat): ?>
              <div class="form-group">
                <label>等级限制（0 为不限制）</label>
                <input class="form-control" type="number" name="jld" value="<?php echo (int)$row['levels']; ?>" min="0">
              </div>
              <?php else: ?>
              <input type="hidden" name="jld" value="0">
              <?php endif; ?>
              <div class="form-group">
                <label>排序（小在前）</label>
                <input class="form-control" type="number" name="position" value="<?php echo (int)$row['position']; ?>">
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
</main>
</div>
</div>
</body>
</html>
