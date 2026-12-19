<?php
/**
 * 今日运势引擎（本地自持，无外部接口依赖）
 *
 * 干支算法依据：
 * - 年干支序号 = (公元年 - 3) mod 60，结果 1..60（60 即癸亥）
 * - 日干支序号 = (儒略日 JDN - 11) mod 60，0 = 甲子（2005-02-09 为甲子日）
 * - 月干支按节气月（寅月自立春起）推算，节气用常用公历日期近似
 *
 * 运势内容由「日期 + 用户」派生的确定性随机数选取：
 * 同一用户同一天反复请求结果一致，不依赖任何第三方服务。
 */

if (!function_exists('fortune_jdn')) {
    /** 公历年月日 → 儒略日（正午整数） */
    function fortune_jdn($y, $m, $d)
    {
        $y = (int)$y;
        $m = (int)$m;
        $d = (int)$d;
        if ($m <= 2) {
            $y -= 1;
            $m += 12;
        }
        $a = (int)($y / 100);
        $b = 2 - $a + (int)($a / 4);
        return (int)(365.25 * ($y + 4716)) + (int)(30.6001 * ($m + 1)) + $d + $b - 1524;
    }
}

if (!function_exists('fortune_ganzhi')) {
    /** 返回该公历日的年/月/日干支、生肖与日主五行 */
    function fortune_ganzhi($y, $m, $d)
    {
        $gan = array('甲', '乙', '丙', '丁', '戊', '己', '庚', '辛', '壬', '癸');
        $zhi = array('子', '丑', '寅', '卯', '辰', '巳', '午', '未', '申', '酉', '戌', '亥');
        $animals = array('鼠', '牛', '虎', '兔', '龙', '蛇', '马', '羊', '猴', '鸡', '狗', '猪');
        $elements = array('木', '木', '火', '火', '土', '土', '金', '金', '水', '水');

        $yearIdx = (($y - 3) % 60 + 60) % 60; // 1..60（60 即癸亥）
        $yearGanIdx = ($yearIdx - 1) % 10;
        $yearZhiIdx = ($yearIdx - 1) % 12;
        $dayIdx = ((fortune_jdn($y, $m, $d) - 11) % 60 + 60) % 60; // 0..59（0 即甲子）

        // 节气月：寅月自立春(约 2/4)起，依次至丑月(小寒约 1/6)
        $monthStarts = array(
            array(2, 4), array(3, 6), array(4, 5), array(5, 6),
            array(6, 6), array(7, 7), array(8, 8), array(9, 8),
            array(10, 8), array(11, 7), array(12, 7), array(1, 6),
        );
        $monthNo = 12; // 默认丑月（1/6 之前仍属上一年的丑月）
        foreach ($monthStarts as $i => $start) {
            if ($start[0] === 1 && $m !== 1) {
                continue; // 小寒条目只在一月生效
            }
            if ($m > $start[0] || ($m === $start[0] && $d >= $start[1])) {
                $monthNo = $i + 1; // 寅=1 ... 丑=12
            }
        }
        $monthGanIdx = ($yearGanIdx * 2 + $monthNo + 1) % 10;
        $monthZhiIdx = ($monthNo + 1) % 12; // 寅=2 ... 丑=1

        $dayGanIdx = $dayIdx % 10;
        $dayZhiIdx = $dayIdx % 12;

        return array(
            'year' => $gan[$yearGanIdx] . $zhi[$yearZhiIdx],
            'month' => $gan[$monthGanIdx] . $zhi[$monthZhiIdx],
            'day' => $gan[$dayGanIdx] . $zhi[$dayZhiIdx],
            'zodiac' => $animals[$yearZhiIdx],
            'element' => $elements[$dayGanIdx],
            'day_gan' => $gan[$dayGanIdx],
            'index' => $dayIdx,
        );
    }
}

if (!function_exists('fortune_rng')) {
    /** 线性同余伪随机：同一 seed 必然得到同一序列 */
    function fortune_rng($seed)
    {
        $state = ((int)$seed) % 2147483647;
        if ($state <= 0) {
            $state += 2147483647;
        }
        return function () use (&$state) {
            $state = (1103515245 * $state + 12345) % 2147483647;
            if ($state <= 0) {
                $state += 2147483647;
            }
            return $state;
        };
    }
}

if (!function_exists('fortune_pick_many')) {
    /** 用给定随机源从数组中无重复抽取 n 项 */
    function fortune_pick_many($rng, $items, $n)
    {
        $pool = array_values($items);
        $total = count($pool);
        $n = min($n, $total);
        for ($i = 0; $i < $n; $i++) {
            $j = $i + $rng() % ($total - $i);
            $tmp = $pool[$i];
            $pool[$i] = $pool[$j];
            $pool[$j] = $tmp;
        }
        return array_slice($pool, 0, $n);
    }
}

