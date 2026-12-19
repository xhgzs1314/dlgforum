<?php
/**
 * 审计日志查询（G-05 / mod-log）
 * 支持按操作者、动作（前缀）、目标类型/ID、日期范围过滤，分页展示变更前后快照。
 */
require_once dirname(__DIR__, 1) . '/cofd/admin_guard.php';
dg_require_admin_perm('admin.settings');

require('set.php');
include("../cofd/locokie.php");
require("../cofd/common.php");

if (!dg_table_exists($conn, 'audit_log')) {
    dg_audit_ensure_table($conn);
}

function auditlog_like_value($raw)
{
    $raw = (string)$raw;
    $escaped = str_replace(array('\\', '%', '_'), array('\\\\', '\\%', '\\_'), $raw);
    return '%' . $escaped . '%';
}

function auditlog_bind($stmt, $types, $params)
{
    if ($types === '') {
        return true;
    }
    $refs = array();
    $refs[] = &$types;
    foreach ($params as $k => $v) {
        $refs[] = &$params[$k];
    }
    return call_user_func_array(array($stmt, 'bind_param'), $refs);
}

function auditlog_pretty($raw)
{
    if ($raw === null || $raw === '') {
        return '';
    }
    $dec = json_decode((string)$raw, true);
    if ($dec !== null || strtolower(trim((string)$raw)) === 'null') {
        return json_encode($dec, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }
    return (string)$raw;
}

$actor = isset($_GET['actor']) ? trim((string)$_GET['actor']) : '';
$action = isset($_GET['action']) ? trim((string)$_GET['action']) : '';
$targetType = isset($_GET['target_type']) ? trim((string)$_GET['target_type']) : '';
$targetId = isset($_GET['target_id']) ? trim((string)$_GET['target_id']) : '';
$from = isset($_GET['from']) ? trim((string)$_GET['from']) : '';
$to = isset($_GET['to']) ? trim((string)$_GET['to']) : '';
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$perPage = 50;

$where = array();
$params = array();
$types = '';
if ($actor !== '') {
    $where[] = "actor_id LIKE ?";
    $params[] = auditlog_like_value($actor);
    $types .= 's';
}
if ($action !== '') {
    // 支持动作前缀匹配（如 automod → automod.block / automod.alert）
    $prefix = str_replace(array('\\', '%', '_'), array('\\\\', '\\%', '\\_'), $action) . '%';
    $where[] = "action LIKE ?";
    $params[] = $prefix;
    $types .= 's';
}
if ($targetType !== '') {
    $where[] = "target_type LIKE ?";
    $params[] = auditlog_like_value($targetType);
    $types .= 's';
}
if ($targetId !== '') {
    $where[] = "target_id LIKE ?";
    $params[] = auditlog_like_value($targetId);
    $types .= 's';
}
if ($from !== '' && preg_match('/^\d{4}-\d{2}-\d{2}$/', $from)) {
    $where[] = "created_at >= ?";
    $params[] = $from . ' 00:00:00';
    $types .= 's';
} else {
    $from = '';
}
if ($to !== '' && preg_match('/^\d{4}-\d{2}-\d{2}$/', $to)) {
    $where[] = "created_at <= ?";
    $params[] = $to . ' 23:59:59';
    $types .= 's';
} else {
    $to = '';
}
$whereSql = count($where) ? (' WHERE ' . implode(' AND ', $where)) : '';

// 总数
$total = 0;
$cstmt = $conn->prepare("SELECT COUNT(*) AS n FROM audit_log" . $whereSql);
if ($cstmt) {
    auditlog_bind($cstmt, $types, $params);
    $cstmt->execute();
    $crow = $cstmt->get_result()->fetch_assoc();
    $total = (int)($crow['n'] ?? 0);
    $cstmt->close();
}
$pages = max(1, (int)ceil($total / $perPage));
if ($page > $pages) {
    $page = $pages;
}
$offset = ($page - 1) * $perPage;

$rows = array();
$sql = "SELECT * FROM audit_log" . $whereSql . " ORDER BY id DESC LIMIT ? OFFSET ?";
$stmt = $conn->prepare($sql);
if ($stmt) {
    $rowTypes = $types . 'ii';
    $rowParams = $params;
    $rowParams[] = $perPage;
    $rowParams[] = $offset;
    auditlog_bind($stmt, $rowTypes, $rowParams);
    $stmt->execute();
    $res = $stmt->get_result();
    while ($r = $res->fetch_assoc()) {
        $rows[] = $r;
    }
    $stmt->close();
}

// 动作下拉选项：内置目录 + 库中已出现的动作
$labels = dg_audit_action_labels();
$actionSet = array_keys($labels);
$ar = $conn->query("SELECT DISTINCT action FROM audit_log ORDER BY action ASC LIMIT 200");
if ($ar) {
    while ($a = $ar->fetch_assoc()) {
        $actionSet[] = (string)$a['action'];
    }
    $ar->close();
}
$actionSet = array_values(array_unique($actionSet));
sort($actionSet);

$filterQuery = array();
foreach (array('actor' => $actor, 'action' => $action, 'target_type' => $targetType, 'target_id' => $targetId, 'from' => $from, 'to' => $to) as $k => $v) {
    if ($v !== '') {
        $filterQuery[$k] = $v;
    }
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
              审计日志 / Mod-Log（G-05） · 删帖、封禁/禁言、角色与权限变更、治理设置、自动审核告警与拦截均可追溯。
              共 <b><?php echo (int)$total; ?></b> 条记录，第 <?php echo (int)$page; ?> / <?php echo (int)$pages; ?> 页。
            </div>
            <form method="get" action="auditlog.php" class="edit-form" style="margin-bottom:16px">
              <div class="row">
                <div class="col-md-2">
                  <div class="form-group">
                    <label>操作者</label>
                    <input class="form-control" type="text" name="actor" value="<?php echo dg_e($actor); ?>" placeholder="如 admin:admin 或用户 ID">
                  </div>
                </div>
                <div class="col-md-2">
                  <div class="form-group">
                    <label>动作（前缀匹配）</label>
                    <select class="form-control" name="action">
                      <option value="">全部</option>
                      <?php foreach ($actionSet as $a): ?>
                        <option value="<?php echo dg_e($a); ?>"<?php echo $action === $a ? ' selected' : ''; ?>>
                          <?php echo dg_e($a . (isset($labels[$a]) ? ' · ' . $labels[$a] : '')); ?>
                        </option>
                      <?php endforeach; ?>
                    </select>
                  </div>
                </div>
                <div class="col-md-2">
                  <div class="form-group">
                    <label>目标类型</label>
                    <input class="form-control" type="text" name="target_type" value="<?php echo dg_e($targetType); ?>" placeholder="post / role / user / setting">
                  </div>
                </div>
                <div class="col-md-2">
                  <div class="form-group">
                    <label>目标 ID</label>
                    <input class="form-control" type="text" name="target_id" value="<?php echo dg_e($targetId); ?>" placeholder="帖子 ID / 角色 ID 等">
                  </div>
                </div>
                <div class="col-md-2">
                  <div class="form-group">
                    <label>开始日期</label>
                    <input class="form-control" type="date" name="from" value="<?php echo dg_e($from); ?>">
                  </div>
                </div>
                <div class="col-md-2">
                  <div class="form-group">
                    <label>结束日期</label>
                    <input class="form-control" type="date" name="to" value="<?php echo dg_e($to); ?>">
                  </div>
                </div>
              </div>
              <div class="form-group">
                <button type="submit" class="btn btn-primary m-r-5">筛 选</button>
                <a class="btn btn-default m-r-5" href="auditlog.php">重 置</a>
                <a class="btn btn-default m-r-5" href="auditlog.php?action=automod">只看自动审核（mod-log）</a>
                <a class="btn btn-default m-r-5" href="verify.php">验证等级设置</a>
                <a class="btn btn-default" href="automod.php">自动审核规则</a>
              </div>
            </form>

            <div class="scrollable-table-container">
              <table class="table table-bordered">
                <thead>
                  <tr>
                    <th style="width:150px">时间</th>
                    <th style="width:150px">操作者</th>
                    <th style="width:190px">动作</th>
                    <th style="width:170px">目标</th>
                    <th style="width:120px">IP</th>
                    <th>详情（变更前 / 变更后）</th>
                  </tr>
                </thead>
                <tbody>
                  <?php if (!count($rows)): ?>
                    <tr><td colspan="6" style="text-align:center;color:#999">没有符合条件的审计记录。</td></tr>
                  <?php endif; ?>
                  <?php foreach ($rows as $r): ?>
                    <?php
                      $act = (string)$r['action'];
                      $label = isset($labels[$act]) ? $labels[$act] : '';
                      $before = auditlog_pretty($r['before_json']);
                      $after = auditlog_pretty($r['after_json']);
                    ?>
                    <tr>
                      <td><?php echo dg_e($r['created_at']); ?><br><small style="color:#999">#<?php echo (int)$r['id']; ?></small></td>
                      <td><?php echo dg_e($r['actor_id']); ?></td>
                      <td>
                        <?php if ($label !== ''): ?><b><?php echo dg_e($label); ?></b><br><?php endif; ?>
                        <code><?php echo dg_e($act); ?></code>
                      </td>
                      <td>
                        <?php echo dg_e($r['target_type']); ?>
                        <?php if ($r['target_id'] !== null && $r['target_id'] !== ''): ?><br><code><?php echo dg_e($r['target_id']); ?></code><?php endif; ?>
                      </td>
                      <td><?php echo dg_e($r['ip']); ?></td>
                      <td>
                        <?php if ($before !== '' || $after !== ''): ?>
                          <details>
                            <summary style="cursor:pointer">查看快照</summary>
                            <?php if ($before !== ''): ?>
                              <div style="margin-top:6px"><small style="color:#999">变更前</small><pre style="white-space:pre-wrap;word-break:break-all;max-height:220px;overflow:auto;background:#f7f7f9;padding:8px;border-radius:4px;margin:4px 0"><?php echo dg_e($before); ?></pre></div>
                            <?php endif; ?>
                            <?php if ($after !== ''): ?>
                              <div><small style="color:#999">变更后</small><pre style="white-space:pre-wrap;word-break:break-all;max-height:220px;overflow:auto;background:#f7f7f9;padding:8px;border-radius:4px;margin:4px 0"><?php echo dg_e($after); ?></pre></div>
                            <?php endif; ?>
                          </details>
                        <?php else: ?>
                          <span style="color:#bbb">—</span>
                        <?php endif; ?>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>

            <?php if ($pages > 1): ?>
              <div style="margin-top:12px">
                <?php for ($p = 1; $p <= $pages; $p++): ?>
                  <?php
                    $q = $filterQuery;
                    $q['page'] = $p;
                    $href = 'auditlog.php?' . http_build_query($q);
                  ?>
                  <a class="btn btn-xs <?php echo $p === $page ? 'btn-primary' : 'btn-default'; ?>" href="<?php echo dg_e($href); ?>" style="margin-right:4px"><?php echo $p; ?></a>
                <?php endfor; ?>
              </div>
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
