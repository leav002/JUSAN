<?php
require_once '../php/db_conn.php';
session_start();
if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('로그인이 필요한 서비스입니다.'); location.href='sign-in.php';</script>";
    exit;
}

$user_id = $_SESSION['user_id'];

// 사용자가 저장한 샌드위치 목록 가져오기
$stmt = $pdo->prepare("SELECT id, sandwich_name FROM sandwiches WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$user_id]);
$my_sandwiches = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="ko">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>글쓰기 - jusan</title>
    <link rel="stylesheet" href="../styles/write.css">
    <style>
        /* 헤더 스타일 */
        header { background-color: #ffffff; border-bottom: 1px solid #e0e0e0; padding: 1rem 0; position: sticky; top: 0; z-index: 1000; }
        .header-container { max-width: 1200px; margin: 0 auto; padding: 0 2rem; display: flex; justify-content: space-between; align-items: center; }
        .header-container > div { display: flex; align-items: center; gap: 2rem; }
        .logo { font-size: 1.5rem; font-weight: 700; color: #333; text-decoration: none; }
        nav ul { display: flex; gap: 2rem; list-style: none; margin: 0; padding: 0; }
        nav a { text-decoration: none; color: #555; font-weight: 500; }
        .user-greeting { font-weight: 600; color: #333; margin-right: 10px; }
        .logout-btn { background-color: #f1f3f5; color: #495057; text-decoration: none; padding: 0.5rem 1rem; border-radius: 4px; }
        
        .recipe-select {
            margin-bottom: 1.5rem;
            padding: 1rem;
            background: #f8f9fa;
            border-radius: 8px;
            border: 1px solid #dee2e6;
        }
        .recipe-select select {
            width: 100%;
            padding: 0.8rem;
            border: 1px solid #ced4da;
            border-radius: 4px;
            font-size: 1rem;
            margin-top: 0.5rem;
        }
    </style>
</head>

<body>
    <!-- 공통 헤더 -->
    <?php include '../php/header.php'; ?>

    <main class="write-main">
        <section class="write-container">
            <div class="write-title-header">
                <h2>글쓰기</h2>
                <p>나만의 꿀조합 레시피를 공유해보세요!</p>
            </div>
            
            <form action="../php/write_process.php" method="POST" class="write-form">
                <div class="form-group">
                    <label for="post-title">제목</label>
                    <input type="text" id="post-title" name="title" placeholder="제목을 입력하세요" required>
                </div>

                <!-- 레시피 선택 영역 추가 -->
                <div class="recipe-select">
                    <label for="sandwich-id">내 레시피와 같이 올리기 (선택)</label>
                    <select id="sandwich-id" name="sandwich_id">
                        <option value="">-- 선택 안 함 (내용만 작성) --</option>
                        <?php foreach ($my_sandwiches as $sw): ?>
                            <option value="<?php echo $sw['id']; ?>"><?php echo htmlspecialchars($sw['sandwich_name']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="post-content">내용</label>
                    <textarea id="post-content" name="content" rows="15" placeholder="나만의 샌드위치 레시피를 공유해보세요!" required></textarea>
                </div>

                <div class="form-buttons">
                    <button type="button" onclick="location.href='board.php'" class="cancel-btn">취소</button>
                    <button type="submit" class="submit-btn">등록하기</button>
                </div>
            </form>
        </section>
    </main>

    <footer>
        <p>© 2024 jusan. All rights reserved.</p>
    </footer>
</body>

</html>
