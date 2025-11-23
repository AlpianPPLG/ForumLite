# 🌟 ForumLite - Modern Community Platform

<div align="center">
  <img src="https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP">
  <img src="https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white" alt="MySQL">
  <img src="https://img.shields.io/badge/JavaScript-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black" alt="JavaScript">
  <img src="https://img.shields.io/badge/CSS3-1572B6?style=for-the-badge&logo=css3&logoColor=white" alt="CSS3">
</div>

## 📖 Tentang Aplikasi

**ForumLite** adalah platform komunitas modern yang dibangun dengan PHP native dan MySQL. Aplikasi ini menyediakan fitur-fitur lengkap untuk membangun dan mengelola komunitas online dengan desain yang modern, responsif, dan user-friendly.

### ✨ Fitur Utama

#### 🔐 Autentikasi & Keamanan
- Login & Register dengan validasi
- Session management
- Password hashing (bcrypt)
- Role-based access control (User & Admin)

#### 💬 Diskusi & Topik
- Buat, edit, dan hapus topik
- Reply/balasan dengan nested comments
- Upvote & Downvote system
- Like topik
- Kategori topik
- Search & filter topik
- Sort by newest, popular, oldest

#### 👥 Sistem Sosial
- Follow/Unfollow pengguna
- Feed "For You" dan "Following"
- Profile pengguna dengan avatar
- Edit profile (avatar, bio, location)
- Private messaging (DM)
- Notification system real-time

#### 🏘️ Komunitas
- Buat komunitas sendiri (seperti Subreddit)
- Join/Leave komunitas
- Post ke komunitas spesifik
- Moderator & Admin komunitas

#### 📸 Media & Konten
- Upload gambar di topik
- Image preview
- Media gallery

#### 🎖️ Gamifikasi
- Reputation score
- Badges & achievements
- User ranking

#### 🛡️ Moderasi
- Report system (topik, reply, user)
- Admin dashboard
- Content moderation

#### 🔔 Notifikasi
- Real-time notifications
- Notifikasi untuk: reply, vote, follow, mention
- Notification badge counter

---

## 🚀 Instalasi

### Persyaratan Sistem

- PHP 7.4 atau lebih tinggi
- MySQL 5.7 atau lebih tinggi
- Apache/Nginx web server
- XAMPP/WAMP/LAMP (untuk development)

### Langkah Instalasi

1. **Clone atau Download Repository**
   ```bash
   git clone https://github.com/yourusername/ForumLite.git
   cd ForumLite
   ```

2. **Setup Database**
   - Buat database baru di MySQL:
     ```sql
     CREATE DATABASE forumlite_db;
     ```
   
   - Import schema database:
     ```bash
     mysql -u root -p forumlite_db < scripts/database.sql
     ```
   
   - Jalankan migrasi V2 (untuk fitur lanjutan):
     ```bash
     php scripts/migrate_v2.php
     ```
   
   - Jalankan migrasi V3 (untuk komunitas & gamifikasi):
     ```bash
     php scripts/migrate_v3.php
     ```

3. **Konfigurasi Database**
   
   Edit file `app/Config/Database.php`:
   ```php
   private $host = 'localhost';
   private $db_name = 'forumlite_db';
   private $username = 'root';
   private $password = ''; // sesuaikan dengan password MySQL Anda
   ```

4. **Konfigurasi Base URL**
   
   Edit file `app/Config/config.php`:
   ```php
   define('BASE_URL', 'http://localhost/ForumLite/public');
   ```

5. **Setup Permissions**
   
   Pastikan folder berikut memiliki permission write:
   ```bash
   chmod -R 777 public/uploads/
   ```

6. **Akses Aplikasi**
   
   Buka browser dan akses:
   ```
   http://localhost/ForumLite/
   ```

---

## 📁 Struktur Folder

```
ForumLite/
├── app/
│   ├── Config/          # Konfigurasi database & aplikasi
│   ├── Controllers/     # Business logic
│   ├── Core/           # Core framework (Router, Controller)
│   ├── Models/         # Database models
│   └── Views/          # Template views
│       ├── auth/       # Login & Register
│       ├── communities/ # Komunitas
│       ├── feed/       # Main feed
│       ├── home/       # Landing page
│       ├── layouts/    # Header, Navbar, Footer
│       ├── messages/   # Private messaging
│       ├── notifications/ # Notifikasi
│       ├── profile/    # User profile
│       └── topics/     # Topik & diskusi
├── public/
│   ├── css/           # Stylesheets
│   ├── js/            # JavaScript files
│   ├── uploads/       # User uploads (avatars, media)
│   └── index.php      # Entry point
├── scripts/
│   ├── database.sql   # Initial schema
│   ├── updates_v2.sql # V2 features
│   ├── updates_v3.sql # V3 features
│   ├── migrate_v2.php # Migration script V2
│   └── migrate_v3.php # Migration script V3
├── .htaccess          # URL rewriting
├── index.php          # Root redirect
└── README.md
```

---

## 🎨 Desain & UI

### Design System

