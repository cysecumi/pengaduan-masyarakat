<?php
session_start();
include "../koneksi.php";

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
    $_SESSION['flash_kategori'] = [$tipe, $pesan];
    header("Location: kategori.php");
    exit;
}

// Jalankan prepared statement
function jalankan($koneksi, $sql, $tipe, ...$data) {
    $stmt = mysqli_prepare($koneksi, $sql);
    if (!$stmt) {
        die("Query error: " . mysqli_error($koneksi));
    }
    mysqli_stmt_bind_param($stmt, $tipe, ...$data);
    if (!mysqli_stmt_execute($stmt)) {
        die("Query error: " . mysqli_stmt_error($stmt));
    }
    return $stmt;
}

// ===== Proses tambah, ubah, hapus =====
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($_SESSION['token'], (string) ($_POST['token'] ?? ''))) {
        kembali('gagal', 'Sesi form tidak valid, silakan coba lagi.');
    }

    $aksi = $_POST['aksi'] ?? '';
    $id   = (int) ($_POST['id'] ?? 0);

    if ($aksi === 'hapus') {
        // Kategori yang masih dipakai tidak boleh dihapus
        $stmt = jalankan($koneksi, "SELECT COUNT(*) FROM pengaduan WHERE kategori_id = ?", "i", $id);
        $dipakai = (int) mysqli_fetch_row(mysqli_stmt_get_result($stmt))[0];
        if ($dipakai > 0) {
            kembali('gagal', "Kategori masih dipakai $dipakai pengaduan, tidak bisa dihapus.");
        }
        jalankan($koneksi, "DELETE FROM kategori WHERE id = ?", "i", $id);
        kembali('sukses', 'Kategori berhasil dihapus.');
    }

    if ($aksi === 'tambah' || $aksi === 'ubah') {
        $nama = trim((string) ($_POST['nama_kategori'] ?? ''));
        if ($nama === '' || mb_strlen($nama) > 50) {
            kembali('gagal', 'Nama kategori wajib diisi (maksimal 50 karakter).');
        }

        // Cek nama kembar (selain dirinya sendiri)
        $idCek = $aksi === 'ubah' ? $id : 0;
        $stmt = jalankan($koneksi, "SELECT COUNT(*) FROM kategori WHERE nama_kategori = ? AND id != ?", "si", $nama, $idCek);
        if ((int) mysqli_fetch_row(mysqli_stmt_get_result($stmt))[0] > 0) {
            kembali('gagal', 'Nama kategori sudah ada.');
        }

        if ($aksi === 'tambah') {
            jalankan($koneksi, "INSERT INTO kategori (nama_kategori) VALUES (?)", "s", $nama);
            kembali('sukses', 'Kategori berhasil ditambahkan.');
        }
        jalankan($koneksi, "UPDATE kategori SET nama_kategori = ? WHERE id = ?", "si", $nama, $id);
        kembali('sukses', 'Kategori berhasil diubah.');
    }

    kembali('gagal', 'Aksi tidak dikenal.');
}

// ===== Data untuk ditampilkan =====
$flash = $_SESSION['flash_kategori'] ?? null;
unset($_SESSION['flash_kategori']);

// Mode ubah
$edit = null;
if (isset($_GET['edit'])) {
    $stmt = jalankan($koneksi, "SELECT id, nama_kategori FROM kategori WHERE id = ?", "i", (int) $_GET['edit']);
    $edit = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
}

$hasil = mysqli_query($koneksi,
    "SELECT k.id, k.nama_kategori, COUNT(p.id) AS jumlah
     FROM kategori k
     LEFT JOIN pengaduan p ON p.kategori_id = k.id
     GROUP BY k.id, k.nama_kategori
     ORDER BY k.nama_kategori ASC");
if (!$hasil) {
    die("Query error: " . mysqli_error($koneksi));
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kelola Kategori</title>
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
                <span class="text-sm text-slate-500">Home / Kategori</span>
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

            <!-- Form tambah / ubah -->
            <div class="bg-white rounded shadow p-4 md:p-6">
                <h1 class="text-lg font-semibold border-b pb-3 mb-4">
                    <?= $edit ? 'Ubah Kategori' : 'Tambah Kategori' ?>
                </h1>
                <form method="post" action="kategori.php" class="flex flex-col sm:flex-row gap-3">
                    <input type="hidden" name="token" value="<?= $_SESSION['token'] ?>">
                    <input type="hidden" name="aksi" value="<?= $edit ? 'ubah' : 'tambah' ?>">
                    <input type="hidden" name="id" value="<?= $edit['id'] ?? 0 ?>">
                    <input type="text" name="nama_kategori" required maxlength="50"
                           value="<?= htmlspecialchars($edit['nama_kategori'] ?? '') ?>"
                           placeholder="Nama kategori" aria-label="Nama kategori"
                           class="flex-1 rounded border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <button type="submit" class="rounded bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 text-sm font-semibold">
                        <?= $edit ? 'Simpan' : 'Tambah' ?>
                    </button>
                    <?php if ($edit) { ?>
                        <a href="kategori.php" class="rounded bg-slate-200 hover:bg-slate-300 px-5 py-2 text-sm font-semibold text-center">Batal</a>
                    <?php } ?>
                </form>
            </div>

            <!-- Tabel kategori -->
            <div class="bg-white rounded shadow p-4 md:p-6 mt-6">
                <h2 class="text-lg font-semibold border-b pb-3 mb-4">Daftar Kategori</h2>
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="bg-slate-50 text-slate-600 text-left">
                            <tr>
                                <th class="px-4 py-3">No</th>
                                <th class="px-4 py-3">Nama Kategori</th>
                                <th class="px-4 py-3">Jumlah Pengaduan</th>
                                <th class="px-4 py-3">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <?php if (mysqli_num_rows($hasil) == 0) { ?>
                                <tr>
                                    <td colspan="4" class="px-4 py-10 text-center text-slate-400">Belum ada kategori.</td>
                                </tr>
                            <?php } ?>
                            <?php $no = 1; while ($row = mysqli_fetch_assoc($hasil)) { ?>
                                <tr class="hover:bg-slate-50">
                                    <td class="px-4 py-3"><?= $no++ ?></td>
                                    <td class="px-4 py-3 font-medium text-slate-800"><?= htmlspecialchars($row['nama_kategori']) ?></td>
                                    <td class="px-4 py-3"><?= (int) $row['jumlah'] ?></td>
                                    <td class="px-4 py-3">
                                        <div class="flex items-center gap-2">
                                            <a href="kategori.php?edit=<?= (int) $row['id'] ?>"
                                               class="rounded bg-orange-400 hover:bg-orange-500 text-white px-3 py-1 text-xs font-semibold">Ubah</a>
                                            <form method="post" action="kategori.php" onsubmit="return confirm('Hapus kategori ini?')">
                                                <input type="hidden" name="token" value="<?= $_SESSION['token'] ?>">
                                                <input type="hidden" name="aksi" value="hapus">
                                                <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
                                                <button type="submit" class="rounded bg-red-600 hover:bg-red-700 text-white px-3 py-1 text-xs font-semibold">Hapus</button>
                                            </form>
                                        </div>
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