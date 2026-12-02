# Tata Cara Hosting Repo `pengaduan-masyarakat` di InfinityFree

**Repo:** https://github.com/cysecumi/pengaduan-masyarakat  
**Hosting:** Free PHP + MySQL di InfinityFree (epizy.com)

### Persiapan (Penting!)
1. **Buat Akun InfinityFree** (gratis) di https://infinityfree.com  
2. Buat **subdomain gratis** (misalnya: `pengaduan.infinityfree.me` atau `pengaduan.rf.gd`)  
3. **Rekomendasi subdomain**: `pengaduan.rf.gd` (lebih mudah diingat dan stabil)

### Langkah-Langkah Hosting

1. **Buat Folder di InfinityFree**  
   - Login ke panel InfinityFree  
   - Klik **“File Manager”**  
   - Di dalam folder `htdocs`, buat folder baru bernama:  
     `pengaduan-masyarakat`

2. **Upload File Repo**  
   - Klik folder `pengaduan-masyarakat`  
   - Upload semua file dari repo ini (koneksi.php, index.php, folder uploads, database.sql, dll)  
   - JANGAN upload file `.gitignore` atau folder `.git` — cukup file utama saja.

3. **Import Database**  
   - Buka **phpMyAdmin**  
   - Klik **Create new database**  
     Nama DB: `pengaduan_db` (atau sesuka kamu)  
   - Import file `database.sql`  
   - Pastikan semua tabel (users, kategori, pengaduan, tanggapan) sudah ada.

4. **Ubah Koneksi Database di `koneksi.php`**  
   Buka file `koneksi.php` dan ganti sesuai ini:

   ```php
   <?php
   $servername = "sql305.infinityfree.com";  // atau sql200.infinityfree.com
   $username   = "if0_43250058";             // ganti dengan username kamu di InfinityFree
   $password   = "xxxxxxxx";                 // ganti dengan password DB kamu
   $dbname     = "pengaduan_db";

   $conn = new mysqli($servername, $username, $password, $dbname);
   if ($conn->connect_error) {
       die("Koneksi gagal: " . $conn->connect_error);
   }
   ?>
   ```

5. **Ubah Password Admin**  
   - Login ke admin panel (biasanya `http://subdomain.infinityfree.me/admin` atau `/pengaduan-masyarakat/admin`)  
   - Ubah password admin default (admin / admin) menjadi password kuat.

6. **Test & Publish**  
   - Buka browser  
   - Ketik: `http://subdomain.infinityfree.me/pengaduan-masyarakat`  
   - Uji semua fitur: registrasi, pengaduan, tanggapan admin, dashboard statistik.  
   - Pastikan folder `uploads/` writable (707 atau 755).

### Tips Tambahan
- Pakai subdomain `xxx.rf.gd` lebih stabil dan mudah diingat.
- Jika error “Koneksi database gagal”, cek username/password di phpMyAdmin.
- Database gratis, tapi jangan upload file terlalu banyak (maksimal 100MB).
- Update password DB setiap host baru.

### Link Aplikasi
Setelah berhasil:  
**Admin Dashboard**: `http://subdomain.infinityfree.me/admin`  
**Frontend**: `http://subdomain.infinityfree.me/pengaduan-masyarakat`

Selesai! Sekarang kamu bisa pakai repo ini sebagai layanan pengaduan masyarakat secara gratis.

---
