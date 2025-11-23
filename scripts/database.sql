-- Buat Database
CREATE DATABASE IF NOT EXISTS forumlite_db;
USE forumlite_db;

-- 1. Tabel Pengguna (users)
CREATE TABLE IF NOT EXISTS users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    full_name VARCHAR(100),
    role ENUM('ADMIN', 'MEMBER') NOT NULL DEFAULT 'MEMBER',
    reputation_score INT NOT NULL DEFAULT 0, -- Reputasi dari votes
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 2. Tabel Kategori (categories)
CREATE TABLE IF NOT EXISTS categories (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) UNIQUE NOT NULL,
    slug VARCHAR(100) UNIQUE NOT NULL, -- Untuk URL bersih
    description TEXT
);

-- 3. Tabel Topik (topics)
CREATE TABLE IF NOT EXISTS topics (
    id INT PRIMARY KEY AUTO_INCREMENT,
    category_id INT NOT NULL,
    user_id INT NOT NULL, -- Pembuat topik
    title VARCHAR(255) NOT NULL,
    content TEXT NOT NULL, -- Isi awal thread
    views_count INT NOT NULL DEFAULT 0,
    reply_count INT NOT NULL DEFAULT 0,
    is_pinned BOOLEAN NOT NULL DEFAULT FALSE,
    is_locked BOOLEAN NOT NULL DEFAULT FALSE, -- Tidak bisa dibalas lagi
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE RESTRICT,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE RESTRICT
);

-- 4. Tabel Balasan/Post (posts)
-- Semua balasan (komentar) di dalam topik
CREATE TABLE IF NOT EXISTS posts (
    id INT PRIMARY KEY AUTO_INCREMENT,
    topic_id INT NOT NULL,
    user_id INT NOT NULL,
    content TEXT NOT NULL,
    status ENUM('APPROVED', 'PENDING', 'HIDDEN') NOT NULL DEFAULT 'APPROVED',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (topic_id) REFERENCES topics(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE RESTRICT
);

-- 5. Tabel Voting (votes)
-- Mencatat Upvote/Downvote pada posts (balasan)
CREATE TABLE IF NOT EXISTS votes (
    id INT PRIMARY KEY AUTO_INCREMENT,
    post_id INT NOT NULL,
    user_id INT NOT NULL,
    vote_type ENUM('UPVOTE', 'DOWNVOTE') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE (post_id, user_id), -- Satu user hanya bisa vote sekali per post
    FOREIGN KEY (post_id) REFERENCES posts(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE RESTRICT
);

-- Contoh Sample Data
-- Password untuk semua user adalah "password123"
-- Hash: $2y$10$wT2B.0rF6g5pP2f2t7g7u.q8wM6yB4d9n.L0k.V0q0u0s5xX6c1a1
INSERT INTO users (username, email, password_hash, full_name, role, reputation_score) VALUES
('admin_forum', 'admin@forum.com', '$2y$10$wT2B.0rF6g5pP2f2t7g7u.q8wM6yB4d9n.L0k.V0q0u0s5xX6c1a1', 'Admin Utama', 'ADMIN', 100),
('member_budi', 'budi@forum.com', '$2y$10$wT2B.0rF6g5pP2f2t7g7u.q8wM6yB4d9n.L0k.V0q0u0s5xX6c1a1', 'Budi Anggota', 'MEMBER', 10)
ON DUPLICATE KEY UPDATE username=username;

INSERT INTO categories (name, slug) VALUES
('Diskusi Umum', 'umum'),
('Bantuan Teknis', 'teknis'),
('Ide & Saran', 'saran')
ON DUPLICATE KEY UPDATE name=name;

INSERT INTO topics (category_id, user_id, title, content, is_pinned) VALUES
(1, 1, 'Selamat Datang di ForumLite!', 'Ini adalah topik perkenalan resmi.', TRUE),
(2, 2, 'Error Koneksi Database di PHP', 'Saya mengalami masalah koneksi setelah upgrade server...', FALSE)
ON DUPLICATE KEY UPDATE title=title;

INSERT INTO posts (topic_id, user_id, content) VALUES
(1, 1, 'Silakan perkenalkan diri Anda di sini.'), -- Post ID 1
(2, 2, 'Apakah ada yang bisa bantu saya?'), -- Post ID 2
(2, 1, 'Coba cek kembali file config.php Anda.'), -- Post ID 3
(2, 1, 'Pastikan ekstensi MySQL sudah aktif.') -- Post ID 4
ON DUPLICATE KEY UPDATE content=content;

-- Admin meng-upvote balasan (Post ID 2)
INSERT INTO votes (post_id, user_id, vote_type) VALUES (2, 1, 'UPVOTE')
ON DUPLICATE KEY UPDATE vote_type=vote_type;
