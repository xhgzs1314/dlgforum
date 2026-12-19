<?php
/**
 * 板块管理（IA-01 三级容器：分类 → 板块 → 帖子）
 * - 两级树形列表：分类分组，板块归属其下；旧库无容器列时自动退化为平铺
 * - 新建分类 / 新建板块；板块支持 slug（语义 URL /user/c/<slug>）、排序、等级限制
 * - 板块行可跳转：帖子筛选 / 设置告示 / 板块权限（G-01）
 */
require_once dirname(__DIR__, 1) . '/cofd/admin_guard.php';
dg_require_admin_perm('admin.boards');

require('set.php');
include("../cofd/locokie.php");
require("../cofd/common.php");

$supportsTree = dg_post_class_supports_tree($conn);
$rows = array();
$res = $conn->query("SELECT * FROM post_class");
if ($res) {
    while ($r = $res->fetch_assoc()) {
        $r['type'] = isset($r['type']) ? (string)$r['type'] : 'board';
        $r['parent_id'] = isset($r['parent_id']) ? (string)$r['parent_id'] : '';
        $r['slug'] = isset($r['slug']) ? (string)$r['slug'] : '';
        $r['position'] = (int)($r['position'] ?? 0);
        $r['levels'] = (int)($r['levels'] ?? 0);
        $rows[] = $r;
    }
    $res->close();
}
usort($rows, function ($a, $b) {
    if ($a['position'] !== $b['position']) return $a['position'] - $b['position'];
    return strcmp((string)$a['names'], (string)$b['names']);
});

$cats = array();
$boards = array();
foreach ($rows as $r) {
    if ($supportsTree && $r['type'] === 'category') {
        $cats[$r['id']] = $r;
    } else {
        $boards[] = $r;
    }
}
$byParent = array();
foreach ($boards as $b) {
    $pid = isset($cats[$b['parent_id']]) ? $b['parent_id'] : '';
    $byParent[$pid][] = $b;
}
$catOrder = array_values($cats);
?>
<link rel="stylesheet" href="../ast/notice2.css" media="all">
<div id="modalOverlay" class="modal-overlay"></div>
<div id="myModal" class="modal-content">
    <span class="close">&times;</span>
    <p id="modalText" class="modal-content-wb">这里是详细内容</p>
