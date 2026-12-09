<?php
session_start();
include __DIR__ . "/../koneksi.php";

// Harus login dan harus admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

// Ambil id pengaduan dari URL
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if ($id <= 0) {
    header("Location: index.php");
    exit;
}

$pesan = "";

if (empty($_SESSION['token'])) {
    $_SESSION['token'] = bin2hex(random_bytes(32));
}

// Proses form
if (isset($_POST['simpan'])) {
    if (!hash_equals($_SESSION['token'], (string) ($_POST['token'] ?? ''))) {
        $pesan = "Sesi form tidak valid, silakan muat ulang halaman.";
    } else {
    $status = $_POST['status'];
    $isi    = trim($_POST['isi_tanggapan']);
    $admin_id = $_SESSION['user_id'];

    $status_ok = ['menunggu', 'diproses', 'selesai', 'ditolak'];

    if (!in_array($status, $status_ok)) {
        $pesan = "Status tidak valid.";
    } else {
        // 1. Update status pengaduan
        $stmt = mysqli_prepare($koneksi, "UPDATE pengaduan SET status = ? WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "si", $status, $id);
        mysqli_stmt_execute($stmt);

        // 2. Simpan tanggapan (kalau diisi)
        if ($isi != "") {
            $stmt2 = mysqli_prepare($koneksi,
                "INSERT INTO tanggapan (pengaduan_id, admin_id, isi_tanggapan) VALUES (?, ?, ?)");
            mysqli_stmt_bind_param($stmt2, "iis", $id, $admin_id, $isi);
            mysqli_stmt_execute($stmt2);
        }

        header("Location: tanggapi.php?id=$id&sukses=1");
        exit;
    }
    }
}

// Ambil data pengaduan
$stmt = mysqli_prepare($koneksi,
    "SELECT p.*, u.nama, u.no_hp, k.nama_kategori
     FROM pengaduan p
     JOIN users u ON p.user_id = u.id
     JOIN kategori k ON p.kategori_id = k.id
     WHERE p.id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$p = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$p) {
    die("Pengaduan tidak ditemukan. <a href='index.php'>Kembali</a>");
}

// Ambil riwayat tanggapan
$stmt = mysqli_prepare($koneksi,
    "SELECT t.isi_tanggapan, t.created_at, u.nama
     FROM tanggapan t
     JOIN users u ON t.admin_id = u.id
     WHERE t.pengaduan_id = ?
     ORDER BY t.created_at ASC");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$tanggapan = mysqli_stmt_get_result($stmt);

// Warna badge untuk tiap status
$warna_status = [
    'menunggu' => 'bg-yellow-100 text-yellow-800',
    'diproses' => 'bg-blue-100 text-blue-800',
    'selesai'  => 'bg-green-100 text-green-800',
    'ditolak'  => 'bg-red-100 text-red-800',
];
$warna_badge = $warna_status[$p['status']] ?? 'bg-slate-100 text-slate-700';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tanggapi Pengaduan</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-800">

    <!-- Tombol menu (khusus HP) -->
    <button id="btn-menu" type="button"
            class="md:hidden fixed top-4 left-4 z-50 bg-slate-800 text-white p-2 rounded-lg">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
        </svg>
    </button>

    <?php include __DIR__ . '/sidebar.php'; ?>

    <!-- Konten -->
    <main class="md:ml-60 min-h-screen p-6 pt-16 md:pt-6">
        <div class="max-w-6xl mx-auto">

            <!-- Header -->
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h1 class="text-2xl font-bold text-slate-800">Tanggapi Pengaduan</h1>
                    <p class="text-sm text-slate-500">Lihat detail laporan dan berikan tanggapan</p>
                </div>
                <a href="index.php"
                   class="text-sm font-medium text-slate-600 bg-white border border-slate-300 px-4 py-2 rounded-lg hover:bg-slate-50">
                    &larr; Kembali
                </a>
            </div>

            <!-- Notifikasi -->
            <?php if (isset($_GET['sukses'])) { ?>
                <div class="mb-6 rounded-lg border border-green-200 bg-green-50 text-green-800 text-sm px-4 py-3">
                    Perubahan berhasil disimpan.
                </div>
            <?php } ?>
            <?php if ($pesan != "") { ?>
                <div class="mb-6 rounded-lg border border-red-200 bg-red-50 text-red-800 text-sm px-4 py-3">
                    <?= htmlspecialchars($pesan) ?>
                </div>
            <?php } ?>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                <!-- KOLOM KIRI -->
                <div class="lg:col-span-2 space-y-6">

                    <!-- Detail Pengaduan -->
                    <div class="bg-white rounded-xl border border-slate-200 shadow-sm">
                        <div class="flex items-center justify-between px-6 py-4 border-b border-slate-200">
                            <h2 class="font-bold text-slate-800">Detail Pengaduan</h2>
                            <span class="px-3 py-1 rounded-full text-xs font-bold capitalize <?= $warna_badge ?>">
                                <?= htmlspecialchars($p['status']) ?>
                            </span>
                        </div>

                        <dl class="divide-y divide-slate-100 text-sm">
                            <div class="grid grid-cols-3 gap-4 px-6 py-3">
                                <dt class="text-slate-500">Pelapor</dt>
                                <dd class="col-span-2 font-medium text-slate-800">
                                    <?= htmlspecialchars($p['nama']) ?> (<?= htmlspecialchars($p['no_hp']) ?>)
                                </dd>
                            </div>
                            <div class="grid grid-cols-3 gap-4 px-6 py-3">
                                <dt class="text-slate-500">Kategori</dt>
                                <dd class="col-span-2">
                                    <span class="bg-slate-100 text-slate-700 px-2 py-1 rounded text-xs font-medium">
                                        <?= htmlspecialchars($p['nama_kategori']) ?>
                                    </span>
                                </dd>
                            </div>
                            <div class="grid grid-cols-3 gap-4 px-6 py-3">
                                <dt class="text-slate-500">Judul</dt>
                                <dd class="col-span-2 font-medium text-slate-800"><?= htmlspecialchars($p['judul']) ?></dd>
                            </div>
                            <div class="grid grid-cols-3 gap-4 px-6 py-3">
                                <dt class="text-slate-500">Isi Laporan</dt>
                                <dd class="col-span-2 text-slate-700 leading-relaxed"><?= nl2br(htmlspecialchars($p['isi_laporan'])) ?></dd>
                            </div>
                            <div class="grid grid-cols-3 gap-4 px-6 py-3">
                                <dt class="text-slate-500">Lokasi</dt>
                                <dd class="col-span-2 text-slate-700"><?= htmlspecialchars($p['lokasi']) ?></dd>
                            </div>
                            <div class="grid grid-cols-3 gap-4 px-6 py-3">
                                <dt class="text-slate-500">Tanggal</dt>
                                <dd class="col-span-2 text-slate-700"><?= $p['created_at'] ?></dd>
                            </div>
                        </dl>

                        <!-- Foto -->
                        <div class="px-6 py-4 border-t border-slate-200">
                            <p class="text-sm text-slate-500 mb-2">Foto</p>
                            <?php if ($p['foto']) { ?>
                                <img src="../uploads/<?= htmlspecialchars($p['foto']) ?>" alt="Foto pengaduan"
                                     class="w-full max-w-sm rounded-lg border border-slate-200 object-cover">
                            <?php } else { ?>
                                <p class="text-sm text-slate-400">Tidak ada foto</p>
                            <?php } ?>
                        </div>
                    </div>

                    <!-- Riwayat Tanggapan -->
                    <div class="bg-white rounded-xl border border-slate-200 shadow-sm">
                        <div class="px-6 py-4 border-b border-slate-200">
                            <h2 class="font-bold text-slate-800">Riwayat Tanggapan</h2>
                        </div>
                        <div class="p-6 text-sm">
                            <?php if (mysqli_num_rows($tanggapan) == 0) { ?>
                                <p class="text-slate-400 text-center py-4">Belum ada tanggapan.</p>
                            <?php } ?>
                            <?php while ($t = mysqli_fetch_assoc($tanggapan)) { ?>
                                <div class="border-l-4 border-blue-500 bg-slate-50 rounded-r-lg px-4 py-3 mb-3">
                                    <div class="flex items-center justify-between mb-1">
                                        <span class="font-bold text-slate-800"><?= htmlspecialchars($t['nama']) ?></span>
                                        <span class="text-xs text-slate-400"><?= $t['created_at'] ?></span>
                                    </div>
                                    <p class="text-slate-700 leading-relaxed"><?= nl2br(htmlspecialchars($t['isi_tanggapan'])) ?></p>
                                </div>
                            <?php } ?>
                        </div>
                    </div>
                </div>

                <!-- KOLOM KANAN: FORM -->
                <div>
                    <form method="post" class="bg-white rounded-xl border border-slate-200 shadow-sm lg:sticky lg:top-6">
                        <input type="hidden" name="token" value="<?= $_SESSION['token'] ?>">
                        <div class="px-6 py-4 border-b border-slate-200">
                            <h2 class="font-bold text-slate-800">Beri Tanggapan</h2>
                        </div>
                        <div class="p-6 space-y-4 text-sm">
                            <div>
                                <label class="block font-medium text-slate-700 mb-1">Ubah Status</label>
                                <select name="status"
                                        class="w-full border border-slate-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    <?php foreach (['menunggu', 'diproses', 'selesai', 'ditolak'] as $s) { ?>
                                        <option value="<?= $s ?>" <?= $p['status'] == $s ? 'selected' : '' ?>><?= ucfirst($s) ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                            <div>
                                <label class="block font-medium text-slate-700 mb-1">Tanggapan</label>
                                <textarea name="isi_tanggapan" rows="5" placeholder="Tulis tanggapan di sini..."
                                          class="w-full border border-slate-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                            </div>
                            <button type="submit" name="simpan"
                                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2.5 rounded-lg transition-colors">
                                Simpan
                            </button>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </main>

    <script>
        // Buka/tutup sidebar di HP
        document.getElementById('btn-menu').addEventListener('click', function () {
            document.getElementById('sidebar').classList.toggle('-translate-x-full');
        });
    </script>
</body>
</html>