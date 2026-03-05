<?php
session_start();
require_once 'db_conn.php';

if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('로그인이 필요합니다.'); location.href='../pages/sign-in.php';</script>";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'] ?? '';
    $content = $_POST['content'] ?? '';
    $sandwich_id = $_POST['sandwich_id'] ?? null;
    $user_id = $_SESSION['user_id'];

    if (empty($title) || empty($content)) {
        echo "<script>alert('제목과 내용을 모두 입력해주세요.'); history.back();</script>";
        exit;
    }

    if ($sandwich_id === "") $sandwich_id = null;

    try {
        $stmt = $pdo->prepare("INSERT INTO boards (user_id, sandwich_id, title, content) VALUES (?, ?, ?, ?)");
        $stmt->execute([$user_id, $sandwich_id, $title, $content]);
        
        echo "<script>alert('게시글이 등록되었습니다.'); location.href='../pages/board.php';</script>";
    } catch (PDOException $e) {
        echo "<script>alert('오류 발생: " . $e->getMessage() . "'); history.back();</script>";
    }
} else {
    header("Location: ../pages/board.php");
    exit;
}
?>
