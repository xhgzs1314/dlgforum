<?php
define('token', 'yhalpomxhys0183');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('HTTP/1.0 404 Forbidden');
    exit;
}
$auth_token = isset($_POST['token']) ? $_POST['token'] : null;
if ($auth_token === null) {
    header('HTTP/1.0 404 Forbidden');
    exit;
}
if ($auth_token != token) {
    header('HTTP/1.0 405 Forbidden');
    exit;
}
require_once $_SERVER['DOCUMENT_ROOT'] . '/cofd/common.php';
$userid = $_POST['userid'];
$sql = "SELECT * FROM user WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $userid);
$result_personal = null;
if ($stmt->execute()) {
    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) {
        $result_personal = $row;
    } else {
        $stmt->close();
        $conn->close();
        die('查询异常');
    }
} else {
    $stmt->close();
    $conn->close();
    die('异常错误');
}
$level = floor($result_personal['spkcin'] / 1000);
$bars_json = json_decode($result_personal['bars'], true);
$tlist = array();
if ($bars_json != null) {
    foreach ($bars_json as $key => $value) {
        $stmt = $conn->prepare("SELECT names,describeion FROM bar WHERE id = ?");
        $stmt->bind_param("s", $key);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $tlist[$key] = array('names' => $row['names'], 'describeion' => $row['describeion']);
        }
    }
}
$stmt->close();
$conn->close();
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no">
    <title>个人面板</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;400;500;600;700;800&family=Orbitron:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/ast/fontawe/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            background: radial-gradient(ellipse at 30% 40%, #0a0c1a, #03050b);
            font-family: 'Inter', sans-serif;
            color: #f0f3fa;
            overflow-x: hidden;
            position: relative;
        }

    
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: 
                radial-gradient(2px 2px at 20px 30px, #fff, rgba(0,0,0,0)),
                radial-gradient(1px 1px at 60px 170px, #f0f, rgba(0,0,0,0)),
                radial-gradient(1px 1px at 160px 270px, #6af, rgba(0,0,0,0)),
                radial-gradient(2px 2px at 320px 420px, #ffb, rgba(0,0,0,0)),
                radial-gradient(1px 1px at 480px 80px, #fff, rgba(0,0,0,0)),
                radial-gradient(2px 2px at 620px 540px, #aaf, rgba(0,0,0,0)),
                radial-gradient(1px 1px at 780px 230px, #f9f, rgba(0,0,0,0)),
                radial-gradient(2px 2px at 920px 670px, #cfc, rgba(0,0,0,0)),
                radial-gradient(1px 1px at 1080px 120px, #fff, rgba(0,0,0,0));
            background-size: 200px 200px;
            background-repeat: no-repeat;
            opacity: 0.6;
            pointer-events: none;
            animation: starFloat 40s linear infinite;
        }

        @keyframes starFloat {
            0% { transform: translateY(0px); opacity: 0.5; }
            50% { transform: translateY(-20px); opacity: 0.8; }
            100% { transform: translateY(0px); opacity: 0.5; }
        }

     
        ::-webkit-scrollbar { width: 5px; height: 5px; }
        ::-webkit-scrollbar-track { background: rgba(20, 25, 45, 0.6); border-radius: 10px; }
        ::-webkit-scrollbar-thumb { background: linear-gradient(135deg, #3b82f6, #c084fc); border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: linear-gradient(135deg, #60a5fa, #d8b4fe); }
        
      
        .dashboard {
            max-width: 1400px;
            margin: 0 auto;
            padding: 2rem;
            perspective: 1200px;
        }

     
        .hero-card {
            background: rgba(15, 25, 45, 0.55);
            backdrop-filter: blur(12px);
            border-radius: 2.5rem;
            border: 1px solid rgba(59, 130, 246, 0.3);
            box-shadow: 0 25px 40px -12px rgba(0, 0, 0, 0.5), inset 0 1px 0 rgba(255,255,255,0.08);
            padding: 2rem 2rem 1.8rem;
            margin-bottom: 2.2rem;
            transform-style: preserve-3d;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .hero-card:hover {
            transform: translateY(-4px) rotateX(2deg);
            box-shadow: 0 30px 50px -18px rgba(59,130,246,0.3);
            border-color: rgba(59,130,246,0.6);
        }

        .profile-row {
            display: flex;
            align-items: center;
            gap: 2rem;
            flex-wrap: wrap;
        }
        .avatar-3d {
            position: relative;
            width: 120px;
            height: 120px;
            border-radius: 50%;
            background: linear-gradient(135deg, #1e293b, #0f172a);
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 15px 35px rgba(0,0,0,0.5), inset 0 1px 0 rgba(255,255,255,0.1);
            transition: all 0.2s;
        }
        .avatar-3d img {
            width: 108px;
            height: 108px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid rgba(59,130,246,0.6);
            transition: transform 0.3s;
        }
        .avatar-3d:hover img {
            transform: scale(1.02);
        }
        .glow-ring {
            position: absolute;
            inset: -4px;
            border-radius: 50%;
            background: radial-gradient(circle at 30% 30%, #3b82f6, #a855f7);
            opacity: 0.4;
            filter: blur(8px);
            z-index: -1;
            transition: opacity 0.3s;
        }
        .avatar-3d:hover .glow-ring {
            opacity: 0.8;
        }
        .profile-info {
            flex: 1;
        }
        .profile-info h1 {
            font-size: 2.2rem;
            font-weight: 700;
            background: linear-gradient(135deg, #fff, #b9e0ff);
            background-clip: text;
            -webkit-background-clip: text;
            color: transparent;
            letter-spacing: -0.3px;
            margin-bottom: 0.3rem;
        }
        .stats-badge {
            display: flex;
            gap: 1.5rem;
            margin-top: 0.6rem;
        }
        .stat-chip {
            background: rgba(0,0,0,0.4);
            backdrop-filter: blur(4px);
            padding: 0.3rem 1rem;
            border-radius: 40px;
            font-size: 0.8rem;
            border: 1px solid rgba(59,130,246,0.3);
        }
        .stat-chip i {
            margin-right: 0.4rem;
            color: #3b82f6;
        }

    
        .grid-modules {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 1.8rem;
        }
        .glass-card {
            background: rgba(12, 18, 30, 0.65);
            backdrop-filter: blur(12px);
            border-radius: 1.8rem;
            border: 1px solid rgba(59, 130, 246, 0.2);
            padding: 1.5rem;
            transition: all 0.25s ease-out;
            transform: translateY(0) rotateX(0deg);
            box-shadow: 0 8px 20px rgba(0,0,0,0.3);
        }
        .glass-card:hover {
            transform: translateY(-6px) scale(1.01);
            border-color: rgba(59,130,246,0.5);
            box-shadow: 0 20px 35px -12px rgba(59,130,246,0.2);
            background: rgba(18, 26, 42, 0.75);
        }

        .card-header {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            border-bottom: 1px dashed rgba(59,130,246,0.3);
            padding-bottom: 0.8rem;
            margin-bottom: 1.2rem;
        }
        .card-header i {
            font-size: 1.8rem;
            color: #3b82f6;
            text-shadow: 0 0 5px rgba(59,130,246,0.5);
        }
        .card-header h3 {
            font-size: 1.3rem;
            font-weight: 600;
            letter-spacing: -0.2px;
        }
        .value-large {
            font-size: 2.5rem;
            font-weight: 800;
            font-family: 'Orbitron', monospace;
            background: linear-gradient(145deg, #f0f9ff, #90cdf4);
            background-clip: text;
            -webkit-background-clip: text;
            color: transparent;
        }

      
        .badge-3d-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
            margin-top: 0.5rem;
            max-height: 260px;
            overflow-y: auto;
            padding-right: 5px;
        }
        .badge-3d {
            background: linear-gradient(145deg, #1e293b, #0f172a);
            border-radius: 1.2rem;
            padding: 0.8rem 1rem;
            min-width: 130px;
            flex: 1 0 auto;
            cursor: pointer;
            transition: all 0.2s;
            border: 1px solid rgba(168, 85, 247, 0.3);
            box-shadow: 0 6px 12px -6px rgba(0,0,0,0.4);
            backdrop-filter: blur(4px);
        }
        .badge-3d:hover {
            transform: translateY(-3px) scale(1.02);
            border-color: #c084fc;
            box-shadow: 0 12px 20px -10px #a855f7;
            background: linear-gradient(145deg, #2d3a5e, #1e293b);
        }
        .badge-title {
            font-weight: 700;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 0.4rem;
        }
        .badge-title i {
            font-size: 1rem;
            color: #fbbf24;
        }
        .badge-level {
            font-size: 0.7rem;
            color: #a0aec0;
            margin-top: 4px;
            display: flex;
            justify-content: space-between;
        }
        .star-rating {
            color: #fbbf24;
            letter-spacing: 2px;
        }

  
        .email-wrapper {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            flex-wrap: wrap;
        }
        .email-copy {
            background: rgba(0,0,0,0.4);
            padding: 0.2rem 0.8rem;
            border-radius: 40px;
            font-size: 0.7rem;
            font-family: monospace;
            cursor: pointer;
            transition: 0.2s;
        }
        .email-copy:hover {
            background: #3b82f6;
            color: white;
        }

   
        .coin-glow {
            display: inline-block;
            animation: coinPulse 2s infinite;
        }
        @keyframes coinPulse {
            0% { text-shadow: 0 0 0px #fbbf24; }
            50% { text-shadow: 0 0 10px #fbbf24; }
            100% { text-shadow: 0 0 0px #fbbf24; }
        }

    
        @media (max-width: 720px) {
            .dashboard { padding: 1rem; }
            .profile-row { flex-direction: column; text-align: center; }
            .stats-badge { justify-content: center; }
            .grid-modules { grid-template-columns: 1fr; }
        }
    </style>
    <script src="/ast/dg/theme.js"></script>
    <link rel="stylesheet" href="/ast/dg/tokens.css">
    <link rel="stylesheet" href="/ast/dg/profile.css">
</head>
<body class="dg-page dg-profile">
<div class="dashboard">
    <div class="hero-card">
        <div class="profile-row">
            <div class="avatar-3d">
                <div class="glow-ring"></div>
                <img id="personnal_img" src='<?php echo htmlspecialchars($result_personal['tximg']); ?>' alt="Profile Picture" onerror="this.src='https://cdn-icons-png.flaticon.com/512/3135/3135715.png'">
            </div>
            <div class="profile-info">
                <h1><?php echo htmlspecialchars($result_personal['uname']); ?></h1>
                <div class="stats-badge">
                    <span class="stat-chip"><i class="fas fa-id-card"></i> ID: <?php echo htmlspecialchars($userid); ?></span>
                    <span class="stat-chip"><i class="fas fa-calendar-alt"></i> 散修·正式</span>
                    <span class="stat-chip"><i class="fas fa-signature"></i> <?php echo htmlspecialchars($result_personal['signature'] ?? '帅哥从来不留签名')?></span>
                </div>
            </div>
        </div>
    </div>

    
    <div class="grid-modules">
        <div class="glass-card">
            <div class="card-header">
                <i class="fas fa-crown"></i>
                <h3>道行·修为</h3>
            </div>
            <div class="value-large">Lv. <?php echo $level; ?></div>
            <div style="margin-top: 10px; font-size:0.75rem; opacity:0.7;"><i class="fas fa-chart-line"></i> 灵根积淀，逐日飞升</div>
        </div>

      
        <div class="glass-card">
            <div class="card-header">
                <i class="fas fa-coins"></i>
                <h3>穗币·灵石</h3>
            </div>
            <div class="value-large coin-glow"><?php echo number_format($result_personal['spkcin']); ?> <span style="font-size:1rem;">⚡</span></div>
            <div style="margin-top: 8px; font-size:0.7rem;">≈ 修为根基 · 流通至宝</div>
        </div>

        
        <div class="glass-card">
            <div class="card-header">
                <i class="fas fa-envelope"></i>
                <h3>仙府·灵讯</h3>
            </div>
            <div class="email-wrapper">
                <span style="word-break:break-all; font-family: monospace;"><?php echo htmlspecialchars($result_personal['bdmail']); ?></span>
                <span class="email-copy" onclick="copyEmail()"><i class="far fa-copy"></i> 复制</span>
            </div>
            <div style="margin-top: 12px;"><i class="fas fa-shield-alt"></i> 已绑定 · 安全飞书</div>
        </div>

      
        <div class="glass-card" style="grid-column: span 1;">
            <div class="card-header">
                <i class="fas fa-medal"></i>
                <h3>勋谓 · 荣光印记</h3>
            </div>
            <?php if ($tlist == null || empty($tlist)): ?>
                <div style="text-align:center; padding:20px;"><i class="fas fa-dove"></i> 暂无勋谓，历练江湖获取荣耀</div>
            <?php else: ?>
                <div class="badge-3d-grid" id="badgeContainer">
                    <?php foreach ($tlist as $key => $value): 
                        $badgeLevel = isset($bars_json[$key]) ? $bars_json[$key] : 0;
                        $starDisplay = '';
                        if ($badgeLevel >= 80) $starDisplay = '★★★';
                        elseif ($badgeLevel >= 50) $starDisplay = '★★☆';
                        elseif ($badgeLevel >= 20) $starDisplay = '★☆☆';
                        else $starDisplay = '✦';
                    ?>
                        <div class="badge-3d" data-info="<?php echo htmlspecialchars($value['describeion']); ?>">
                            <div class="badge-title">
                                <i class="fas fa-star-of-life"></i> <?php echo htmlspecialchars($value['names']); ?>
                            </div>
                            <div class="badge-level">
                                <span>⚡ 灵蕴 · <?php echo $badgeLevel; ?></span>
                                <span class="star-rating"><?php echo $starDisplay; ?></span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script src="/ast/layui/layui.js"></script>
<script>
    if (window === window.top) {
        alert("服务器异常");
        location.href = "/ban.php";
    }
    const allBadges = document.querySelectorAll('.badge-3d');
    allBadges.forEach(function(item) {
        item.addEventListener('click', function(e) {
            e.stopPropagation();
            const info = item.getAttribute('data-info');
            if (info && window.parent && window.parent.DG && window.parent.DG.toast) {
                window.parent.DG.toast(item.querySelector('.badge-title').textContent.trim() + '：' + info, 'info', 3400);
            } else if (info && window.parent && window.parent.layer) {
                window.parent.layer.alert(info, {
                    title: '✨ 勋章·天机 ✨',
                    icon: 1,
                    skin: 'layui-layer-molv',
                    area: ['420px', '280px']
                });
            } else if (info) {
                alert("勋章描述：\n" + info);
            }
        });
    });
    function copyEmail() {
        const email = "<?php echo addslashes($result_personal['bdmail']); ?>";
        if(navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(email).then(() => {
                if(window.parent.DG && window.parent.DG.toast) window.parent.DG.toast('仙府邮箱已复制', 'success', 1800);
                else if(window.parent.layer) window.parent.layer.msg('仙府邮箱已复制', {icon:1, time:1500});
            }).catch(() => {
                if(window.parent.DG && window.parent.DG.toast) window.parent.DG.toast('复制失败，请手动复制', 'error');
            });
        } else {
            const textarea = document.createElement('textarea');
            textarea.value = email;
            document.body.appendChild(textarea);
            textarea.select();
            document.execCommand('copy');
            document.body.removeChild(textarea);
            if(window.parent.DG && window.parent.DG.toast) window.parent.DG.toast('仙府邮箱已复制', 'success', 1800);
            else if(window.parent.layer) window.parent.layer.msg('邮箱已复制', {icon:1});
        }
    }
    const avatarImg = document.getElementById('personnal_img');
    if(avatarImg && avatarImg.complete && avatarImg.naturalWidth === 0) {
        avatarImg.src = 'https://cdn-icons-png.flaticon.com/512/3135/3135715.png';
    }
    avatarImg?.addEventListener('error', () => {
        avatarImg.src = 'https://cdn-icons-png.flaticon.com/512/3135/3135715.png';
    });
</script>
</body>
</html>