if (!function_exists('fortune_build')) {
    /**
     * 生成完整运势数据
     * @param string $date Y-m-d
     * @param string $uid  用户 ID（参与种子，做到「个人」运势）
     */
    function fortune_build($date, $uid)
    {
        $ts = strtotime($date . ' 00:00:00');
        if ($ts === false) {
            $ts = time();
        }
        $y = (int)date('Y', $ts);
        $m = (int)date('n', $ts);
        $d = (int)date('j', $ts);
        $gz = fortune_ganzhi($y, $m, $d);

        $seed = hash('sha256', 'dg-fortune-v1|' . $date . '|' . (string)$uid);
        $rng = fortune_rng(hexdec(substr($seed, 0, 8)));

        $colors = array(
            array('name' => '朱红', 'hex' => '#c8443b'),
            array('name' => '青碧', 'hex' => '#2f9e8f'),
            array('name' => '靛蓝', 'hex' => '#3b6fb5'),
            array('name' => '藤黄', 'hex' => '#c99a1f'),
            array('name' => '月白', 'hex' => '#dfe7f2'),
            array('name' => '墨绿', 'hex' => '#3f7a52'),
            array('name' => '藕粉', 'hex' => '#d98a9a'),
            array('name' => '琥珀', 'hex' => '#b5792f'),
        );
        $directions = array('东', '南', '西', '北', '东南', '西南', '东北', '西北');
        $yi = array(
            '静心', '读书', '会友', '出行', '整理', '签约', '祈福', '品茶',
            '运动', '复盘', '沟通', '创作', '学习', '理财', '栽种', '摄影',
            '冥想', '收纳', '考试', '面试', '合作', '旅行', '感恩', '规划',
        );
        $ji = array(
            '冲动消费', '熬夜', '争执', '拖延', '冒险', '暴饮暴食', '轻信传言',
            '过度思虑', '逞强', '仓促决定', '攀比', '久坐', '冒进', '口无遮拦',
            '临时变动', '透支', '抱怨', '独断', '贪多', '急躁',
        );
        $overall = array(
            1 => array('今日气场偏静，宜守不宜攻。把节奏放慢，先把手边的一件小事做好。', '略有阻滞，不妨暂缓决定。给自己留白，反而看得更清楚。', '精力有限的一天，减少不必要的选择，专注已有的安排。'),
            2 => array('平顺中带一点小起伏，按计划走就好。细节多核对一遍，心里更稳。', '适合查漏补缺，不必急着推进新计划。稳住节奏，晚些会有回响。', '心情也许有些起伏，喝杯茶、走一走，事情会慢慢理顺。'),
            3 => array('气场平和，适合把积压的事逐项清掉。今天的耐心会比速度更值钱。', '不多不少的寻常一日，把该做的事做完，就是最好的积累。', '思路逐渐清晰，适合与人沟通、把想法落到纸面上。'),
            4 => array('状态回升，手头的事情容易见到进展。趁势把重要的一步迈出去。', '今日思路顺畅，适合推进搁置已久的计划，也适合与人协作。', '小有顺遂，保持平常心，把好状态留给真正重要的事。'),
            5 => array('今日气场很足，适合主动出击。看准了就稳妥地迈出那一步。', '诸事顺遂的一天，宜把握机会，也别忘了照顾同路的人。', '灵感与行动同频，适合开启新计划、表达自己的想法。'),
        );
        $love = array(
            '一句真诚的问候，胜过反复猜测。把心意说得简单一点就好。',
            '把注意力放回自己，关系反而更从容。',
            '旧友闲谈之间，或许会有新的发现。',
            '不必急着给关系下定义，慢慢相处更见真心。',
            '愿意听对方把话说完，就是很好的温柔。',
            '小小的在意，会在平常日子里留下痕迹。',
        );
        $work = array(
            '先列清单再动手，今天的效率会出乎意料。',
            '复杂问题拆成三步，局面就清楚了。',
            '动手前的十分钟梳理，能省下之后的反复。',
            '手头的事一件件做完，比同时开很多头更踏实。',
            '主动同步进度，协作会比你想象中顺畅。',
            '今天适合沉淀，把经验记下来就是收获。',
        );
        $money = array(
            '小额进账可观，别被一时的优惠牵着走。',
            '账目理清之后，心里也跟着踏实。',
            '把预算留给自己真正需要的东西。',
            '稳住现金流，比追逐热闹更让人安心。',
            '适合复盘支出，看看哪些钱花得值得。',
            '遇到机会先算清成本，再谈收益。',
        );

        $star = 1 + $rng() % 5;
        $color = $colors[$rng() % count($colors)];
        $luckyNumber = 1 + $rng() % 9;
        $direction = $directions[$rng() % count($directions)];
        $overallIdx = ($rng() % count($overall[$star]));

        return array(
            'date' => $date,
            'solar' => $y . '年' . $m . '月' . $d . '日',
            'ganzhi' => array(
                'year' => $gz['year'],
                'month' => $gz['month'],
                'day' => $gz['day'],
                'text' => $gz['year'] . '年 ' . $gz['month'] . '月 ' . $gz['day'] . '日',
            ),
            'zodiac' => $gz['zodiac'],
            'element' => $gz['element'],
            'day_gan' => $gz['day_gan'],
            'star' => $star,
            'lucky_star' => str_repeat('★', $star) . str_repeat('☆', 5 - $star),
            'lucky_color' => $color,
            'lucky_number' => $luckyNumber,
            'lucky_direction' => $direction,
            'yi' => fortune_pick_many($rng, $yi, 3),
            'ji' => fortune_pick_many($rng, $ji, 3),
            'overall' => $overall[$star][$overallIdx],
            'love' => $love[$rng() % count($love)],
            'work' => $work[$rng() % count($work)],
            'money' => $money[$rng() % count($money)],
        );
    }
}
