<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'masyarakat') {
    header("Location: login.php");
    exit;
}

if (empty($_SESSION['token'])) {
    $_SESSION['token'] = bin2hex(random_bytes(32));
}

$pesan = "";

// Ambil daftar kategori untuk dropdown
$kategori = mysqli_query($koneksi, "SELECT id, nama_kategori FROM kategori ORDER BY nama_kategori");

if (isset($_POST['kirim'])) {
    if (!hash_equals($_SESSION['token'], (string) ($_POST['token'] ?? ''))) {
        $pesan = "Sesi form tidak valid, silakan muat ulang halaman.";
    } else {
        $user_id     = $_SESSION['user_id'];
        $kategori_id = (int) $_POST['kategori_id'];
        $judul       = trim($_POST['judul']);
        $isi         = trim($_POST['isi_laporan']);
        $lokasi      = trim($_POST['lokasi']);
        $foto        = null;

        // Upload foto (opsional)
        if (!empty($_FILES['foto']['name'])) {
            $ext_ok = ['jpg', 'jpeg', 'png'];
            $ext    = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
            $ukuran = $_FILES['foto']['size'];

            if ($_FILES['foto']['error'] !== UPLOAD_ERR_OK) {
                $pesan = "Upload foto gagal. Coba pilih ulang file.";
            } elseif (!in_array($ext, $ext_ok) || !getimagesize($_FILES['foto']['tmp_name'])) {
                $pesan = "Foto harus berupa gambar JPG atau PNG yang valid.";
            } elseif ($ukuran > 2 * 1024 * 1024) {
                $pesan = "Ukuran foto maksimal 2 MB.";
            } else {
                $foto = uniqid("foto_", true) . "." . $ext;
                if (!move_uploaded_file($_FILES['foto']['tmp_name'], "uploads/" . $foto)) {
                    $pesan = "Upload foto gagal. Pastikan folder uploads ada.";
                    $foto = null;
                }
            }
        }

        if ($pesan == "") {
            $stmt = mysqli_prepare($koneksi,
                "INSERT INTO pengaduan (user_id, kategori_id, judul, isi_laporan, lokasi, foto)
                 VALUES (?, ?, ?, ?, ?, ?)");
            if (!$stmt) {
                error_log("Query error: " . mysqli_error($koneksi));
                $pesan = "Terjadi kesalahan sistem, silakan coba lagi.";
            } else {
                mysqli_stmt_bind_param($stmt, "iissss", $user_id, $kategori_id, $judul, $isi, $lokasi, $foto);
                if (mysqli_stmt_execute($stmt)) {
                    header("Location: dashboard.php");
                    exit;
                } else {
                    $pesan = "Gagal menyimpan pengaduan.";
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Buat Pengaduan</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="min-h-screen flex flex-col bg-white font-sans text-slate-800">

    <!-- Navbar -->
    <nav class="bg-[#3056d3]">
        <div class="w-full px-6 py-4 flex items-center gap-10">
    <a href="dashboard.php" class="text-white font-bold leading-tight uppercase">
        Pengaduan<br>Masyarakat
    </a>
            <div class="ml-auto flex items-center gap-8 text-sm text-white">
                <a href="dashboard.php" class="hover:underline">Dashboard</a>
                <a href="logout.php" class="hover:underline">Log Out</a>
            </div>
        </div>
    </nav>

    <!-- Konten -->
    <main class="flex-1 max-w-6xl w-full mx-auto px-4 pb-12">
        <h1 class="text-center text-black text-3xl font-bold uppercase tracking-wide mt-4 mb-6">
            Form Laporan Pengaduan
        </h1>

        <!-- Pesan error -->
        <?php if ($pesan != "") { ?>
            <div class="mb-4 rounded-lg border border-red-200 bg-red-50 text-red-800 text-sm px-4 py-3">
                <?= htmlspecialchars($pesan) ?>
            </div>
        <?php } ?>

        <form method="post" enctype="multipart/form-data"
              class="bg-white rounded-lg shadow-lg p-4 sm:p-5 text-sm">
            <input type="hidden" name="token" value="<?= $_SESSION['token'] ?>">

            <!-- Jenis pengaduan (kategori) -->
            <div class="pb-5 border-b-4 border-[#3056d3]">
                <label class="block text-center font-semibold text-base mb-2">JENIS PENGADUAN</label>
                <select name="kategori_id" required
                        class="w-full text-center text-slate-500 bg-slate-50 border border-slate-200 rounded-md px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-[#3056d3]">
                    <option value="">-- Pilih kategori --</option>
                    <?php while ($k = mysqli_fetch_assoc($kategori)) { ?>
                        <option value="<?= $k['id'] ?>" <?= ((int) ($_POST['kategori_id'] ?? 0) === (int) $k['id']) ? 'selected' : '' ?>><?= htmlspecialchars($k['nama_kategori']) ?></option>
                    <?php } ?>
                </select>
            </div>

            <div class="mt-4 space-y-4">

                <!-- Judul -->
                <div>
                    <label class="block px-3 mb-1.5">Judul Pengaduan</label>
                    <input type="text" name="judul" maxlength="150" required
                           value="<?= htmlspecialchars($_POST['judul'] ?? '') ?>"
                           placeholder="Ringkasan singkat laporan"
                           class="w-full bg-slate-50 border border-slate-200 rounded-md px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-[#3056d3]">
                </div>

                <!-- Lokasi -->
                <div>
                    <label class="block px-3 mb-1.5">Lokasi Kejadian</label>
                    <input type="text" name="lokasi" maxlength="255"
                           value="<?= htmlspecialchars($_POST['lokasi'] ?? '') ?>"
                           placeholder="Contoh: Jl. Cendana 2 Raya"
                           class="w-full bg-slate-50 border border-slate-200 rounded-md px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-[#3056d3]">
                </div>

                <!-- Isi laporan -->
                <div>
                    <label class="block px-3 mb-1.5">Isi Pengaduan</label>
                    <textarea name="isi_laporan" rows="3" required
                              placeholder="Ceritakan kejadiannya selengkap mungkin..."
                              class="w-full bg-slate-50 border border-slate-200 rounded-md px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-[#3056d3]"><?= htmlspecialchars($_POST['isi_laporan'] ?? '') ?></textarea>
                </div>

                <!-- Foto -->
                <div>
                    <label class="block px-3 mb-1.5">Unggah Bukti Foto</label>
                    <input type="file" name="foto" accept=".jpg,.jpeg,.png"
                           class="block w-full text-slate-500 bg-slate-50 border border-slate-200 rounded-md px-2 py-2
                                  file:mr-2 file:py-1 file:px-3 file:border file:border-slate-400 file:rounded
                                  file:bg-slate-100 file:text-slate-800 file:cursor-pointer hover:file:bg-slate-200">
                    <p class="px-3 mt-1 text-xs text-slate-400">Opsional, JPG/PNG maksimal 2 MB.</p>
                </div>

                <!-- Tombol -->
                <button type="submit" name="kirim"
                        class="w-full bg-[#3056d3] hover:bg-[#2748b5] text-white font-medium py-3 rounded-md transition-colors">
                    Buat Laporan
                </button>
            </div>
        </form>
    </main>
</body>
</html>
