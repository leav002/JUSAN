<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$is_logged_in = isset($_SESSION['user_id']);
$user_name = $is_logged_in ? $_SESSION['name'] : '';
?>
<header>
    <div class="header-container">
        <div>
            <a href="/jusan/index.php" class="logo">JUSAN</a>
            <nav>
                <ul>
                    <li><a href="/jusan/pages/showingre.php">재료 둘러보기</a></li> <!-- 정적 페이지 유지 -->
                    <li><a href="/jusan/pages/making.php">나만의 샌드위치 만들기</a></li>
                    <li><a href="/jusan/pages/board.php">커뮤니티</a></li>
                    <li><a href="/jusan/pages/mypage.php">마이페이지</a></li>
                </ul>
            </nav>
        </div>
        <div>
            <?php if ($is_logged_in): ?>
                <span class="user-greeting"><?php echo htmlspecialchars($user_name); ?>님</span>
                <a href="/jusan/php/logout.php" class="logout-btn">로그아웃</a>
            <?php else: ?>
                <a href="/jusan/pages/sign-in.php" class="login-btn">로그인</a>
                <a href="/jusan/pages/sign-up.php" class="signup-btn">회원가입</a>
            <?php endif; ?>
        </div>
    </div>
</header>
