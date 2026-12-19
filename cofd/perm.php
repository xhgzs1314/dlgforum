<?php
/**
 * 权限与角色解析核心（G-01 / IA-01）
 *
 * 数据模型（install/tables_ext.sql）：
 *  - role / user_role / permission ：全局角色与授权（白名单语义：
 *    permission 表中存在 (角色, perm_key, allowed=1) 行才视为授权）。
 *  - board_overwrite ：板块级覆盖（view/post/reply），mode 1=allow 0=deny，
 *    role_id=0 代表 @everyone；某板块没有任何覆盖行时完全继承全局。
 *
 * 解析规则：
 *  1. 板块键：任一命中角色（含 @everyone）存在 deny 行 → 拒绝（deny 胜 allow）；
 *     否则存在 allow 行 → 允许；否则回落——view 默认允许、post 回落 content.post、
 *     reply 回落 content.comment。
 *  2. 全局键：命中角色白名单放行；permission 表整体为空（旧库未配置）时全部放行，
 *     保持升级前行为，一旦后台保存过任意角色权限即切换为白名单语义。
 *  3. admin.* 键仅后台会话身份（admin:<username>）可持有；后台会话视为
 *     超级管理员（隐式 admin 角色），兼容旧后台"登录即可用"的行为。
 *
 * 本文件只定义函数（惰性取库连接），在 cofd/bootstrap.php 中随 auth.php 一并加载。
 */

if (!function_exists('dg_table_has_column')) {
    /** 结构探测（每请求每列缓存一次），供读写新列前做旧库兼容分支 */
    function dg_table_has_column($conn, $table, $column)
    {
        static $cache = array();
        $key = $table . '.' . $column;
        if (array_key_exists($key, $cache)) {
            return $cache[$key];
        }
        $t = preg_replace('/[^A-Za-z0-9_]/', '', (string)$table);
        $c = str_replace("'", '', (string)$column);
        $ok = false;
        if ($conn instanceof mysqli) {
            $res = @$conn->query("SHOW COLUMNS FROM `" . $t . "` LIKE '" . $c . "'");
            $ok = $res && $res->num_rows > 0;
            if ($res) {
                $res->close();
            }
        }
        $cache[$key] = $ok;
        return $ok;
    }
}

if (!function_exists('dg_perm_conn')) {
    /** 优先复用页面已建立的 $conn，否则按 config.php 自行建立 */
    function dg_perm_conn()
    {
        global $conn;
        if (isset($conn) && $conn instanceof mysqli && empty($conn->connect_error)) {
            return $conn;
        }
        static $own = null;
        if ($own === null) {
            require_once __DIR__ . '/../config.php';
            $own = new mysqli($db_host, $db_user, $db_pass, $db_name);
            $own->set_charset('utf8mb4');
        }
        return $own;
    }
}

if (!function_exists('dg_perm_catalog')) {
    /** 全局权限目录（后台权限矩阵 UI 与校验共用） */
    function dg_perm_catalog()
    {
        return array(
            'content.post' => '发布帖子',
            'content.comment' => '发表评论',
            'mod.delete_post' => '删除他人帖子',
            'mod.ban_user' => '封禁用户',
            'admin.panel' => '进入管理后台',
            'admin.settings' => '站点设置',
            'admin.boards' => '板块与分类管理',
            'admin.posts' => '帖子审核管理',
            'admin.roles' => '角色权限管理',
            'admin.members' => '成员管理',
        );
    }
}

if (!function_exists('dg_perm_board_catalog')) {
    /** 板块级覆盖键目录 */
    function dg_perm_board_catalog()
    {
        return array(
            'view' => '查看板块',
            'post' => '在板块发帖',
            'reply' => '在板块回复',
        );
    }
}

if (!function_exists('dg_perm_roles_for')) {
    /**
     * 身份 → 角色 id 集合。
     * $identity：前台用户 id，或后台身份 'admin:<username>'。
     */
    function dg_perm_roles_for($conn, $identity, $isBackstage = false)
    {
        static $cache = array();
        $identity = (string)$identity;
        $ckey = ($isBackstage ? 'b:' : 'f:') . $identity;
        if (isset($cache[$ckey])) {
            return $cache[$ckey];
        }
        $ids = array();
        $res = @$conn->query("SELECT id FROM role WHERE is_default = 1");
        if ($res) {
            while ($r = $res->fetch_assoc()) {
                $ids[] = (int)$r['id'];
            }
            $res->close();
        }
        if ($identity !== '') {
            $stmt = @$conn->prepare("SELECT role_id FROM user_role WHERE user_id = ?");
            if ($stmt) {
                $stmt->bind_param('s', $identity);
                $stmt->execute();
                $rs = $stmt->get_result();
                while ($r = $rs->fetch_assoc()) {
                    $ids[] = (int)$r['role_id'];
                }
                $stmt->close();
            }
        }
        if ($isBackstage) {
            $res2 = @$conn->query("SELECT id FROM role WHERE slug = 'admin' LIMIT 1");
            if ($res2) {
                $row = $res2->fetch_assoc();
                if ($row) {
                    $ids[] = (int)$row['id'];
                }
                $res2->close();
            }
        }
        $ids = array_values(array_unique($ids));
        $cache[$ckey] = $ids;
        return $ids;
    }
}

