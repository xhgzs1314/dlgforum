<?php
/**
 * 旧后台鉴权入口（仅做兼容）：改为服务端守卫
 * 真正的登录态由 cofd/auth.php 的签名 Cookie（dg_admin）提供。
 */
require_once __DIR__ . '/admin_guard.php';
