<?php
/**
 * 板块权限覆盖矩阵（G-01）：按板块为 @everyone 与各角色设置 查看/发帖/回复
 * 保存 = 重置该板块的 board_overwrite 行；留空（继承）即删除对应行
 */
require_once dirname(__DIR__, 1) . '/cofd/admin_guard.php';
dg_require_admin_perm('admin.boards');

require('set.php');
include("../cofd/locokie.php");
require("../cofd/common.php");

$boardId = isset($_GET['skey']) ? trim((string)$_GET['skey']) : '';
$board = null;
if ($boardId !== '') {
    $stmt = $conn->prepare("SELECT * FROM post_class WHERE id = ? LIMIT 1");
    $stmt->bind_param('s', $boardId);
    $stmt->execute();
    $board = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}

if (!$board) {
    // 未指定板块：列出全部板块供选择
    $allBoards = array();
    $res = $conn->query("SELECT * FROM post_class");
    if ($res) {
        while ($r = $res->fetch_assoc()) {
            if (!isset($r['type']) || $r['type'] !== 'category') {
                $allBoards[] = $r;
            }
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
                <div class="alert alert-info" role="alert">板块权限 · 选择要配置的板块</div>
                <table class="table table-bordered">
                  <thead>
                    <tr><th>板块</th><th>slug</th><th>等级限制</th><th style="width:120px">操作</th></tr>
                  </thead>
                  <tbody>
                    <?php foreach ($allBoards as $b): ?>
                      <tr>
                        <td><?php echo dg_e($b['names']); ?></td>
                        <td><?php echo dg_e(isset($b['slug']) && $b['slug'] !== '' ? $b['slug'] : $b['id']); ?></td>
                        <td><?php echo (int)$b['levels']; ?></td>
                        <td><a class="btn btn-xs btn-primary" href="classperm.php?skey=<?php echo dg_e($b['id']); ?>">配置权限</a></td>
                      </tr>
                    <?php endforeach; ?>
                  </tbody>
                </table>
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
    <?php
    exit;
}

$catName = '—';
if (!empty($board['parent_id'])) {
    $cstmt = $conn->prepare("SELECT names FROM post_class WHERE id = ? LIMIT 1");
    $cstmt->bind_param('s', $board['parent_id']);
    $cstmt->execute();
    $crow = $cstmt->get_result()->fetch_assoc();
    $cstmt->close();
    if ($crow) {
        $catName = (string)$crow['names'];
    }
}

$roles = array();
$res = $conn->query("SELECT id, name, slug, color, is_default FROM role ORDER BY position ASC, id ASC");
if ($res) {
    while ($r = $res->fetch_assoc()) {
        $roles[] = $r;
    }
    $res->close();
}

// 现有覆盖：role_id => perm_key => mode
$existing = array();
$ostmt = $conn->prepare("SELECT role_id, perm_key, mode FROM board_overwrite WHERE board_id = ?");
$ostmt->bind_param('s', $boardId);
$ostmt->execute();
$ores = $ostmt->get_result();
while ($o = $ores->fetch_assoc()) {
    $existing[(int)$o['role_id']][$o['perm_key']] = (int)$o['mode'];
}
$ostmt->close();
$boardCatalog = dg_perm_board_catalog();
?>
<link rel="stylesheet" href="../ast/notice2.css" media="all">
<main class="lyear-layout-content">
  <div class="container-fluid">
    <div class="row">
      <div class="col-md-10 col-md-offset-1">
        <div class="card">
          <div class="card-body">
            <div class="alert alert-info" role="alert">
              板块权限覆盖 · <b><?php echo dg_e($board['names']); ?></b>
              （分类：<?php echo dg_e($catName); ?> · 等级限制 <?php echo (int)$board['levels']; ?>）
            </div>
            <div class="alert alert-warning" role="alert">
              规则：成员<b>自身角色</b>的覆盖优先（其中「拒绝」胜过「允许」）；自身角色未配置时看 @everyone 行；
              均未配置（继承）时回落全局权限（查看默认允许、发帖/回复回落该角色的全局授权）。未出现在下表的角色不受影响。
            </div>
            <form action="./call/callboardperm.php" method="post" class="edit-form">
              <input type="hidden" name="board_id" value="<?php echo dg_e($boardId); ?>">
              <table class="table table-bordered">
                <thead>
                  <tr>
                    <th style="width:220px">主体</th>
                    <?php foreach ($boardCatalog as $bkey => $blabel): ?>
                      <th style="text-align:center"><?php echo dg_e($blabel); ?></th>
                    <?php endforeach; ?>
                  </tr>
                </thead>
                <tbody>
                  <tr>
                    <td><b>@everyone（所有人）</b></td>
                    <?php foreach ($boardCatalog as $bkey => $blabel): ?>
                      <td style="text-align:center">
                        <?php $cur = isset($existing[0][$bkey]) ? $existing[0][$bkey] : ''; ?>
                        <select name="ow[0][<?php echo dg_e($bkey); ?>]">
                          <option value=""<?php echo $cur === '' ? ' selected' : ''; ?>>继承</option>
                          <option value="1"<?php echo $cur === 1 ? ' selected' : ''; ?>>允许</option>
                          <option value="0"<?php echo $cur === 0 ? ' selected' : ''; ?>>拒绝</option>
                        </select>
                      </td>
                    <?php endforeach; ?>
                  </tr>
                  <?php foreach ($roles as $r): ?>
                    <tr>
                      <td>
                        <?php if (!empty($r['color'])): ?>
                          <span style="display:inline-block;width:12px;height:12px;border-radius:3px;background:<?php echo dg_e($r['color']); ?>;vertical-align:middle;"></span>
                        <?php endif; ?>
                        <?php echo dg_e($r['name']); ?>
                        <small style="color:#999"><?php echo dg_e($r['slug']); ?><?php echo !empty($r['is_default']) ? ' · 默认' : ''; ?></small>
                      </td>
                      <?php foreach ($boardCatalog as $bkey => $blabel): ?>
                        <td style="text-align:center">
                          <?php $cur = isset($existing[(int)$r['id']][$bkey]) ? $existing[(int)$r['id']][$bkey] : ''; ?>
                          <select name="ow[<?php echo (int)$r['id']; ?>][<?php echo dg_e($bkey); ?>]">
                            <option value=""<?php echo $cur === '' ? ' selected' : ''; ?>>继承</option>
                            <option value="1"<?php echo $cur === 1 ? ' selected' : ''; ?>>允许</option>
                            <option value="0"<?php echo $cur === 0 ? ' selected' : ''; ?>>拒绝</option>
                          </select>
                        </td>
                      <?php endforeach; ?>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
              <div class="form-group">
                <button type="submit" class="btn btn-primary m-r-5">保存板块权限</button>
                <a class="btn btn-default" href="classlist.php">返 回</a>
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
