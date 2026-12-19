<?php
/**
 * 自动审核 / 慢模式 / 禁言（G-03）
 *
 * 规则类型：keyword（关键词，逗号/换行/竖线分隔）、regex（正则）、link（链接）
 * 规则动作：block（拦截不落库）、replace（替换敏感词后放行）、
 *          alert（放行并写入审计日志 mod-log）、mute（拦截并禁言若干分钟）
 * 作用范围：all / post / comment / chat / dm
 *
 * 慢模式：服务端按 (scope, user_id) 计时，返回 429 + retry_after（前端仅展示）
 * 禁言：user_mute 表，未到期前所有发言链路统一拒绝
 */
if (!function_exists('dg_automod_types')) {
    function dg_automod_types()
    {
        return array('keyword' => '关键词', 'regex' => '正则表达式', 'link' => '链接检测');
    }
}
if (!function_exists('dg_automod_scopes')) {
    function dg_automod_scopes()
    {
        return array('all' => '全站', 'post' => '帖子', 'comment' => '评论', 'chat' => '公共聊天', 'dm' => '私信');
    }
}
if (!function_exists('dg_automod_actions')) {
    function dg_automod_actions()
    {
        return array('block' => '拦截（不落库）', 'replace' => '替换敏感词', 'alert' => '仅告警（写入审计）', 'mute' => '拦截并禁言');
    }
}

if (!function_exists('dg_automod_rules')) {
    function dg_automod_rules($conn, $onlyEnabled = true)
    {
        static $cache = array();
        $ck = $onlyEnabled ? 'on' : 'all';
        if (array_key_exists($ck, $cache)) {
            return $cache[$ck];
        }
        $rows = array();
        if (!dg_table_exists($conn, 'automod_rule')) {
            $cache[$ck] = $rows;
            return $rows;
        }
        $sql = $onlyEnabled ? "SELECT * FROM automod_rule WHERE enabled = 1 ORDER BY id ASC" : "SELECT * FROM automod_rule ORDER BY id ASC";
        $res = @$conn->query($sql);
        if ($res) {
            while ($r = $res->fetch_assoc()) {
                $rows[] = $r;
            }
            $res->close();
        }
        $cache[$ck] = $rows;
        return $rows;
    }
}

if (!function_exists('dg_automod_regex')) {
    /** 将规则中的正则规范为可执行模式；无效返回 null */
    function dg_automod_regex($pattern)
    {
        $p = trim((string)$pattern);
        if ($p === '') {
            return null;
        }
        $candidate = $p;
        $first = substr($p, 0, 1);
        $last = substr($p, -1);
        // 已自带常见定界符（/pattern/i 或 ~pattern~u）
        if (in_array($first, array('/', '~', '#', '@', '%'), true)) {
            $pos = strrpos($p, $first);
            if ($pos > 0) {
                $candidate = $p;
            } else {
                $candidate = '~' . str_replace('~', '\~', $p) . '~iu';
            }
        } else {
            $candidate = '~' . str_replace('~', '\~', $p) . '~iu';
        }
        if (@preg_match($candidate, '') === false) {
            return null;
        }
        return $candidate;
    }
}

if (!function_exists('dg_automod_terms')) {
    function dg_automod_terms($pattern)
    {
        $parts = preg_split('/[\r\n,，|]+/u', (string)$pattern, -1, PREG_SPLIT_NO_EMPTY);
        $out = array();
        if (is_array($parts)) {
            foreach ($parts as $p) {
                $p = trim($p);
                if ($p !== '') {
                    $out[] = $p;
                }
            }
        }
        $out = array_values(array_unique($out));
        return $out;
    }
}

if (!function_exists('dg_html_text_transform')) {
    /** 只对 HTML 文本节点执行回调，不触碰标签与属性 */
    function dg_html_text_transform($html, $callback)
    {
        $parts = preg_split('/(<[^>]*>)/u', (string)$html, -1, PREG_SPLIT_DELIM_CAPTURE);
        if (!is_array($parts)) {
            return $callback((string)$html);
        }
        foreach ($parts as $i => $part) {
            if ($part === '') {
                continue;
            }
            if (substr($part, 0, 1) === '<' && substr($part, -1) === '>') {
                continue;
            }
            $parts[$i] = call_user_func($callback, $part);
        }
        return implode('', $parts);
    }
}

