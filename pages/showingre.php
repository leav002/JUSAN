<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="ko">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>재료 둘러보기 - jusan</title>
    <link rel="stylesheet" href="../styles/showingre.css">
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
        .login-btn { color: #666; }
        .signup-btn { background-color: #ff6b6b; color: white; }
        .signup-btn:hover { background-color: #fa5252; }
        .logout-btn { background-color: #f1f3f5; color: #495057; }
        .logout-btn:hover { background-color: #e9ecef; }
        .user-greeting { font-weight: 600; color: #333; margin-right: 10px; }

        .ingredient-card img {
            width: 100%;
            height: 150px;
            object-fit: cover;
            border-radius: 8px;
        }
    </style>
</head>

<body>
    <!-- 공통 헤더 -->
    <?php include '../php/header.php'; ?>

    <main class="showingre-main">
        <section class="ingredients-hero">
            <h1>신선한 재료로 만드는 당신의 샌드위치</h1>
            <p>JUSAN은 언제나 최고의 품질을 자랑하는 신선한 재료만을 사용합니다.</p>
        </section>

        <section class="ingredients-category-section">
            <div class="category-tabs">
                <button class="tab-button active" data-category="bread">빵</button>
                <button class="tab-button" data-category="main">메인 재료</button>
                <button class="tab-button" data-category="veggies">채소</button>
                <button class="tab-button" data-category="cheese">치즈</button>
                <button class="tab-button" data-category="sauce">소스</button>
                <button class="tab-button" data-category="topping">추가 토핑</button>
            </div>

            <div class="ingredients-grid">
                <!-- Bread Category -->
                <div class="ingredient-card" data-category="bread">
                    <img src="https://via.placeholder.com/150/FFD54F/FFFFFF?text=Flatbread" alt="플랫 브레드">
                    <h3>플랫 브레드</h3>
                    <p>부드럽고 쫄깃한 기본 빵</p>
                </div>
                <div class="ingredient-card" data-category="bread">
                    <img src="https://via.placeholder.com/150/FFD54F/FFFFFF?text=Wheat" alt="위트">
                    <h3>위트</h3>
                    <p>고소한 통밀 곡물 빵</p>
                </div>
                <div class="ingredient-card" data-category="bread">
                    <img src="https://via.placeholder.com/150/FFD54F/FFFFFF?text=HoneyOat" alt="허니오트">
                    <h3>허니오트</h3>
                    <p>오트밀이 박힌 건강한 맛</p>
                </div>
                <div class="ingredient-card" data-category="bread">
                    <img src="https://via.placeholder.com/150/FFD54F/FFFFFF?text=Parmesan" alt="파마산">
                    <h3>파마산 오레가노</h3>
                    <p>치즈와 허브향이 가득한 빵</p>
                </div>

                <!-- Main Category -->
                <div class="ingredient-card hidden" data-category="main">
                    <img src="https://via.placeholder.com/150/E57373/FFFFFF?text=EggMayo" alt="에그마요">
                    <h3>에그마요</h3>
                    <p>부드럽고 고소한 계란 샐러드</p>
                </div>
                <div class="ingredient-card hidden" data-category="main">
                    <img src="https://via.placeholder.com/150/E57373/FFFFFF?text=BMT" alt="비엠티">
                    <h3>이탈리안 비엠티</h3>
                    <p>페퍼로니, 살라미, 햄의 환상 조합</p>
                </div>
                <div class="ingredient-card hidden" data-category="main">
                    <img src="https://via.placeholder.com/150/E57373/FFFFFF?text=Steak" alt="스테이크">
                    <h3>스테이크 & 치즈</h3>
                    <p>풍부한 비프 스테이크의 맛</p>
                </div>
                <div class="ingredient-card hidden" data-category="main">
                    <img src="https://via.placeholder.com/150/E57373/FFFFFF?text=PulledPork" alt="풀드포크">
                    <h3>풀드 포크</h3>
                    <p>결대로 찢은 부드러운 돼지고기</p>
                </div>

                <!-- Veggies Category -->
                <div class="ingredient-card hidden" data-category="veggies">
                    <img src="https://via.placeholder.com/150/8BC34A/FFFFFF?text=Lettuce" alt="양상추">
                    <h3>양상추</h3>
                    <p>아삭하고 신선한 식감</p>
                </div>
                <div class="ingredient-card hidden" data-category="veggies">
                    <img src="https://via.placeholder.com/150/8BC34A/FFFFFF?text=Tomato" alt="토마토">
                    <h3>토마토</h3>
                    <p>새콤달콤한 맛</p>
                </div>
                <div class="ingredient-card hidden" data-category="veggies">
                    <img src="https://via.placeholder.com/150/8BC34A/FFFFFF?text=Cucumber" alt="오이">
                    <h3>오이</h3>
                    <p>시원하고 깔끔한 맛</p>
                </div>
                <div class="ingredient-card hidden" data-category="veggies">
                    <img src="https://via.placeholder.com/150/8BC34A/FFFFFF?text=Onion" alt="양파">
                    <h3>양파</h3>
                    <p>알싸하고 개운한 맛</p>
                </div>

                <!-- Cheese Category -->
                <div class="ingredient-card hidden" data-category="cheese">
                    <img src="https://via.placeholder.com/150/FFEB3B/333333?text=American" alt="아메리칸">
                    <h3>아메리칸 치즈</h3>
                    <p>부드럽고 짭짤한 기본 치즈</p>
                </div>
                <div class="ingredient-card hidden" data-category="cheese">
                    <img src="https://via.placeholder.com/150/FFEB3B/333333?text=Shredded" alt="슈레드">
                    <h3>슈레드 치즈</h3>
                    <p>체다와 몬테레이 잭의 혼합</p>
                </div>
                <div class="ingredient-card hidden" data-category="cheese">
                    <img src="https://via.placeholder.com/150/FFEB3B/333333?text=Mozzarella" alt="모짜렐라">
                    <h3>모짜렐라</h3>
                    <p>쫄깃하고 풍미 가득한 맛</p>
                </div>

                <!-- Sauce Category -->
                <div class="ingredient-card hidden" data-category="sauce">
                    <img src="https://via.placeholder.com/150/9C27B0/FFFFFF?text=Ranch" alt="렌치">
                    <h3>렌치 소스</h3>
                    <p>고소하고 크리미한 맛</p>
                </div>
                <div class="ingredient-card hidden" data-category="sauce">
                    <img src="https://via.placeholder.com/150/9C27B0/FFFFFF?text=SweetChili" alt="스위트칠리">
                    <h3>스위트 칠리</h3>
                    <p>매콤 달콤한 중독성 있는 소스</p>
                </div>
                <div class="ingredient-card hidden" data-category="sauce">
                    <img src="https://via.placeholder.com/150/9C27B0/FFFFFF?text=HoneyMustard" alt="허니머스터드">
                    <h3>허니 머스터드</h3>
                    <p>달콤한 꿀과 알싸한 머스터드</p>
                </div>

                <!-- Topping Category -->
                <div class="ingredient-card hidden" data-category="topping">
                    <img src="https://via.placeholder.com/150/FF9800/FFFFFF?text=Avocado" alt="아보카도">
                    <h3>아보카도</h3>
                    <p>부드럽고 고소한 슈퍼푸드</p>
                </div>
                <div class="ingredient-card hidden" data-category="topping">
                    <img src="https://via.placeholder.com/150/FF9800/FFFFFF?text=Bacon" alt="베이컨">
                    <h3>베이컨</h3>
                    <p>바삭하고 짭짤한 풍미 추가</p>
                </div>
                <div class="ingredient-card hidden" data-category="topping">
                    <img src="https://via.placeholder.com/150/FF9800/FFFFFF?text=Pepperoni" alt="페퍼로니">
                    <h3>페퍼로니</h3>
                    <p>매콤 짭짤한 햄의 정석</p>
                </div>
            </div>
        </section>
    </main>

    <footer>
        <p>© 2024 jusan. All rights reserved.</p>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const tabButtons = document.querySelectorAll('.tab-button');
            const ingredientCards = document.querySelectorAll('.ingredient-card');

            tabButtons.forEach(button => {
                button.addEventListener('click', () => {
                    const category = button.dataset.category;

                    tabButtons.forEach(btn => btn.classList.remove('active'));
                    button.classList.add('active');

                    ingredientCards.forEach(card => {
                        if (card.dataset.category === category) {
                            card.classList.remove('hidden');
                        } else {
                            card.classList.add('hidden');
                        }
                    });
                });
            });
        });
    </script>
</body>

</html>
