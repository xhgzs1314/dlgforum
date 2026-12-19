<?php
require_once __DIR__ . '/../cofd/admin_guard.php';
require_once __DIR__ . '/../cofd/common.php';
include("./set.php");
$force = isset($_GET['force']) && $_GET['force'] == '1';
?>
<main class="lyear-layout-content">
  <div class="container-fluid">
    <div class="row">
      <div class="col-lg-12">
        <div class="card">
          <div class="card-body">
            <?php if ($force): ?>
            <div class="alert alert-warning" role="alert">首次登录或初始口令必须在修改密码后才能使用后台其他功能。</div>
            <?php endif; ?>
            <form onsubmit="return false;">
              <div class="form-group">
                <label for="new-password">新密码[至少 8 位，需同时包含字母和数字]</label>
                <input type="password" class="form-control" id="pawoxg" name="pass" value="" placeholder="请输入新的密码！" autocomplete="new-password">
              </div>
              <div class="form-group">
                <label for="pawoxg2">确认新密码</label>
                <input type="password" class="form-control" id="pawoxg2" name="pass2" value="" placeholder="请再次输入新密码" autocomplete="new-password">
              </div>
              <p id="pwdMsg" style="color:#d9534f;"></p>
              <button type="submit" onclick="nextbutt(1)" class="btn btn-primary">修 改</button>
            </form>

          </div>
        </div>
      </div>
    </div>

  </div>
</main>
<script>
function nextbutt(step) {
	var xhr = new XMLHttpRequest();
	var newpass = document.getElementById('pawoxg').value;
	var newpass2 = document.getElementById('pawoxg2').value;
	var msg = document.getElementById('pwdMsg');
	if (newpass === '') {
		msg.textContent = '请填写密码！';
		return;
	}
	if (newpass.length < 8 || !/[A-Za-z]/.test(newpass) || !/\d/.test(newpass)) {
		msg.textContent = '密码至少 8 位，且需同时包含字母和数字';
		return;
	}
	if (newpass !== newpass2) {
		msg.textContent = '两次输入的密码不一致';
		return;
	}
	xhr.open('POST', './call/callpass.php', true);
	xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
	xhr.onreadystatechange = function() {
		if (xhr.readyState === 4) {
			if (xhr.status === 200 && xhr.responseText.trim() === 'succs') {
				try { sessionStorage.removeItem('users'); } catch (e) {}
				alert('密码修改成功，请重新登录');
				window.location.href = './login.php';
			} else {
				msg.textContent = xhr.responseText || '修改失败';
			}
		}
	};
	xhr.send('newpass=' + encodeURIComponent(newpass));
}
</script>
</main>
</div>
</div>
</body>

</html>
