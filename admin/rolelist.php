<?php
/**
 * 角色列表（G-01）：新建角色、入口到权限矩阵/成员分配
 */
require_once dirname(__DIR__, 1) . '/cofd/admin_guard.php';
dg_require_admin_perm('admin.roles');

require('set.php');
include("../cofd/locokie.php");
require("../cofd/common.php");

$roles = array();
$res = $conn->query("SELECT r.*, (SELECT COUNT(*) FROM user_role ur WHERE ur.role_id = r.id) AS members,
    (SELECT COUNT(*) FROM permission p WHERE p.role_id = r.id AND p.allowed = 1) AS perms
    FROM role r ORDER BY r.position ASC, r.id ASC");
if ($res) {
    while ($r = $res->fetch_assoc()) {
        $roles[] = $r;
    }
    $res->close();
}
?>
<link rel="stylesheet" href="../ast/notice2.css" media="all">
<main class="lyear-layout-content">
  <div class="container-fluid">
    <div class="row">
      <div class="col-lg-12">
        <div class="card">
          <div class="card-body">
            <div class="alert alert-info" role="alert">
              角色与权限 · 矩阵保存后立即对前台生效（板块可见性 / 发帖 / 回复）
            </div>
            <div class="scrollable-table-container">
              <table class="table table-bordered">
                <thead>
                  <tr>
                    <th style="width:60px">颜色</th>
                    <th>角色名</th>
                    <th style="width:120px">slug</th>
                    <th style="width:80px">排序</th>
                    <th style="width:110px">默认角色</th>
                    <th style="width:90px">成员数</th>
                    <th style="width:110px">授权项</th>
                    <th style="width:250px">操作</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($roles as $r): ?>
                    <tr>
                      <td>
                        <?php if (!empty($r['color'])): ?>
                          <span style="display:inline-block;width:18px;height:18px;border-radius:4px;background:<?php echo dg_e($r['color']); ?>;vertical-align:middle;"></span>
                        <?php else: ?>
                          <span style="color:#999">无</span>
                        <?php endif; ?>
                      </td>
                      <td><?php echo dg_e($r['name']); ?></td>
                      <td><?php echo dg_e($r['slug']); ?></td>
                      <td><?php echo (int)$r['position']; ?></td>
                      <td><?php echo !empty($r['is_default']) ? '<span class="label label-primary">默认（人人持有）</span>' : '—'; ?></td>
                      <td><?php echo (int)$r['members']; ?></td>
                      <td><?php echo (int)$r['perms']; ?> 项</td>
                      <td>
                        <div class="btn-group">
                          <a class="btn btn-xs btn-primary" href="roleperm.php?skey=<?php echo (int)$r['id']; ?>" title="权限矩阵"><i class="fas fa-user-shield"></i> 权限</a>
                          <a class="btn btn-xs btn-default" href="roleedit.php?skey=<?php echo (int)$r['id']; ?>" title="编辑"><i class="mdi mdi-pencil"></i></a>
                          <?php if (empty($r['is_default'])): ?>
                            <a class="btn btn-xs btn-default" href="./call/callroledel.php?delkey=<?php echo (int)$r['id']; ?>" title="删除（同时解除成员绑定与授权）"><i class="mdi mdi-window-close"></i></a>
                          <?php else: ?>
                            <a class="btn btn-xs btn-default" style="opacity:.4;pointer-events:none" title="默认角色不可删除"><i class="mdi mdi-window-close"></i></a>
                          <?php endif; ?>
                        </div>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="row">
      <div class="col-lg-6">
        <div class="card">
          <div class="card-body">
            <div class="alert alert-info" role="alert">新建角色</div>
            <form action="./call/callrolegg.php" method="post" class="edit-form">
              <div class="form-group">
                <label>角色名称</label>
                <input class="form-control" type="text" name="name" placeholder="例如：访客 / 版主 / 协作者" required>
              </div>
              <div class="form-group">
                <label>身份颜色（#十六进制，留空为无色）</label>
                <input class="form-control" type="text" name="color" placeholder="#5865F2">
              </div>
              <div class="form-group">
                <label>排序（小在前）</label>
                <input class="form-control" type="number" name="position" value="0">
              </div>
              <div class="form-group">
                <button type="submit" class="btn btn-primary m-r-5">创建角色</button>
              </div>
            </form>
          </div>
        </div>
      </div>
      <div class="col-lg-6">
        <div class="card">
          <div class="card-body">
            <div class="alert alert-info" role="alert">权限模型说明</div>
            <ul style="line-height:1.9;color:#555">
              <li><b>全局权限</b>（角色权限矩阵）：决定能否发帖、评论，以及后台管理入口。</li>
              <li><b>板块覆盖</b>（板块列表 → 板块权限）：按板块单独设置 查看 / 发帖 / 回复，<b>拒绝优先于允许</b>；未配置的板块继承全局。</li>
              <li><b>叠加规则</b>：成员持有多个角色时，任一角色的板块「拒绝」即拒绝；板块允许则放行；两者皆无时回落全局权限。</li>
              <li>默认角色（成员）人人持有，用于保持旧行为基线；新角色适合做增量授权或限制。</li>
            </ul>
            <a class="btn btn-default" href="userrole.php"><i class="mdi mdi-account-multiple"></i> 前往成员角色分配</a>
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
