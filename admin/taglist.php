<?php
/**
 * E-01：标签管理（后台）
 */
require_once dirname(__DIR__, 1) . '/cofd/admin_guard.php';
dg_require_admin_perm('admin.tags');

require('set.php');
include("../cofd/locokie.php");
require("../cofd/common.php");

$tags = array();
$res = $conn->query("SELECT t.id, t.name, t.slug, t.color, t.created_at, COUNT(pt.post_id) AS post_count
    FROM tag t LEFT JOIN post_tag pt ON pt.tag_id = t.id
    GROUP BY t.id ORDER BY t.id ASC");
if ($res) {
    while ($r = $res->fetch_assoc()) $tags[] = $r;
    $res->close();
}
?>
<link rel="stylesheet" href="../ast/notice2.css" media="all">
<main class="lyear-layout-content">
  <div class="container-fluid">
    <div class="row">
      <div class="col-lg-8">
        <div class="card">
          <div class="card-body">
            <div class="alert alert-info" role="alert">内容标签 · 发帖可选，板块列表可按标签筛选，详情页展示。</div>
            <div class="scrollable-table-container">
              <table class="table table-bordered">
                <thead>
                  <tr><th>ID</th><th>名称</th><th>Slug</th><th>颜色</th><th>帖子数</th><th>操作</th></tr>
                </thead>
                <tbody>
                  <?php if (count($tags)): foreach ($tags as $t): ?>
                  <tr>
                    <td><?php echo (int)$t['id']; ?></td>
                    <td>#<?php echo dg_e((string)$t['name']); ?></td>
                    <td><code><?php echo dg_e((string)$t['slug']); ?></code></td>
                    <td><?php echo dg_e((string)($t['color'] ?: '默认')); ?></td>
                    <td><?php echo (int)$t['post_count']; ?></td>
                    <td>
                      <form action="./call/calltagupdate.php?id=<?php echo (int)$t['id']; ?>" method="post" class="edit-form" style="display:inline-flex;gap:6px;align-items:center">
                        <input type="text" name="name" value="<?php echo dg_e((string)$t['name']); ?>" size="8" aria-label="标签名称">
                        <input type="text" name="slug" value="<?php echo dg_e((string)$t['slug']); ?>" size="8" aria-label="标签 slug">
                        <input type="text" name="color" value="<?php echo dg_e((string)$t['color']); ?>" size="7" aria-label="标签颜色">
                        <button type="submit" class="btn btn-xs btn-primary">保存</button>
                      </form>
                      <a class="btn btn-xs btn-default" href="./call/calltagdel.php?id=<?php echo (int)$t['id']; ?>" title="删除"><i class="mdi mdi-window-close"></i></a>
                    </td>
                  </tr>
                  <?php endforeach; else: ?>
                  <tr><td colspan="6" style="text-align:center;color:#888">暂无标签</td></tr>
                  <?php endif; ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
      <div class="col-lg-4">
        <div class="card">
          <div class="card-body">
            <div class="alert alert-warning" role="alert">新建标签</div>
            <form action="./call/calltaggg.php" method="post" class="edit-form">
              <div class="form-group">
                <label>名称</label>
                <input type="text" class="form-control" name="name" placeholder="例如：PHP" required maxlength="64">
              </div>
              <div class="form-group">
                <label>Slug（用于筛选链接）</label>
                <input type="text" class="form-control" name="slug" placeholder="例如：php" required maxlength="64" pattern="[A-Za-z0-9_-]+">
              </div>
              <div class="form-group">
                <label>颜色（可选，#RRGGBB）</label>
                <input type="text" class="form-control" name="color" placeholder="#5865F2" maxlength="16">
              </div>
              <div class="form-group">
                <button type="submit" class="btn btn-primary">添加标签</button>
              </div>
            </form>
            <p style="color:#888;font-size:12px">删除标签会同时解除所有帖子与该标签的关联，不会删除帖子本身。</p>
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
