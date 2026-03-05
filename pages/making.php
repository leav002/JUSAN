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
    <title>나만의 샌드위치 만들기 - jusan</title>
    <link rel="stylesheet" href="../styles/making.css">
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

        /* 단계 인디케이터 조정 */
        .wizard-steps {
            display: flex;
            justify-content: space-between;
            margin-bottom: 2rem;
            background: #fff;
            padding: 1rem;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        .step-indicator {
            flex: 1;
            text-align: center;
            font-size: 0.85rem;
            color: #ccc;
            position: relative;
            font-weight: 600;
        }
        .step-indicator.active { color: #ff6b6b; }
        
        /* 이미지 크기 고정 */
        .option-card img {
            width: 100%;
            height: 120px;
            object-fit: cover;
            border-radius: 8px;
            margin-bottom: 0.5rem;
        }
    </style>
</head>

<body>
    <!-- 공통 헤더 -->
    <?php include '../php/header.php'; ?>

    <main class="making-main">
        <div class="making-container">
            <div class="wizard-steps">
                <div class="step-indicator active" data-step="1">빵</div>
                <div class="step-indicator" data-step="2">메인</div>
                <div class="step-indicator" data-step="3">야채</div>
                <div class="step-indicator" data-step="4">치즈</div>
                <div class="step-indicator" data-step="5">소스</div>
                <div class="step-indicator" data-step="6">토핑</div>
                <div class="step-indicator" data-step="7">완성</div>
            </div>

            <form id="sandwich-form" action="../php/save_sandwich.php" method="POST">
                <input type="hidden" name="total_price" id="hidden-total-price" value="0">

                <!-- Step 1: Bread -->
                <section class="wizard-content active" data-step="1">
                    <h2>1. 빵 선택</h2>
                    <div class="options-grid">
                        <label class="option-card">
                            <input type="radio" name="bread" value="플랫 브레드" data-price="2000" required>
                            <img src="https://via.placeholder.com/150/FFD54F/FFFFFF?text=Flatbread" alt="플랫 브레드">
                            <h3>플랫 브레드</h3>
                            <p class="price">+2,000원</p>
                        </label>
                        <label class="option-card">
                            <input type="radio" name="bread" value="위트" data-price="2200">
                            <img src="https://via.placeholder.com/150/FFD54F/FFFFFF?text=Wheat" alt="위트">
                            <h3>위트</h3>
                            <p class="price">+2,200원</p>
                        </label>
                        <label class="option-card">
                            <input type="radio" name="bread" value="허니오트" data-price="2500">
                            <img src="https://via.placeholder.com/150/FFD54F/FFFFFF?text=HoneyOat" alt="허니오트">
                            <h3>허니오트</h3>
                            <p class="price">+2,500원</p>
                        </label>
                        <label class="option-card">
                            <input type="radio" name="bread" value="파마산 오레가노" data-price="2400">
                            <img src="https://via.placeholder.com/150/FFD54F/FFFFFF?text=Parmesan" alt="파마산">
                            <h3>파마산 오레가노</h3>
                            <p class="price">+2,400원</p>
                        </label>
                    </div>
                </section>

                <!-- Step 2: Main (단일 선택으로 변경) -->
                <section class="wizard-content" data-step="2">
                    <h2>2. 메인 재료 선택 (하나만 선택)</h2>
                    <div class="options-grid">
                        <label class="option-card">
                            <input type="radio" name="main[]" value="에그마요" data-price="1800" required>
                            <img src="https://via.placeholder.com/150/E57373/FFFFFF?text=EggMayo" alt="에그마요">
                            <h3>에그마요</h3>
                            <p class="price">+1,800원</p>
                        </label>
                        <label class="option-card">
                            <input type="radio" name="main[]" value="이탈리안 비엠티" data-price="3200">
                            <img src="https://via.placeholder.com/150/E57373/FFFFFF?text=BMT" alt="비엠티">
                            <h3>이탈리안 비엠티</h3>
                            <p class="price">+3,200원</p>
                        </label>
                        <label class="option-card">
                            <input type="radio" name="main[]" value="로스트 치킨" data-price="3500">
                            <img src="https://via.placeholder.com/150/E57373/FFFFFF?text=Chicken" alt="치킨">
                            <h3>로스트 치킨</h3>
                            <p class="price">+3,500원</p>
                        </label>
                        <label class="option-card">
                            <input type="radio" name="main[]" value="스테이크 & 치즈" data-price="4200">
                            <img src="https://via.placeholder.com/150/E57373/FFFFFF?text=Steak" alt="스테이크">
                            <h3>스테이크 & 치즈</h3>
                            <p class="price">+4,200원</p>
                        </label>
                        <label class="option-card">
                            <input type="radio" name="main[]" value="풀드 포크" data-price="3800">
                            <img src="https://via.placeholder.com/150/E57373/FFFFFF?text=PulledPork" alt="풀드포크">
                            <h3>풀드 포크</h3>
                            <p class="price">+3,800원</p>
                        </label>
                    </div>
                </section>

                <!-- Step 3: Veggies -->
                <section class="wizard-content" data-step="3">
                    <h2>3. 야채 선택 (복수 선택 가능)</h2>
                    <div class="options-grid">
                        <label class="option-card">
                            <input type="checkbox" name="veggie[]" value="양상추" data-price="0">
                            <img src="https://via.placeholder.com/150/8BC34A/FFFFFF?text=Lettuce" alt="양상추">
                            <h3>양상추</h3>
                            <p class="price">+0원</p>
                        </label>
                        <label class="option-card">
                            <input type="checkbox" name="veggie[]" value="토마토" data-price="0">
                            <img src="https://via.placeholder.com/150/8BC34A/FFFFFF?text=Tomato" alt="토마토">
                            <h3>토마토</h3>
                            <p class="price">+0원</p>
                        </label>
                        <label class="option-card">
                            <input type="checkbox" name="veggie[]" value="오이" data-price="0">
                            <img src="https://via.placeholder.com/150/8BC34A/FFFFFF?text=Cucumber" alt="오이">
                            <h3>오이</h3>
                            <p class="price">+0원</p>
                        </label>
                        <label class="option-card">
                            <input type="checkbox" name="veggie[]" value="피망" data-price="0">
                            <img src="https://via.placeholder.com/150/8BC34A/FFFFFF?text=Pepper" alt="피망">
                            <h3>피망</h3>
                            <p class="price">+0원</p>
                        </label>
                        <label class="option-card">
                            <input type="checkbox" name="veggie[]" value="양파" data-price="0">
                            <img src="https://via.placeholder.com/150/8BC34A/FFFFFF?text=Onion" alt="양파">
                            <h3>양파</h3>
                            <p class="price">+0원</p>
                        </label>
                    </div>
                </section>

                <!-- Step 4: Cheese -->
                <section class="wizard-content" data-step="4">
                    <h2>4. 치즈 선택</h2>
                    <div class="options-grid">
                        <label class="option-card">
                            <input type="radio" name="cheese" value="아메리칸 치즈" data-price="800" required>
                            <img src="https://via.placeholder.com/150/FFEB3B/333333?text=American" alt="아메리칸">
                            <h3>아메리칸 치즈</h3>
                            <p class="price">+800원</p>
                        </label>
                        <label class="option-card">
                            <input type="radio" name="cheese" value="슈레드 치즈" data-price="1000">
                            <img src="https://via.placeholder.com/150/FFEB3B/333333?text=Shredded" alt="슈레드">
                            <h3>슈레드 치즈</h3>
                            <p class="price">+1,000원</p>
                        </label>
                        <label class="option-card">
                            <input type="radio" name="cheese" value="모짜렐라" data-price="1200">
                            <img src="https://via.placeholder.com/150/FFEB3B/333333?text=Mozzarella" alt="모짜렐라">
                            <h3>모짜렐라</h3>
                            <p class="price">+1,200원</p>
                        </label>
                    </div>
                </section>

                <!-- Step 5: Sauce (분리됨) -->
                <section class="wizard-content" data-step="5">
                    <h2>5. 소스 선택 (복수 선택 가능)</h2>
                    <div class="options-grid">
                        <label class="option-card">
                            <input type="checkbox" name="sauce[]" value="렌치" data-price="0">
                            <img src="https://via.placeholder.com/150/9C27B0/FFFFFF?text=Ranch" alt="렌치">
                            <h3>렌치 소스</h3>
                            <p class="price">+0원</p>
                        </label>
                        <label class="option-card">
                            <input type="checkbox" name="sauce[]" value="스위트 어니언" data-price="0">
                            <img src="https://via.placeholder.com/150/9C27B0/FFFFFF?text=SweetOnion" alt="스위트어니언">
                            <h3>스위트 어니언</h3>
                            <p class="price">+0원</p>
                        </label>
                        <label class="option-card">
                            <input type="checkbox" name="sauce[]" value="허니 머스터드" data-price="0">
                            <img src="https://via.placeholder.com/150/9C27B0/FFFFFF?text=HoneyMustard" alt="허니머스터드">
                            <h3>허니 머스터드</h3>
                            <p class="price">+0원</p>
                        </label>
                        <label class="option-card">
                            <input type="checkbox" name="sauce[]" value="스위트 칠리" data-price="0">
                            <img src="https://via.placeholder.com/150/9C27B0/FFFFFF?text=SweetChili" alt="스위트칠리">
                            <h3>스위트 칠리</h3>
                            <p class="price">+0원</p>
                        </label>
                        <label class="option-card">
                            <input type="checkbox" name="sauce[]" value="핫 칠리" data-price="0">
                            <img src="https://via.placeholder.com/150/9C27B0/FFFFFF?text=HotChili" alt="핫칠리">
                            <h3>핫 칠리</h3>
                            <p class="price">+0원</p>
                        </label>
                    </div>
                </section>

                <!-- Step 6: Topping (분리됨) -->
                <section class="wizard-content" data-step="6">
                    <h2>6. 추가 토핑 선택 (복수 선택 가능)</h2>
                    <div class="options-grid">
                        <label class="option-card">
                            <input type="checkbox" name="topping[]" value="아보카도" data-price="1500">
                            <img src="https://via.placeholder.com/150/FF9800/FFFFFF?text=Avocado" alt="아보카도">
                            <h3>아보카도</h3>
                            <p class="price">+1,500원</p>
                        </label>
                        <label class="option-card">
                            <input type="checkbox" name="topping[]" value="베이컨 추가" data-price="1200">
                            <img src="https://via.placeholder.com/150/FF9800/FFFFFF?text=Bacon" alt="베이컨">
                            <h3>베이컨 추가</h3>
                            <p class="price">+1,200원</p>
                        </label>
                        <label class="option-card">
                            <input type="checkbox" name="topping[]" value="오믈렛" data-price="1500">
                            <img src="https://via.placeholder.com/150/FF9800/FFFFFF?text=Omelet" alt="오믈렛">
                            <h3>오믈렛</h3>
                            <p class="price">+1,500원</p>
                        </label>
                        <label class="option-card">
                            <input type="checkbox" name="topping[]" value="페퍼로니" data-price="1000">
                            <img src="https://via.placeholder.com/150/FF9800/FFFFFF?text=Pepperoni" alt="페퍼로니">
                            <h3>페퍼로니</h3>
                            <p class="price">+1,000원</p>
                        </label>
                    </div>
                </section>

                <!-- Step 7: Complete -->
                <section class="wizard-content" data-step="7">
                    <h2>샌드위치 완성!</h2>
                    <p>나만의 샌드위치가 완성되었습니다. 이름을 지어주세요!</p>
                    <input type="text" id="sandwich-name" name="sandwich_name" placeholder="예: 환상의 꿀조합 샌드위치" required>
                    <button type="submit" class="submit-btn">주문하기 (저장)</button>
                </section>

                <div class="wizard-navigation">
                    <button type="button" id="prev-btn" class="nav-btn" style="display: none;">이전</button>
                    <button type="button" id="next-btn" class="nav-btn">다음</button>
                </div>
            </form>
        </div>

        <aside class="summary-sidebar">
            <h3>나만의 레시피</h3>
            <div id="summary-items">
                <p>아직 선택한 재료가 없습니다.</p>
            </div>
            <div class="summary-total">
                <p>총 가격</p>
                <p id="total-price">0원</p>
            </div>
        </aside>
    </main>

    <footer>
        <p>© 2024 jusan. All rights reserved.</p>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            let currentStep = 1;
            const form = document.getElementById('sandwich-form');
            const totalSteps = document.querySelectorAll('.wizard-content').length;

            const nextBtn = document.getElementById('next-btn');
            const prevBtn = document.getElementById('prev-btn');

            const summaryItems = document.getElementById('summary-items');
            const totalPriceEl = document.getElementById('total-price');
            const hiddenTotalPrice = document.getElementById('hidden-total-price');

            function updateStepVisibility() {
                document.querySelectorAll('.wizard-content').forEach(el => el.classList.remove('active'));
                document.querySelector(`.wizard-content[data-step="${currentStep}"]`).classList.add('active');

                document.querySelectorAll('.step-indicator').forEach(el => el.classList.remove('active'));
                const currentIndicator = document.querySelector(`.step-indicator[data-step="${currentStep}"]`);
                if(currentIndicator) currentIndicator.classList.add('active');

                prevBtn.style.display = currentStep > 1 ? 'inline-block' : 'none';
                if (currentStep === totalSteps) {
                    nextBtn.style.display = 'none';
                } else {
                    nextBtn.style.display = 'inline-block';
                }
            }

            function updateSummary() {
                let total = 0;
                let itemsHtml = '';
                const selections = {
                    '빵': [], '메인': [], '야채': [], '치즈': [], '소스': [], '토핑': []
                };

                const bread = form.querySelector('input[name="bread"]:checked');
                if (bread) {
                    selections['빵'].push(bread.value);
                    total += Number(bread.dataset.price);
                }

                const main = form.querySelector('input[name="main[]"]:checked');
                if (main) {
                    selections['메인'].push(main.value);
                    total += Number(main.dataset.price);
                }

                const cheese = form.querySelector('input[name="cheese"]:checked');
                if (cheese) {
                    selections['치즈'].push(cheese.value);
                    total += Number(cheese.dataset.price);
                }

                form.querySelectorAll('input[type="checkbox"]:checked').forEach(item => {
                    let category = '';
                    if (item.name.includes('veggie')) category = '야채';
                    else if (item.name.includes('sauce')) category = '소스';
                    else if (item.name.includes('topping')) category = '토핑';
                    
                    if(category) {
                        selections[category].push(item.value);
                        total += Number(item.dataset.price);
                    }
                });

                let hasItems = false;
                for (const [category, items] of Object.entries(selections)) {
                    if (items.length > 0) {
                        hasItems = true;
                        itemsHtml += `<h4>${category}</h4><ul>`;
                        items.forEach(item => itemsHtml += `<li>${item}</li>`);
                        itemsHtml += '</ul>';
                    }
                }

                summaryItems.innerHTML = hasItems ? itemsHtml : '<p>아직 선택한 재료가 없습니다.</p>';
                totalPriceEl.textContent = `${total.toLocaleString()}원`;
                hiddenTotalPrice.value = total;
            }

            nextBtn.addEventListener('click', () => {
                // 필수 선택 항목 체크 (빵, 메인, 치즈)
                if (currentStep === 1 && !form.querySelector('input[name="bread"]:checked')) {
                    alert('빵을 선택해주세요!'); return;
                }
                if (currentStep === 2 && !form.querySelector('input[name="main[]"]:checked')) {
                    alert('메인 재료를 선택해주세요!'); return;
                }
                if (currentStep === 4 && !form.querySelector('input[name="cheese"]:checked')) {
                    alert('치즈를 선택해주세요!'); return;
                }

                if (currentStep < totalSteps) {
                    currentStep++;
                    updateStepVisibility();
                }
            });

            prevBtn.addEventListener('click', () => {
                if (currentStep > 1) {
                    currentStep--;
                    updateStepVisibility();
                }
            });

            form.addEventListener('change', updateSummary);
            
            form.addEventListener('submit', (e) => {
                const sandwichName = document.getElementById('sandwich-name').value;
                if (!sandwichName) {
                    e.preventDefault();
                    alert('샌드위치 이름을 지어주세요!');
                    return;
                }
            });

            updateStepVisibility();
            updateSummary();
        });
    </script>
</body>

</html>
