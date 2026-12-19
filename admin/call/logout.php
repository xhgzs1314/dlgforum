<?php
require_once dirname(__DIR__, 2) . '/cofd/admin_guard.php';

require_once dirname(__DIR__, 2) . '/cofd/bootstrap.php';
dg_admin_logout();
dg_log('auth', 'admin_logout');
header('Location: /admin/login.php', true, 302);
exit;
