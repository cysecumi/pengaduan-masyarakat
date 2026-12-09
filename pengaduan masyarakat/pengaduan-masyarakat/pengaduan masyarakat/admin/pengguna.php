<?php
session_start();
include __DIR__ . "/../koneksi.php";

// Harus login dan harus admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

// Token keamanan form (mencegah CSRF)
if (empty($_SESSION['token'])) {
    $_SESSION['token'] = bin2hex(random_bytes(32));
}

function kembali($tipe, $pesan) {
    $_SESSION['flash_pengguna'] = [$tipe, $pesan];
    header("Location: pengguna.php");
    exit;
}

// ===== Proses hapus =====
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($_SESSION['token'], (string) ($_POST['token'] ?? ''))) {
        kembali('gagal', 'Sesi form tidak valid, silakan coba lagi.');
    }

    $id = (int) ($_POST['id'] ?? 0);

    // Hanya akun masyarakat yang belum punya pengaduan yang bisa dihapus
    try {
        $stmt = mysqli_prepare($koneksi,
            "DELETE FROM users
             WHERE id = ? AND role = 'masyarakat'
             AND NOT EXISTS (SELECT 1 FROM pengaduan WHERE pengaduan.user_id = users.id)");
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        $terhapus = mysqli_stmt_affected_rows($stmt);
    } catch (mysqli_sql_exception $e) {
        $terhapus = 0;
    }

    if ($terhapus > 0) {
        kembali('sukses', 'Akun pengguna berhasil dihapus.');
    }
    kembali('gagal', 'Akun tidak bisa dihapus karena masih memiliki data atau tidak ditemukan.');
}

// ===== Data untuk ditampilkan =====
$flash = $_SESSION['flash_pengguna'] ?? null;
unset($_SESSION['flash_pengguna']);

$cari = trim((string) ($_GET['cari'] ?? ''));
$kata = '%' . addcslashes($cari, '%_\\') . '%';

$stmt = mysqli_prepare($koneksi,
    "SELECT u.id, u.nama, u.email, u.no_hp, u.created_at, COUNT(p.id) AS jumlah
     FROM users u
     LEFT JOIN pengaduan p ON p.user_id = u.id
     WHERE u.role = 'masyarakat'
       AND (u.nama LIKE ? OR u.email LIKE ? OR u.no_hp LIKE ?)
     GROUP BY u.id, u.nama, u.email, u.no_hp, u.created_at
     ORDER BY u.created_at DESC");
if (!$stmt) {
    die("Query error: " . mysqli_error($koneksi));
}
mysqli_stmt_bind_param($stmt, "sss", $kata, $kata, $kata);
mysqli_stmt_execute($stmt);
$hasil = mysqli_stmt_get_result($stmt);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Pengguna</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-700">

<div class="flex min-h-screen">

    <?php include __DIR__ . '/sidebar.php'; ?>

    <div class="flex-1 md:ml-60 min-w-0">

        <header class="bg-white shadow-sm px-4 py-3 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <button type="button" onclick="document.getElementById('sidebar').classList.toggle('-translate-x-full')"
                        class="md:hidden text-xl px-2" aria-label="Buka menu">☰</button>
                <span class="text-sm text-slate-500">Home / Pengguna</span>
            </div>
            <span class="text-sm">
                Login sebagai <strong><?= htmlspecialchars($_SESSION['nama']) ?></strong>
            </span>
        </header>

        <main class="p-4 md:p-6">

            <?php if ($flash) { ?>
                <div role="status" class="mb-4 rounded border px-4 py-3 text-sm <?= $flash[0] === 'sukses' ? 'bg-green-50 border-green-200 text-green-800' : 'bg-red-50 border-red-200 text-red-800' ?>">
                    <?= htmlspecialchars($flash[1]) ?>
                </div>
            <?php } ?>

            <div class="bg-white rounded shadow p-4 md:p-6">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3 border-b pb-3 mb-4">
                    <h1 class="text-lg font-semibold">Data Pengguna</h1>

                    <!-- Pencarian -->
                    <form method="get" action="pengguna.php" class="flex gap-2">
                        <input type="search" name="cari" value="<?= htmlspecialchars($cari) ?>"
                               placeholder="Cari nama, email, no HP..." aria-label="Cari pengguna"
                               class="w-full md:w-64 rounded border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <button type="submit" class="rounded bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 text-sm font-semibold">Cari</button>
                        <?php if ($cari !== '') { ?>
                            <a href="pengguna.php" class="rounded bg-slate-200 hover:bg-slate-300 px-4 py-2 text-sm font-semibold">Reset</a>
                        <?php } ?>
                    </form>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="bg-slate-50 text-slate-600 text-left">
                            <tr>
                                <th class="px-4 py-3">No</th>
                                <th class="px-4 py-3">Nama</th>
                                <th class="px-4 py-3">Email</th>
                                <th class="px-4 py-3">No HP</th>
                                <th class="px-4 py-3">Jumlah Pengaduan</th>
                                <th class="px-4 py-3">Tanggal Daftar</th>
                                <th class="px-4 py-3">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <?php if (mysqli_num_rows($hasil) == 0) { ?>
                                <tr>
                                    <td colspan="7" class="px-4 py-10 text-center text-slate-400">
                                        <?= $cari !== '' ? 'Pengguna tidak ditemukan.' : 'Belum ada pengguna.' ?>
                                    </td>
                                </tr>
                            <?php } ?>
                            <?php $no = 1; while ($row = mysqli_fetch_assoc($hasil)) { ?>
                                <tr class="hover:bg-slate-50">
                                    <td class="px-4 py-3"><?= $no++ ?></td>
                                    <td class="px-4 py-3 font-medium text-slate-800"><?= htmlspecialchars($row['nama']) ?></td>
                                    <td class="px-4 py-3"><?= htmlspecialchars($row['email']) ?></td>
                                    <td class="px-4 py-3"><?= htmlspecialchars($row['no_hp']) ?></td>
                                    <td class="px-4 py-3"><?= (int) $row['jumlah'] ?></td>
                                    <td class="px-4 py-3 whitespace-nowrap text-slate-500"><?= htmlspecialchars($row['created_at']) ?></td>
                                    <td class="px-4 py-3">
                                        <?php if ((int) $row['jumlah'] === 0) { ?>
                                            <form method="post" action="pengguna.php" onsubmit="return confirm('Hapus akun ini?')">
                                                <input type="hidden" name="token" value="<?= $_SESSION['token'] ?>">
                                                <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
                                                <button type="submit" class="rounded bg-red-600 hover:bg-red-700 text-white px-3 py-1 text-xs font-semibold">Hapus</button>
                                            </form>
                                        <?php } else { ?>
                                            <span class="text-xs text-slate-400">Punya pengaduan</span>
                                        <?php } ?>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
</div>

</body>
</html>
