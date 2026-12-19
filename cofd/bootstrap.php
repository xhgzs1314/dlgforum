<?php
/**
 * 公共启动：密钥、日志、会话、错误处理、安全响应头
 * 所有入口文件应 require 本文件（或通过 common.php / safetp.php 间接引入）
 */
require_once __DIR__ . '/secrets.php';
require_once __DIR__ . '/logger.php';
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/perm.php';
require_once __DIR__ . '/role_color.php';
require_once __DIR__ . '/settings.php';
require_once __DIR__ . '/audit.php';
require_once __DIR__ . '/moderation.php';
require_once __DIR__ . '/verify.php';
require_once __DIR__ . '/automod.php';

if (!defined('DG_BOOTSTRAPPED')) {
    define('DG_BOOTSTRAPPED', true);
    if (PHP_SAPI !== 'cli' && !ob_get_level()) {
        ob_start();
    }

    // 生产关闭页面错误显示，但完整写入错误日志（N-05）
    @ini_set('display_errors', '0');
    @ini_set('display_startup_errors', '0');
    @ini_set('log_errors', '1');
    @ini_set('error_log', dg_log_dir() . '/php-error.log');
    error_reporting(E_ALL);

    set_exception_handler(function ($e) {
        dg_log('exception', $e->getMessage(), array(
            'file' => $e->getFile(),
            'line' => $e->getLine(),
            'type' => get_class($e),
        ));
        if (!headers_sent()) {
            http_response_code(500);
        }
        echo '服务器内部错误，请稍后再试';
        exit;
    });

    if (PHP_SAPI !== 'cli' && !headers_sent()) {
        header('X-Content-Type-Options: nosniff');
        header('X-Frame-Options: SAMEORIGIN');
        header('Referrer-Policy: strict-origin-when-cross-origin');
        header('Permissions-Policy: geolocation=(), microphone=(), camera=()');
        header('X-XSS-Protection: 1; mode=block');
    }
}

if (!function_exists('dg_e')) {
    function dg_e($value)
    {
        return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    /** 安全输出到 <script> 上下文（默认 json_encode 可用 </script> 逃逸） */
    function dg_js($value)
    {
        return json_encode($value, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE);
    }

    function dg_json_response($data, $status = 200)
    {
        if (!headers_sent()) {
            http_response_code($status);
            header('Content-Type: application/json; charset=utf-8');
        }
        echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        exit;
    }

    function dg_check_token($token)
    {
        return is_string($token) && defined('DG_APP_TOKEN') && hash_equals(DG_APP_TOKEN, $token);
    }

    /**
     * 轻量 HTML 净化（N-02 存储型 XSS 防护）
     * 允许基础富文本标签，移除脚本/内联事件/危险协议。
     */
    function dg_sanitize_html($html)
    {
        $html = (string)$html;
        $html = preg_replace('#<\s*(script|style|iframe|object|embed|form|textarea|title|meta|link|base)\b[^>]*>.*?<\s*/\s*\1\s*>#is', '', $html);
        $html = preg_replace('#<\s*/?\s*(script|style|iframe|object|embed|form|textarea|title|meta|link|base)\b[^>]*>#is', '', $html);
        $html = preg_replace('/\s+on[a-z]+\s*=\s*("[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $html);
        $html = preg_replace('/\s+(href|src|xlink:href|action|formaction)\s*=\s*("\s*(?:javascript|vbscript|data:text\/html):[^"]*"|\'\s*(?:javascript|vbscript|data:text\/html):[^\']*\'|\s*(?:javascript|vbscript):[^\s>]*)/i', ' $1="#"', $html);
        $html = preg_replace('/<!--.*?-->/s', '', $html);
        return $html;
    }

    /** 解密前端通过 AES-256-CBC 加密的 token（N-03 密钥来自外部配置） */
    function dg_decrypt_aes_token($encryptedData, $ivHex)
    {
        if (!is_string($encryptedData) || !is_string($ivHex) || strlen($ivHex) !== 32 || !ctype_xdigit($ivHex)) {
            return null;
        }
        $iv = hex2bin($ivHex);
        $raw = base64_decode($encryptedData, true);
        if ($raw === false) {
            return null;
        }
        $plain = openssl_decrypt($raw, 'AES-256-CBC', DG_AES_KEY, OPENSSL_RAW_DATA, $iv);
        return $plain === false ? null : $plain;
    }

    /** 校验 JSON 接口的 AES token，失败直接返回 JSON 并退出 */
    function dg_require_post_aes_token($data)
    {
        if (!isset($_SERVER['REQUEST_METHOD']) || strtoupper($_SERVER['REQUEST_METHOD']) !== 'POST') {
            dg_json_response(array('type' => 'error', 'message' => '非法请求'), 405);
        }
        $enc = isset($data['token']) ? $data['token'] : null;
        $iv = isset($data['afx']) ? $data['afx'] : null;
        $plain = dg_decrypt_aes_token($enc, $iv);
        if ($plain === null) {
            dg_json_response(array('type' => 'error', 'message' => '解密失败'), 400);
        }
        if (!hash_equals(DG_APP_TOKEN, $plain)) {
            dg_json_response(array('type' => 'error', 'message' => '验证失败'), 403);
        }
        return true;
    }

    function dg_require_post_raw_token()
    {
        if (!isset($_SERVER['REQUEST_METHOD']) || strtoupper($_SERVER['REQUEST_METHOD']) !== 'POST') {
            http_response_code(405);
            exit;
        }
        $auth = isset($_POST['token']) ? $_POST['token'] : null;
        if (!dg_check_token($auth)) {
            dg_log('auth', 'token_rejected', array('uri' => isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : ''));
            http_response_code(403);
            exit;
        }
    }
}
