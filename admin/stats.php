<?php
/**
 * L-04：站点分析 / 数据看板
 * 7/30 天趋势：DAU、新增成员、发帖、评论、举报；服务端聚合 + 本地 echarts 渲染。
 */
require_once dirname(__DIR__, 1) . '/cofd/admin_guard.php';
dg_require_admin_perm('admin.settings');

include("./set.php");
include("../cofd/locokie.php");
require("../cofd/common.php");

$days = isset($_GET['days']) ? (int)$_GET['days'] : 7;
$days = in_array($days, array(7, 30), true) ? $days : 7;
$labels = array();
for ($i = $days - 1; $i >= 0; $i--) {
    $labels[] = date('Y-m-d', strtotime('-' . $i . ' days'));
}
$index = array();
foreach ($labels as $k => $d) {
    $index[$d] = $k;
}
$series = array(
    'dau' => array_fill(0, $days, 0),
    'users' => array_fill(0, $days, 0),
    'posts' => array_fill(0, $days, 0),
    'comments' => array_fill(0, $days, 0),
    'reports' => array_fill(0, $days, 0),
);
$start = $labels[0] . ' 00:00:00';
function stats_fill(&$series, $key, $index, $rows)
{
    if (!$rows) {
        return;
    }
    while ($r = $rows->fetch_assoc()) {
        $d = (string)$r['d'];
        if (isset($index[$d])) {
            $series[$key][$index[$d]] = (int)$r['n'];
        }
    }
}
$u = $conn->prepare("SELECT DATE(created_at) d, COUNT(*) n FROM user WHERE created_at >= ? GROUP BY DATE(created_at)");
if ($u) {
    $u->bind_param('s', $start);
    $u->execute();
    stats_fill($series, 'users', $index, $u->get_result());
    $u->close();
}
$p = $conn->prepare("SELECT DATE(timei) d, COUNT(*) n FROM post WHERE timei >= ? GROUP BY DATE(timei)");
if ($p) {
    $p->bind_param('s', $start);
    $p->execute();
    stats_fill($series, 'posts', $index, $p->get_result());
    $p->close();
}
$c = $conn->prepare("SELECT DATE(created_at) d, COUNT(*) n FROM comments WHERE created_at >= ? GROUP BY DATE(created_at)");
if ($c) {
    $c->bind_param('s', $start);
    $c->execute();
    stats_fill($series, 'comments', $index, $c->get_result());
    $c->close();
}
if (dg_table_exists($conn, 'report')) {
    $r = $conn->prepare("SELECT DATE(created_at) d, COUNT(*) n FROM report WHERE created_at >= ? GROUP BY DATE(created_at)");
    if ($r) {
        $r->bind_param('s', $start);
        $r->execute();
        stats_fill($series, 'reports', $index, $r->get_result());
        $r->close();
    }
}
$a = $conn->prepare("SELECT DATE(d) d, COUNT(DISTINCT uid) n FROM (
    SELECT DATE(timei) d, fromer uid FROM post WHERE timei >= ?
    UNION ALL
    SELECT DATE(created_at) d, user_id uid FROM comments WHERE created_at >= ?
) x GROUP BY DATE(d)");
if ($a) {
    $a->bind_param('ss', $start, $start);
    $a->execute();
    stats_fill($series, 'dau', $index, $a->get_result());
    $a->close();
}
$totals = array();
foreach ($series as $key => $values) {
    $totals[$key] = array_sum($values);
}
$chartData = array('days' => $days, 'labels' => $labels, 'series' => $series, 'totals' => $totals);
?>
<main class="lyear-layout-content">
  <div class="container-fluid">
    <div class="page-header">
      <h4>站点分析</h4>
      <p class="text-muted">近 7 / 30 天活跃与内容趋势；数据由服务端按日期聚合，切换后即时刷新。</p>
    </div>
    <div class="mb-3">
      <a class="btn btn-sm <?php echo $days === 7 ? 'btn-primary' : 'btn-secondary'; ?>" href="stats.php?days=7">近 7 天</a>
      <a class="btn btn-sm <?php echo $days === 30 ? 'btn-primary' : 'btn-secondary'; ?>" href="stats.php?days=30">近 30 天</a>
    </div>
    <div class="row" id="statsCards">
      <?php foreach (array('dau' => '活跃成员(人次)', 'users' => '新增成员', 'posts' => '发帖', 'comments' => '评论', 'reports' => '举报') as $key => $label): ?>
      <div class="col-sm-6 col-lg-2">
        <div class="card"><div class="card-body">
          <p class="h6 text-muted"><?php echo dg_e($label); ?></p>
          <p class="h3" data-stat-total="<?php echo dg_e($key); ?>"><?php echo (int)$totals[$key]; ?></p>
        </div></div>
      </div>
      <?php endforeach; ?>
    </div>
    <div class="card">
      <div class="card-header"><h5>趋势图（近 <?php echo (int)$days; ?> 天）</h5></div>
      <div class="card-body">
        <div id="statsChart" data-days="<?php echo (int)$days; ?>" style="width:100%;height:380px;"></div>
        <p class="text-muted" id="statsChartNote" style="display:none">图表脚本未加载；下方数据表仍可查看。</p>
      </div>
    </div>
    <div class="card">
      <div class="card-header"><h5>逐日数据</h5></div>
      <div class="card-body table-responsive">
        <table class="table table-bordered table-sm" id="statsTable">
          <thead><tr><th>日期</th><th>活跃成员</th><th>新增成员</th><th>发帖</th><th>评论</th><th>举报</th></tr></thead>
          <tbody>
            <?php foreach ($labels as $k => $label): ?>
            <tr data-date="<?php echo dg_e($label); ?>">
              <td><?php echo dg_e($label); ?></td>
              <td data-stat="dau"><?php echo (int)$series['dau'][$k]; ?></td>
              <td data-stat="users"><?php echo (int)$series['users'][$k]; ?></td>
              <td data-stat="posts"><?php echo (int)$series['posts'][$k]; ?></td>
              <td data-stat="comments"><?php echo (int)$series['comments'][$k]; ?></td>
              <td data-stat="reports"><?php echo (int)$series['reports'][$k]; ?></td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</main>
<script src="../ast/js/lay-module/echarts/echarts.js"></script>
<script>
window.DG_STATS = <?php echo dg_js($chartData); ?>;
(function () {
  var d = window.DG_STATS;
  if (!window.echarts) {
    document.getElementById('statsChartNote').style.display = 'block';
    return;
  }
  var chart = echarts.init(document.getElementById('statsChart'));
  var names = { dau: '活跃成员', users: '新增成员', posts: '发帖', comments: '评论', reports: '举报' };
  var colors = { dau: '#5865F2', users: '#57F287', posts: '#FEE75C', comments: '#ED4245', reports: '#9b8cff' };
  chart.setOption({
    tooltip: { trigger: 'axis' },
    legend: { data: Object.keys(names).map(function (k) { return names[k]; }) },
    grid: { left: 40, right: 24, top: 56, bottom: 32 },
    xAxis: { type: 'category', data: d.labels, boundaryGap: false },
    yAxis: { type: 'value', minInterval: 1 },
    series: Object.keys(names).map(function (k) {
      return { name: names[k], type: 'line', smooth: true, showSymbol: d.days <= 7,
        itemStyle: { color: colors[k] }, lineStyle: { width: 2 }, data: d.series[k] };
    })
  });
  window.addEventListener('resize', function () { chart.resize(); });
})();
</script>
</div>
</div>
</body>
</html>
