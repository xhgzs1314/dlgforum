<?php
/**
 * 服务端会话与鉴权（N-07 / G-06 / G-07）
 * 使用 HMAC 签名 Cookie：dg_user（前台） / dg_admin（后台）
 * Cookie 属性：HttpOnly + SameSite=Lax + Secure（HTTPS 或本机回环时）
 * 不依赖 sessionStorage 做服务端校验。
 */
require_once __DIR__ . '/secrets.php';

if (!function_exists('dg_b64url_enc')) {
    function dg_b64url_enc($data)
    {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }

    function dg_b64url_dec($data)
    {
        $pad = strlen($data) % 4;
        if ($pad) {
            $data .= str_repeat('=', 4 - $pad);
        }
        return base64_decode(strtr($data, '-_', '+/'), true);
    }

    function dg_is_https()
    {
        if (!empty($_SERVER['HTTPS']) && strtolower((string)$_SERVER['HTTPS']) !== 'off') {
            return true;
        }
        if (!empty($_SERVER['HTTP_X_FORWARDED_PROTO']) && strtolower((string)$_SERVER['HTTP_X_FORWARDED_PROTO']) === 'https') {
            return true;
        }
        if (!empty($_SERVER['SERVER_PORT']) && (int)$_SERVER['SERVER_PORT'] === 443) {
            return true;
        }
        return false;
    }

    function dg_is_local_host()
    {
        $host = isset($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : '';
        $host = strtolower(preg_replace('/:\d+$/', '', $host));
        $host = trim($host, '[]');
        return in_array($host, array('localhost', '127.0.0.1', '::1'), true);
    }

    function dg_cookie_options($expires = 0)
    {
        $secure = dg_is_https() || dg_is_local_host();
        if (getenv('DG_COOKIE_SECURE') === '0') {
            $secure = false;
        }
        return array(
            'expires' => $expires,
            'path' => '/',
            'httponly' => true,
            'secure' => $secure,
            'samesite' => 'Lax',
        );
    }

    function dg_sign_payload(array $payload)
    {
        $json = json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        $body = dg_b64url_enc($json);
        $sig = dg_b64url_enc(hash_hmac('sha256', $body, DG_COOKIE_SECRET, true));
        return $body . '.' . $sig;
    }

    function dg_verify_payload($raw)
    {
        if (!is_string($raw) || strpos($raw, '.') === false) {
            return null;
        }
        list($body, $sig) = explode('.', $raw, 2);
        $expect = dg_b64url_enc(hash_hmac('sha256', $body, DG_COOKIE_SECRET, true));
        if (!hash_equals($expect, $sig)) {
            return null;
        }
        $json = dg_b64url_dec($body);
        if ($json === false) {
            return null;
        }
        $payload = json_decode($json, true);
        if (!is_array($payload)) {
            return null;
        }
        if (!isset($payload['exp']) || (int)$payload['exp'] < time() - 30) {
            return null;
        }
        return $payload;
    }

    function dg_set_auth_cookie($name, array $payload)
    {
        $value = dg_sign_payload($payload);
        $opts = dg_cookie_options((int)$payload['exp']);
        if (PHP_SAPI !== 'cli') {
            setcookie($name, $value, $opts);
        }
        $_COOKIE[$name] = $value;
        return $value;
    }

    function dg_clear_auth_cookie($name)
    {
        $opts = dg_cookie_options(time() - 3600);
        if (PHP_SAPI !== 'cli') {
            setcookie($name, '', $opts);
        }
        unset($_COOKIE[$name]);
    }

    /* ---------------- 前台用户会话 ---------------- */
    function dg_user_session()
    {
        static $cached = false;
        if ($cached !== false) {
            return $cached;
        }
        $cached = null;
        if (isset($_COOKIE['dg_user'])) {
            $p = dg_verify_payload($_COOKIE['dg_user']);
            if ($p && isset($p['t'], $p['uid']) && $p['t'] === 'user') {
                // L-03：封禁/踢出后已签发的 Cookie 立即失效（不等待 7 天过期）
                $ban = function_exists('dg_user_ban_status') ? dg_user_ban_status(dg_perm_conn(), (string)$p['uid']) : null;
                if ($ban) {
                    $GLOBALS['dg_ban_info'] = $ban;
                    dg_log('auth', 'user_session_banned', array('uid' => (string)$p['uid'], 'kind' => $ban['kind']));
                    dg_logout_user();
                    return $cached;
                }
                $cached = $p;
            }
        }
        return $cached;
    }

    function dg_login_user($uid)
    {
        $uid = (string)$uid;
        if (isset($_SERVER['DG_LOG_UID']) === false) {
            $_SERVER['DG_LOG_UID'] = $uid;
        }
        return dg_set_auth_cookie('dg_user', array(
            't' => 'user',
            'uid' => $uid,
            'iat' => time(),
            'exp' => time() + 7 * 86400,
            'n' => bin2hex(random_bytes(6)),
        ));
    }

    function dg_logout_user()
    {
        dg_clear_auth_cookie('dg_user');
        dg_clear_auth_cookie('user_key');
        if (isset($_COOKIE)) {
            foreach (array_keys($_COOKIE) as $k) {
                if (strpos($k, 'user_key_') === 0) {
                    dg_clear_auth_cookie($k);
                }
            }
        }
    }

    function dg_wants_json()
    {
        $accept = isset($_SERVER['HTTP_ACCEPT']) ? $_SERVER['HTTP_ACCEPT'] : '';
        $xrw = isset($_SERVER['HTTP_X_REQUESTED_WITH']) ? $_SERVER['HTTP_X_REQUESTED_WITH'] : '';
        if (stripos($accept, 'application/json') !== false || strtolower($xrw) === 'xmlhttprequest') {
            return true;
        }
        $uri = isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : '';
        return (bool)preg_match('/\/api\/|ssearch\.php|callplus\.php|calllog\.php|callpass\.php/', $uri);
    }

    /** 前台页面：未登录则 302 到登录页 */
    function dg_require_user()
    {
        $s = dg_user_session();
        if (!$s) {
            if (isset($GLOBALS['dg_ban_info'])) {
                if (dg_wants_json()) {
                    if (!headers_sent()) {
                        header('Content-Type: application/json; charset=utf-8');
                        http_response_code(403);
                    }
                    echo json_encode(array('type' => 'error', 'code' => 'user_banned', 'message' => '账号已被封禁或踢出'), JSON_UNESCAPED_UNICODE);
                    exit;
                }
                if (!headers_sent()) {
                    header('Location: /ban.php', true, 302);
                }
                exit;
            }
            dg_log('auth', 'user_session_missing', array('uri' => isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : ''));
            if (dg_wants_json()) {
                if (!headers_sent()) {
                    header('Content-Type: application/json; charset=utf-8');
                    http_response_code(401);
                }
                echo json_encode(array('type' => 'error', 'message' => '未登录或登录已过期'), JSON_UNESCAPED_UNICODE);
                exit;
            }
            if (!headers_sent()) {
                header('Location: /user/lgreg.php', true, 302);
            }
            exit;
        }
        return $s;
    }

    /** JSON 接口：未登录返回 401 JSON */
    function dg_require_user_api()
    {
        $s = dg_user_session();
        if (!$s) {
            if (isset($GLOBALS['dg_ban_info'])) {
                if (!headers_sent()) {
                    header('Content-Type: application/json; charset=utf-8');
                    http_response_code(403);
                }
                echo json_encode(array('type' => 'error', 'code' => 'user_banned', 'message' => '账号已被封禁或踢出'), JSON_UNESCAPED_UNICODE);
                exit;
            }
            dg_log('auth', 'api_user_unauthorized', array('uri' => isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : ''));
            if (!headers_sent()) {
                header('Content-Type: application/json; charset=utf-8');
                http_response_code(401);
            }
            echo json_encode(array('type' => 'error', 'message' => '未登录或登录已过期'), JSON_UNESCAPED_UNICODE);
            exit;
        }
        return $s;
    }

    /* ---------------- 后台管理员会话 ---------------- */
    function dg_admin_session()
    {
        static $cached = false;
        if ($cached !== false) {
            return $cached;
        }
        $cached = null;
        if (isset($_COOKIE['dg_admin'])) {
            $p = dg_verify_payload($_COOKIE['dg_admin']);
            if ($p && isset($p['t'], $p['u']) && $p['t'] === 'admin') {
                $cached = $p;
            }
        }
        return $cached;
    }

    function dg_login_admin($username, $mustChange = false)
    {
        $_SERVER['DG_LOG_UID'] = 'admin:' . $username;
        return dg_set_auth_cookie('dg_admin', array(
            't' => 'admin',
            'u' => (string)$username,
            'mc' => $mustChange ? 1 : 0,
            'iat' => time(),
            'exp' => time() + 12 * 3600,
            'n' => bin2hex(random_bytes(6)),
        ));
    }

    function dg_admin_logout()
    {
        dg_clear_auth_cookie('dg_admin');
    }

    /**
     * 后台统一权限守卫（G-07）
     * - 未登录：403（JSON 请求返回 JSON）
     * - 首次登录待改密(mc=1)：除改密/退出外全部拒绝，页面请求跳转 gapwp.php?force=1
     */
    function dg_require_admin()
    {
        static $done = false;
        if ($done) {
            return dg_admin_session();
        }
        $session = dg_admin_session();
        if (!$session) {
            dg_log('admin_guard', 'denied_unauth', array('uri' => isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : ''));
            if (!headers_sent()) {
                http_response_code(403);
                header('Content-Type: text/html; charset=utf-8');
                header('X-Robots-Tag: noindex');
            }
            echo '<!DOCTYPE html><html lang="zh-CN"><head><meta charset="utf-8"><title>403 Forbidden</title></head><body><h1>403 无权访问</h1><p>请先登录后台管理。</p><p><a href="/admin/login.php">前往登录</a></p></body></html>';
            exit;
        }
        $script = isset($_SERVER['SCRIPT_NAME']) ? str_replace('\\', '/', $_SERVER['SCRIPT_NAME']) : '';
        $base = basename($script);
        $allowedWhenMustChange = in_array($base, array('gapwp.php', 'callpass.php', 'logout.php'), true);
        if (!empty($session['mc']) && !$allowedWhenMustChange) {
            dg_log('admin_guard', 'denied_must_change_password', array('uri' => isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : ''));
            if (dg_wants_json() || (isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD'] !== 'GET')) {
                if (!headers_sent()) {
                    http_response_code(403);
                    header('Content-Type: application/json; charset=utf-8');
                }
                echo json_encode(array('type' => 'error', 'message' => '首次登录必须先修改默认密码'), JSON_UNESCAPED_UNICODE);
                exit;
            }
            if (!headers_sent()) {
                header('Location: /admin/gapwp.php?force=1', true, 302);
            }
            exit;
        }
        $done = true;
        return $session;
    }

    function dg_refresh_admin_session($username, $mustChange = false)
    {
        return dg_login_admin($username, $mustChange);
    }

    /* ---------------- 密码校验 ---------------- */
    function dg_password_hash($plain)
    {
        return password_hash((string)$plain, PASSWORD_DEFAULT);
    }

    function dg_verify_password($plain, $stored)
    {
        $stored = (string)$stored;
        if ($stored === '') {
            return false;
        }
        $info = password_get_info($stored);
        if (!empty($info['algo'])) {
            return password_verify((string)$plain, $stored);
        }
        // 兼容旧明文数据：比对成功后由调用方升级为 password_hash
        return hash_equals($stored, (string)$plain);
    }

    function dg_password_is_hashed($stored)
    {
        $info = password_get_info((string)$stored);
        return !empty($info['algo']);
    }

    function dg_password_policy_error($plain)
    {
        $plain = (string)$plain;
        if (strlen($plain) < 8) {
            return '密码至少需要 8 位';
        }
        if (!preg_match('/[A-Za-z]/', $plain) || !preg_match('/\d/', $plain)) {
            return '密码必须同时包含字母和数字';
        }
        $weak = array('12345678', '123456789', 'password', 'admin123', 'qwerty123', '11111111', '1234567890');
        if (in_array(strtolower($plain), $weak, true)) {
            return '密码过于简单，请更换更复杂的密码';
        }
        return '';
    }

    /** 生成随机初始密码（含大小写+数字） */
    function dg_random_password($length = 14)
    {
        $sets = array(
            'abcdefghijkmnpqrstuvwxyz',
            'ABCDEFGHJKLMNPQRSTUVWXYZ',
            '23456789',
        );
        $all = $sets[0] . $sets[1] . $sets[2];
        $pwd = '';
        foreach ($sets as $set) {
            $pwd .= $set[random_int(0, strlen($set) - 1)];
        }
        while (strlen($pwd) < $length) {
            $pwd .= $all[random_int(0, strlen($all) - 1)];
        }
        return str_shuffle($pwd);
    }
}
