<?php
/**
 * PHP 内置开发服务器路由（IA-02 / IA-06）
 * 启动：php -S 127.0.0.1:8090 -t . router.php
 * 作用：把语义化前端路由交给 /user/index.php（应用外壳），其余请求按原逻辑处理。
 */
if (isset($_SERVER['REQUEST_URI']) && ($_SERVER['REQUEST_URI'] === '/' || strpos($_SERVER['REQUEST_URI'], '/?') === 0)) {
    return false;
}
$uri = isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : '/';
// 开发服务器同样禁止直接访问敏感/内部路径（与 .htaccess 保持一致）
$blocked = false;
foreach (array('#^/(cofd|docs|vendor|phpmailer)(/|$)#', '#^/api/message/#', '#^/user/lts\.txt$#', '#^/admin/(lib|logs)/#') as $pat) {
    if (preg_match($pat, $uri)) { $blocked = true; break; }
}
if ($blocked) {
    http_response_code(403);
    header('Content-Type: text/plain; charset=utf-8');
    echo '403 Forbidden';
    return true;
}
$path = parse_url($uri, PHP_URL_PATH);
if ($path === false || $path === null) {
    $path = '/';
}

$semanticPatterns = array(
    '#^/user/?$#',
    '#^/user/(feed|channels|search|chat|compose|notices|messages|profile|checkin|shop|me)/?$#',
    '#^/user/t/[^/]+/?$#',
    '#^/user/c/[^/]+/?$#',
);
foreach ($semanticPatterns as $pattern) {
    if (preg_match($pattern, $path)) {
        // 若确实访问 /user/ 或 /user/index.php 由默认目录索引处理；这里统一交外壳
        $_SERVER['SCRIPT_NAME'] = '/user/index.php';
        $_SERVER['PHP_SELF'] = '/user/index.php';
        chdir(__DIR__ . '/user');
        require __DIR__ . '/user/index.php';
        return true;
    }
}
// 存在的真实文件 / 目录（含 .php 页面）交给内置服务器默认处理
$real = __DIR__ . $path;
if ($path !== '/' && (is_file($real) || is_dir($real))) {
    return false;
}
// 不存在的路径交给 404 页面
http_response_code(404);
require __DIR__ . '/404.php';
return true;
