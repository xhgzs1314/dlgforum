<?php
/**
 * L-02：内容审核工作台（帖子 / 评论 / 举报 / 附件 四队列 + 批量处置）
 */
require_once dirname(__DIR__, 1) . '/cofd/admin_guard.php';
dg_require_admin_perm('admin.posts');

include("./set.php");
include("../cofd/locokie.php");
require("../cofd/common.php");

$tab = isset($_GET['tab']) ? trim((string)$_GET['tab']) : 'post';
if (!isset(dg_moderation_tabs()[$tab])) {
    $tab = 'post';
}
$statusOptions = dg_moderation_status_options($tab);
$status = isset($_GET['status']) ? trim((string)$_GET['status']) : 'pending';
if (!isset($statusOptions[$status])) {
    $status = 'pending';
}
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$perPage = 20;
$total = 0;
$rows = dg_moderation_rows($conn, $tab, $status, $page, $perPage, $total);
$pages = max(1, (int)ceil($total / $perPage));
$actions = dg_moderation_actions($tab);
$done = isset($_GET['done']) ? (int)$_GET['done'] : 0;
$fail = isset($_GET['fail']) ? (int)$_GET['fail'] : 0;
function mod_q($key, $value)
{
    return $key . '=' . rawurlencode((string)$value);
}
?>
<main class="lyear-layout-content">
  <div class="container-fluid">
    <div class="page-header">
      <h4>内容审核工作台</h4>
      <p class="text-muted">统一处理待审帖子、评论、举报与附件；批量操作会逐条写入审计日志。</p>
    </div>
    <?php if ($done || $fail): ?>
    <div class="alert alert-<?php echo $fail ? 'warning' : 'success'; ?>">
      已处理 <?php echo $done; ?> 条<?php if ($fail): ?>，失败 <?php echo $fail; ?> 条<?php endif; ?>。
    </div>
    <?php endif; ?>
    <ul class="nav nav-tabs" role="tablist">
      <?php foreach (dg_moderation_tabs() as $key => $label): ?>
      <li class="nav-item">
        <?php $tabOptions = dg_moderation_status_options($key); $firstStatus = array_keys($tabOptions)[0]; ?>
        <a class="nav-link<?php echo $key === $tab ? ' active' : ''; ?>" href="moderation.php?<?php echo mod_q('tab', $key); ?>&<?php echo mod_q('status', $firstStatus); ?>"><?php echo dg_e($label); ?></a>
      </li>
      <?php endforeach; ?>
    </ul>
    <div class="card">
      <div class="card-body">
        <form class="form-inline mb-3" method="get" action="moderation.php">
          <input type="hidden" name="tab" value="<?php echo dg_e($tab); ?>">
          <label class="mr-2" for="mod-status">状态</label>
          <select class="form-control mr-2" id="mod-status" name="status" onchange="this.form.submit()">
            <?php foreach ($statusOptions as $key => $label): ?>
            <option value="<?php echo dg_e($key); ?>"<?php echo $key === $status ? ' selected' : ''; ?>><?php echo dg_e($label); ?></option>
            <?php endforeach; ?>
          </select>
          <span class="text-muted">共 <?php echo (int)$total; ?> 条</span>
        </form>
        <form method="post" action="./call/callmoderate.php" onsubmit="return confirm('确认对所选内容执行批量操作？');">
          <input type="hidden" name="tab" value="<?php echo dg_e($tab); ?>">
          <input type="hidden" name="status" value="<?php echo dg_e($status); ?>">
          <div class="form-inline mb-2">
            <select class="form-control mr-2" name="action">
              <?php foreach ($actions as $key => $label): ?>
              <option value="<?php echo dg_e($key); ?>"><?php echo dg_e($label); ?></option>
              <?php endforeach; ?>
            </select>
            <button class="btn btn-primary" type="submit">批量执行</button>
            <span class="ml-3 text-muted">勾选后可一次处理多条</span>
          </div>
          <div class="table-responsive">
            <table class="table table-bordered table-hover">
              <thead>
                <tr>
                  <th style="width:36px"><input type="checkbox" id="mod-all" aria-label="全选"></th>
                  <th>ID</th>
                  <th>内容</th>
                  <th>提交者</th>
                  <th>状态</th>
                  <th>时间</th>
                </tr>
              </thead>
              <tbody>
                <?php if (!count($rows)): ?>
                <tr><td colspan="6" class="text-center text-muted">当前队列暂无内容</td></tr>
                <?php else: ?>
                <?php foreach ($rows as $r): ?>
                <tr>
                  <td><input type="checkbox" name="ids[]" value="<?php echo dg_e($r['id']); ?>" aria-label="选择 <?php echo dg_e($r['id']); ?>"></td>
                  <td><?php echo dg_e($r['id']); ?></td>
                  <td>
                    <?php echo dg_e(mb_substr(strip_tags((string)($r['title'] ?? '')), 0, 80)); ?>
                    <?php if ($tab === 'report'): ?>
                      <br><small class="text-muted">目标：<?php echo dg_e($r['target_type']); ?> #<?php echo dg_e($r['target_id']); ?></small>
                    <?php endif; ?>
                    <?php if ($tab === 'attachment'): ?>
                      <br><small class="text-muted"><?php echo dg_e($r['path']); ?></small>
                    <?php endif; ?>
                  </td>
                  <td><?php echo dg_e($r['author'] ?: ($r['author_id'] ?: '匿名')); ?></td>
                  <td><span class="badge badge-info"><?php echo dg_e($r['status']); ?></span></td>
                  <td><?php echo dg_e($r['created_at'] ?: ''); ?></td>
                </tr>
                <?php endforeach; ?>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </form>
        <?php if ($pages > 1): ?>
        <nav>
          <ul class="pagination">
            <?php for ($p = 1; $p <= $pages && $p <= 200; $p++): ?>
            <li class="page-item<?php echo $p === $page ? ' active' : ''; ?>">
              <a class="page-link" href="moderation.php?<?php echo mod_q('tab', $tab); ?>&<?php echo mod_q('status', $status); ?>&<?php echo mod_q('page', $p); ?>"><?php echo $p; ?></a>
            </li>
            <?php endfor; ?>
          </ul>
        </nav>
        <?php endif; ?>
      </div>
    </div>
  </div>
</main>
<script>
document.getElementById('mod-all').addEventListener('change', function () {
  document.querySelectorAll('input[name="ids[]"]').forEach(function (el) { el.checked = this.checked; }, this);
});
</script>
</div>
</div>
</body>
</html>
