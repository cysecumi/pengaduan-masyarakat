<?php
session_start();
include "../koneksi.php";

// Harus login dan harus admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

// Pesan sementara dari halaman login (tampil sekali lalu dihapus)
$flash = $_SESSION['flash'] ?? '';
unset($_SESSION['flash']);

function hitung($koneksi, $sql) {
    $r = mysqli_query($koneksi, $sql);
    if (!$r) {
        die("Query error: " . mysqli_error($koneksi));
    }
    $row = mysqli_fetch_row($r);
    return (int) $row[0];
}

$total     = hitung($koneksi, "SELECT COUNT(*) FROM pengaduan");
$menunggu  = hitung($koneksi, "SELECT COUNT(*) FROM pengaduan WHERE status='menunggu'");
$diproses  = hitung($koneksi, "SELECT COUNT(*) FROM pengaduan WHERE status='diproses'");
$selesai   = hitung($koneksi, "SELECT COUNT(*) FROM pengaduan WHERE status='selesai'");
$ditolak   = hitung($koneksi, "SELECT COUNT(*) FROM pengaduan WHERE status='ditolak'");
$total_user = hitung($koneksi, "SELECT COUNT(*) FROM users WHERE role='masyarakat'");
$total_kat  = hitung($koneksi, "SELECT COUNT(*) FROM kategori");
$total_tgp  = hitung($koneksi, "SELECT COUNT(*) FROM tanggapan");

// Daftar pengaduan
$sql = "SELECT p.id, p.judul, p.status, p.created_at, u.nama, k.nama_kategori
        FROM pengaduan p
        JOIN users u ON p.user_id = u.id
        JOIN kategori k ON p.kategori_id = k.id
        ORDER BY p.created_at DESC";
$hasil = mysqli_query($koneksi, $sql);
if (!$hasil) {
    die("Query error: " . mysqli_error($koneksi));
}

$warna = [
    'menunggu' => 'bg-yellow-100 text-yellow-800',
    'diproses' => 'bg-blue-100 text-blue-800',
    'selesai'  => 'bg-green-100 text-green-800',
    'ditolak'  => 'bg-red-100 text-red-800',
];

