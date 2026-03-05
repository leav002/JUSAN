<?php
session_start();
require_once 'db_conn.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    if (empty($username) || empty($password)) {
        echo "<script>alert('아이디와 비밀번호를 입력해주세요.'); history.back();</script>";
        exit;
    }

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        // 로그인 성공: 세션에 사용자 정보 저장
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['name'] = $user['name'];

        echo "<script>alert('" . $user['name'] . "님, 환영합니다!'); location.href='../index.php';</script>";
    } else {
        // 로그인 실패
        echo "<script>alert('아이디 또는 비밀번호가 잘못되었습니다.'); history.back();</script>";
    }
} else {
    header("Location: ../pages/sign-in.php");
    exit;
}
?>
