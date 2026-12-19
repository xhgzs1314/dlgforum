<?php require_once dirname(__DIR__, 2) . '/cofd/admin_guard.php'; ?>
<div class="tab-content">
                        <div class="tab-pane active">

                            <form action="./plugin/call/simple.php" method="post" name="edit-form" class="edit-form">
                                <div class="form-group">

                                    <label for="web_site_title">网站名(keyword)</label>
                                    <input class="form-control" type="text" id="web_site_title" name="title" value="<?php
require_once dirname(__DIR__, 2) . '/cofd/admin_guard.php';
 echo dg_e($setting_dexs_array['title']); ?>" placeholder="请输入网站名(标题关键字)">
                                
          </div>
          <div class="form-group">
                   <label for="web_site_description">管理员</label>
             <textarea class="form-control" id="web_site_description" rows="2" name="admin" placeholder="请输入管理员名"><?php echo dg_e($setting_dexs_array['admin']) ?></textarea>
           
          </div>
          <div class="form-group">
                   <label for="web_site_description">管理员-联系方式</label>
             <textarea class="form-control" id="web_site_description" rows="2" name="call" placeholder="请输入管理员联系方式"><?php echo dg_e($setting_dexs_array['call']) ?></textarea>
           
          </div>
             
          
                 <div class="form-group">
      <button type="submit" class="btn btn-primary m-r-5">保 存</button>
                    </div>
									
            </form>

    </div>
    </div>