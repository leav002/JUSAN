<?php
require_once '../php/db_conn.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$id = $_GET['id'] ?? 0;

if (!$id) {
    echo "<script>alert('잘못된 접근입니다.'); location.href='board.php';</script>";
    exit;
}

// 게시글 상세 정보와 함께 연결된 레시피 정보도 가져옴
$sql = "SELECT b.*, u.name as author, 
               s.sandwich_name, s.bread, s.main_ingredients, s.veggies, s.cheese, s.sauces, s.toppings, s.total_price
        FROM boards b 
        JOIN users u ON b.user_id = u.id 
        LEFT JOIN sandwiches s ON b.sandwich_id = s.id
        WHERE b.id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$id]);
$post = $stmt->fetch();

if (!$post) {
    echo "<script>alert('존재하지 않는 게시글입니다.'); location.href='board.php';</script>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="ko">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($post['title']); ?> - jusan 커뮤니티</title>
    <link rel="stylesheet" href="../styles/board.css">
    <style>
        .view-container { max-width: 800px; margin: 3rem auto; background: #fff; padding: 2rem; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.08); }
        .view-header { border-bottom: 2px solid #f1f3f5; padding-bottom: 1.5rem; margin-bottom: 2rem; }
        .view-header h2 { font-size: 2rem; margin-bottom: 1rem; color: #212529; }
        .post-info { display: flex; gap: 1.5rem; color: #868e96; font-size: 0.95rem; }
        .post-content { line-height: 1.8; font-size: 1.1rem; color: #495057; min-height: 200px; white-space: pre-wrap; margin-bottom: 2rem; }
        
        /* 레시피 카드 스타일 */
        .attached-recipe {
            background: #fff9db;
            border: 2px dashed #fab005;
            border-radius: 12px;
            padding: 1.5rem;
            margin: 2rem 0;
        }
        .attached-recipe h3 { color: #f08c00; margin-top: 0; display: flex; align-items: center; gap: 0.5rem; }
        .recipe-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; font-size: 0.95rem; margin-top: 1rem; }
        .recipe-item b { color: #555; }
        .recipe-price { grid-column: 1 / -1; text-align: right; font-weight: bold; color: #e67700; font-size: 1.1rem; border-top: 1px solid #ffe066; pt: 10px; }

        .view-footer { margin-top: 3rem; padding-top: 1.5rem; border-top: 1px solid #f1f3f5; display: flex; justify-content: space-between; }
        .list-btn { background: #f1f3f5; color: #495057; padding: 0.8rem 1.5rem; border-radius: 6px; text-decoration: none; font-weight: 600; }
        header { background-color: #ffffff; border-bottom: 1px solid #e0e0e0; padding: 1rem 0; position: sticky; top: 0; z-index: 1000; }
        .header-container { max-width: 1200px; margin: 0 auto; padding: 0 2rem; display: flex; justify-content: space-between; align-items: center; }
        .logo { font-size: 1.5rem; font-weight: 700; color: #333; text-decoration: none; }
    </style>
</head>

<body>
    <!-- 공통 헤더 -->
    <?php include '../php/header.php'; ?>

    <main>
        <div class="view-container">
            <div class="view-header">
                <h2><?php echo htmlspecialchars($post['title']); ?></h2>
                <div class="post-info">
                    <span><strong>작성자:</strong> <?php echo htmlspecialchars($post['author']); ?></span>
                    <span><strong>작성일:</strong> <?php echo date('Y-m-d H:i', strtotime($post['created_at'])); ?></span>
                </div>
            </div>

            <div class="post-content">
                <?php echo htmlspecialchars($post['content']); ?>
            </div>

            <!-- 연결된 레시피가 있는 경우 표시 -->
            <?php if ($post['sandwich_name']): ?>
                <div class="attached-recipe">
                    <h3>🥪 공유된 꿀조합: <?php echo htmlspecialchars($post['sandwich_name']); ?></h3>
                    <div class="recipe-grid">
                        <div class="recipe-item"><b>빵:</b> <?php echo htmlspecialchars($post['bread']); ?></div>
                        <div class="recipe-item"><b>치즈:</b> <?php echo htmlspecialchars($post['cheese']); ?></div>
                        <div class="recipe-item"><b>메인:</b> <?php echo htmlspecialchars($post['main_ingredients']); ?></div>
                        <div class="recipe-item"><b>야채:</b> <?php echo htmlspecialchars($post['veggies']); ?></div>
                        <div class="recipe-item"><b>소스:</b> <?php echo htmlspecialchars($post['sauces']); ?></div>
                        <div class="recipe-item"><b>토핑:</b> <?php echo htmlspecialchars($post['toppings']); ?></div>
                        <div class="recipe-price">총 가격: <?php echo number_format($post['total_price']); ?>원</div>
                    </div>
                </div>
            <?php endif; ?>
<div class="view-footer">
    <a href="board.php" class="list-btn">목록으로</a>
    <?php if (isset($_SESSION['user_id']) && $_SESSION['user_id'] == $post['user_id']): ?>
        <div>
            <a href="javascript:void(0);" onclick="deletePost(<?php echo $post['id']; ?>)" style="color:#ff6b6b; text-decoration:none; font-weight:600; margin-left: 20px;">글 삭제</a>
        </div>
    <?php endif; ?>
</div>
</div>
</main>

<script>
function deletePost(id) {
if (confirm('정말로 이 게시글을 삭제하시겠습니까?')) {
    location.href = '../php/delete_post.php?id=' + id;
}
}
</script>
        <p>© 2024 jusan. All rights reserved.</p>
    </footer>
</body>
</html>