// Data kartu statistik
$kartu = [
    ['Total Pengaduan', $total,      'bg-red-400',    ''],
    ['Pengguna',        $total_user, 'bg-slate-800',  ''],
    ['Menunggu',        $menunggu,   'bg-orange-400', ''],
    ['Diproses',        $diproses,   'bg-blue-600',   ''],
    ['Selesai',         $selesai,    'bg-teal-500',   ''],
    ['Ditolak',         $ditolak,    'bg-red-600',    ''],
    ['Kategori',        $total_kat,  'bg-sky-400',    ''],
    ['Tanggapan',       $total_tgp,  'bg-lime-500',   ''],
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Panel Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-700">

<?php if ($flash) { ?>
<!-- Notifikasi berhasil login -->
<div id="toast" role="status"
     class="fixed top-20 right-4 z-50 flex items-center gap-3 rounded-xl bg-white border border-green-200 shadow-lg px-4 py-3 transition-all duration-500"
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

<div class="flex min-h-screen">

   <!-- Sidebar -->
<!-- Sidebar -->
<aside id="sidebar"
       class="fixed inset-y-0 left-0 z-40 w-60 flex flex-col bg-slate-800 text-slate-300 transform -translate-x-full md:translate-x-0 transition-transform">
    <div class="px-5 py-5 border-b border-slate-700">
        <div class="text-white font-bold text-lg leading-tight">Pengaduan<br>Masyarakat</div>
    </div>

    <!-- Menu utama: flex-1 mengisi sisa ruang -->
    <nav class="flex-1 overflow-y-auto py-4 text-sm">
        <a href="index.php"
           class="flex items-center gap-3 px-5 py-3 bg-slate-900 font-bold text-white border-l-4 border-blue-500">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l9-9 9 9M5 10v10h5v-6h4v6h5V10" />
            </svg>
            Dashboard
        </a>
    </nav>

    <!-- Logout di bagian bawah -->
    <div class="border-t border-slate-700 py-3 text-sm">
        <a href="../logout.php"
           class="flex items-center gap-3 px-5 py-3 font-bold hover:bg-red-600 hover:text-white transition">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
            </svg>
            Logout
        </a>
    </div>
</aside>

    <!-- Konten -->
    <div class="flex-1 md:ml-60 min-w-0">

        <!-- Topbar -->
        <header class="bg-white shadow-sm px-4 py-3 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <button onclick="document.getElementById('sidebar').classList.toggle('-translate-x-full')"
                        class="md:hidden text-xl px-2">☰</button>
                <span class="text-sm text-slate-500"> Home</span>
            </div>
            <span class="text-sm">
                Login sebagai <strong><?= htmlspecialchars($_SESSION['nama']) ?></strong>
            </span>
        </header>

        <main class="p-4 md:p-6">
            <div class="bg-white rounded shadow p-4 md:p-6">
                <h1 class="text-lg font-semibold border-b pb-3 mb-5">Dashboard</h1>

                <!-- Kartu statistik -->
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                    <?php foreach ($kartu as [$judul, $angka, $bg, $ikon]) { ?>
                        <div class="<?= $bg ?> text-white rounded shadow-sm p-4">
                            <div class="flex items-center justify-between">
                                <div class="text-3xl"><?= $ikon ?></div>
                                <div class="text-right">
                                    <div class="text-xs uppercase opacity-90"><?= $judul ?></div>
                                    <div class="text-3xl font-bold"><?= $angka ?></div>
                                </div>
                            </div>
                            <div class="mt-3 pt-2 border-t border-white/40 text-[11px] uppercase opacity-90">
                                Total <?= $judul ?>
                            </div>
                        </div>
                    <?php } ?>
                </div>
            </div>

            <!-- Tabel pengaduan -->
            <div id="daftar-pengaduan" class="bg-white rounded shadow p-4 md:p-6 mt-6">

                <!-- Judul + filter status (sejajar) -->
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3 border-b pb-3 mb-4">
                    <h2 class="text-lg font-semibold">Semua Pengaduan</h2>

                    <div class="flex flex-wrap items-center gap-2" id="filterTabs">
                        <button type="button" data-filter="semua"    class="tab-btn rounded-full px-4 py-1.5 text-sm font-semibold bg-blue-600 text-white transition">Semua</button>
                        <button type="button" data-filter="menunggu" class="tab-btn rounded-full px-4 py-1.5 text-sm font-semibold bg-slate-100 text-slate-600 hover:bg-slate-200 transition">Menunggu</button>
                        <button type="button" data-filter="diproses" class="tab-btn rounded-full px-4 py-1.5 text-sm font-semibold bg-slate-100 text-slate-600 hover:bg-slate-200 transition">Diproses</button>
                        <button type="button" data-filter="selesai"  class="tab-btn rounded-full px-4 py-1.5 text-sm font-semibold bg-slate-100 text-slate-600 hover:bg-slate-200 transition">Selesai</button>
                        <button type="button" data-filter="ditolak"  class="tab-btn rounded-full px-4 py-1.5 text-sm font-semibold bg-slate-100 text-slate-600 hover:bg-slate-200 transition">Ditolak</button>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="bg-slate-50 text-slate-600 text-left">
                            <tr>
                                <th class="px-4 py-3">No</th>
                                <th class="px-4 py-3">Pelapor</th>
                                <th class="px-4 py-3">Judul</th>
                                <th class="px-4 py-3">Kategori</th>
                                <th class="px-4 py-3">Status</th>
                                <th class="px-4 py-3">Tanggal</th>
                                <th class="px-4 py-3">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <?php if (mysqli_num_rows($hasil) == 0) { ?>
                                <tr>
                                    <td colspan="7" class="px-4 py-10 text-center text-slate-400">
                                        Belum ada pengaduan.
                                    </td>
                                </tr>
                            <?php } ?>
                            <?php $no = 1; while ($row = mysqli_fetch_assoc($hasil)) { ?>
                                <tr class="row-data hover:bg-slate-50" data-status="<?= htmlspecialchars($row['status']) ?>">
                                    <td class="px-4 py-3"><?= $no++ ?></td>
                                    <td class="px-4 py-3"><?= htmlspecialchars($row['nama']) ?></td>
                                    <td class="px-4 py-3 font-medium text-slate-800"><?= htmlspecialchars($row['judul']) ?></td>
                                    <td class="px-4 py-3"><?= htmlspecialchars($row['nama_kategori']) ?></td>
                                    <td class="px-4 py-3">
                                        <span class="inline-block rounded-full px-3 py-1 text-xs font-semibold <?= $warna[$row['status']] ?? 'bg-slate-100 text-slate-700' ?>">
                                            <?= ucfirst($row['status']) ?>
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap text-slate-500"><?= $row['created_at'] ?></td>
                                    <td class="px-4 py-3">
                                        <a href="tanggapi.php?id=<?= $row['id'] ?>"
                                           class="rounded bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 text-xs font-semibold">
                                            Tanggapi
                                        </a>
                                    </td>
                                </tr>
                            <?php } ?>

                            <!-- Muncul saat filter tidak menemukan data -->
                            <tr id="rowKosong" class="hidden">
                                <td colspan="7" class="px-4 py-10 text-center text-slate-400">
                                    Tidak ada pengaduan dengan status ini.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
</div>

<script>
    // Filter tabel berdasarkan status (hanya tampilan, tidak menyentuh database)
    const tabs      = document.querySelectorAll('.tab-btn');
    const rows      = document.querySelectorAll('.row-data');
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