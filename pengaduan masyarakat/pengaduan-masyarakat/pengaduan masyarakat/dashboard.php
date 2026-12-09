<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
if ($_SESSION['role'] == 'admin') {
    header("Location: admin/index.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Pesan sementara dari halaman login (tampil sekali lalu dihapus)
$flash = $_SESSION['flash'] ?? '';
unset($_SESSION['flash']);

$sql = "SELECT p.id, p.judul, p.status, p.created_at, k.nama_kategori
        FROM pengaduan p
        JOIN kategori k ON p.kategori_id = k.id
        WHERE p.user_id = ?
        ORDER BY p.created_at DESC";

$stmt = mysqli_prepare($koneksi, $sql);
if (!$stmt) {
    die("Query error: " . mysqli_error($koneksi));
}
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$hasil = mysqli_stmt_get_result($stmt);
$stmt2 = mysqli_prepare($koneksi, "SELECT
    COUNT(*) AS total,
    SUM(status = 'menunggu') AS menunggu,
    SUM(status = 'diproses') AS diproses,
    SUM(status = 'selesai')  AS selesai
    FROM pengaduan WHERE user_id = ?");
mysqli_stmt_bind_param($stmt2, "i", $user_id);
mysqli_stmt_execute($stmt2);
$stat = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt2));

$total    = (int) $stat['total'];
$menunggu = (int) $stat['menunggu'];
$diproses = (int) $stat['diproses'];
$selesai  = (int) $stat['selesai'];
// Ditolak dihitung dari sisa (tanpa mengubah query di atas)
$ditolak  = max(0, $total - $menunggu - $diproses - $selesai);

// Warna badge per status
$warna = [
    'menunggu' => 'bg-yellow-100 text-yellow-800',
    'diproses' => 'bg-blue-100 text-blue-800',
    'selesai'  => 'bg-green-100 text-green-800',
    'ditolak'  => 'bg-red-100 text-red-800',
];

// Format tanggal ramah (17 Nov 2026)
$bulan = ['', 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
function tgl_indo($tanggal, $bulan) {
    $t = strtotime($tanggal);
    return date('j', $t) . ' ' . $bulan[(int) date('n', $t)] . ' ' . date('Y', $t);
}

$inisial = strtoupper(mb_substr($_SESSION['nama'], 0, 1));
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard</title>
   <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="min-h-screen bg-slate-100">

    <?php if ($flash) { ?>
    <!-- Notifikasi berhasil login -->
    <div id="toast" role="status"
         class="fixed top-24 right-4 z-50 flex items-center gap-3 rounded-xl bg-white border border-green-200 shadow-lg px-4 py-3 transition-all duration-500"
         style="transform: translateX(120%); opacity: 0;">
        <span class="w-9 h-9 rounded-full bg-green-100 text-green-600 flex items-center justify-center shrink-0">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
        </span>
        <div>
            <p class="text-sm font-bold text-slate-800">Berhasil</p>
            <p class="text-sm text-slate-500"><?= htmlspecialchars($flash) ?></p>
        </div>
        <button type="button" id="toastClose" class="ml-2 text-slate-400 hover:text-slate-600" aria-label="Tutup">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
    </div>
    <script>
        (function () {
            const toast = document.getElementById('toast');
            function tutup() {
                toast.style.transform = 'translateX(120%)';
                toast.style.opacity = '0';
                setTimeout(() => toast.remove(), 500);
            }
            // Muncul dengan animasi geser dari kanan
            setTimeout(() => { toast.style.transform = 'translateX(0)'; toast.style.opacity = '1'; }, 100);
            // Hilang otomatis setelah 4 detik
            setTimeout(tutup, 4000);
            document.getElementById('toastClose').addEventListener('click', tutup);
        })();
    </script>
    <?php } ?>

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

        <!-- Banner sapaan -->
        <div class="rounded-2xl bg-linear-to-br from-blue-800 via-blue-700 to-blue-600 text-white px-6 py-8 md:px-10 md:py-12 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-5 shadow-lg shadow-blue-900/10">
            <div>
                <h1 class="text-3xl md:text-4xl font-extrabold">
                    Halo, <?= htmlspecialchars($_SESSION['nama']) ?>! 👋
                </h1>
                <p class="mt-1 text-blue-100 text-sm md:text-base">Pantau status laporan yang sudah kamu kirim.</p>
            </div>
            <a href="buat_pengaduan.php"
               class="inline-flex items-center justify-center gap-2 rounded-full bg-white text-blue-700 hover:bg-blue-50 font-bold px-6 py-3 shadow transition shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14M5 12h14"/>
                </svg>
                Buat Pengaduan
            </a>
        </div>

        <!-- Kartu statistik -->
        <div class="grid grid-cols-2 md:grid-cols-5 gap-4 mt-6 mb-6">
          <div class="bg-white rounded-xl border border-slate-200 border-l-4 border-l-slate-500 p-4 flex items-center gap-3">
            <span class="w-10 h-10 rounded-full bg-slate-100 text-slate-600 flex items-center justify-center shrink-0">
              <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6M9 16h6M9 8h6M5 4h14a1 1 0 011 1v14a1 1 0 01-1 1H5a1 1 0 01-1-1V5a1 1 0 011-1z"/></svg>
            </span>
            <div>
              <p class="text-xs text-slate-500">Total</p>
              <p class="text-2xl font-bold text-slate-800 leading-none mt-1"><?= $total ?></p>
            </div>
          </div>
          <div class="bg-white rounded-xl border border-slate-200 border-l-4 border-l-yellow-400 p-4 flex items-center gap-3">
            <span class="w-10 h-10 rounded-full bg-yellow-100 text-yellow-600 flex items-center justify-center shrink-0">
              <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </span>
            <div>
              <p class="text-xs text-slate-500">Menunggu</p>
              <p class="text-2xl font-bold text-yellow-600 leading-none mt-1"><?= $menunggu ?></p>
            </div>
          </div>
          <div class="bg-white rounded-xl border border-slate-200 border-l-4 border-l-blue-500 p-4 flex items-center gap-3">
            <span class="w-10 h-10 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center shrink-0">
              <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h5M20 20v-5h-5M5.6 15A8 8 0 0018.4 9M18.4 9L20 9M5.6 15L4 15"/></svg>
            </span>
            <div>
              <p class="text-xs text-slate-500">Diproses</p>
              <p class="text-2xl font-bold text-blue-600 leading-none mt-1"><?= $diproses ?></p>
            </div>
          </div>
          <div class="bg-white rounded-xl border border-slate-200 border-l-4 border-l-green-500 p-4 flex items-center gap-3">
            <span class="w-10 h-10 rounded-full bg-green-100 text-green-600 flex items-center justify-center shrink-0">
              <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
            </span>
            <div>
              <p class="text-xs text-slate-500">Selesai</p>
              <p class="text-2xl font-bold text-green-600 leading-none mt-1"><?= $selesai ?></p>
            </div>
          </div>
          <div class="bg-white rounded-xl border border-slate-200 border-l-4 border-l-red-500 p-4 flex items-center gap-3 col-span-2 md:col-span-1">
            <span class="w-10 h-10 rounded-full bg-red-100 text-red-600 flex items-center justify-center shrink-0">
              <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </span>
            <div>
              <p class="text-xs text-slate-500">Ditolak</p>
              <p class="text-2xl font-bold text-red-600 leading-none mt-1"><?= $ditolak ?></p>
            </div>
          </div>
        </div>

        <!-- Tabel pengaduan -->
        <div class="bg-white rounded-2xl shadow-sm overflow-hidden">

            <!-- Filter status -->
            <div class="flex flex-wrap items-center gap-2 px-4 py-3 border-b border-slate-100" id="filterTabs">
                <button type="button" data-filter="semua"    class="tab-btn rounded-full px-4 py-1.5 text-sm font-semibold bg-blue-600 text-white transition">Semua</button>
                <button type="button" data-filter="menunggu" class="tab-btn rounded-full px-4 py-1.5 text-sm font-semibold bg-slate-100 text-slate-600 hover:bg-slate-200 transition">Menunggu</button>
                <button type="button" data-filter="diproses" class="tab-btn rounded-full px-4 py-1.5 text-sm font-semibold bg-slate-100 text-slate-600 hover:bg-slate-200 transition">Diproses</button>
                <button type="button" data-filter="selesai"  class="tab-btn rounded-full px-4 py-1.5 text-sm font-semibold bg-slate-100 text-slate-600 hover:bg-slate-200 transition">Selesai</button>
                <button type="button" data-filter="ditolak"  class="tab-btn rounded-full px-4 py-1.5 text-sm font-semibold bg-slate-100 text-slate-600 hover:bg-slate-200 transition">Ditolak</button>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-slate-50 text-slate-600 text-left">
                        <tr>
                            <th class="px-4 py-3 font-semibold">No</th>
                            <th class="px-4 py-3 font-semibold">Judul</th>
                            <th class="px-4 py-3 font-semibold">Kategori</th>
                            <th class="px-4 py-3 font-semibold">Status</th>
                            <th class="px-4 py-3 font-semibold">Tanggal</th>
                            <th class="px-4 py-3 font-semibold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <?php if (mysqli_num_rows($hasil) == 0) { ?>
                            <tr>
                                <td colspan="6" class="px-4 py-14 text-center">
                                    <p class="text-slate-500">Belum ada pengaduan.</p>
                                    <p class="text-sm text-slate-400 mt-1">Yuk buat laporan pertamamu!</p>
                                    <a href="buat_pengaduan.php"
                                       class="inline-block mt-4 rounded-full bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-2 transition">
                                        + Buat Pengaduan
                                    </a>
                                </td>
                            </tr>
                        <?php } ?>

                        <?php $no = 1; while ($row = mysqli_fetch_assoc($hasil)) { ?>
                            <tr class="row-data hover:bg-slate-50 transition" data-status="<?= htmlspecialchars($row['status']) ?>">
                                <td class="px-4 py-4"><?= $no++ ?></td>
                                <td class="px-4 py-4 font-medium text-slate-800"><?= htmlspecialchars($row['judul']) ?></td>
                                <td class="px-4 py-4"><?= htmlspecialchars($row['nama_kategori']) ?></td>
                                <td class="px-4 py-4">
                                    <span class="inline-block rounded-full px-3 py-1 text-xs font-semibold <?= $warna[$row['status']] ?? 'bg-slate-100 text-slate-700' ?>">
                                        <?= ucfirst($row['status']) ?>
                                    </span>
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap text-slate-500"><?= tgl_indo($row['created_at'], $bulan) ?></td>
                                <td class="px-4 py-4">
                                    <a href="detail_pengaduan.php?id=<?= $row['id'] ?>"
                                       class="inline-block rounded-lg bg-blue-50 text-blue-700 hover:bg-blue-600 hover:text-white font-semibold px-3 py-1 transition">Lihat</a>
                                </td>
                            </tr>
                        <?php } ?>

                        <!-- Muncul saat filter tidak menemukan data -->
                        <tr id="rowKosong" class="hidden">
                            <td colspan="6" class="px-4 py-10 text-center text-slate-400">
                                Tidak ada pengaduan dengan status ini.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

<script>
    // Filter tabel berdasarkan status (hanya tampilan, tidak menyentuh database)
    const tabs = document.querySelectorAll('.tab-btn');
    const rows = document.querySelectorAll('.row-data');
    const rowKosong = document.getElementById('rowKosong');

    tabs.forEach(tab => {
        tab.addEventListener('click', () => {
            const filter = tab.dataset.filter;

            tabs.forEach(t => {
                t.classList.remove('bg-blue-600', 'text-white');
                t.classList.add('bg-slate-100', 'text-slate-600');
            });
            tab.classList.remove('bg-slate-100', 'text-slate-600');
            tab.classList.add('bg-blue-600', 'text-white');

            let tampil = 0;
            rows.forEach(r => {
                const cocok = filter === 'semua' || r.dataset.status === filter;
                r.classList.toggle('hidden', !cocok);
                if (cocok) tampil++;
            });
            rowKosong.classList.toggle('hidden', !(rows.length > 0 && tampil === 0));
        });
    });
</script>
</body>
</html>