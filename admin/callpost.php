<?php
require_once dirname(__DIR__, 1) . '/cofd/admin_guard.php';

include("./set.php");
include("../cofd/locokie.php");
require_once __DIR__ . '/../cofd/common.php';
require_once __DIR__ . '/../cofd/tags.php';
$delkey = $_GET['delkey'];
$bt = $_GET['bt'];
$nr = $_GET['nr'];
$fsdx = $_GET['dx'];
$allTags = dg_tags_all($conn);
$currentTagIds = array();
foreach (dg_post_tags($conn, $delkey) as $pt) $currentTagIds[] = (int)$pt['id'];
?>
<style>
	.custom-form-group {
  position: relative; 
  margin-bottom: 20px;
}

.custom-form-group .form-control {
  padding: 10px 15px;
  font-size: 1em;
  color: #fff;
  background: #222;
  border: none;
  border-radius: 8px;
  outline: none;
  box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
  transition: box-shadow 0.3s ease;
  appearance: none; 
}

.custom-form-group label {
  font-size: 1.2em;
  color: #09c;
  transition: color 0.3s ease;
  cursor: pointer;
}

.custom-form-group label:hover {
  color: #7df;
}
</style>
    <main class="lyear-layout-content">
    <div class="container-fluid">
        
        <div class="row">
        <div class="col-md-12">
            <div class="card">
            <div class="card-body">

                
                
            <div class="tab-content">
                <div class="tab-pane active">
        <form action="callyui.php?id=<?php echo dg_e($delkey); ?>" method="post" name="edit-form" class="edit-form">
                    <div class="form-group">
                    <label for="web_site_title">修改标题</label>
                    <input class="form-control" type="text" id="web_site_title" name="name" value="<?php echo dg_e($bt); ?>" placeholder="标题" >
                    </div>
                    <div class="form-group">
                    <label for="web_site_title">修改内容</label>
                   <textarea class="form-control" type="text" id="web_site_description" rows="2"   name="jl" placeholder="请输入公告内容"><?php echo dg_e($nr); ?></textarea>
                    </div>
                    <div class="form-group">
                    <label>帖子标签（最多 5 个）</label>
                    <div style="display:flex;flex-wrap:wrap;gap:12px">
                      <?php if (count($allTags)): foreach ($allTags as $t): ?>
                        <label style="display:inline-flex;align-items:center;gap:4px;color:#555">
                          <input type="checkbox" name="tag_ids[]" value="<?php echo (int)$t['id']; ?>"<?php echo in_array((int)$t['id'], $currentTagIds, true) ? ' checked' : ''; ?>>
                          #<?php echo dg_e((string)$t['name']); ?>
                        </label>
                      <?php endforeach; else: ?>
                        <span style="color:#888">暂无标签</span>
                      <?php endif; ?>
                    </div>
                    </div>
                    <div class="form-group">
                    <button type="submit" class="btn btn-primary m-r-5">确 定</button>
                    <button type="button" class="btn btn-default" onclick="javascript:history.back(-1);return false;">返 回</button>
                    </div>
                </form>
                </div>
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
   

