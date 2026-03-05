-- jusan 데이터베이스 생성
CREATE DATABASE IF NOT EXISTS jusan DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE jusan;

-- 사용자 테이블
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    name VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 게시판 테이블
CREATE TABLE IF NOT EXISTS boards (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    title VARCHAR(255) NOT NULL,
    content TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- 샌드위치 레시피 테이블
CREATE TABLE IF NOT EXISTS sandwiches (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    sandwich_name VARCHAR(255) NOT NULL,
    bread VARCHAR(50),
    main_ingredients TEXT, -- 콤마로 구분된 리스트
    veggies TEXT,
    cheese VARCHAR(50),
    sauces TEXT,
    toppings TEXT,
    total_price INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);