- **Color Palette**: Purple gradient theme (#667eea → #764ba2)
- **Typography**: System fonts dengan fallback
- **Components**: Card-based design dengan glassmorphism
- **Animations**: Smooth transitions & hover effects
- **Responsive**: Mobile-first approach

### Halaman Utama

1. **Landing Page** - Hero section dengan gradient, stats, features
2. **Feed** - Main feed dengan tabs (For You, Following)
3. **Topic Detail** - Diskusi lengkap dengan replies
4. **Profile** - User profile dengan stats & badges
5. **Communities** - Daftar komunitas & detail komunitas
6. **Messages** - Private messaging
7. **Notifications** - Real-time notifications

---

## 🔧 Teknologi yang Digunakan

### Backend
- **PHP Native** - No framework, pure PHP
- **MySQL** - Database
- **PDO** - Database abstraction layer
- **Session** - User authentication

### Frontend
- **HTML5** - Semantic markup
- **CSS3** - Modern styling dengan gradients & animations
- **Vanilla JavaScript** - No jQuery, pure JS
- **AJAX** - Asynchronous requests

### Architecture
- **MVC Pattern** - Model-View-Controller
- **Custom Router** - Dynamic routing dengan regex
- **Autoloader** - PSR-4 style autoloading

---

## 👤 Default Users

Setelah instalasi, Anda bisa membuat user baru melalui halaman register, atau gunakan SQL berikut untuk membuat admin:

```sql
INSERT INTO users (username, email, password, role) 
VALUES ('admin', 'admin@forumlite.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'ADMIN');
-- Password: password
```

---

## 🛠️ Pengembangan

### Menambah Fitur Baru

1. Buat model di `app/Models/`
2. Buat controller di `app/Controllers/`
3. Buat view di `app/Views/`
4. Daftarkan route di `public/index.php`

### Database Migration

Untuk menambah tabel atau kolom baru:

1. Buat file SQL di folder `scripts/`
2. Buat migration script PHP
3. Jalankan migration

---

## 📊 Database Schema

### Tabel Utama

- `users` - Data pengguna
- `categories` - Kategori topik
- `topics` - Topik diskusi
- `posts` - Balasan/replies
- `votes` - Upvote/downvote
- `follows` - Follow relationships
- `notifications` - Notifikasi
- `messages` - Private messages
- `communities` - Komunitas
- `community_members` - Anggota komunitas
- `topic_likes` - Like topik
- `badges` - Badges/achievements
- `user_badges` - User badges
- `reports` - Laporan moderasi
- `media_attachments` - Upload media

---

## 🔒 Keamanan

- ✅ Password hashing dengan bcrypt
- ✅ Prepared statements (SQL injection prevention)
- ✅ XSS protection dengan htmlspecialchars
- ✅ CSRF protection (session-based)
- ✅ File upload validation
- ✅ Role-based access control

---

## 🐛 Troubleshooting

### Error: "User not found"
- Pastikan user sudah login
- Clear browser cache & cookies
- Restart session

### Error: Database connection failed
- Periksa konfigurasi di `app/Config/Database.php`
- Pastikan MySQL service running
- Periksa username & password database

### Error: 404 Not Found
- Pastikan `.htaccess` sudah ada
- Enable `mod_rewrite` di Apache
- Periksa `BASE_URL` di config

### Upload gagal
- Periksa permission folder `public/uploads/`
- Periksa `upload_max_filesize` di `php.ini`
- Pastikan folder exists

---

## 📝 To-Do List

- [ ] Email verification
- [ ] Forgot password
- [ ] Advanced search
- [ ] Trending topics algorithm
- [ ] Markdown support
- [ ] Code syntax highlighting
- [ ] Emoji picker
- [ ] Dark mode
- [ ] Multi-language support
- [ ] API endpoints

---

## 🤝 Kontribusi

Kontribusi sangat diterima! Silakan:

1. Fork repository
2. Buat branch fitur (`git checkout -b feature/AmazingFeature`)
3. Commit perubahan (`git commit -m 'Add some AmazingFeature'`)
4. Push ke branch (`git push origin feature/AmazingFeature`)
5. Buat Pull Request

---

## 📄 Lisensi

Distributed under the MIT License. See `LICENSE` for more information.

---

## 👨‍💻 Developer

Dibuat dengan ❤️ oleh **Your Name**

- GitHub: [@yourusername](https://github.com/yourusername)
- Email: your.email@example.com

---

## 🙏 Acknowledgments

- Icons: Emoji Unicode
- Inspiration: Reddit, Discord, Stack Overflow
- Design: Modern web design trends 2024

---

## 📸 Screenshots

### Landing Page
![Landing Page](screenshots/landing.png)

### Feed
![Feed](screenshots/feed.png)

### Topic Detail
![Topic Detail](screenshots/topic.png)

### Profile
![Profile](screenshots/profile.png)

---

## 🔗 Links

- [Documentation](docs/README.md)
- [Changelog](CHANGELOG.md)
- [Issues](https://github.com/yourusername/ForumLite/issues)
- [Discussions](https://github.com/yourusername/ForumLite/discussions)

---

<div align="center">
  <p>Made with ❤️ using PHP & MySQL</p>
  <p>⭐ Star this repo if you like it!</p>
</div>
