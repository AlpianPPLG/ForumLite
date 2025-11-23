# Rencana Pengembangan Fitur Lanjutan (V3) - Komunitas & Ekosistem

Dokumen ini merancang fitur-fitur yang lebih kompleks untuk mengubah ForumLite menjadi platform komunitas yang mandiri dan kaya fitur.

## 1. Sistem Komunitas (Groups/Sub-forums)
**Konsep:**
Mengubah sistem "Kategori" statis menjadi "Komunitas" yang dinamis. Pengguna bisa membuat komunitas sendiri (mirip Subreddit atau Facebook Groups), menjadi moderator, dan mengatur aturan komunitas mereka sendiri.

**Fitur:**
- User bisa membuat Komunitas (misal: `c/programming`, `c/gaming`).
- Role baru: `COMMUNITY_ADMIN` dan `MODERATOR` per komunitas.
- Pengaturan komunitas: Logo, Banner, Deskripsi, Aturan.
- Join/Leave komunitas.

## 2. Rich Media (Image Uploads)
**Konsep:**
Diskusi tidak hanya teks. Pengguna bisa menyertakan gambar dalam topik dan balasan mereka.

**Fitur:**
- Drag & drop image upload pada editor topik dan balasan.
- Penyimpanan file gambar di server.
- Lightbox viewer untuk melihat gambar ukuran penuh.

## 3. Sistem Pelaporan & Moderasi Lanjutan
**Konsep:**
Menjaga kesehatan komunitas dengan memberdayakan pengguna untuk melaporkan konten negatif.

**Fitur:**
- Tombol "Report" pada Topik, Balasan, dan User.
- Alasan pelaporan (Spam, Harassment, Inappropriate, dll).
- Dashboard Moderasi khusus untuk Admin/Moderator melihat antrian laporan.
- Aksi moderasi: Hapus konten, Ban User (Sementara/Permanen).

## 4. Gamification (Badges & Ranks)
**Konsep:**
Meningkatkan retensi pengguna dengan memberikan penghargaan visual atas kontribusi mereka.

**Fitur:**
- **Ranks**: Gelar otomatis berdasarkan Reputation Score (misal: Newbie, Member, Expert, Legend).
- **Badges**: Penghargaan khusus (misal: "Top Contributor", "Bug Hunter", "1 Year Club").
- Tampilan Badge di sebelah nama pengguna di setiap post.

---

## Implementasi Database

Query SQL untuk fitur-fitur ini telah disiapkan di:
`scripts/updates_v3.sql`
