<?php
require_once '../php/db_conn.php';
// 세션 시작은 header.php에서 처리됨 (또는 아래에서 체크)
session_start();
if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('로그인이 필요합니다.'); location.href='sign-in.php';</script>";
    exit;
}

$user_id = $_SESSION['user_id'];

// 사용자 정보 가져오기
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

// 내가 만든 샌드위치 목록 가져오기
$stmt = $pdo->prepare("SELECT * FROM sandwiches WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$user_id]);
$sandwiches = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="ko">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>마이페이지 - jusan</title>
    <link rel="stylesheet" href="../styles/mypage.css">
    <style>
        /* 헤더 스타일 */
        header {
            background-color: #ffffff;
            border-bottom: 1px solid #e0e0e0;
            padding: 1rem 0;
            position: sticky;
            top: 0;
            z-index: 1000;
        }
        .header-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .header-container > div {
            display: flex;
            align-items: center;
            gap: 2rem;
        }
        .logo {
            font-size: 1.5rem;
            font-weight: 700;
            color: #333;
            text-decoration: none;
            letter-spacing: -0.5px;
        }
        nav ul {
            display: flex;
            gap: 2rem;
            list-style: none;
            margin: 0;
            padding: 0;
        }
        nav a {
            text-decoration: none;
            color: #555;
            font-weight: 500;
            transition: color 0.2s;
        }
        nav a:hover {
            color: #ff6b6b;
        }
        .login-btn, .signup-btn, .logout-btn {
            text-decoration: none;
            padding: 0.5rem 1rem;
            border-radius: 4px;
            font-weight: 500;
            font-size: 0.9rem;
            transition: all 0.2s;
        }
        .login-btn {
            color: #666;
        }
        .signup-btn {
            background-color: #ff6b6b;
            color: white;
        }
        .signup-btn:hover {
            background-color: #fa5252;
        }
        .logout-btn {
            background-color: #f1f3f5;
            color: #495057;
        }
        .logout-btn:hover {
            background-color: #e9ecef;
        }
        .user-greeting {
            font-weight: 600;
            color: #333;
            margin-right: 10px;
        }

        /* 샌드위치 목록 스타일 추가 */
        .sandwich-list {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 1.5rem;
            margin-top: 1rem;
        }
        .sandwich-card {
            background: white;
            border: 1px solid #eee;
            border-radius: 8px;
            padding: 1.5rem;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }
        .sandwich-card h4 {
            margin: 0 0 0.5rem 0;
            color: #333;
        }
        .sandwich-card p {
            font-size: 0.9rem;
            color: #666;
            margin: 0.2rem 0;
        }
        .sandwich-price {
            font-weight: bold;
            color: #ff6b6b;
            margin-top: 1rem;
            display: block;
        }
        .no-sandwich {
            grid-column: 1 / -1;
            text-align: center;
            padding: 2rem;
            background: #f8f9fa;
            border-radius: 8px;
            color: #888;
        }
    </style>
</head>

<body>
    <!-- 공통 헤더 -->
    <?php include '../php/header.php'; ?>

    <main class="mypage-main">
        <div class="mypage-container">
            <div class="profile-section">
                <div class="profile-header">
                    <img src="https://via.placeholder.com/100" alt="프로필 사진" class="profile-avatar">
                    <div class="profile-info">
                        <h2 class="username"><?php echo htmlspecialchars($user['name']); ?></h2>
                        <p class="email">@<?php echo htmlspecialchars($user['username']); ?></p>
                        <p style="font-size: 0.8rem; color: #888;">가입일: <?php echo date('Y-m-d', strtotime($user['created_at'])); ?></p>
                    </div>
                </div>
            </div>

            <div class="user-activity-section">
                <h3>내가 만든 샌드위치 (<?php echo count($sandwiches); ?>)</h3>
                <div class="sandwich-list">
                    <?php if (count($sandwiches) > 0): ?>
                        <?php foreach ($sandwiches as $s): ?>
                            <div class="sandwich-card">
                                <h4><?php echo htmlspecialchars($s['sandwich_name']); ?></h4>
                                <p><strong>빵:</strong> <?php echo htmlspecialchars($s['bread']); ?></p>
                                <p><strong>메인:</strong> <?php echo htmlspecialchars($s['main_ingredients']); ?></p>
                                <p><strong>소스:</strong> <?php echo htmlspecialchars($s['sauces']); ?></p>
                                <span class="sandwich-price"><?php echo number_format($s['total_price']); ?>원</span>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="no-sandwich">
                            <p>아직 만든 샌드위치가 없습니다. <a href="making.php">만들러 가기</a></p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <div style="margin-top: 2rem; text-align: right;">
                 <a href="../php/logout.php" style="color: #888; text-decoration: underline;">로그아웃</a>
            </div>
        </div>
    </main>

    <footer>
        <p>© 2024 jusan. All rights reserved.</p>
    </footer>
</body>

</html>