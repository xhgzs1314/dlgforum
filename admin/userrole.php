<?php
/**
 * 成员角色分配（G-01）：按用户搜索，勾选其应持有的角色
 */
require_once dirname(__DIR__, 1) . '/cofd/admin_guard.php';
dg_require_admin_perm('admin.roles');

require('set.php');
include("../cofd/locokie.php");
require("../cofd/common.php");

$roles = array();
$res = $conn->query("SELECT id, name, slug, color, is_default FROM role ORDER BY position ASC, id ASC");
if ($res) {
    while ($r = $res->fetch_assoc()) {
        $roles[] = $r;
    }
    $res->close();
}

$users = array();
$search = isset($_GET['search']) ? trim((string)$_GET['search']) : '';
if ($search !== '') {
    $like = '%' . $search . '%';
    $stmt = $conn->prepare("SELECT id, username, uname, tximg FROM user WHERE id = ? OR username LIKE ? OR uname LIKE ? LIMIT 20");
    $stmt->bind_param('sss', $search, $like, $like);
    $stmt->execute();
    $res2 = $stmt->get_result();
    while ($u = $res2->fetch_assoc()) {
        $users[] = $u;
    }
    $stmt->close();
    // 每个用户已绑定的角色
    foreach ($users as &$u) {
        $u['role_ids'] = array();
        $rs = $conn->prepare("SELECT role_id FROM user_role WHERE user_id = ?");
        $rs->bind_param('s', $u['id']);
        $rs->execute();
        $rr = $rs->get_result();
        while ($x = $rr->fetch_assoc()) {
            $u['role_ids'][(int)$x['role_id']] = true;
        }
        $rs->close();
    }
    unset($u);
}
?>
<link rel="stylesheet" href="../ast/notice2.css" media="all">
<main class="lyear-layout-content">
  <div class="container-fluid">
    <div class="row">
      <div class="col-lg-12">
        <div class="card">
          <div class="card-body">
            <div class="alert alert-info" role="alert">成员角色分配 · 搜索用户（ID / 账号 / 昵称），按行勾选保存</div>
            <form method="get" class="form-inline" style="margin-bottom:10px">
              <input type="text" class="form-control" name="search" placeholder="输入用户 ID、账号或昵称" value="<?php echo dg_e($search); ?>" style="width:280px">
              <button type="submit" class="btn btn-primary m-l-10">搜 索</button>
            </form>
            <?php if ($search === ''): ?>
              <p style="color:#888">输入关键词后点击搜索。默认角色（成员）人人自动持有，无需在此勾选。</p>
            <?php elseif (!count($users)): ?>
              <p style="color:#888">没有匹配的用户。</p>
            <?php else: ?>
              <?php foreach ($users as $u): ?>
                <form action="./call/calluserrole.php" method="post" class="edit-form" style="border:1px solid #eee;border-radius:8px;padding:12px;margin-bottom:12px">
                  <input type="hidden" name="user_id" value="<?php echo dg_e($u['id']); ?>">
                  <div style="margin-bottom:8px">
                    <b>#<?php echo dg_e($u['id']); ?></b>
                    <span style="margin:0 8px;color:#888"><?php echo dg_e($u['username']); ?> / <?php echo dg_e($u['uname']); ?></span>
                  </div>
                  <div>
                    <?php foreach ($roles as $r): ?>
                      <label style="margin-right:16px;font-weight:normal">
                        <input type="checkbox" name="roles[]" value="<?php echo (int)$r['id']; ?>"<?php echo isset($u['role_ids'][(int)$r['id']]) ? ' checked' : ''; ?>>
                        <?php if (!empty($r['color'])): ?>
                          <span style="display:inline-block;width:12px;height:12px;border-radius:3px;background:<?php echo dg_e($r['color']); ?>;vertical-align:middle;"></span>
                        <?php endif; ?>
                        <?php echo dg_e($r['name']); ?><?php echo !empty($r['is_default']) ? '（默认）' : ''; ?>
                      </label>
                    <?php endforeach; ?>
                  </div>
                  <div style="margin-top:8px">
                    <button type="submit" class="btn btn-primary btn-sm m-r-5">保存该成员角色</button>
                    <span style="color:#aaa;font-size:12px">默认角色勾选框仅展示，保存时忽略（人人自动持有）</span>
                  </div>
                </form>
              <?php endforeach; ?>
            <?php endif; ?>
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
