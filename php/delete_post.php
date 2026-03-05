<?php
session_start();
require_once 'db_conn.php';

if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('로그인이 필요합니다.'); location.href='../pages/sign-in.php';</script>";
    exit;
}

$post_id = $_GET['id'] ?? 0;
$user_id = $_SESSION['user_id'];

if (!$post_id) {
    echo "<script>alert('잘못된 접근입니다.'); history.back();</script>";
    exit;
}

try {
    // 본인이 쓴 글인지 먼저 확인
    $stmt = $pdo->prepare("SELECT user_id FROM boards WHERE id = ?");
    $stmt->execute([$post_id]);
    $post = $stmt->fetch();

    if (!$post) {
        echo "<script>alert('존재하지 않는 게시글입니다.'); history.back();</script>";
        exit;
    }

    if ($post['user_id'] != $user_id) {
        echo "<script>alert('본인의 글만 삭제할 수 있습니다.'); history.back();</script>";
        exit;
    }

    // 삭제 실행
    $stmt = $pdo->prepare("DELETE FROM boards WHERE id = ?");
    $stmt->execute([$post_id]);

    echo "<script>alert('게시글이 삭제되었습니다.'); location.href='../pages/board.php';</script>";
} catch (PDOException $e) {
    echo "<script>alert('삭제 중 오류가 발생했습니다: " . $e->getMessage() . "'); history.back();</script>";
}
?>
