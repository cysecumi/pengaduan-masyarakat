<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'masyarakat') {
    header("Location: login.php");
    exit;
}

$id      = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$user_id = $_SESSION['user_id'];

// Hanya boleh melihat pengaduan miliknya sendiri
$stmt = mysqli_prepare($koneksi,
    "SELECT p.*, k.nama_kategori
     FROM pengaduan p
     JOIN kategori k ON p.kategori_id = k.id
     WHERE p.id = ? AND p.user_id = ?");
mysqli_stmt_bind_param($stmt, "ii", $id, $user_id);
mysqli_stmt_execute($stmt);
$p = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$p) {
    die("Pengaduan tidak ditemukan. <a href='dashboard.php'>Kembali</a>");
}

// Riwayat tanggapan
$stmt = mysqli_prepare($koneksi,
    "SELECT t.isi_tanggapan, t.created_at, u.nama
     FROM tanggapan t
     JOIN users u ON t.admin_id = u.id
     WHERE t.pengaduan_id = ?
     ORDER BY t.created_at ASC");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$tanggapan = mysqli_stmt_get_result($stmt);

// ---- Hanya untuk tampilan ----
$warna = [
    'menunggu' => 'bg-yellow-100 text-yellow-800',
    'diproses' => 'bg-blue-100 text-blue-800',
    'selesai'  => 'bg-green-100 text-green-800',
    'ditolak'  => 'bg-red-100 text-red-800',
];

$bulan = ['', 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
function tgl_indo($tanggal, $bulan) {
    $t = strtotime($tanggal);
    return date('j', $t) . ' ' . $bulan[(int) date('n', $t)] . ' ' . date('Y', $t) . ', ' . date('H:i', $t);
}

$urutan  = ['menunggu' => 1, 'diproses' => 2, 'selesai' => 3];
$langkah = $urutan[$p['status']] ?? 0;
$ditolak = ($p['status'] == 'ditolak');
$steps   = [1 => 'Menunggu', 2 => 'Diproses', 3 => 'Selesai'];

$inisial = strtoupper(mb_substr($_SESSION['nama'], 0, 1));
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Detail Pengaduan</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="min-h-screen bg-slate-100">

    <!-- Navbar -->
    <nav class="bg-white shadow-sm sticky top-0 z-40">
        <div class="w-full flex items-center justify-between px-5 md:px-8 h-20">
            <span class="font-extrabold text-slate-800">Pengaduan Masyarakat</span>
            <div class="flex items-center gap-3 text-sm">
                <div class="flex items-center gap-2">
                    <span class="w-8 h-8 rounded-full bg-blue-600 text-white font-bold flex items-center justify-center">
                        <?= htmlspecialchars($inisial) ?>
                    </span>
                    <span class="text-slate-600 hidden sm:inline">
                        <strong><?= htmlspecialchars($_SESSION['nama']) ?></strong>
                    </span>
                </div>
                <a href="logout.php"
                   class="rounded-lg bg-slate-800 hover:bg-slate-900 text-white px-3 py-1.5 transition">Logout</a>
            </div>
        </div>
    </nav>

    <main class="max-w-6xl mx-auto px-4 py-8">

        <!-- Kembali -->
        <a href="dashboard.php" class="inline-flex items-center gap-1 text-sm font-medium text-slate-500 hover:text-blue-600 transition">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
            </svg>
            Kembali ke dashboard
        </a>

        <!-- Header laporan -->
        <div class="mt-4 rounded-2xl bg-linear-to-br from-blue-800 via-blue-700 to-blue-600 text-white px-6 py-8 md:px-10 md:py-10 shadow-lg shadow-blue-900/10">
            <div class="flex flex-wrap items-center gap-3">
                <span class="rounded-full bg-white/15 px-3 py-1 text-xs font-semibold">
                    <?= htmlspecialchars($p['nama_kategori']) ?>
                </span>
                <span class="inline-block rounded-full px-3 py-1 text-xs font-bold <?= $warna[$p['status']] ?? 'bg-slate-100 text-slate-700' ?>">
                    <?= htmlspecialchars(ucfirst($p['status'])) ?>
                </span>
            </div>
            <h1 class="mt-3 text-2xl md:text-4xl font-extrabold leading-tight">
                <?= htmlspecialchars($p['judul']) ?>
            </h1>
            <p class="mt-2 text-blue-100 text-sm">Dikirim pada <?= tgl_indo($p['created_at'], $bulan) ?></p>
        </div>

        <!-- Tahapan status -->
        <div class="mt-6 bg-white rounded-2xl shadow-sm p-6">
            <h2 class="font-bold text-slate-800">Status Laporan</h2>

            <?php if ($ditolak) { ?>
                <div class="mt-4 flex items-start gap-3 rounded-xl bg-red-50 border border-red-100 p-4">
                    <span class="w-9 h-9 rounded-full bg-red-100 text-red-600 flex items-center justify-center shrink-0">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    </span>
                    <div>
                        <p class="font-semibold text-red-700">Laporan ditolak</p>
                        <p class="text-sm text-red-600">Lihat alasan pada tanggapan petugas di bawah.</p>
                    </div>
                </div>
            <?php } else { ?>
                <div class="mt-5 flex items-center">
                    <?php foreach ($steps as $n => $label) { ?>
                        <div class="flex flex-col items-center text-center w-20 shrink-0">
                            <span class="w-10 h-10 rounded-full flex items-center justify-center font-bold text-sm
                                <?= $langkah >= $n ? 'bg-blue-600 text-white' : 'bg-slate-200 text-slate-400' ?>
                                <?= $langkah == $n ? 'ring-4 ring-blue-100' : '' ?>">
                                <?php if ($langkah > $n || ($langkah == $n && $n == 3)) { ?>
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                <?php } else { echo $n; } ?>
                            </span>
                            <span class="mt-2 text-xs font-semibold <?= $langkah >= $n ? 'text-slate-800' : 'text-slate-400' ?>">
                                <?= $label ?>
                            </span>
                        </div>
                        <?php if ($n < 3) { ?>
                            <div class="flex-1 h-1 rounded-full -mt-6 <?= $langkah > $n ? 'bg-blue-600' : 'bg-slate-200' ?>"></div>
                        <?php } ?>
                    <?php } ?>
                </div>
            <?php } ?>
        </div>

        <div class="mt-6 grid lg:grid-cols-3 gap-6">

            <!-- Detail laporan -->
            <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm p-6">
                <h2 class="font-bold text-slate-800">Detail Laporan</h2>

                <dl class="mt-5 space-y-5 text-sm">
                    <div>
                        <dt class="text-xs font-semibold uppercase tracking-wide text-slate-400">Isi Laporan</dt>
                        <dd class="mt-1 text-slate-700 leading-relaxed"><?= nl2br(htmlspecialchars($p['isi_laporan'])) ?></dd>
                    </div>
                    <div class="grid sm:grid-cols-2 gap-5">
                        <div>
                            <dt class="text-xs font-semibold uppercase tracking-wide text-slate-400">Lokasi</dt>
                            <dd class="mt-1 text-slate-700 flex items-start gap-1.5">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 mt-0.5 text-blue-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17.7 16.7L13.4 21a2 2 0 01-2.8 0l-4.3-4.3a8 8 0 1111.4 0zM15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                <?= htmlspecialchars($p['lokasi']) ?>
                            </dd>
                        </div>
                        <div>
                            <dt class="text-xs font-semibold uppercase tracking-wide text-slate-400">Tanggal</dt>
                            <dd class="mt-1 text-slate-700"><?= tgl_indo($p['created_at'], $bulan) ?></dd>
                        </div>
                    </div>
                    <div>
                        <dt class="text-xs font-semibold uppercase tracking-wide text-slate-400">Foto</dt>
                        <dd class="mt-2">
                            <?php if ($p['foto']) { ?>
                                <img src="uploads/<?= htmlspecialchars($p['foto']) ?>" alt="Foto laporan"
                                     class="w-full max-w-md rounded-xl border border-slate-200">
                            <?php } else { ?>
                                <div class="rounded-xl border-2 border-dashed border-slate-200 py-8 text-center text-slate-400">
                                    Tidak ada foto
                                </div>
                            <?php } ?>
                        </dd>
                    </div>
                </dl>
            </div>

            <!-- Tanggapan petugas -->
            <div class="bg-white rounded-2xl shadow-sm p-6">
                <h2 class="font-bold text-slate-800">Tanggapan Petugas</h2>

                <div class="mt-5 space-y-4">
                    <?php if (mysqli_num_rows($tanggapan) == 0) { ?>
                        <div class="rounded-xl bg-slate-50 py-8 px-4 text-center">
                            <p class="text-slate-500 text-sm">Belum ada tanggapan.</p>
                            <p class="text-slate-400 text-xs mt-1">Petugas akan segera menindaklanjuti laporanmu.</p>
                        </div>
                    <?php } ?>

                    <?php while ($t = mysqli_fetch_assoc($tanggapan)) { ?>
                        <div class="flex gap-3">
                            <span class="w-9 h-9 rounded-full bg-blue-100 text-blue-700 font-bold text-sm flex items-center justify-center shrink-0">
                                <?= htmlspecialchars(strtoupper(mb_substr($t['nama'], 0, 1))) ?>
                            </span>
                            <div class="flex-1 min-w-0">
                                <div class="rounded-2xl rounded-tl-none bg-slate-50 border border-slate-100 p-3">
                                    <p class="text-sm font-semibold text-slate-800"><?= htmlspecialchars($t['nama']) ?></p>
                                    <p class="mt-1 text-sm text-slate-600 leading-relaxed"><?= nl2br(htmlspecialchars($t['isi_tanggapan'])) ?></p>
                                </div>
                                <p class="mt-1 ml-1 text-xs text-slate-400"><?= tgl_indo($t['created_at'], $bulan) ?></p>
                            </div>
                        </div>
                    <?php } ?>
                </div>
            </div>

        </div>
    </main>
</body>
</html>