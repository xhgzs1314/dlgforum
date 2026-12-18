<?php
require('../cofd/safetp.php');
require('../cofd/common.php');
$sql2 = "SELECT spkcin FROM user WHERE id = ?";
$stmt2 = $conn->prepare($sql2);
$stmt2->bind_param("s", $currentUser[0]);
$stmt2->execute();
$result2 = $stmt2->get_result();
$row2 = $result2->fetch_assoc();
$levels_user = floor((int)$row2['spkcin'] / 1000);
$sql = "SELECT names, describeion,id,levels FROM post_class";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>板块-ALL</title>
</head>
<style>
:root {
    --primary: #3b82f6;
    --primary-light: #60a5fa;
    --primary-dark: #2563eb;
    --secondary: #8b5cf6;
    --neutral: #f3f4f6;
    --neutral-dark: #1f2937;
    --text-primary: #111827;
    --text-secondary: #6b7280;
    --shadow-sm: 0 1px 2px rgba(0, 0, 0, 0.05);
    --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
    --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
    --radius-sm: 0.375rem;
    --radius-md: 0.5rem;
    --radius-lg: 0.75rem;
    --transition: all 0.3s ease;
}


* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: "Inter", system-ui, -apple-system, sans-serif;
    background-color: #f8fafc;
    background-image: 
        radial-gradient(at 40% 20%, rgba(59, 130, 246, 0.05) 0px, transparent 50%),
        radial-gradient(at 80% 0%, rgba(139, 92, 246, 0.05) 0px, transparent 50%),
        radial-gradient(at 0% 50%, rgba(59, 130, 246, 0.05) 0px, transparent 50%),
        radial-gradient(at 80% 50%, rgba(139, 92, 246, 0.05) 0px, transparent 50%),
        radial-gradient(at 0% 100%, rgba(59, 130, 246, 0.05) 0px, transparent 50%),
        radial-gradient(at 80% 100%, rgba(139, 92, 246, 0.05) 0px, transparent 50%);
    color: var(--text-primary);
    line-height: 1.5;
    min-height: 100vh;
    padding: 2rem 0;
}

.container {
    width: 90%;
    max-width: 1400px;
    margin: 0 auto;
    padding: 2rem;
}


.title {
    text-align: center;
    font-size: clamp(2rem, 5vw, 3rem);
    font-weight: 800;
    color: var(--neutral-dark);
    margin-bottom: 3rem;
    position: relative;
    display: inline-block;
    left: 50%;
    transform: translateX(-50%);
}

.title::after {
    content: '';
    position: absolute;
    bottom: -10px;
    left: 50%;
    transform: translateX(-50%);
    width: 80px;
    height: 4px;
    background: linear-gradient(90deg, var(--primary), var(--secondary));
    border-radius: 2px;
}


.category-list {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
    gap: 1.5rem;
    margin-top: 2rem;
}

.category {
    background: white;
    border-radius: var(--radius-lg);
    padding: 1.5rem;
    box-shadow: var(--shadow-md);
    transition: var(--transition);
    position: relative;
    overflow: hidden;
    border: 1px solid rgba(0, 0, 0, 0.05);
}

.category::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 4px;
    background: linear-gradient(90deg, var(--primary), var(--secondary));
    transform: scaleX(0);
    transition: transform 0.3s ease;
}

.category:hover {
    transform: translateY(-5px);
    box-shadow: var(--shadow-lg);
}

.category:hover::before {
    transform: scaleX(1);
}

.category-title {
    font-size: 1.5rem;
    font-weight: 600;
    color: var(--primary-dark);
    margin-bottom: 1rem;
    padding-bottom: 0.5rem;
    border-bottom: 1px solid rgba(0, 0, 0, 0.05);
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.category-title::before {
    content: '📌';
    font-size: 1.2em;
}

.announcement {
    color: var(--text-secondary);
    font-size: 0.95rem;
    line-height: 1.7;
    padding: 1rem;
    background-color: var(--neutral);
    border-radius: var(--radius-md);
    height: 180px;
    overflow-y: auto;
    scrollbar-width: thin;
    scrollbar-color: var(--primary-light) transparent;
    position: relative;
    transition: background-color 0.3s ease;
}

.category:hover .announcement {
    background-color: rgba(59, 130, 246, 0.03);
}

.announcement::-webkit-scrollbar {
    width: 4px;
}

.announcement::-webkit-scrollbar-thumb {
    background: var(--primary-light);
    border-radius: 2px;
}

.announcement::-webkit-scrollbar-track {
    background: transparent;
}


@media (max-width: 768px) {
    .container {
        padding: 1rem;
        width: 95%;
    }
    
    .category-list {
        grid-template-columns: 1fr;
    }
    
    .title {
        font-size: 2rem;
        margin-bottom: 2rem;
    }
}


.category {
    opacity: 0;
    animation: fadeIn 0.5s ease forwards;
}

@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.category:nth-child(1) { animation-delay: 0.1s; }
.category:nth-child(2) { animation-delay: 0.2s; }
.category:nth-child(3) { animation-delay: 0.3s; }
.category:nth-child(4) { animation-delay: 0.4s; }
.category:nth-child(5) { animation-delay: 0.5s; }
.category:nth-child(6) { animation-delay: 0.6s; }
</style>
<body>
    <div class="container">
        <h1 class="title">板块-ALL</h1>
        <div class="category-list">
            <?php 
            while ($row = $result->fetch_assoc()) { 
                if($levels_user >= $row['levels']){
                    echo '<div data-uil="'.$row['id'].'" class="category">';
                    echo '<h2 class="category-title">'.$row['names'].'</h2>';
                    echo '<div class="announcement">';
                    echo '<p>'.$row['describeion'].'</p>';
                    echo '</div>
                </div>';
                }
            }
            ?>
        </div>
    </div>
</body>
</html>
<script>
  if (window === window.top) {
        alert("服务器异常");
        location.href = "/ban.php";
    }
</script>
<script src="other/j2.js"></script>