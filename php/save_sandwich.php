<?php
session_start();
require_once 'db_conn.php';

if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('로그인이 필요한 기능입니다.'); location.href='../pages/sign-in.php';</script>";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_SESSION['user_id'];
    $sandwich_name = $_POST['sandwich_name'] ?? '이름 없는 샌드위치';
    $bread = $_POST['bread'] ?? '';
    $cheese = $_POST['cheese'] ?? '';
    
    // 배열 데이터 처리 (체크박스)
    $main = isset($_POST['main']) ? implode(', ', $_POST['main']) : '';
    $veggie = isset($_POST['veggie']) ? implode(', ', $_POST['veggie']) : '';
    $sauce = isset($_POST['sauce']) ? implode(', ', $_POST['sauce']) : '';
    $topping = isset($_POST['topping']) ? implode(', ', $_POST['topping']) : '';

    $total_price = $_POST['total_price'] ?? 0;

    try {
        $stmt = $pdo->prepare("INSERT INTO sandwiches (user_id, sandwich_name, bread, main_ingredients, veggies, cheese, sauces, toppings, total_price) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            $user_id, 
            $sandwich_name, 
            $bread, 
            $main, 
            $veggie, 
            $cheese, 
            $sauce, 
            $topping, 
            $total_price
        ]);
        
        echo "<script>alert('나만의 샌드위치가 저장되었습니다!'); location.href='../pages/mypage.php';</script>";
    } catch (PDOException $e) {
        echo "<script>alert('저장 중 오류가 발생했습니다: " . $e->getMessage() . "'); history.back();</script>";
    }
} else {
    header("Location: ../pages/making.php");
    exit;
}
?>
