<?php
/**
 * 前台会话校验（N-07 / N-05）
 * - 服务端校验 HMAC 签名 Cookie（dg_user），未登录直接 302 到登录页
 * - 向页面注入动态 token / AES 密钥（N-03 外置密钥，供前端加密使用）
 * - 不再依赖明文 user_key_<id> Cookie，也不再 error_reporting(0)
 */
require_once __DIR__ . '/bootstrap.php';

if (!function_exists('dg_safetp_boot')) {
    function dg_safetp_boot()
    {
        static $booted = false;
        if ($booted) {
            return;
        }
        $booted = true;

        if (!defined('DG_SAFETP_JSON')) {
            $sess = dg_user_session();
            if (!$sess) {
                dg_require_user();
            }
            $uid = (string)$sess['uid'];
            $GLOBALS['currentUser'] = array($uid);
            $GLOBALS['dg_uid'] = $uid;
            if (!isset($_SERVER['DG_LOG_UID'])) {
                $_SERVER['DG_LOG_UID'] = $uid;
            }
            if (PHP_SAPI !== 'cli' && !headers_sent()) {
                echo '<script>(function(){';
                echo 'window.DG_TOKEN=' . dg_js(DG_APP_TOKEN) . ';';
                echo 'window.DG_AES_KEY=' . dg_js(DG_AES_KEY) . ';';
                echo 'window.DG_UID=' . dg_js($uid) . ';';
                echo 'window.DG_ROLE_COLOR=' . dg_js(dg_role_color_for(dg_perm_conn(), $uid)) . ';';
                echo 'var serverUserKey=' . dg_js(array($uid)) . ';';
                echo 'try{var u=sessionStorage.getItem("user");if(u===null||u===""){u=' . dg_js($uid) . ';sessionStorage.setItem("user",u);}';
                echo '}catch(e){}';
                echo '})();</script>';
            }
        }
    }
}

// 兼容旧页面要求 safetp.php 时直接可用的全局变量
dg_safetp_boot();
