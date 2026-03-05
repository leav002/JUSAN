<?php
require_once '../php/db_conn.php';
// 헤더 인클루드를 위해 세션 시작은 header.php에서 처리됨
?>
<!DOCTYPE html>
<html lang="ko">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>커뮤니티 - jusan</title>
    <link rel="stylesheet" href="../styles/board.css">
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

    <main class="board-main">
        <section class="board-container">
            <div class="board-title">
                <h2>커뮤니티</h2>
                <p>나만의 꿀조합을 공유하고 다양한 레시피를 만나보세요!</p>
            </div>

            <table class="board-table">
                <thead>
                    <tr>
                        <th class="col-num">번호</th>
                        <th class="col-title">제목</th>
                        <th class="col-author">작성자</th>
                        <th class="col-date">작성일</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // 게시글 목록 가져오기 (최신순)
                    $sql = "SELECT b.id, b.title, u.name, b.created_at 
                            FROM boards b 
                            JOIN users u ON b.user_id = u.id 
                            ORDER BY b.id DESC LIMIT 10"; // 페이징은 생략하고 최신 10개만
                    $stmt = $pdo->query($sql);
                    
                    if ($stmt->rowCount() > 0) {
                        while ($row = $stmt->fetch()) {
                            $date = date('Y-m-d', strtotime($row['created_at']));
                            echo "<tr>";
                            echo "<td>" . $row['id'] . "</td>";
                            echo "<td class='col-title'><a href='view.php?id=" . $row['id'] . "'>" . htmlspecialchars($row['title']) . "</a></td>"; // 상세보기 링크는 생략
                            echo "<td>" . htmlspecialchars($row['name']) . "</td>";
                            echo "<td>" . $date . "</td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='4' style='text-align:center; padding: 2rem;'>등록된 게시글이 없습니다.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>

            <div class="board-footer">
                <div class="pagination">
                    <!-- 페이징 기능 생략 (UI만 유지) -->
                    <a href="#">&laquo;</a>
                    <a href="#" class="active">1</a>
                    <a href="#">&raquo;</a>
                </div>
                <button onclick="location.href='write.php'" class="write-btn">글쓰기</button>
            </div>
        </section>
    </main>

    <footer>
        <p>© 2024 jusan. All rights reserved.</p>
    </footer>
</body>
</html>