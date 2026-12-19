<?php
/**
 * B-02a：角色身份色解析（前台昵称/身份标签共用）
 *
 * 规则：
 *  - 只有合法 #RGB / #RRGGBB 才算有效颜色，杜绝 role.color 注入 CSS；
 *  - 默认角色（is_default=1）视为人人持有，用户显式角色叠加其上；
 *  - 多个有效颜色按 position DESC、role.id ASC 取第一个（与后台角色排序一致）；
 *  - 旧库无 role/user_role 表时静默返回空色，不影响前台渲染。
 */
if (!function_exists('dg_role_color_normalize')) {
    function dg_role_color_normalize($color)
    {
        $c = strtoupper(trim((string)$color));
        return preg_match('/^#(?:[0-9A-F]{3}|[0-9A-F]{6})$/', $c) ? $c : '';
    }
}

if (!function_exists('dg_role_color_map')) {
    /** 批量解析 uid => '#RRGGBB'（仅返回有有效颜色的用户） */
    function dg_role_color_map($conn, $uids)
    {
        $out = array();
        if (!($conn instanceof mysqli) || !empty($conn->connect_error)) {
            return $out;
        }
        $ids = array();
        foreach ((array)$uids as $uid) {
            $uid = trim((string)$uid);
            if ($uid !== '') {
                $ids[$uid] = $uid;
            }
        }
        if (!count($ids)) {
            return $out;
        }
        if (function_exists('dg_table_exists') && (!dg_table_exists($conn, 'role') || !dg_table_exists($conn, 'user_role'))) {
            return $out;
        }
        $roles = array();
        $defaults = array();
        $res = @$conn->query("SELECT id, color, position, is_default FROM role WHERE color IS NOT NULL AND color <> ''");
        if ($res) {
            while ($r = $res->fetch_assoc()) {
                $color = dg_role_color_normalize($r['color']);
                if ($color === '') {
                    continue;
                }
                $roles[(int)$r['id']] = array('color' => $color, 'position' => (int)$r['position']);
                if ((int)$r['is_default'] === 1) {
                    $defaults[] = (int)$r['id'];
                }
            }
            $res->close();
        }
        if (!count($roles)) {
            return $out;
        }
        $assigned = array();
        $uidList = array_values($ids);
        $marks = implode(',', array_fill(0, count($uidList), '?'));
        $types = str_repeat('s', count($uidList));
        $stmt = @$conn->prepare("SELECT user_id, role_id FROM user_role WHERE user_id IN ($marks)");
        if ($stmt) {
            $refs = array();
            $refs[] = &$types;
            foreach ($uidList as $k => $v) {
                $refs[] = &$uidList[$k];
            }
            call_user_func_array(array($stmt, 'bind_param'), $refs);
            $stmt->execute();
            $rs = $stmt->get_result();
            while ($r = $rs->fetch_assoc()) {
                $uid = (string)$r['user_id'];
                $assigned[$uid][] = (int)$r['role_id'];
            }
            $stmt->close();
        }
        foreach ($ids as $uid) {
            $candidates = array_merge($defaults, isset($assigned[$uid]) ? $assigned[$uid] : array());
            $best = null;
            foreach (array_unique($candidates) as $rid) {
                if (!isset($roles[$rid])) {
                    continue;
                }
                if ($best === null || $roles[$rid]['position'] > $roles[$best]['position']
                    || ($roles[$rid]['position'] === $roles[$best]['position'] && $rid < $best)) {
                    $best = $rid;
                }
            }
            if ($best !== null) {
                $out[$uid] = $roles[$best]['color'];
            }
        }
        return $out;
    }
}

if (!function_exists('dg_role_color_for')) {
    function dg_role_color_for($conn, $uid)
    {
        $map = dg_role_color_map($conn, array($uid));
        $uid = (string)$uid;
        return isset($map[$uid]) ? $map[$uid] : '';
    }
}

if (!function_exists('dg_role_color_attr')) {
    /** 返回可直接插入 HTML 的属性片段（空色时只有 class，便于主题回落） */
    function dg_role_color_attr($conn, $uid)
    {
        $color = dg_role_color_for($conn, $uid);
        return 'class="dg-role-color"' . ($color !== '' ? ' style="--dg-role-color:' . dg_e($color) . '"' : '');
    }
}

if (!function_exists('dg_role_color_style')) {
    /** 返回 CSS 变量声明（供在已有 class 的元素上拼接） */
    function dg_role_color_style($conn, $uid)
    {
        $color = dg_role_color_for($conn, $uid);
        return $color !== '' ? '--dg-role-color:' . $color : '';
    }
}
