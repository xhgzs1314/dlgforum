<?php
/**
 * 自动审核 / 慢模式 / 禁言管理（G-03）
 */
require_once dirname(__DIR__, 1) . '/cofd/admin_guard.php';
dg_require_admin_perm('admin.settings');

require('set.php');
include("../cofd/locokie.php");
require("../cofd/common.php");

$types = dg_automod_types();
$scopes = dg_automod_scopes();
$actions = dg_automod_actions();
$rules = dg_automod_rules($conn, false);
$slowChat = dg_rate_limit_seconds($conn, 'chat');
$slowPost = dg_rate_limit_seconds($conn, 'post');
$slowComment = dg_rate_limit_seconds($conn, 'comment');

$mutes = array();
if (dg_table_exists($conn, 'user_mute')) {
    $res = $conn->query("SELECT m.user_id, m.reason, m.created_by, DATE_FORMAT(m.muted_until, '%Y-%m-%d %H:%i:%s') AS until_str,
        GREATEST(TIMESTAMPDIFF(SECOND, NOW(), m.muted_until), 0) AS remain, u.uname
        FROM user_mute m LEFT JOIN user u ON u.id = m.user_id
        WHERE m.muted_until > NOW() ORDER BY m.muted_until ASC LIMIT 100");
    if ($res) {
        while ($r = $res->fetch_assoc()) {
            $mutes[] = $r;
        }
        $res->close();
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
              自动审核与慢模式（G-03） · 规则在内容落库前执行；命中拦截/禁言的消息不会写入数据库或聊天文件；告警/拦截/替换/禁言全部写入审计日志（mod-log）。
            </div>

            <div class="alert alert-warning" role="alert">慢模式（服务端按用户限流，0 表示关闭）</div>
            <form action="./call/callslowmode.php" method="post" class="edit-form" style="margin-bottom:20px">
              <div class="row">
                <div class="col-md-4">
                  <label>公共聊天（秒）</label>
                  <input class="form-control" type="number" min="0" max="3600" name="slowmode_chat" value="<?php echo (int)$slowChat; ?>">
                  <small class="help-block">保存时同步写入 api/config.json，前端冷却与服务端一致</small>
                </div>
                <div class="col-md-4">
                  <label>发布帖子（秒）</label>
                  <input class="form-control" type="number" min="0" max="3600" name="slowmode_post" value="<?php echo (int)$slowPost; ?>">
                </div>
                <div class="col-md-4">
                  <label>评论/回复（秒）</label>
                  <input class="form-control" type="number" min="0" max="3600" name="slowmode_comment" value="<?php echo (int)$slowComment; ?>">
                </div>
              </div>
              <div class="form-group" style="margin-top:12px">
                <button type="submit" class="btn btn-primary m-r-5">保存慢模式</button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>

    <div class="row">
      <div class="col-lg-12">
        <div class="card">
          <div class="card-body">
            <div class="alert alert-info" role="alert">审核规则列表（共 <?php echo count($rules); ?> 条）</div>
            <div class="scrollable-table-container">
              <table class="table table-bordered">
                <thead>
                  <tr>
                    <th style="width:60px">ID</th>
                    <th>名称</th>
                    <th style="width:90px">类型</th>
                    <th style="width:90px">范围</th>
                    <th style="width:130px">动作</th>
                    <th>匹配内容</th>
                    <th style="width:110px">替换/时长</th>
                    <th style="width:70px">状态</th>
                    <th style="width:140px">操作</th>
                  </tr>
                </thead>
                <tbody>
                  <?php if (!count($rules)): ?>
                    <tr><td colspan="9" style="text-align:center;color:#999">暂无规则，可在下方新建。</td></tr>
                  <?php endif; ?>
                  <?php foreach ($rules as $r): ?>
                    <?php
                      $typeLabel = isset($types[$r['type']]) ? $types[$r['type']] : $r['type'];
                      $scopeLabel = isset($scopes[$r['scope']]) ? $scopes[$r['scope']] : $r['scope'];
                      $actionLabel = isset($actions[$r['action']]) ? $actions[$r['action']] : $r['action'];
                    ?>
                    <tr>
                      <td><?php echo (int)$r['id']; ?></td>
                      <td><?php echo dg_e($r['name']); ?></td>
                      <td><?php echo dg_e($typeLabel); ?></td>
                      <td><?php echo dg_e($scopeLabel); ?></td>
                      <td><?php echo dg_e($actionLabel); ?></td>
                      <td><code style="white-space:pre-wrap;word-break:break-all"><?php echo dg_e($r['pattern']); ?></code></td>
                      <td>
                        <?php if ($r['action'] === 'replace'): ?>
                          替换为：<?php echo dg_e($r['replacement']); ?>
                        <?php elseif ($r['action'] === 'mute'): ?>
                          禁言 <?php echo (int)$r['duration_minutes']; ?> 分钟
                        <?php else: ?>
                          —
                        <?php endif; ?>
                      </td>
                      <td><?php echo !empty($r['enabled']) ? '<span class="label label-primary">启用</span>' : '<span class="label label-default">停用</span>'; ?></td>
                      <td>
                        <div class="btn-group">
                          <a class="btn btn-xs btn-primary" href="automodedit.php?skey=<?php echo (int)$r['id']; ?>">编辑</a>
                          <a class="btn btn-xs btn-default" href="./call/callautomoddel.php?delkey=<?php echo (int)$r['id']; ?>" onclick="return confirm('确定删除该规则吗？');">删除</a>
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
      <div class="col-lg-7">
        <div class="card">
          <div class="card-body">
            <div class="alert alert-info" role="alert">新建审核规则</div>
            <form action="./call/callautomodgg.php" method="post" class="edit-form">
              <div class="form-group">
                <label>规则名称</label>
                <input class="form-control" type="text" name="name" placeholder="例如：屏蔽广告词" required>
              </div>
              <div class="row">
                <div class="col-md-4">
                  <div class="form-group">
                    <label>类型</label>
                    <select class="form-control" name="type">
                      <?php foreach ($types as $k => $v): ?>
                        <option value="<?php echo dg_e($k); ?>"><?php echo dg_e($v); ?></option>
                      <?php endforeach; ?>
                    </select>
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="form-group">
                    <label>作用范围</label>
                    <select class="form-control" name="scope">
                      <?php foreach ($scopes as $k => $v): ?>
                        <option value="<?php echo dg_e($k); ?>"><?php echo dg_e($v); ?></option>
                      <?php endforeach; ?>
                    </select>
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="form-group">
                    <label>处置动作</label>
                    <select class="form-control" name="action">
                      <?php foreach ($actions as $k => $v): ?>
                        <option value="<?php echo dg_e($k); ?>"><?php echo dg_e($v); ?></option>
                      <?php endforeach; ?>
                    </select>
                  </div>
                </div>
              </div>
              <div class="form-group">
                <label>匹配内容</label>
                <textarea class="form-control" name="pattern" rows="3" placeholder="关键词：用逗号/换行/竖线分隔；正则：暴[力] 或 /暴[力]/i；链接检测可留空"></textarea>
              </div>
              <div class="row">
                <div class="col-md-4">
                  <div class="form-group">
                    <label>替换文本（仅替换动作使用）</label>
                    <input class="form-control" type="text" name="replacement" value="***">
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="form-group">
                    <label>禁言分钟（仅禁言动作使用）</label>
                    <input class="form-control" type="number" min="1" max="525600" name="duration_minutes" value="60">
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="form-group">
                    <label>状态</label>
                    <select class="form-control" name="enabled">
                      <option value="1">启用</option>
                      <option value="0">停用</option>
                    </select>
                  </div>
                </div>
              </div>
              <div class="form-group">
                <button type="submit" class="btn btn-primary m-r-5">添加规则</button>
              </div>
            </form>
          </div>
        </div>
      </div>
      <div class="col-lg-5">
        <div class="card">
          <div class="card-body">
            <div class="alert alert-info" role="alert">当前禁言中的成员（<?php echo count($mutes); ?>）</div>
            <table class="table table-bordered">
              <thead>
                <tr><th>用户</th><th>到期时间</th><th>原因</th><th style="width:80px">操作</th></tr>
              </thead>
              <tbody>
                <?php if (!count($mutes)): ?>
                  <tr><td colspan="4" style="text-align:center;color:#999">当前没有被禁言的成员</td></tr>
                <?php endif; ?>
                <?php foreach ($mutes as $m): ?>
                  <tr>
                    <td>#<?php echo dg_e($m['user_id']); ?><?php echo $m['uname'] ? ' · ' . dg_e($m['uname']) : ''; ?></td>
                    <td><?php echo dg_e($m['until_str']); ?><br><small style="color:#999">剩余 <?php echo (int)$m['remain']; ?> 秒</small></td>
                    <td><?php echo dg_e($m['reason']); ?></td>
                    <td><a class="btn btn-xs btn-warning" href="./call/callunmute.php?uid=<?php echo dg_e($m['user_id']); ?>" onclick="return confirm('确定解除该用户的禁言吗？');">解除</a></td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
            <div class="alert alert-warning" role="alert" style="margin-top:14px">
              手动禁言 / 临时封禁（同样阻止发帖、评论、聊天、私信，并写入审计日志）
            </div>
            <form action="./call/callmute.php" method="post" class="edit-form">
              <div class="row">
                <div class="col-md-4">
                  <div class="form-group">
                    <input class="form-control" type="text" name="uid" placeholder="用户 ID" required>
                  </div>
                </div>
                <div class="col-md-3">
                  <div class="form-group">
                    <input class="form-control" type="number" min="1" max="525600" name="minutes" value="60" placeholder="分钟">
                  </div>
                </div>
                <div class="col-md-5">
                  <div class="form-group">
                    <input class="form-control" type="text" name="reason" placeholder="原因（选填）">
                  </div>
                </div>
              </div>
              <div class="form-group">
                <button type="submit" class="btn btn-warning">手动禁言 / 临时封禁</button>
              </div>
            </form>
            <div class="alert alert-info" role="alert" style="margin-top:16px">
              相关入口：<a href="auditlog.php?action=automod">查看自动审核审计记录</a> ·
              <a href="verify.php">验证等级设置</a> ·
              <a href="auditlog.php">全部审计日志</a>
            </div>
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
