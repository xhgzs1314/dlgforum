<?php
/**
 * 验证等级 / 新用户门槛（G-02）
 *
 * Discord 验证等级的服务端权威实现（不依赖任何前端静默校验）：
 *  - 0 无限制
 *  - 1 低：绑定邮箱（bdmail 非空且格式合法）
 *  - 2 中：注册满 5 分钟（user.created_at）
 *  - 3 高：注册满 10 分钟 且 绑定邮箱
 *  - 4 最高：注册满 30 分钟 且 绑定邮箱 且 道行 >= 1 阶（spkcin >= 1000）
 * 所有判定只在服务端进行；前端仅负责展示返回的错误信息。
 */
if (!function_exists('dg_verify_levels')) {
    function dg_verify_levels()
    {
        return array(
            0 => array('label' => '无限制', 'desc' => '不设发言门槛（默认，保持旧行为）'),
            1 => array('label' => '低', 'desc' => '账号必须绑定邮箱'),
            2 => array('label' => '中', 'desc' => '账号需注册满 5 分钟'),
            3 => array('label' => '高', 'desc' => '账号需注册满 10 分钟且绑定邮箱'),
            4 => array('label' => '最高', 'desc' => '账号需注册满 30 分钟、绑定邮箱且道行达到 1 阶（1000 穗币）'),
        );
    }
}

if (!function_exists('dg_verify_level')) {
    function dg_verify_level($conn)
    {
        $lvl = dg_setting_int($conn, 'verification_level', 0);
        if ($lvl < 0) {
            $lvl = 0;
        }
        if ($lvl > 4) {
            $lvl = 4;
        }
        return $lvl;
    }
}

if (!function_exists('dg_verify_user_status')) {
    /**
     * 计算用户在当前验证等级下的状态
     * 返回：level / level_label / ok / missing(数组) / email_bound / age_seconds / spkcin / reason
     */
    function dg_verify_status($conn, $uid)
    {
        $level = dg_verify_level($conn);
        $levels = dg_verify_levels();
        $levelLabel = isset($levels[$level]) ? $levels[$level]['label'] : '无限制';
        $status = array(
            'level' => $level,
            'level_label' => $levelLabel,
            'ok' => true,
            'missing' => array(),
            'email_bound' => false,
            'age_seconds' => 0,
            'spkcin' => 0,
            'reason' => '',
        );
        if ($level === 0) {
            return $status;
        }
        $uid = (string)$uid;
        $row = null;
        $hasCreated = dg_table_has_column($conn, 'user', 'created_at');
        $sql = $hasCreated
            ? "SELECT bdmail, spkcin, COALESCE(TIMESTAMPDIFF(SECOND, created_at, NOW()), 999999) AS age_seconds FROM user WHERE id = ? LIMIT 1"
            : "SELECT bdmail, spkcin, 999999 AS age_seconds FROM user WHERE id = ? LIMIT 1";
        $stmt = @$conn->prepare($sql);
        if ($stmt) {
            $stmt->bind_param('s', $uid);
            $stmt->execute();
            $row = $stmt->get_result()->fetch_assoc();
            $stmt->close();
        }
        if (!$row) {
            $status['ok'] = false;
            $status['missing'][] = '账号不存在';
            $status['reason'] = '账号不存在';
            return $status;
        }
        $mail = trim((string)($row['bdmail'] ?? ''));
        $emailBound = ($mail !== '' && filter_var($mail, FILTER_VALIDATE_EMAIL));
        $age = (int)($row['age_seconds'] ?? 0);
        if ($age < 0) {
            $age = 0;
        }
        $spkcin = (int)($row['spkcin'] ?? 0);
        $status['email_bound'] = $emailBound;
        $status['age_seconds'] = $age;
        $status['spkcin'] = $spkcin;

        $missing = array();
        if ($level === 1) {
            if (!$emailBound) {
                $missing[] = '尚未绑定邮箱';
            }
        } elseif ($level === 2) {
            if ($age < 300) {
                $missing[] = '注册时间不足 5 分钟';
            }
        } elseif ($level === 3) {
            if ($age < 600) {
                $missing[] = '注册时间不足 10 分钟';
            }
            if (!$emailBound) {
                $missing[] = '尚未绑定邮箱';
            }
        } elseif ($level === 4) {
            if ($age < 1800) {
                $missing[] = '注册时间不足 30 分钟';
            }
            if (!$emailBound) {
                $missing[] = '尚未绑定邮箱';
            }
            if ($spkcin < 1000) {
                $missing[] = '道行未达到 1 阶（需 1000 穗币）';
            }
        }
        $status['missing'] = $missing;
        if (count($missing) > 0) {
            $status['ok'] = false;
            $status['reason'] = implode('、', $missing);
        }
        return $status;
    }
}

if (!function_exists('dg_verify_gate')) {
    /**
     * 发言链路统一门槛：返回 null（放行）或错误数组
     * 错误结构：array('type'=>'error','code'=>'verification_required','level'=>N,'message'=>...)
     */
    function dg_verify_gate($conn, $uid)
    {
        $status = dg_verify_status($conn, $uid);
        if ($status['ok']) {
            return null;
        }
        $label = $status['level_label'];
        $msg = '当前站点验证等级为「' . $label . '」：';
        if ($status['level'] === 1) {
            $msg .= '请先绑定邮箱后再发言。';
        } elseif ($status['level'] === 2) {
            $msg .= '账号需注册满 5 分钟后方可发言（还差约 ' . max(1, 300 - $status['age_seconds']) . ' 秒）。';
        } elseif ($status['level'] === 3) {
            $msg .= '账号需注册满 10 分钟且绑定邮箱后方可发言（' . $status['reason'] . '）。';
        } else {
            $msg .= '账号需注册满 30 分钟、绑定邮箱且道行达到 1 阶后方可发言（' . $status['reason'] . '）。';
        }
        return array(
            'type' => 'error',
            'code' => 'verification_required',
            'level' => $status['level'],
            'message' => $msg,
        );
    }
}
