<?php
/**
 * 集中日志（N-05）
 * 应用/审计日志写入 cofd/logs/app-YYYY-MM-DD.log（JSON Lines）
 * PHP 错误写入 cofd/logs/php-error.log
 */
if (!function_exists('dg_log_dir')) {
    function dg_log_dir()
    {
        $dir = __DIR__ . '/logs';
        if (!is_dir($dir)) {
            @mkdir($dir, 0700, true);
        }
        return $dir;
    }

    function dg_log($channel, $message, array $context = array())
    {
        $record = array(
            'ts' => date('c'),
            'channel' => (string)$channel,
            'msg' => (string)$message,
            'ip' => isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '',
            'uid' => isset($_SERVER['DG_LOG_UID']) ? $_SERVER['DG_LOG_UID'] : '',
            'uri' => isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : '',
        );
        if (!empty($context)) {
            $record['ctx'] = $context;
        }
        $line = json_encode($record, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        if ($line === false) {
            $line = '{"ts":"' . date('c') . '","channel":"log","msg":"json_encode_failed"}';
        }
        @file_put_contents(dg_log_dir() . '/app-' . date('Y-m-d') . '.log', $line . PHP_EOL, FILE_APPEND | LOCK_EX);
    }
}
