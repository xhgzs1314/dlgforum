<?php
require_once dirname(__DIR__, 1) . '/cofd/admin_guard.php';

include("./set.php");
include("../cofd/locokie.php");
$delkey = $_GET['delkey'];
$bt = $_GET['bt'];
$nr = $_GET['nr'];
$fsdx = $_GET['dx'];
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
    <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />
<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>
   
    <main class="lyear-layout-content">
    <div class="container-fluid">
        
        <div class="row">
        <div class="col-md-12">
            <div class="card">
            <div class="card-body">

                
                
            <div class="tab-content">
                <div class="tab-pane active">
        <form action="./call/callyui.php?id=<?php echo dg_e($delkey); ?>" method="post" name="edit-form" class="edit-form">
                    <div class="form-group">
                    <label for="web_site_title">修改商品名</label>
                    <input class="form-control" type="text" id="web_site_title" name="name" value="<?php echo dg_e($delkey); ?>" placeholder="商品名" >
                    </div>
                    <div class="form-group">
                    <label for="web_site_title">修改商品介绍</label>
                   <textarea class="form-control" type="text" id="web_site_description" rows="2"   name="jl" placeholder="商品介绍"><?php echo dg_e($bt); ?></textarea>
                    </div>
                    <div class="form-group">
                    <label for="web_site_title">修改商品价格</label>
                   <textarea class="form-control" type="text" id="web_site_description" rows="2"   name="jl" placeholder="商品"><?php echo dg_e($nr); ?></textarea>
                    </div>
                    <div class="form-group">
                    <label for="web_site_title">修改商品回调码</label>
                   <textarea class="form-control" type="text" id="web_site_description" rows="2"   name="jl" placeholder="请输入公告内容"><?php echo dg_e($fsdx); ?></textarea>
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
<script>
  $(document).ready(function() {
    $("#web_site_dx").append('<option value="0">全体用户</option>');
    $('#web_site_dx').select2({
        placeholder: "选择用户",
        allowClear: true,
        multiple: true, 
        ajax: {
            url: 'ssearch.php',
            dataType: 'json',
            delay: 250,
            data: function (params) {
                return {
                    search: params.term
                };
            },
            processResults: function (data) {
                var results = [{
                    id: '0',
                    text: '全体用户'
                }];
                results = results.concat($.map(data.results, function (item) {
                    return {
                        id: item.id, 
                        text: item.username 
                    };
                }));
                return {
                    results: results
                };
            },
            cache: true
        },
        templateResult: function (data) {
            return data.text || '全体用户';
        },
        templateSelection: function (data) {
            return data.text || '全体用户';
        }
    });


});
    </script>
</html>
   