if (!function_exists('dg_automod_apply_rule_to_text')) {
    /**
     * 对单个字段执行单条规则
     * @return array('matched'=>bool,'text'=>string)
     */
    function dg_automod_apply_rule_to_text($rule, $text, $doReplace = false, $isHtml = false)
    {
        $text = (string)$text;
        if ($text === '') {
            return array('matched' => false, 'text' => $text);
        }
        $type = (string)($rule['type'] ?? 'keyword');
        $replacement = (string)($rule['replacement'] ?? '');
        if ($replacement === '') {
            $replacement = '***';
        }
        $matched = false;
        $apply = function ($segment) use (&$matched, $type, $rule, $doReplace, $replacement) {
            $segment = (string)$segment;
            if ($type === 'keyword') {
                $terms = dg_automod_terms($rule['pattern'] ?? '');
                foreach ($terms as $term) {
                    $rx = '/' . preg_quote($term, '/') . '/iu';
                    if (@preg_match($rx, $segment)) {
                        $matched = true;
                        if ($doReplace) {
                            $segment = preg_replace_callback($rx, function () use ($replacement) {
                                return $replacement;
                            }, $segment);
                        }
                    }
                }
                return $segment;
            }
            if ($type === 'regex') {
                $rx = dg_automod_regex($rule['pattern'] ?? '');
                if ($rx === null) {
                    return $segment;
                }
                if (@preg_match($rx, $segment)) {
                    $matched = true;
                    if ($doReplace) {
                        $new = @preg_replace_callback($rx, function () use ($replacement) {
                            return $replacement;
                        }, $segment);
                        if ($new !== null) {
                            $segment = $new;
                        }
                    }
                }
                return $segment;
            }
            if ($type === 'link') {
                $rx = '~https?://[^\s<>"\']+|(?<![\w.])(?:www\.)[^\s<>"\']+~iu';
                if (@preg_match($rx, $segment)) {
                    $matched = true;
                    if ($doReplace) {
                        $new = @preg_replace_callback($rx, function () use ($replacement) {
                            return $replacement;
                        }, $segment);
                        if ($new !== null) {
                            $segment = $new;
                        }
                    }
                }
                return $segment;
            }
            return $segment;
        };

        if ($isHtml) {
            $newText = dg_html_text_transform($text, $apply);
            // 链接可能位于 href 属性中：匹配判定补充一次原始 HTML 扫描
            if (!$matched && $type === 'link') {
                if (preg_match('~https?://|www\.~iu', $text)) {
                    $matched = true;
                }
            }
            return array('matched' => $matched, 'text' => $newText);
        }
        $newText = $apply($text);
        return array('matched' => $matched, 'text' => $newText);
    }
}

