-- career_database.sql
-- キャリア相談アプリ用データベース構造

-- データベースの作成
CREATE DATABASE IF NOT EXISTS gsacademy_career;
USE gsacademy_career;

-- ユーザーテーブル
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('client', 'consultant') NOT NULL DEFAULT 'client',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- コンサルタントテーブル
CREATE TABLE IF NOT EXISTS consultants (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    specialty VARCHAR(100),
    experience_years INT,
    description TEXT,
    hourly_rate DECIMAL(10,2),
    availability_status ENUM('available', 'busy', 'offline') DEFAULT 'available',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- メッセージテーブル
CREATE TABLE IF NOT EXISTS messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    sender_id INT NOT NULL,
    receiver_id INT NOT NULL,
    message TEXT NOT NULL,
    is_read BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (sender_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (receiver_id) REFERENCES users(id) ON DELETE CASCADE
);

-- 相談セッションテーブル
CREATE TABLE IF NOT EXISTS consultation_sessions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    client_id INT NOT NULL,
    consultant_id INT NOT NULL,
    session_date DATETIME,
    duration_minutes INT DEFAULT 60,
    status ENUM('scheduled', 'completed', 'cancelled') DEFAULT 'scheduled',
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (client_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (consultant_id) REFERENCES users(id) ON DELETE CASCADE
);

-- サンプルデータの挿入
INSERT INTO users (name, email, password, role) VALUES
('田中太郎', 'tanaka@example.com', '$2y$10$example_hash_for_password123', 'client'),
('佐藤花子', 'sato@example.com', '$2y$10$example_hash_for_password456', 'consultant'),
('鈴木次郎', 'suzuki@example.com', '$2y$10$example_hash_for_password789', 'consultant');

INSERT INTO consultants (user_id, specialty, experience_years, description, hourly_rate) VALUES
(2, 'IT転職', 8, 'IT業界での転職支援を専門としています。', 5000.00),
(3, '営業キャリア', 12, '営業職のキャリアアップをサポートします。', 4500.00);

INSERT INTO messages (sender_id, receiver_id, message) VALUES
(1, 2, 'こんにちは、転職についてご相談したいです。'),
(2, 1, 'こんにちは！喜んでお手伝いさせていただきます。');
