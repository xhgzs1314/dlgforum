<?php
/**
 * E-01 标签服务层
 * - tag / post_tag 表由 install/tables_ext.sql 定义（安装与迁移共用）
 * - 所有写操作均在调用方完成主业务落库后执行，失败不阻塞主流程
 */
if (!function_exists('dg_tags_table_exists')) {
    function dg_tags_table_exists($conn)
    {
        static $cache = array();
        if (isset($cache[spl_object_id($conn)])) {
            return $cache[spl_object_id($conn)];
        }
        $res = @$conn->query("SHOW TABLES LIKE 'tag'");
        $ok = $res && $res->num_rows > 0;
        if ($res) $res->close();
        if ($ok) {
            $res2 = @$conn->query("SHOW TABLES LIKE 'post_tag'");
            $ok = $res2 && $res2->num_rows > 0;
            if ($res2) $res2->close();
        }
        $cache[spl_object_id($conn)] = $ok;
        return $ok;
    }
}

if (!function_exists('dg_tags_all')) {
    /** 全部可用标签，按 position（不存在则按 name）排序 */
    function dg_tags_all($conn)
    {
        if (!dg_tags_table_exists($conn)) return array();
        $res = @$conn->query("SELECT id, name, slug, color FROM tag ORDER BY id ASC");
        if (!$res) return array();
        $rows = array();
        while ($r = $res->fetch_assoc()) $rows[] = $r;
        $res->close();
        return $rows;
    }
}

if (!function_exists('dg_tag_by_slug')) {
    function dg_tag_by_slug($conn, $slug)
    {
        if (!dg_tags_table_exists($conn) || $slug === '') return null;
        $stmt = @$conn->prepare("SELECT id, name, slug, color FROM tag WHERE slug = ? LIMIT 1");
        if (!$stmt) return null;
        $stmt->bind_param('s', $slug);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $row ?: null;
    }
}

if (!function_exists('dg_post_tags')) {
    /** 某帖已绑定的标签（id/name/slug/color） */
    function dg_post_tags($conn, $postId)
    {
        if (!dg_tags_table_exists($conn) || $postId === '') return array();
        $stmt = @$conn->prepare("SELECT t.id, t.name, t.slug, t.color FROM post_tag pt JOIN tag t ON t.id = pt.tag_id WHERE pt.post_id = ? ORDER BY t.id ASC");
        if (!$stmt) return array();
        $stmt->bind_param('s', $postId);
        $stmt->execute();
        $res = $stmt->get_result();
        $rows = array();
        while ($r = $res->fetch_assoc()) $rows[] = $r;
        $stmt->close();
        return $rows;
    }
}

if (!function_exists('dg_post_tags_map')) {
    /** 批量取多个帖子的标签，返回 post_id => [tag,...] */
    function dg_post_tags_map($conn, $postIds)
    {
        $map = array();
        if (!dg_tags_table_exists($conn) || !count($postIds)) return $map;
        foreach ($postIds as $id) $map[(string)$id] = array();
        $marks = implode(',', array_fill(0, count($postIds), '?'));
        $types = str_repeat('s', count($postIds));
        $stmt = @$conn->prepare("SELECT pt.post_id, t.id, t.name, t.slug, t.color FROM post_tag pt JOIN tag t ON t.id = pt.tag_id WHERE pt.post_id IN ($marks) ORDER BY t.id ASC");
        if (!$stmt) return $map;
        $stmt->bind_param($types, ...$postIds);
        $stmt->execute();
        $res = $stmt->get_result();
        while ($r = $res->fetch_assoc()) {
            $map[(string)$r['post_id']][] = array('id' => $r['id'], 'name' => $r['name'], 'slug' => $r['slug'], 'color' => $r['color']);
        }
        $stmt->close();
        return $map;
    }
}