if (!function_exists('dg_permission_rows_exist')) {
    /** permission 表是否已有任何配置行（空表 = 旧库未配置 → 全局键放行） */
    function dg_permission_rows_exist($conn)
    {
        static $cached = null;
        if ($cached !== null) {
            return $cached;
        }
        $res = @$conn->query("SELECT 1 FROM permission LIMIT 1");
        $cached = $res && $res->num_rows > 0;
        if ($res) {
            $res->close();
        }
        return $cached;
    }
}

if (!function_exists('dg_perm_has')) {
    /** 全局权限判定 */
    function dg_perm_has($conn, $uid, $key, $isBackstage = false)
    {
        $key = (string)$key;
        if (strpos($key, 'admin.') === 0 && !$isBackstage) {
            return false;
        }
        if ($isBackstage) {
            return true; // 后台会话隐式超级管理员
        }
        $roles = dg_perm_roles_for($conn, (string)$uid, false);
        if (!count($roles)) {
            return false;
        }
        if (!dg_permission_rows_exist($conn)) {
            return true; // 兼容：旧库未配置权限矩阵时保持旧行为
        }
        $marks = implode(',', array_fill(0, count($roles), '?'));
        $types = str_repeat('i', count($roles)) . 's';
        $params = $roles;
        $params[] = $key;
        $stmt = @$conn->prepare("SELECT 1 FROM permission WHERE role_id IN ($marks) AND perm_key = ? AND allowed = 1 LIMIT 1");
        if (!$stmt) {
            return false;
        }
        $refs = array();
        $refs[] = &$types;
        foreach ($params as $k => $v) {
            $refs[] = &$params[$k];
        }
        call_user_func_array(array($stmt, 'bind_param'), $refs);
        $stmt->execute();
        $found = $stmt->get_result()->num_rows > 0;
        $stmt->close();
        return $found;
    }
}

if (!function_exists('dg_perm_overwrite_rows')) {
    /** board_overwrite 全量缓存：[board_id][role_id][perm_key] => mode */
    function dg_perm_overwrite_rows($conn)
    {
        static $cached = null;
        if ($cached !== null) {
            return $cached;
        }
        $cached = array();
        if (!dg_table_has_column($conn, 'board_overwrite', 'board_id')) {
            return $cached;
        }
        $res = @$conn->query("SELECT board_id, role_id, perm_key, mode FROM board_overwrite");
        if ($res) {
            while ($r = $res->fetch_assoc()) {
                $b = (string)$r['board_id'];
                $rid = (int)$r['role_id'];
                $cached[$b][$rid][(string)$r['perm_key']] = (int)$r['mode'];
            }
            $res->close();
        }
        return $cached;
    }
}

if (!function_exists('dg_perm_board')) {
    /**
     * 板块级权限判定（view/post/reply）
     * 解析顺序（Discord 语义）：成员自身角色的覆盖行优先（deny 胜 allow），
     * 其次 @everyone 行，最后回落全局权限。
     */
    function dg_perm_board($conn, $uid, $boardId, $bkey, $isBackstage = false)
    {
        if ($isBackstage) {
            return true;
        }
        if (!in_array($bkey, array('view', 'post', 'reply'), true)) {
            return false;
        }
        $rows = dg_perm_overwrite_rows($conn);
        $boardRows = isset($rows[(string)$boardId]) ? $rows[(string)$boardId] : array();
        if (count($boardRows)) {
            $roles = dg_perm_roles_for($conn, (string)$uid, false);
            $denySelf = false;
            $allowSelf = false;
            $denyAll = false;
            $allowAll = false;
            foreach ($boardRows as $rid => $perms) {
                if (!isset($perms[$bkey])) {
                    continue;
                }
                $mode = (int)$perms[$bkey];
                if ($rid === 0) {
                    if ($mode === 0) $denyAll = true; else $allowAll = true;
                } elseif (in_array($rid, $roles, true)) {
                    if ($mode === 0) $denySelf = true; else $allowSelf = true;
                }
            }
            if ($denySelf) return false;
            if ($allowSelf) return true;
            if ($denyAll) return false;
            if ($allowAll) return true;
        }
        // 无覆盖行：回落全局语义
        if ($bkey === 'view') {
            return true;
        }
        if ($bkey === 'post') {
            return dg_perm_has($conn, $uid, 'content.post', false);
        }
        return dg_perm_has($conn, $uid, 'content.comment', false);
    }
}

