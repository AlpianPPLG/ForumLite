# Rencana Pengembangan Fitur Lanjutan ForumLite

Dokumen ini berisi rancangan fitur-fitur kompleks untuk meningkatkan interaksi dan fungsionalitas ForumLite.

## 1. Sistem Follow & Personal Feed
**Konsep:**
Memungkinkan pengguna untuk mengikuti (follow) pengguna lain. Hal ini akan menciptakan pengalaman "Personal Feed" di mana pengguna bisa memilih untuk hanya melihat topik dari orang yang mereka ikuti.

**Fitur:**
- Tombol Follow/Unfollow pada profil user dan kartu topik.
- Tab baru di Feed: "Following" (hanya menampilkan topik dari user yang difollow).
- Counter Followers & Following di halaman profil.

## 2. Sistem Notifikasi
**Konsep:**
Memberikan informasi real-time kepada pengguna tentang interaksi yang terjadi pada konten mereka.

**Fitur:**
- Notifikasi saat:
  - Seseorang membalas topik Anda.
  - Seseorang menyukai (vote) balasan Anda.
  - Seseorang mulai mengikuti Anda.
- Indikator lonceng (badge) di navbar dengan jumlah notifikasi belum dibaca.
- Halaman "Notifications" untuk melihat riwayat.

## 3. Profil Pengguna Lanjutan (Avatar & Bio)
**Konsep:**
Memberikan identitas visual yang lebih kuat bagi pengguna.

**Fitur:**
- Upload foto profil (Avatar).
- Menambahkan Bio/Deskripsi singkat di profil.
- Tampilan header profil yang lebih menarik.

## 4. Private Messaging (DM)
**Konsep:**
Komunikasi pribadi antar pengguna tanpa melalui forum publik.

**Fitur:**
- Tombol "Message" di profil pengguna.
- Halaman Inbox sederhana (Daftar percakapan).
- Halaman Chat room (Bubble chat UI).

## 5. Topic Likes/Bookmarks
**Konsep:**
Selain voting pada balasan, pengguna bisa menyukai topik utama atau menyimpannya untuk dibaca nanti.

**Fitur:**
- Tombol "Like" (Heart) pada topik.
- Tombol "Bookmark" pada topik.
- Halaman profil tab "Liked Topics" dan "Saved Topics".

---

## Implementasi Teknis

Semua perubahan database yang diperlukan untuk fitur-fitur di atas telah disiapkan di file:
`scripts/updates_v2.sql`

### Langkah Selanjutnya:
1. Jalankan query di `scripts/updates_v2.sql` di database MySQL.
2. Mulai implementasi fitur satu per satu (disarankan mulai dari **Profil** atau **Follow** terlebih dahulu).