if (!function_exists('dg_automod_excerpt')) {
    function dg_automod_excerpt($text, $len = 160)
    {
        $s = html_entity_decode(strip_tags((string)$text), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $s = preg_replace('/\s+/u', ' ', trim($s));
        if (mb_strlen($s, 'UTF-8') > $len) {
            $s = mb_substr($s, 0, $len, 'UTF-8') . '…';
        }
        return $s;
    }
}

if (!function_exists('dg_automod_evaluate')) {
    /**
     * 对一组字段执行自动审核
     * @param array $fields name => array('text'=>string,'html'=>bool)
     * @param string $scope post/comment/chat/dm
     * @return array('blocked'=>bool,'message'=>string,'fields'=>array,'rule'=>array|null)
     */
    function dg_automod_evaluate($conn, $uid, $fields, $scope, $context = '')
    {
        $texts = array();
        $flags = array();
        foreach ($fields as $name => $def) {
            $texts[$name] = (string)($def['text'] ?? '');
            $flags[$name] = !empty($def['html']);
        }
        $rules = dg_automod_rules($conn, true);
        if (!count($rules)) {
            return array('blocked' => false, 'message' => '', 'fields' => $texts, 'rule' => null);
        }
        foreach ($rules as $rule) {
            $rs = (string)($rule['scope'] ?? 'all');
            if ($rs !== 'all' && $rs !== $scope) {
                continue;
            }
            $action = (string)($rule['action'] ?? 'block');
            $matchedFields = array();
            $newTexts = $texts;
            foreach ($fields as $name => $def) {
                $current = $texts[$name];
                if ($current === '') {
                    continue;
                }
                $res = dg_automod_apply_rule_to_text($rule, $current, $action === 'replace', !empty($flags[$name]));
                if ($res['matched']) {
                    $matchedFields[] = $name;
                    if ($action === 'replace') {
                        $newTexts[$name] = $res['text'];
                    }
                }
            }
            if (!count($matchedFields)) {
                continue;
            }
            $firstField = $matchedFields[0];
            $origExcerpt = dg_automod_excerpt($texts[$firstField]);
            $logPayload = array(
                'rule_id' => (int)$rule['id'],
                'rule_name' => (string)$rule['name'],
                'rule_type' => (string)$rule['type'],
                'rule_action' => $action,
                'scope' => (string)$scope,
                'context' => (string)$context,
                'fields' => $matchedFields,
                'excerpt' => $origExcerpt,
            );
            if ($action === 'block') {
                dg_audit('automod.block', 'user', (string)$uid, null, $logPayload);
                return array(
                    'blocked' => true,
                    'message' => '消息触发自动审核规则「' . $rule['name'] . '」，已被拦截。',
                    'fields' => $texts,
                    'rule' => $rule,
                );
            }
            if ($action === 'mute') {
                $mins = max(1, (int)($rule['duration_minutes'] ?? 60));
                dg_mute_apply($conn, $uid, $mins, '自动审核规则：' . $rule['name'], 'automod:' . (int)$rule['id']);
                dg_audit('automod.mute', 'user', (string)$uid, null, array_merge($logPayload, array('duration_minutes' => $mins)));
                return array(
                    'blocked' => true,
                    'message' => '消息触发自动审核规则「' . $rule['name'] . '」，你已被禁言 ' . $mins . ' 分钟。',
                    'fields' => $texts,
                    'rule' => $rule,
                );
            }
            if ($action === 'replace') {
                $texts = $newTexts;
                $afterExcerpt = dg_automod_excerpt($texts[$firstField]);
                dg_audit('automod.replace', 'user', (string)$uid, array('excerpt' => $origExcerpt), array_merge($logPayload, array('after_excerpt' => $afterExcerpt)));
                continue;
            }
            // alert：放行但写入审计（mod-log）
            dg_audit('automod.alert', 'user', (string)$uid, null, $logPayload);
        }
        return array('blocked' => false, 'message' => '', 'fields' => $texts, 'rule' => null);
    }
}

if (!function_exists('dg_automod_parse_input')) {
    /**
     * 校验并规范化规则表单输入
     * @return array('ok'=>bool,'error'=>string,'data'=>array)
     */
    function dg_automod_parse_input($src)
    {
        $types = dg_automod_types();
        $scopes = dg_automod_scopes();
        $actions = dg_automod_actions();
        $name = trim((string)($src['name'] ?? ''));
        $type = (string)($src['type'] ?? 'keyword');
        $pattern = trim((string)($src['pattern'] ?? ''));
        $scope = (string)($src['scope'] ?? 'all');
        $action = (string)($src['action'] ?? 'block');
        $replacement = trim((string)($src['replacement'] ?? '***'));
        $duration = isset($src['duration_minutes']) ? (int)$src['duration_minutes'] : 60;
        $enabled = isset($src['enabled']) && (string)$src['enabled'] === '1' ? 1 : 0;
        if ($name === '') {
            return array('ok' => false, 'error' => '规则名称必填', 'data' => array());
        }
        if (!isset($types[$type])) {
            return array('ok' => false, 'error' => '规则类型不正确', 'data' => array());
        }
        if ($type !== 'link') {
            if ($pattern === '') {
                return array('ok' => false, 'error' => '匹配内容不能为空', 'data' => array());
            }
            if ($type === 'keyword' && !count(dg_automod_terms($pattern))) {
                return array('ok' => false, 'error' => '关键词规则至少需要一个关键词', 'data' => array());
            }
            if ($type === 'regex' && dg_automod_regex($pattern) === null) {
                return array('ok' => false, 'error' => '正则表达式无效（可直接写 暴[力] 或 /暴[力]/i）', 'data' => array());
            }
        }
        if (!isset($scopes[$scope])) {
            return array('ok' => false, 'error' => '作用范围不正确', 'data' => array());
        }
        if (!isset($actions[$action])) {
            return array('ok' => false, 'error' => '处置动作不正确', 'data' => array());
        }
        if ($replacement === '') {
            $replacement = '***';
        }
        $replacement = substr($replacement, 0, 255);
        if ($duration < 1) {
            $duration = 60;
        }
        if ($duration > 525600) {
            $duration = 525600;
        }
        return array('ok' => true, 'error' => '', 'data' => array(
            'name' => substr($name, 0, 100),
            'type' => $type,
            'pattern' => $pattern,
            'scope' => $scope,
            'action' => $action,
            'replacement' => $replacement,
            'duration_minutes' => $duration,
            'enabled' => $enabled,
        ));
    }
}

/* ---------------- 禁言（mute） ---------------- */
if (!function_exists('dg_mute_apply')) {
    function dg_mute_apply($conn, $uid, $minutes, $reason = '', $by = 'system')
    {
        if (!dg_table_exists($conn, 'user_mute')) {
            @$conn->query("CREATE TABLE IF NOT EXISTS `user_mute` (
                `user_id` varchar(255) NOT NULL,
                `muted_until` datetime NOT NULL,
                `reason` varchar(255) DEFAULT NULL,
                `created_by` varchar(255) DEFAULT NULL,
                `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
                PRIMARY KEY (`user_id`),
                KEY `idx_user_mute_until` (`muted_until`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
        }
        $minutes = max(1, (int)$minutes);
        $uid = (string)$uid;
        $reason = substr((string)$reason, 0, 255);
        $by = substr((string)$by, 0, 255);
        $sql = "INSERT INTO user_mute (user_id, muted_until, reason, created_by, created_at)
                VALUES (?, DATE_ADD(NOW(), INTERVAL {$minutes} MINUTE), ?, ?, NOW())
                ON DUPLICATE KEY UPDATE muted_until = VALUES(muted_until), reason = VALUES(reason), created_by = VALUES(created_by), created_at = NOW()";
        $stmt = @$conn->prepare($sql);
        if (!$stmt) {
            return false;
        }
        $stmt->bind_param('sss', $uid, $reason, $by);
        $ok = $stmt->execute();
        $stmt->close();
        return (bool)$ok;
    }
}

if (!function_exists('dg_mute_status')) {
    /** 返回 null（未禁言）或 array(muted, until, remaining, reason) */
    function dg_mute_status($conn, $uid)
    {
        if (!dg_table_exists($conn, 'user_mute')) {
            return null;
        }
        $stmt = @$conn->prepare("SELECT reason, DATE_FORMAT(muted_until, '%Y-%m-%d %H:%i:%s') AS until_str,
            GREATEST(TIMESTAMPDIFF(SECOND, NOW(), muted_until), 0) AS remain
            FROM user_mute WHERE user_id = ? AND muted_until > NOW() LIMIT 1");
        if (!$stmt) {
            return null;
        }
        $uid = (string)$uid;
        $stmt->bind_param('s', $uid);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        if (!$row) {
            return null;
        }
        return array(
            'muted' => true,
            'until' => (string)$row['until_str'],
            'remaining' => (int)$row['remain'],
            'reason' => (string)($row['reason'] ?? ''),
        );
    }
}

if (!function_exists('dg_mute_gate')) {
    function dg_mute_gate($conn, $uid)
    {
        $st = dg_mute_status($conn, $uid);
        if (!$st) {
            return null;
        }
        return array(
            'type' => 'error',
            'code' => 'user_muted',
            'until' => $st['until'],
            'remaining' => $st['remaining'],
            'message' => '你已被禁言至 ' . $st['until'] . '（剩余 ' . $st['remaining'] . ' 秒' . ($st['reason'] !== '' ? '，原因：' . $st['reason'] : '') . '）',
        );
    }
}

if (!function_exists('dg_mute_clear')) {
    function dg_mute_clear($conn, $uid)
    {
        if (!dg_table_exists($conn, 'user_mute')) {
            return true;
        }
        $stmt = @$conn->prepare("DELETE FROM user_mute WHERE user_id = ?");
        if (!$stmt) {
            return false;
        }
        $uid = (string)$uid;
        $stmt->bind_param('s', $uid);
        $ok = $stmt->execute();
        $stmt->close();
        return (bool)$ok;
    }
}

/* ---------------- 慢模式（服务端限流） ---------------- */
if (!function_exists('dg_rate_limit_seconds')) {
    /** 读取某 scope 的慢模式秒数：site_setting 优先；聊天回落 api/config.json[0]（毫秒） */
    function dg_rate_limit_seconds($conn, $scope)
    {
        $key = 'slowmode_' . $scope;
        $v = dg_setting_get($conn, $key, null);
        if ($v !== null && $v !== '') {
            return max(0, (int)$v);
        }
        if ($scope === 'chat') {
            $cfgPath = __DIR__ . '/../api/config.json';
            $raw = @file_get_contents($cfgPath);
            $cfg = json_decode((string)$raw, true);
            if (is_array($cfg) && isset($cfg[0])) {
                return max(0, (int)floor(((int)$cfg[0]) / 1000));
            }
        }
        return 0;
    }
}

if (!function_exists('dg_slowmode_check')) {
    /**
     * 慢模式检查并在放行时记录本次发言时间
     * @return array('allowed'=>bool,'retry_after'=>int,'seconds'=>int,'message'=>string)
     */
    function dg_slowmode_check($conn, $scope, $uid)
    {
        $seconds = dg_rate_limit_seconds($conn, $scope);
        if ($seconds <= 0) {
            return array('allowed' => true, 'retry_after' => 0, 'seconds' => 0, 'message' => '');
        }
        if (!dg_table_exists($conn, 'rate_limit')) {
            @$conn->query("CREATE TABLE IF NOT EXISTS `rate_limit` (
                `scope` varchar(64) NOT NULL,
                `user_id` varchar(255) NOT NULL,
                `last_at` datetime NOT NULL,
                PRIMARY KEY (`scope`, `user_id`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
        }
        $scope = (string)$scope;
        $uid = (string)$uid;
        $stmt = @$conn->prepare("SELECT GREATEST(TIMESTAMPDIFF(SECOND, last_at, NOW()), 0) AS elapsed FROM rate_limit WHERE scope = ? AND user_id = ? LIMIT 1");
        if ($stmt) {
            $stmt->bind_param('ss', $scope, $uid);
            $stmt->execute();
            $row = $stmt->get_result()->fetch_assoc();
            $stmt->close();
            if ($row) {
                $elapsed = (int)$row['elapsed'];
                if ($elapsed < $seconds) {
                    $retry = max(1, $seconds - $elapsed);
                    return array(
                        'allowed' => false,
                        'retry_after' => $retry,
                        'seconds' => $seconds,
                        'message' => '发言过快，请 ' . $retry . ' 秒后再试（慢模式 ' . $seconds . ' 秒）',
                    );
                }
            }
        }
        $up = @$conn->prepare("INSERT INTO rate_limit (scope, user_id, last_at) VALUES (?, ?, NOW()) ON DUPLICATE KEY UPDATE last_at = NOW()");
        if ($up) {
            $up->bind_param('ss', $scope, $uid);
            $up->execute();
            $up->close();
        }
        return array('allowed' => true, 'retry_after' => 0, 'seconds' => $seconds, 'message' => '');
    }
}
