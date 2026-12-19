<?php
/**
 * L-03：成员管理（角色分配 / 限时禁言 / 踢出与封禁），对接 G-01 权限与 G-03 禁言
 */
require_once dirname(__DIR__, 1) . '/cofd/admin_guard.php';
dg_require_admin_perm('admin.members');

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
    $like = '%' . $conn->real_escape_string($search) . '%';
    $stmt = $conn->prepare("SELECT id, username, uname, tximg, spkcin FROM user WHERE id = ? OR username LIKE ? OR uname LIKE ? ORDER BY id ASC LIMIT 20");
    $stmt->bind_param('sss', $search, $like, $like);
    $stmt->execute();
    $res2 = $stmt->get_result();
    while ($u = $res2->fetch_assoc()) {
        $users[] = $u;
    }
    $stmt->close();
    foreach ($users as &$u) {
        $uid = (string)$u['id'];
        $u['role_ids'] = array();
        $rs = $conn->prepare("SELECT role_id FROM user_role WHERE user_id = ?");
        $rs->bind_param('s', $uid);
        $rs->execute();
        $rr = $rs->get_result();
        while ($x = $rr->fetch_assoc()) {
            $u['role_ids'][(int)$x['role_id']] = true;
        }
        $rs->close();
        $u['mute'] = function_exists('dg_mute_status') ? dg_mute_status($conn, $uid) : null;
        $u['ban'] = dg_user_ban_status($conn, $uid);
    }
    unset($u);
}
$msg = isset($_GET['msg']) ? (string)$_GET['msg'] : '';
?>
<link rel="stylesheet" href="../ast/notice2.css" media="all">
<main class="lyear-layout-content">
  <div class="container-fluid">
    <div class="page-header"><h4>成员管理</h4><p class="text-muted">搜索成员后可直接调整角色、限时禁言或封禁/踢出；所有操作写入审计日志。</p></div>
    <?php if ($msg !== ''): ?><div class="alert alert-info"><?php echo dg_e($msg); ?></div><?php endif; ?>
    <div class="card">
      <div class="card-body">
        <form method="get" class="form-inline" style="margin-bottom:12px">
          <input type="text" class="form-control" name="search" placeholder="用户 ID / 账号 / 昵称" value="<?php echo dg_e($search); ?>" style="width:300px">
          <button type="submit" class="btn btn-primary m-l-10">搜 索</button>
        </form>
        <?php if ($search === ''): ?>
          <p style="color:#888">输入关键词后点击搜索。默认角色人人自动持有，无需单独勾选。</p>
        <?php elseif (!count($users)): ?>
          <p style="color:#888">没有匹配的成员。</p>
        <?php else: ?>
          <?php foreach ($users as $u): ?>
            <?php $uid = (string)$u['id']; ?>
            <div class="member-card" data-member-id="<?php echo dg_e($uid); ?>" style="border:1px solid #eee;border-radius:8px;padding:12px;margin-bottom:14px">
              <div style="margin-bottom:10px">
                <b>#<?php echo dg_e($uid); ?></b>
                <span style="margin:0 8px;color:#888"><?php echo dg_e($u['username']); ?> / <?php echo dg_e($u['uname']); ?></span>
                <span class="badge badge-secondary">道行 <?php echo (int)floor((int)$u['spkcin'] / 1000); ?> 阶</span>
                <?php if ($u['mute'] && !empty($u['mute']['muted'])): ?>
                  <span class="badge badge-warning">禁言中 · 剩余 <?php echo (int)$u['mute']['remaining']; ?> 秒</span>
                <?php endif; ?>
                <?php if ($u['ban']): ?>
                  <span class="badge badge-danger"><?php echo $u['ban']['kind'] === 'kick' ? '已踢出' : '已封禁'; ?><?php echo $u['ban']['until'] ? ' 至 ' . dg_e($u['ban']['until']) : ' · 永久'; ?></span>
                <?php endif; ?>
              </div>
              <form action="./call/callmemberrole.php" method="post" style="margin-bottom:8px">
                <input type="hidden" name="user_id" value="<?php echo dg_e($uid); ?>">
                <div style="margin-bottom:6px">
                  <?php foreach ($roles as $r): ?>
                    <label style="margin-right:14px;font-weight:normal">
                      <input type="checkbox" name="roles[]" value="<?php echo (int)$r['id']; ?>"<?php echo isset($u['role_ids'][(int)$r['id']]) ? ' checked' : ''; ?>>
                      <?php if (!empty($r['color'])): ?><span style="display:inline-block;width:12px;height:12px;border-radius:3px;background:<?php echo dg_e($r['color']); ?>;vertical-align:middle;"></span><?php endif; ?>
                      <?php echo dg_e($r['name']); ?>
                    </label>
                  <?php endforeach; ?>
                </div>
                <button type="submit" class="btn btn-primary btn-sm">保存角色</button>
              </form>
              <div class="form-inline" style="gap:8px;flex-wrap:wrap">
                <form action="./call/callmembermute.php" method="post" class="form-inline">
                  <input type="hidden" name="user_id" value="<?php echo dg_e($uid); ?>">
                  <input type="number" class="form-control" name="minutes" value="60" min="1" max="525600" style="width:90px" aria-label="禁言分钟数">
                  <input type="text" class="form-control" name="reason" placeholder="禁言原因" style="width:150px">
                  <button type="submit" class="btn btn-warning btn-sm">限时禁言</button>
                </form>
                <?php if ($u['mute'] && !empty($u['mute']['muted'])): ?>
                  <a class="btn btn-secondary btn-sm" href="./call/callmemberunmute.php?user_id=<?php echo rawurlencode($uid); ?>">解除禁言</a>
                <?php endif; ?>
                <form action="./call/callmemberban.php" method="post" class="form-inline">
                  <input type="hidden" name="user_id" value="<?php echo dg_e($uid); ?>">
                  <select class="form-control" name="kind" style="width:90px" aria-label="封禁类型">
                    <option value="ban">封禁</option>
                    <option value="kick">踢出</option>
                  </select>
                  <input type="number" class="form-control" name="minutes" value="0" min="0" max="525600" style="width:90px" aria-label="封禁分钟数，0 为永久">
                  <input type="text" class="form-control" name="reason" placeholder="原因" style="width:130px">
                  <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('确认封禁/踢出该成员？');">执行</button>
                </form>
                <?php if ($u['ban']): ?>
                  <a class="btn btn-success btn-sm" href="./call/callmemberunban.php?user_id=<?php echo rawurlencode($uid); ?>">解除封禁</a>
                <?php endif; ?>
              </div>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </div>
  </div>
</main>
</div>
</div>
</body>
</html>
