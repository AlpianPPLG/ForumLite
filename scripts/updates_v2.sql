-- UPDATE v2: Fitur Lanjutan (Follow, Notifikasi, Pesan, Profil)

USE forumlite_db;

-- 1. Update Tabel Users (Avatar & Bio)
ALTER TABLE users
ADD COLUMN avatar VARCHAR(255) DEFAULT 'default.png',
ADD COLUMN bio TEXT,
ADD COLUMN location VARCHAR(100);

-- 2. Tabel Follows (Pengikut)
CREATE TABLE IF NOT EXISTS follows (
    id INT PRIMARY KEY AUTO_INCREMENT,
    follower_id INT NOT NULL, -- User yang mem-follow
    following_id INT NOT NULL, -- User yang di-follow
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE (follower_id, following_id), -- Mencegah double follow
    FOREIGN KEY (follower_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (following_id) REFERENCES users(id) ON DELETE CASCADE
);

-- 3. Tabel Notifications (Notifikasi)
CREATE TABLE IF NOT EXISTS notifications (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL, -- Penerima notifikasi
    actor_id INT NOT NULL, -- Pelaku aksi (misal: orang yang me-reply)
    type ENUM('REPLY', 'VOTE', 'FOLLOW', 'MENTION') NOT NULL,
    reference_id INT, -- ID dari Topic atau Post terkait
    message VARCHAR(255),
    is_read BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (actor_id) REFERENCES users(id) ON DELETE CASCADE
);

-- 4. Tabel Messages (Pesan Pribadi/DM)
CREATE TABLE IF NOT EXISTS messages (
    id INT PRIMARY KEY AUTO_INCREMENT,
    sender_id INT NOT NULL,
    receiver_id INT NOT NULL,
    content TEXT NOT NULL,
    is_read BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (sender_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (receiver_id) REFERENCES users(id) ON DELETE CASCADE
);

-- 5. Tabel Topic Likes (Menyukai Topik)
CREATE TABLE IF NOT EXISTS topic_likes (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    topic_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE (user_id, topic_id),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (topic_id) REFERENCES topics(id) ON DELETE CASCADE
);
