<?php
require_once 'db_conn.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $name = $_POST['name'] ?? '';
    $password = $_POST['password'] ?? '';

    if (empty($username) || empty($password) || empty($name)) {
        echo "<script>alert('모든 필드를 입력해주세요.'); history.back();</script>";
        exit;
    }

    // 아이디 중복 확인
    $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
    $stmt->execute([$username]);
    if ($stmt->fetch()) {
        echo "<script>alert('이미 존재하는 아이디입니다.'); history.back();</script>";
        exit;
    }

    // 비밀번호 암호화
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    try {
        $stmt = $pdo->prepare("INSERT INTO users (username, name, password) VALUES (?, ?, ?)");
        $stmt->execute([$username, $name, $hashed_password]);
        
        echo "<script>alert('회원가입이 완료되었습니다! 로그인 해주세요.'); location.href='../pages/sign-in.php';</script>";
    } catch (PDOException $e) {
        echo "<script>alert('오류가 발생했습니다: " . $e->getMessage() . "'); history.back();</script>";
    }
} else {
    header("Location: ../pages/sign-up.php");
    exit;
}
?>
