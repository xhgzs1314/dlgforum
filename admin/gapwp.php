<?php
require('../cofd/common.php');
include("./set.php");
include("../cofd/locokie.php");
?>
<main class="lyear-layout-content">
  <div class="container-fluid">
    <div class="row">
      <div class="col-lg-12">
        <div class="card">
          <div class="card-body">
              <div class="form-group">
              </div>
              <div class="form-group">
                <label for="new-password">密码[妥善保管,一旦忘记请前往数据库users表查找]</label>
                <input type="text" class="form-control" id="pawoxg"  name="pass" value="" placeholder="请输入新的密码！">
              </div>
              <button type="submit" onclick="nextbutt(1)"  class="btn btn-primary">修 改</button>
            </form>

          </div>
        </div>
      </div>

    </div>

  </div>
<script>
function nextbutt(step) {
	var xhr = new XMLHttpRequest();
	var newpass = document.getElementById('pawoxg').value;
	if (newpass === "") {
	    alert('请填写密码！');      
	    return;     
	} 
		  xhr.open("POST", "./call/callpass.php", false);
		  xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");    
		  xhr.onreadystatechange = function() {  
		      if (xhr.readyState === 4) {   
		          if (xhr.status === 200) {   
					sessionStorage.removeItem('users');
		            window.location.href = './login.php'; 	
		          } else {     
		              alert("请求发生错误");   
		          }    
		      }    
		  };    
		  xhr.send("newpass=" + newpass);     
}
</script>
</main>
</div>
</div>
</body>

</html>