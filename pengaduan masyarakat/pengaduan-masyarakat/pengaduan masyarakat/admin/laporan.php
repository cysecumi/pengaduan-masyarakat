<?php
session_start();
include __DIR__ . "/../koneksi.php";

// Harus login dan harus admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

// Hanya terima tanggal berformat YYYY-MM-DD
function tanggalValid($t) {
    $d = DateTime::createFromFormat('Y-m-d', $t);
    return $d && $d->format('Y-m-d') === $t;
}

$daftarStatus = ['menunggu', 'diproses', 'selesai', 'ditolak'];

$dari     = (string) ($_GET['dari'] ?? '');
$sampai   = (string) ($_GET['sampai'] ?? '');
$status   = (string) ($_GET['status'] ?? '');
$kategori = (int) ($_GET['kategori'] ?? 0);

if (!tanggalValid($dari))   $dari = '';
if (!tanggalValid($sampai)) $sampai = '';
if (!in_array($status, $daftarStatus, true)) $status = '';
// Kalau tanggal terbalik, tukar
if ($dari !== '' && $sampai !== '' && $dari > $sampai) {
    [$dari, $sampai] = [$sampai, $dari];
}

$awal  = ($dari !== '' ? $dari : '1970-01-01') . ' 00:00:00';
$akhir = ($sampai !== '' ? $sampai : '9999-12-31') . ' 23:59:59';

