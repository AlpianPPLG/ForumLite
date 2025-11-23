-- UPDATE v3: Komunitas, Media, Moderasi, Gamifikasi

USE forumlite_db;

-- 1. Tabel Communities (Pengganti/Upgrade Categories)
CREATE TABLE IF NOT EXISTS communities (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(50) UNIQUE NOT NULL, -- e.g. 'programming'
    title VARCHAR(100) NOT NULL, -- e.g. 'Programming Enthusiasts'
    description TEXT,
    creator_id INT NOT NULL,
    icon VARCHAR(255) DEFAULT 'default_community.png',
    banner VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (creator_id) REFERENCES users(id)
);

-- Tabel Anggota Komunitas
CREATE TABLE IF NOT EXISTS community_members (
    id INT PRIMARY KEY AUTO_INCREMENT,
    community_id INT NOT NULL,
    user_id INT NOT NULL,
    role ENUM('MEMBER', 'MODERATOR', 'ADMIN') DEFAULT 'MEMBER',
    joined_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE(community_id, user_id),
    FOREIGN KEY (community_id) REFERENCES communities(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Update Tabel Topics untuk mendukung Komunitas
-- (Kita biarkan category_id untuk backward compatibility atau migrasi nanti)
ALTER TABLE topics
ADD COLUMN community_id INT NULL,
ADD CONSTRAINT fk_topic_community FOREIGN KEY (community_id) REFERENCES communities(id) ON DELETE CASCADE;

-- 2. Tabel Media (Untuk Gambar di Post/Topic)
CREATE TABLE IF NOT EXISTS media_attachments (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    file_path VARCHAR(255) NOT NULL,
    file_type VARCHAR(50), -- e.g. 'image/jpeg'
    file_size INT,
    uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Link Media ke Topic atau Post
CREATE TABLE IF NOT EXISTS post_media (
    media_id INT NOT NULL,
    topic_id INT NULL,
    post_id INT NULL,
    PRIMARY KEY (media_id, topic_id, post_id),
    FOREIGN KEY (media_id) REFERENCES media_attachments(id) ON DELETE CASCADE,
    FOREIGN KEY (topic_id) REFERENCES topics(id) ON DELETE CASCADE,
    FOREIGN KEY (post_id) REFERENCES posts(id) ON DELETE CASCADE
);

-- 3. Tabel Reports (Pelaporan)
CREATE TABLE IF NOT EXISTS reports (
    id INT PRIMARY KEY AUTO_INCREMENT,
    reporter_id INT NOT NULL,
    reported_user_id INT NULL, -- Jika user yang dilaporkan
    topic_id INT NULL, -- Jika topik yang dilaporkan
    post_id INT NULL, -- Jika balasan yang dilaporkan
    reason VARCHAR(50) NOT NULL, -- SPAM, HARASSMENT, etc
    details TEXT,
    status ENUM('PENDING', 'RESOLVED', 'DISMISSED') DEFAULT 'PENDING',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (reporter_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (topic_id) REFERENCES topics(id) ON DELETE CASCADE,
    FOREIGN KEY (post_id) REFERENCES posts(id) ON DELETE CASCADE
);

-- 4. Tabel Badges (Gamifikasi)
CREATE TABLE IF NOT EXISTS badges (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(50) NOT NULL,
    icon VARCHAR(50), -- FontAwesome class or image path
    description VARCHAR(255),
    criteria TEXT -- Deskripsi cara mendapatkan
);

-- User Badges (Many-to-Many)
CREATE TABLE IF NOT EXISTS user_badges (
    user_id INT NOT NULL,
    badge_id INT NOT NULL,
    awarded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (user_id, badge_id),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (badge_id) REFERENCES badges(id) ON DELETE CASCADE
);

-- Insert Sample Badges
INSERT INTO badges (name, icon, description) VALUES 
('Early Adopter', 'fa-star', 'Bergabung di masa awal forum'),
('Top Contributor', 'fa-trophy', 'Memiliki reputasi tinggi'),
('Verified', 'fa-check-circle', 'Identitas terverifikasi');
