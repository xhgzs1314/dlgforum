<?php
/**
 * 外部化密钥加载器（N-03）
 * 优先级：环境变量 DG_APP_TOKEN / DG_AES_KEY / DG_COOKIE_SECRET
 *        > cofd/secrets.local.php（不入库，安装时生成）
 *        > 首次运行时自动生成并写入 cofd/secrets.local.php
 */
if (!defined('DG_SECRETS_LOADED')) {
    define('DG_SECRETS_LOADED', true);

    $dg_env = function ($name) {
        $v = getenv($name);
        if ($v === false || $v === '') {
            $v = isset($_SERVER[$name]) ? $_SERVER[$name] : null;
        }
        return ($v === null || $v === '') ? null : (string)$v;
    };

    $dg_local = __DIR__ . '/secrets.local.php';
    $dg_data = array();
    if (is_file($dg_local)) {
        $dg_loaded = include $dg_local;
        if (is_array($dg_loaded)) {
            $dg_data = $dg_loaded;
        }
    }

    $dg_token = $dg_env('DG_APP_TOKEN');
    if ($dg_token === null) {
        $dg_token = isset($dg_data['app_token']) && $dg_data['app_token'] !== '' ? $dg_data['app_token'] : null;
    }
    $dg_aes = $dg_env('DG_AES_KEY');
    if ($dg_aes === null) {
        $dg_aes = isset($dg_data['aes_key']) && $dg_data['aes_key'] !== '' ? $dg_data['aes_key'] : null;
    }
    $dg_cookie = $dg_env('DG_COOKIE_SECRET');
    if ($dg_cookie === null) {
        $dg_cookie = isset($dg_data['cookie_secret']) && $dg_data['cookie_secret'] !== '' ? $dg_data['cookie_secret'] : null;
    }

    $dg_generated = false;
    if ($dg_token === null) {
        $dg_token = bin2hex(random_bytes(16));
        $dg_generated = true;
    }
    if ($dg_aes === null) {
        $dg_aes = dg_secrets_random_key32();
        $dg_generated = true;
    }
    if ($dg_cookie === null) {
        $dg_cookie = bin2hex(random_bytes(32));
        $dg_generated = true;
    }

    if ($dg_generated && !is_file($dg_local)) {
        $dg_payload = array(
            'app_token' => $dg_token,
            'aes_key' => $dg_aes,
            'cookie_secret' => $dg_cookie,
        );
        $dg_php = "<?php\n// 自动生成的本机密钥文件，请勿提交到版本库或泄露。\nreturn " . var_export($dg_payload, true) . ";\n";
        @file_put_contents($dg_local, $dg_php, LOCK_EX);
        @chmod($dg_local, 0600);
    }

    $dg_pay = $dg_env('DG_PAY_KEY');
    if ($dg_pay === null) {
        $dg_pay = isset($dg_data['pay_key']) && $dg_data['pay_key'] !== '' ? $dg_data['pay_key'] : null;
    }
    if ($dg_pay === null) {
        // 由本机随机 Cookie 密钥派生，避免在源码中写死支付加密口令
        $dg_pay = substr(hash_hmac('sha256', 'dg-pay-key', $dg_cookie), 0, 16);
    }

    define('DG_APP_TOKEN', $dg_token);
    define('DG_AES_KEY', dg_aes_normalize($dg_aes));
    define('DG_COOKIE_SECRET', $dg_cookie);
    define('DG_PAY_KEY', $dg_pay);
}

function dg_secrets_random_key32()
{
    $chars = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
    $out = '';
    for ($i = 0; $i < 32; $i++) {
        $out .= $chars[random_int(0, strlen($chars) - 1)];
    }
    return $out;
}

/** AES-256-CBC 需要 32 字节密钥，长度不足时用 HMAC 派生，过长截断 */
function dg_aes_normalize($key)
{
    $key = (string)$key;
    if (strlen($key) === 32) {
        return $key;
    }
    return substr(hash('sha256', $key, true), 0, 32);
}
