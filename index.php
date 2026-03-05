<?php
session_start();
?>
<!DOCTYPE html>
<html lang="ko">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>jusan - 나만의 샌드위치 만들기</title>
    <link rel="stylesheet" href="index.css"/>
    <style>
        /* 헤더 스타일 덮어쓰기 또는 호환성 유지 */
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
    </style>
</head>

<body>
    <!-- 공통 헤더 인클루드 -->
    <?php include 'php/header.php'; ?>

    <main>
        <section class="hero-section">
            <h1>신선함, 그 이상의 경험</h1>
            <p>오늘 가장 맛있는 조합을 직접 디자인해보세요</p>
        </section>

        <section class="cta-section">
            <a href="pages/making.php" class="cta-button">
                나만의 샌드위치 만들기
            </a>
        </section>

        <section class="guide-section">
            <h2>간단한 3단계로 완성</h2>
            <div class="steps">
                <div class="step-card">
                    <div class="step-number">1</div>
                    <h3>빵 & 베이스 선택</h3>
                    <p>매일 아침 구운 빵과 신선한 야채로 건강한 베이스를 만드세요.</p>
                </div>
                <div class="step-card">
                    <div class="step-number">2</div>
                    <h3>메인 재료 추가</h3>
                    <p>다양한 종류의 치즈와 프리미엄 속재료를 마음껏 추가하세요.</p>
                </div>
                <div class="step-card">
                    <div class="step-number">3</div>
                    <h3>소스 & 토핑 완성</h3>
                    <p>JUSAN의 특제 소스와 토핑으로 당신의 샌드위치를 완성하세요.</p>
                </div>
            </div>
        </section>

        <section class="recommend-section">
            <h2>JUSAN's PICK</h2>
            <div class="recipe-cards">
                <div class="recipe-card">
                    <div class="recipe-image" style="background-image: url('assets/sandwich01.jpg');"></div>
                    <div class="recipe-content">
                        <h3>무슨무슨 샌드위치01</h3>
                        <p>뭐뭐뭐가 들어가서 아마 괜찮을 샌드위치</p>
                        <span class="recipe-badge">베스트셀러</span>
                        <span class="recipe-badge">짭짤</span>
                    </div>
                </div>
                <div class="recipe-card">
                    <div class="recipe-image" style="background-image: url('assets/sandwich02.png');"></div>
                    <div class="recipe-content">
                        <h3>샌드위치02</h3>
                        <p>뭔가 햄이 맛있어보이고 야채도 풍부해보이기는 하네요 그죠?</p>
                        <span class="recipe-badge">인기</span>
                        <span class="recipe-badge">달달</span>
                    </div>
                </div>
                <div class="recipe-card">
                    <div class="recipe-image" style="background-image: url('assets/sandwich03.png');"></div>
                    <div class="recipe-content">
                        <h3>왜 크루아상을 이렇게 만들었을까 샌드위치03</h3>
                        <p>크루아상은 크루아상으로 드세요 제발</p>
                        <span class="recipe-badge">인기</span>
                        <span class="recipe-badge">바삭</span>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer>
        <p>© 2024 jusan. All rights reserved.</p>
    </footer>
</body>

</html>