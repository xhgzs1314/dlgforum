<?php
/**
 * D-06 附件上传接口
 * POST /user/api_upload.php  (multipart/form-data: token, file)
 * → {"type":"success","url":"/uploads/2026/12/xxxx.png","name":...,"size":...,"mime":...}
 *
 * 安全：登录 + DG_TOKEN 双鉴权；扩展名/MIME 白名单；大小上限；随机文件名；
 *       固定上传根目录 + realpath 校验，杜绝路径穿越；目录内禁止脚本执行。
 */
require_once __DIR__ . '/../cofd/bootstrap.php';
require_once __DIR__ . '/../cofd/common.php';

dg_require_post_raw_token();
$sess = dg_require_user_api();
$uid = (string)$sess['uid'];

if (!isset($_FILES['file']) || !is_array($_FILES['file']) || $_FILES['file']['error'] !== UPLOAD_ERR_OK) {
    dg_json_response(array('type' => 'error', 'message' => '未收到文件或上传失败'), 400);
}
$file = $_FILES['file'];

$MAX_BYTES = 5 * 1024 * 1024; // 5MB
if ($file['size'] <= 0 || $file['size'] > $MAX_BYTES) {
    dg_json_response(array('type' => 'error', 'message' => '文件大小需在 1B ~ 5MB 之间'), 400);
}
if (!is_uploaded_file($file['tmp_name'])) {
    dg_json_response(array('type' => 'error', 'message' => '非法上传来源'), 400);
}

// 白名单：扩展名 → 允许 MIME（按内容嗅探校验，不信任客户端 filename）
$ALLOW = array(
    'png'  => array('image/png'),
    'jpg'  => array('image/jpeg'),
    'jpeg' => array('image/jpeg'),
    'gif'  => array('image/gif'),
    'webp' => array('image/webp'),
    'svg'  => array('image/svg+xml'),
    'txt'  => array('text/plain'),
    'pdf'  => array('application/pdf'),
    'zip'  => array('application/zip', 'application/x-zip-compressed'),
);
$rawName = isset($file['name']) ? (string)$file['name'] : '';
$ext = strtolower(pathinfo($rawName, PATHINFO_EXTENSION));
if (!isset($ALLOW[$ext])) {
    dg_json_response(array('type' => 'error', 'message' => '不允许的文件类型'), 415);
}

// 用 finfo 读取真实 MIME；SVG 额外做危险标签拦截
$finfo = function_exists('finfo_open') ? @finfo_open(FILEINFO_MIME_TYPE) : false;
$mime = $finfo ? (string)@finfo_file($finfo, $file['tmp_name']) : '';
if ($finfo) @finfo_close($finfo);
if ($mime && !in_array($mime, $ALLOW[$ext], true)) {
    dg_json_response(array('type' => 'error', 'message' => '文件内容类型与扩展名不符'), 415);
}
if ($ext === 'svg') {
    $svg = @file_get_contents($file['tmp_name']);
    if ($svg === false || preg_match('/<\s*(script|foreignObject|animate|set)\b|on[a-z]+\s*=|javascript:/i', $svg)) {
        dg_json_response(array('type' => 'error', 'message' => 'SVG 含不安全内容'), 415);
    }
}

$root = realpath(__DIR__ . '/..') . DIRECTORY_SEPARATOR . 'uploads';
$sub = date('Y') . DIRECTORY_SEPARATOR . date('m');
$dir = $root . DIRECTORY_SEPARATOR . $sub;
if (!is_dir($dir) && !@mkdir($dir, 0755, true)) {
    dg_json_response(array('type' => 'error', 'message' => '无法创建上传目录'), 500);
}
$realDir = realpath($dir);
if (!$realDir || strpos($realDir, realpath($root)) !== 0) {
    dg_json_response(array('type' => 'error', 'message' => '上传路径非法'), 400);
}

$newName = date('His') . '_' . bin2hex(random_bytes(12)) . '_' . substr(sha1($uid), 0, 8) . '.' . $ext;
$dest = $realDir . DIRECTORY_SEPARATOR . $newName;
if (!@move_uploaded_file($file['tmp_name'], $dest)) {
    dg_json_response(array('type' => 'error', 'message' => '保存文件失败'), 500);
}
@chmod($dest, 0644);

$url = '/uploads/' . date('Y') . '/' . date('m') . '/' . $newName;
// 元数据入库（表不存在时不影响上传主流程）
if (isset($conn) && $conn instanceof mysqli) {
    $stmt = @$conn->prepare('INSERT INTO `attachment` (`owner_id`,`path`,`original_name`,`mime`,`size`) VALUES (?,?,?,?,?)');
    if ($stmt) {
        $sizeInt = (int)$file['size'];
        $stmt->bind_param('ssssi', $uid, $url, $rawName, $mime, $sizeInt);
        @$stmt->execute();
        $stmt->close();
    }
}
if (function_exists('dg_log')) {
    dg_log('upload', 'attachment_created', array('uid' => $uid, 'url' => $url, 'size' => (int)$file['size'], 'mime' => $mime));
}
dg_json_response(array(
    'type' => 'success',
    'url' => $url,
    'name' => $rawName,
    'size' => (int)$file['size'],
    'mime' => $mime,
));
