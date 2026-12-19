<?php
/**
 * 验证等级 / 新用户门槛设置（G-02）
 * 服务端权威：发帖 / 评论 / 公共聊天 / 私信统一校验，不依赖前端静默验证
 */
require_once dirname(__DIR__, 1) . '/cofd/admin_guard.php';
dg_require_admin_perm('admin.settings');

require('set.php');
include("../cofd/locokie.php");
require("../cofd/common.php");

$level = dg_verify_level($conn);
$levels = dg_verify_levels();
?>
<link rel="stylesheet" href="../ast/notice2.css" media="all">
<main class="lyear-layout-content">
  <div class="container-fluid">
    <div class="row">
      <div class="col-lg-8">
        <div class="card">
          <div class="card-body">
            <div class="alert alert-info" role="alert">
              验证等级 · 新用户门槛（G-02） · 当前生效：<b><?php echo dg_e($levels[$level]['label']); ?></b>
              —— <?php echo dg_e($levels[$level]['desc']); ?>
            </div>
            <form action="./call/callverify.php" method="post" class="edit-form">
              <div class="form-group">
                <label>验证等级</label>
                <select class="form-control" name="verification_level">
                  <?php foreach ($levels as $k => $v): ?>
                    <option value="<?php echo (int)$k; ?>"<?php echo $k === $level ? ' selected' : ''; ?>>
                      <?php echo dg_e($k . ' · ' . $v['label'] . ' — ' . $v['desc']); ?>
                    </option>
                  <?php endforeach; ?>
                </select>
                <small class="help-block">保存后立即对前台发言链路生效：发布帖子、发表评论/回复、公共聊天室、私信。</small>
              </div>
              <div class="form-group">
                <button type="submit" class="btn btn-primary m-r-5">保存验证等级</button>
                <a class="btn btn-default" href="auditlog.php?action=settings.verify">查看设置审计记录</a>
              </div>
            </form>
          </div>
        </div>
      </div>
      <div class="col-lg-4">
        <div class="card">
          <div class="card-body">
            <div class="alert alert-warning" role="alert">判定规则（全部由服务端判定）</div>
            <ul style="line-height:1.9;color:#555;padding-left:18px;margin:0">
              <li><b>0 无限制</b>：不设门槛，保持旧行为。</li>
              <li><b>1 低</b>：账号已绑定格式合法的邮箱。</li>
              <li><b>2 中</b>：注册时间满 5 分钟（user.created_at）。</li>
              <li><b>3 高</b>：注册满 10 分钟且绑定邮箱。</li>
              <li><b>4 最高</b>：注册满 30 分钟、绑定邮箱且道行达到 1 阶（1000 穗币）。</li>
            </ul>
            <p style="color:#888;margin-top:12px;font-size:12px">
              前端静默验证仅作体验层，不能作为安全依据；即使绕过前端直接调用接口，服务端仍会按当前等级拒绝不达标账号发言。
            </p>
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