if (!function_exists('dg_perm_visible_board_ids')) {
    /**
     * 可见板块 id 的**完整白名单**：受限板块按覆盖判定，未配置覆盖的板块默认可见。
     * 返回 null 表示"无任何板块配置过覆盖"（全部默认可见）。
     * 调用方仍需自行叠加等级（levels）过滤；noclass/空板块不受此集合约束。
     */
    function dg_perm_visible_board_ids($conn, $uid, $isBackstage = false)
    {
        if ($isBackstage) {
            return null;
        }
        $rows = dg_perm_overwrite_rows($conn);
        $restricted = array_keys($rows);
        if (!count($restricted)) {
            return null;
        }
        $allowed = array();
        $res = @$conn->query("SELECT id FROM post_class");
        if ($res) {
            while ($r = $res->fetch_assoc()) {
                $bid = (string)$r['id'];
                if (in_array($bid, $restricted, true)) {
                    if (dg_perm_board($conn, $uid, $bid, 'view', false)) {
                        $allowed[] = $bid;
                    }
                } else {
                    $allowed[] = $bid; // 未配置覆盖的板块默认可见
                }
            }
            $res->close();
        }
        return $allowed;
    }
}

if (!function_exists('dg_post_class_supports_tree')) {
    /** post_class 是否已具备三级容器列（旧库兼容分支） */
    function dg_post_class_supports_tree($conn)
    {
        return dg_table_has_column($conn, 'post_class', 'type')
            && dg_table_has_column($conn, 'post_class', 'parent_id')
            && dg_table_has_column($conn, 'post_class', 'slug')
            && dg_table_has_column($conn, 'post_class', 'position');
    }
}

if (!function_exists('dg_board_href')) {
    /** 板块语义链接：优先 slug，旧库/无 slug 回落 id */
    function dg_board_href($board)
    {
        $key = '';
        if (is_array($board)) {
            $key = (string)($board['slug'] ?? ($board['id'] ?? ''));
        } else {
            $key = (string)$board;
        }
        if ($key === '') {
            return '/user/channels';
        }
        return '/user/c/' . rawurlencode($key);
    }
}

if (!function_exists('dg_user_cultivation_level')) {
    /** 前台等级（spkcin/1000），供板块可见性与发帖校验使用 */
    function dg_user_cultivation_level($conn, $uid)
    {
        $uid = (string)$uid;
        if ($uid === '') {
            return 0;
        }
        $stmt = @$conn->prepare("SELECT spkcin FROM user WHERE id = ? LIMIT 1");
        if (!$stmt) {
            return 0;
        }
        $stmt->bind_param('s', $uid);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return floor((int)($row['spkcin'] ?? 0) / 1000);
    }
}

if (!function_exists('dg_slug_valid')) {
    /** slug 规则：1~64 位小写字母/数字/连字符，字母开头 */
    function dg_slug_valid($slug)
    {
        return (bool)preg_match('/^[a-z][a-z0-9-]{0,63}$/', (string)$slug);
    }
}

if (!function_exists('dg_slug_from_name')) {
    /** 由名称推导 slug：ASCII 可转换则转换，否则返回 ''（由调用方回落 id） */
    function dg_slug_from_name($name)
    {
        $name = trim((string)$name);
        if ($name === '' || !preg_match('/^[\x20-\x7e]+$/', $name)) {
            return '';
        }
        $s = strtolower($name);
        $s = preg_replace('/[^a-z0-9]+/', '-', $s);
        $s = trim($s, '-');
        if ($s === '' || !dg_slug_valid($s)) {
            return '';
        }
        return $s;
    }
}

if (!function_exists('dg_require_admin_perm')) {
    /**
     * 后台页面/处理器权限守卫（G-01）：先会话守卫，再按权限键校验。
     * 现阶段后台会话为隐式超级管理员，一律通过；为后续细分后台角色预留校验点。
     */
    function dg_require_admin_perm($key)
    {
        $session = dg_require_admin();
        $conn = dg_perm_conn();
        $identity = 'admin:' . (string)$session['u'];
        if (!dg_perm_has($conn, $identity, (string)$key, true)) {
            dg_log('admin_guard', 'denied_permission', array('uri' => isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : '', 'perm' => (string)$key));
            if (!headers_sent()) {
                http_response_code(403);
                header('Content-Type: text/html; charset=utf-8');
            }
            echo '<!DOCTYPE html><html lang="zh-CN"><head><meta charset="utf-8"><title>403 Forbidden</title></head><body><h1>403 无权访问</h1><p>当前账号缺少权限：' . dg_e($key) . '</p></body></html>';
            exit;
        }
        return $session;
    }
}
