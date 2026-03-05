<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// 이미 로그인 되어 있다면 메인으로 리다이렉트
if (isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="ko">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>회원가입 - jusan</title>
    <link rel="stylesheet" href="../styles/sign-up.css">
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
    </style>
</head>

<body>
    <!-- 공통 헤더 -->
    <?php include '../php/header.php'; ?>

    <main class="signup-main">
        <section class="signup-container">
            <h2>회원가입</h2>
            <form id="signup-form" action="../php/signup_process.php" method="POST">
                <div class="form-group">
                    <label for="username">아이디</label>
                    <input type="text" id="username" name="username" placeholder="아이디를 입력하세요" required>
                </div>
                <div class="form-group">
                    <label for="name">이름 (닉네임)</label>
                    <input type="text" id="name" name="name" placeholder="이름을 입력하세요" required>
                </div>
                <div class="form-group">
                    <label for="password">비밀번호</label>
                    <input type="password" id="password" name="password" placeholder="비밀번호를 입력하세요" required>
                </div>
                <button type="submit" class="submit-btn">가입하기</button>
            </form>
            <div class="login-link">
                <p>이미 계정이 있으신가요? <a href="sign-in.php">로그인</a></p>
            </div>
        </section>
    </main>

    <footer>
        <p>© 2024 jusan. All rights reserved.</p>
    </footer>
</body>

</html>
