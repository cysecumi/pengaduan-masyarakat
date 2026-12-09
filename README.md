# 📢 Layanan Pengaduan Masyarakat

Aplikasi web sederhana untuk menyampaikan dan menindaklanjuti pengaduan masyarakat. Warga bisa membuat laporan (lengkap dengan foto dan lokasi), memantau statusnya, dan admin bisa menanggapi serta membuat laporan rekap.

Dibuat dengan **PHP native + MySQL** dan tampilan **Tailwind CSS**.

---

## ✨ Fitur

### Masyarakat
- Registrasi dan login (password disimpan terenkripsi dengan `password_hash`)
- Membuat pengaduan: judul, kategori, isi laporan, lokasi, dan foto (opsional, JPG/PNG maks. 2 MB)
- Dashboard berisi ringkasan jumlah laporan (menunggu, diproses, selesai, ditolak)
- Melihat detail pengaduan beserta tahapan status dan tanggapan dari admin

### Admin
- Dashboard statistik (total pengaduan, per status, jumlah pengguna, jumlah kategori)
- Melihat semua pengaduan dan memberi tanggapan sekaligus mengubah status
- Kelola kategori pengaduan
- Melihat data pengguna
- Laporan pengaduan dengan filter tanggal, status, dan kategori, bisa dicetak

### Status pengaduan
`menunggu` → `diproses` → `selesai` (atau `ditolak`)

---

## 🛠️ Teknologi

| Bagian | Teknologi |
|---|---|
| Backend | PHP (mysqli, prepared statement) |
| Database | MySQL / MariaDB |
| Frontend | HTML + Tailwind CSS (CDN) |
| Server lokal | XAMPP / Laragon / Termux |

---

## 📁 Struktur Folder

```
pengaduan masyarakat/
├── index.php                 # Halaman utama (landing page)
├── login.php                 # Login
├── register.php              # Pendaftaran akun masyarakat
├── logout.php                # Logout
├── dashboard.php             # Dashboard masyarakat
├── buat_pengaduan.php        # Form buat pengaduan
├── detail_pengaduan.php      # Detail dan status pengaduan
├── koneksi.php               # Konfigurasi koneksi database
├── pengaduan_masyarakat (1).sql   # File database
├── img/                      # Logo
├── uploads/                  # Foto yang diunggah pengguna
└── admin/
    ├── index.php             # Dashboard admin
    ├── tanggapi.php          # Tanggapi pengaduan dan ubah status
    ├── kategori.php          # Kelola kategori
    ├── pengguna.php          # Data pengguna
    ├── laporan.php           # Laporan dan cetak
    └── sidebar.php           # Menu samping admin
```

---

## 🗄️ Database

Nama database: `pengaduan_masyarakat`

| Tabel | Fungsi |
|---|---|
| `users` | Akun pengguna (`role`: `masyarakat` atau `admin`) |
| `kategori` | Kategori pengaduan (Infrastruktur, Kebersihan, Keamanan, dll.) |
| `pengaduan` | Data laporan dari masyarakat |
| `tanggapan` | Tanggapan admin untuk setiap pengaduan |

---

## 🚀 Cara Menjalankan

1. **Clone repo**
   ```bash
   git clone https://github.com/cysecumi/pengaduan-masyarakat.git
   ```
2. **Pindahkan folder `pengaduan masyarakat`** ke folder server lokal, misalnya `htdocs` (XAMPP) atau `www` (Laragon).
3. **Buat database** bernama `pengaduan_masyarakat`, lalu import file `pengaduan_masyarakat (1).sql` lewat phpMyAdmin.
4. **Cek `koneksi.php`**, sesuaikan kalau perlu:
   ```php
   $host = "localhost";
   $user = "root";
   $pass = "";
   $db   = "pengaduan_masyarakat";
   ```
5. **Pastikan folder `uploads/` ada** dan bisa ditulis (supaya upload foto berhasil).
6. Jalankan Apache dan MySQL, lalu buka di browser:
   ```
   http://localhost/pengaduan%20masyarakat/
   ```

> **Catatan:** Tailwind CSS dimuat lewat CDN, jadi butuh koneksi internet saat membuka halaman.

---

## 🔐 Akun

- **Masyarakat:** daftar sendiri lewat halaman `register.php`.
- **Admin:** sudah ada satu akun admin di data SQL. Kalau lupa password-nya, buat hash baru dengan `password_hash()` lalu ubah di tabel `users`. Untuk menjadikan akun lain admin, ubah kolom `role` menjadi `admin`.

> ⚠️ Sebelum dipakai sungguhan (production), ganti password admin dan hapus data contoh.

---

## 📌 Pengembangan Selanjutnya

- Notifikasi saat status laporan berubah
- Fitur lupa password
- Pagination dan pencarian pengaduan
- Ekspor laporan ke PDF/Excel

---

## 👤 Pembuat

**cysecheese**
**ferdy**
**nazela**
— [@cysecumi](https://github.com/cysecumi)