if (!function_exists('dg_tags_normalize_ids')) {
    /** 接收 int[] / string[] / "1,2" / tag_ids[]，去重并限制数量 */
    function dg_tags_normalize_ids($value, $max = 5)
    {
        $ids = array();
        if (is_string($value)) {
            $value = preg_split('/[,\s]+/', $value, -1, PREG_SPLIT_NO_EMPTY);
        }
        if (!is_array($value)) return $ids;
        foreach ($value as $v) {
            if (is_array($v)) continue;
            $n = (int)$v;
            if ($n > 0 && !in_array($n, $ids, true)) {
                $ids[] = $n;
                if (count($ids) >= $max) break;
            }
        }
        return $ids;
    }
}

if (!function_exists('dg_tags_validate_ids')) {
    /** 返回 array(valid=>int[], invalid=>bool)：全部 id 必须存在，且不能超过上限 */
    function dg_tags_validate_ids($conn, $ids, $max = 5)
    {
        $rawCount = is_array($ids) ? count($ids) : (is_string($ids) ? count(preg_split('/[,\s]+/', trim($ids), -1, PREG_SPLIT_NO_EMPTY)) : 0);
        $ids = dg_tags_normalize_ids($ids, $max);
        if (!count($ids)) return array('valid' => array(), 'invalid' => false, 'too_many' => $rawCount > $max);
        $tooMany = $rawCount > $max;
        if (!dg_tags_table_exists($conn)) return array('valid' => array(), 'invalid' => true, 'too_many' => $tooMany);
        $marks = implode(',', array_fill(0, count($ids), '?'));
        $types = str_repeat('i', count($ids));
        $stmt = @$conn->prepare("SELECT id FROM tag WHERE id IN ($marks)");
        if (!$stmt) return array('valid' => array(), 'invalid' => true, 'too_many' => $tooMany);
        $stmt->bind_param($types, ...$ids);
        $stmt->execute();
        $res = $stmt->get_result();
        $found = array();
        while ($r = $res->fetch_assoc()) $found[] = (int)$r['id'];
        $stmt->close();
        return array(
            'valid' => $found,
            'invalid' => count($found) !== count($ids),
            'too_many' => $tooMany,
        );
    }
}

if (!function_exists('dg_post_tags_set')) {
    /** 覆盖式绑定帖子标签；返回实际写入的 id 列表 */
    function dg_post_tags_set($conn, $postId, $ids)
    {
        if (!dg_tags_table_exists($conn)) return array();
        $ids = dg_tags_normalize_ids($ids);
        $del = $conn->prepare("DELETE FROM post_tag WHERE post_id = ?");
        $del->bind_param('s', $postId);
        $del->execute();
        $del->close();
        if (!count($ids)) return array();
        $ins = $conn->prepare("INSERT IGNORE INTO post_tag (post_id, tag_id) VALUES (?, ?)");
        foreach ($ids as $tid) {
            $ins->bind_param('si', $postId, $tid);
            $ins->execute();
        }
        $ins->close();
        return $ids;
    }
}

if (!function_exists('dg_tags_label')) {
    /** 标签胶囊 HTML（前台复用 .dg-tag，可选行内主题色） */
    function dg_tags_label($tags, $link = false)
    {
        if (!count($tags)) return '';
        $html = '';
        foreach ($tags as $t) {
            $name = dg_e((string)$t['name']);
            $slug = (string)$t['slug'];
            $color = trim((string)($t['color'] ?? ''));
            $style = '';
            if ($color !== '' && preg_match('/^#[0-9A-Fa-f]{3}([0-9A-Fa-f]{3})?$/', $color)) {
                $style = ' style="color:' . $color . ';border-color:' . $color . '55;background:' . $color . '18"';
            }
            if ($link && $slug !== '') {
                $href = '/user/c/' . rawurlencode($slug) . '?tag=' . rawurlencode($slug);
                $html .= '<a class="dg-tag dg-tag--post" href="' . dg_e($href) . '"' . $style . '>#' . $name . '</a>';
            } else {
                $html .= '<span class="dg-tag dg-tag--post"' . $style . '>#' . $name . '</span>';
            }
        }
        return $html;
    }
}