$stmt = mysqli_prepare($koneksi,
    "SELECT p.judul, p.status, p.created_at, u.nama, k.nama_kategori
     FROM pengaduan p
     JOIN users u ON p.user_id = u.id
     JOIN kategori k ON p.kategori_id = k.id
     WHERE p.created_at BETWEEN ? AND ?
       AND (? = '' OR p.status = ?)
       AND (? = 0 OR p.kategori_id = ?)
     ORDER BY p.created_at ASC");
if (!$stmt) {
    die("Query error: " . mysqli_error($koneksi));
}
mysqli_stmt_bind_param($stmt, "ssssii", $awal, $akhir, $status, $status, $kategori, $kategori);
mysqli_stmt_execute($stmt);
$data = mysqli_fetch_all(mysqli_stmt_get_result($stmt), MYSQLI_ASSOC);

// Ringkasan sesuai filter
$ringkasan = array_fill_keys($daftarStatus, 0);
foreach ($data as $d) {
    if (isset($ringkasan[$d['status']])) $ringkasan[$d['status']]++;
}

$qKategori = mysqli_query($koneksi, "SELECT id, nama_kategori FROM kategori ORDER BY nama_kategori");
$daftarKategori = mysqli_fetch_all($qKategori, MYSQLI_ASSOC);
$namaKategori = 'Semua';
foreach ($daftarKategori as $k) {
    if ((int) $k['id'] === $kategori) $namaKategori = $k['nama_kategori'];
}

$periode = ($dari === '' && $sampai === '')
    ? 'Semua tanggal'
    : ($dari !== '' ? date('d-m-Y', strtotime($dari)) : 'Awal') . ' s.d. ' . ($sampai !== '' ? date('d-m-Y', strtotime($sampai)) : 'Sekarang');

$input = 'w-full rounded border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laporan Pengaduan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Saat dicetak: hanya isi laporan yang tampil */
        @media print {
            @page { size: A4 landscape; margin: 12mm; }
            #sidebar, .no-print { display: none !important; }
            #konten { margin-left: 0 !important; }
            body { background: #fff !important; }
        }
    </style>
</head>
<body class="bg-slate-100 text-slate-700">

<div class="flex min-h-screen">

    <?php include __DIR__ . '/sidebar.php'; ?>

    <div id="konten" class="flex-1 md:ml-60 min-w-0">

        <header class="no-print bg-white shadow-sm px-4 py-3 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <button type="button" onclick="document.getElementById('sidebar').classList.toggle('-translate-x-full')"
                        class="md:hidden text-xl px-2" aria-label="Buka menu">☰</button>
                <span class="text-sm text-slate-500">Home / Laporan</span>
            </div>
            <span class="text-sm">
                Login sebagai <strong><?= htmlspecialchars($_SESSION['nama']) ?></strong>
            </span>
        </header>

        <main class="p-4 md:p-6 print:p-0">

            <!-- Filter -->
            <form method="get" action="laporan.php" class="no-print bg-white rounded shadow p-4 md:p-6 mb-6 grid grid-cols-1 md:grid-cols-4 gap-4">
                <label class="text-sm font-semibold">Dari tanggal
                    <input type="date" name="dari" value="<?= $dari ?>" class="<?= $input ?> mt-1 font-normal">
                </label>
                <label class="text-sm font-semibold">Sampai tanggal
                    <input type="date" name="sampai" value="<?= $sampai ?>" class="<?= $input ?> mt-1 font-normal">
                </label>
                <label class="text-sm font-semibold">Status
                    <select name="status" class="<?= $input ?> mt-1 font-normal">
                        <option value="">Semua</option>
                        <?php foreach ($daftarStatus as $s) { ?>
                            <option value="<?= $s ?>" <?= $s === $status ? 'selected' : '' ?>><?= ucfirst($s) ?></option>
                        <?php } ?>
                    </select>
                </label>
                <label class="text-sm font-semibold">Kategori
                    <select name="kategori" class="<?= $input ?> mt-1 font-normal">
                        <option value="0">Semua</option>
                        <?php foreach ($daftarKategori as $k) { ?>
                            <option value="<?= (int) $k['id'] ?>" <?= (int) $k['id'] === $kategori ? 'selected' : '' ?>><?= htmlspecialchars($k['nama_kategori']) ?></option>
                        <?php } ?>
                    </select>
                </label>
                <div class="md:col-span-4 flex flex-wrap gap-2">
                    <button type="submit" class="rounded bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 text-sm font-semibold">Tampilkan</button>
                    <a href="laporan.php" class="rounded bg-slate-200 hover:bg-slate-300 px-5 py-2 text-sm font-semibold">Reset</a>
                    <button type="button" onclick="window.print()" class="rounded bg-green-600 hover:bg-green-700 text-white px-5 py-2 text-sm font-semibold">Cetak / Simpan PDF</button>
                </div>
            </form>

            <!-- Isi laporan -->
            <div class="bg-white rounded shadow print:shadow-none p-4 md:p-6 print:p-0">
                <div class="text-center border-b pb-3 mb-4">
                    <h1 class="text-lg font-bold uppercase">Laporan Pengaduan Masyarakat</h1>
                    <p class="text-sm">Periode: <?= $periode ?></p>
                    <p class="text-sm">Status: <?= $status !== '' ? ucfirst($status) : 'Semua' ?> | Kategori: <?= htmlspecialchars($namaKategori) ?></p>
                </div>

                <p class="text-sm mb-4">
                    <strong>Total: <?= count($data) ?></strong>
                    <?php foreach ($ringkasan as $s => $n) { ?>
                        | <?= ucfirst($s) ?>: <?= $n ?>
                    <?php } ?>
                </p>

                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm border border-slate-300">
                        <thead class="bg-slate-100 text-left">
                            <tr>
                                <?php foreach (['No', 'Tanggal', 'Pelapor', 'Judul', 'Kategori', 'Status'] as $h) { ?>
                                    <th class="border border-slate-300 px-3 py-2"><?= $h ?></th>
                                <?php } ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!$data) { ?>
                                <tr>
                                    <td colspan="6" class="px-4 py-8 text-center text-slate-400">Tidak ada data pengaduan.</td>
                                </tr>
                            <?php } ?>
                            <?php foreach ($data as $i => $d) { ?>
                                <tr>
                                    <td class="border border-slate-300 px-3 py-2"><?= $i + 1 ?></td>
                                    <td class="border border-slate-300 px-3 py-2 whitespace-nowrap"><?= date('d-m-Y H:i', strtotime($d['created_at'])) ?></td>
                                    <td class="border border-slate-300 px-3 py-2"><?= htmlspecialchars($d['nama']) ?></td>
                                    <td class="border border-slate-300 px-3 py-2"><?= htmlspecialchars($d['judul']) ?></td>
                                    <td class="border border-slate-300 px-3 py-2"><?= htmlspecialchars($d['nama_kategori']) ?></td>
                                    <td class="border border-slate-300 px-3 py-2"><?= htmlspecialchars(ucfirst($d['status'])) ?></td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>

                <!-- Tanda tangan (hanya muncul saat dicetak) -->
                <div class="hidden print:flex justify-end mt-10 text-sm">
                    <div class="text-center">
                        <p>Dicetak tanggal <?= date('d-m-Y') ?></p>
                        <p>Administrator,</p>
                        <p class="mt-16 font-bold underline"><?= htmlspecialchars($_SESSION['nama']) ?></p>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>

</body>
</html>