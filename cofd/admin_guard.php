<?php
/**
 * 后台统一权限守卫入口（G-07）
 * 所有 admin/ 下的可执行 PHP 文件在读取请求/写库之前 include 本文件。
 */
require_once __DIR__ . '/bootstrap.php';
dg_require_admin();