</div>
<main class="lyear-layout-content">
  <div class="container-fluid">
    <div class="row">
      <div class="col-lg-12">
        <div class="card">
          <div class="card-body">
            <div class="alert alert-info" role="alert">
              板块结构（分类 → 板块）<?php if (!$supportsTree): ?> · 当前数据库尚未升级容器字段，请运行 <code>php install/migrate.php</code> 后使用分类功能<?php endif; ?>
            </div>
            <div class="scrollable-table-container">
              <table class="table table-bordered">
                <thead>
                  <tr>
                    <th style="width:90px">类型</th>
                    <th>名称</th>
                    <th style="width:130px">slug / 链接</th>
                    <th>描述</th>
                    <th style="width:90px">等级限制</th>
                    <th style="width:70px">排序</th>
                    <th style="width:230px">操作</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  function cl_badge($t) {
                      return $t === 'category'
                          ? '<span class="label label-warning">分类</span>'
                          : '<span class="label label-success">板块</span>';
                  }
                  function cl_ops($row, $isCat) {
                      $id = rawurlencode($row['id']);
                      $html = '<div class="btn-group">';
                      if (!$isCat) {
                          $html .= '<a class="btn btn-xs btn-default" href="callpostfromclass.php?skey=' . $id . '" title="帖子筛选" data-toggle="tooltip"><i class="fas fa-info-circle"></i></a>';
                          $html .= '<a class="btn btn-xs btn-default" href="callnoticeclassnew.php?skey=' . $id . '" title="设置告示" data-toggle="tooltip"><i class="mdi mdi-note-text"></i></a>';
                          $html .= '<a class="btn btn-xs btn-default" href="classperm.php?skey=' . $id . '" title="板块权限" data-toggle="tooltip"><i class="fas fa-user-shield"></i></a>';
                      }
                      $html .= '<a class="btn btn-xs btn-default" href="callclass.php?delkey=' . $id . '" title="编辑" data-toggle="tooltip"><i class="mdi mdi-pencil"></i></a>';
                      $html .= '<a class="btn btn-xs btn-default" href="callclassdel.php?delkey=' . $id . '" title="删除" data-toggle="tooltip"><i class="mdi mdi-window-close"></i></a>';
                      $html .= '</div>';
                      return $html;
                  }
                  function cl_row($row, $isCat, $indent = false) {
                      $slug = $row['slug'] !== '' ? $row['slug'] : '（自动=ID）';
                      $href = $isCat ? '' : dg_board_href($row);
                      echo '<tr' . ($indent ? ' style="background:rgba(0,0,0,0.04);"' : '') . '>';
                      echo '<td>' . cl_badge($isCat ? 'category' : 'board') . '</td>';
                      echo '<td>' . ($indent ? '└&nbsp;' : '') . dg_e($row['names']) . '</td>';
                      echo '<td>' . ($isCat ? '—' : '<a href="' . dg_e($href) . '" target="_blank" title="前台链接">' . dg_e($slug) . '</a>') . '</td>';
                      echo '<td>';
                      $escapedContent = htmlentities((string)$row['describeion'], ENT_QUOTES, 'UTF-8');
                      echo '<button class="button-jump" data-content="' . $escapedContent . '">查看</button>';
                      echo '</td>';
                      echo '<td>' . ($isCat ? '—' : (int)$row['levels']) . '</td>';
                      echo '<td>' . (int)$row['position'] . '</td>';
                      echo '<td>' . cl_ops($row, $isCat) . '</td>';
                      echo '</tr>';
                  }
                  // 分类 + 各自板块
                  foreach ($catOrder as $cat) {
                      cl_row($cat, true);
                      foreach ($byParent[$cat['id']] as $b) {
                          cl_row($b, false, true);
                      }
                  }
                  // 未分组板块
                  foreach ($byParent[''] as $b) {
                      cl_row($b, false);
                  }
                  ?>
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
            <div class="alert alert-info" role="alert">新建分类（板块的分组容器）</div>
            <form action="./call/callclassgg.php" method="post" name="cat-form" class="edit-form dg-cl-form">
              <input type="hidden" name="type" value="category">
              <div class="form-group">
                <label>分类名称</label>
                <input class="form-control" type="text" name="title" placeholder="例如：修行交流" required>
              </div>
              <div class="form-group">
                <label>分类 slug（可选，用于前台分组标识）</label>
                <input class="form-control" type="text" name="slug" placeholder="留空自动生成">
              </div>
              <div class="form-group">
                <label>排序（小在前）</label>
                <input class="form-control" type="number" name="position" value="0">
              </div>
              <div class="form-group">
                <label>分类描述</label>
                <textarea class="form-control" rows="2" name="zygg" placeholder="显示在板块总览的分组标题下"></textarea>
              </div>
              <input type="hidden" name="level" value="0">
              <div class="form-group">
                <button type="submit" class="btn btn-primary m-r-5">创建分类</button>
              </div>
            </form>
          </div>
        </div>
      </div>
      <div class="col-lg-6">
        <div class="card">
          <div class="card-body">
            <div class="alert alert-info" role="alert">新建板块（帖子归属的容器）</div>
            <form action="./call/callclassgg.php" method="post" name="board-form" class="edit-form dg-cl-form">
              <input type="hidden" name="type" value="board">
              <div class="form-group">
                <label>板块名称</label>
                <input class="form-control" type="text" name="title" placeholder="例如：功法心得" required>
              </div>
              <div class="form-group">
                <label>所属分类</label>
                <select class="form-control" name="parent_id">
                  <option value="">（顶级，不归组）</option>
                  <?php foreach ($catOrder as $cat): ?>
                    <option value="<?php echo dg_e($cat['id']); ?>"><?php echo dg_e($cat['names']); ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="form-group">
                <label>板块 slug（前台链接 /user/c/&lt;slug&gt;，留空自动生成）</label>
                <input class="form-control" type="text" name="slug" data-dg-slug-input placeholder="小写字母、数字、连字符">
              </div>
              <div class="form-group">
                <label>排序（小在前）</label>
                <input class="form-control" type="number" name="position" value="0">
              </div>
              <div class="form-group">
                <label>等级限制（0 为不限制，等级未达标者无法访问）</label>
                <input class="form-control" type="number" name="level" value="0" min="0">
              </div>
              <div class="form-group">
                <label>板块描述</label>
                <textarea class="form-control" rows="2" name="zygg" placeholder="请输入板块介绍"></textarea>
              </div>
              <div class="form-group">
                <button type="submit" class="btn btn-primary m-r-5">创建板块</button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</main>
<script>
(function () {
  // slug 自动推导：名称为 ASCII 时自动填充（可手动覆盖）
  document.querySelectorAll('.dg-cl-form').forEach(function (form) {
    var title = form.querySelector('input[name="title"]');
    var slug = form.querySelector('input[name="slug"]');
    if (!title || !slug) return;
    title.addEventListener('input', function () {
      var v = title.value.trim();
      if (!/^[\x20-\x7e]+$/.test(v)) return; // 非 ASCII 不自动填充
      var s = v.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, '');
      if (s && !slug.dataset.touched) slug.value = s;
    });
    slug.addEventListener('input', function () { slug.dataset.touched = '1'; });
  });
})();
</script>
<link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />
<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>
<script>
var modal = document.getElementById("myModal");
var modalText = modal.querySelector(".modal-content p");
var modalOverlay = document.getElementById("modalOverlay");
var buttons = document.querySelectorAll('.button-jump');
buttons.forEach(function(button) {
    button.onclick = function() {
        var detailContent = this.getAttribute('data-content');
        showModal(detailContent);
    };
});
function showModal(detailContent) {
  modal.style.display = "block";
    modalOverlay.style.display = "block";
    modalText.textContent = detailContent;
    modal.style.top = '50%';
    modal.style.left = '50%';
    modal.style.transform = 'translate(-50%, -50%)';
    var noticePopupContent = modal.querySelector('.modal-content img');
    if (noticePopupContent.scrollHeight > modal.scrollHeight) {
        noticePopupContent.style.overflowY = 'scroll';
        noticePopupContent.style.maxHeight = '80vh';
    }
}
var closeBtns = modal.querySelectorAll('.close');
closeBtns.forEach(function(closeBtn) {
    closeBtn.onclick = function() {
        hideModal();
    };
});
function hideModal() {
    modal.style.display = "none";
    modalOverlay.style.display = "none";
}
modalOverlay.onclick = function() {
    hideModal();
}
modal.addEventListener('click', function(event) {
    event.stopPropagation();
});
</script>
