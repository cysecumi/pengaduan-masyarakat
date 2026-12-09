<?php
session_start();
include "koneksi.php";

if (isset($_SESSION['user_id'])) {
    header("Location: " . ($_SESSION['role'] == 'admin' ? "admin/index.php" : "dashboard.php"));
    exit;
}

if (empty($_SESSION['token'])) {
    $_SESSION['token'] = bin2hex(random_bytes(32));
}

$pesan = "";
$sukses = $_SESSION['flash'] ?? (isset($_GET['daftar']) ? "Pendaftaran berhasil, silakan login." : "");
unset($_SESSION['flash']);

if (isset($_POST['login'])) {
    if (!hash_equals($_SESSION['token'], (string) ($_POST['token'] ?? ''))) {
        $pesan = "Sesi form tidak valid, silakan muat ulang halaman.";
    } else {
        $email    = trim($_POST['email']);
        $password = $_POST['password'];

        $stmt = mysqli_prepare($koneksi,
            "SELECT id, nama, password, role FROM users WHERE email = ?");
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        $hasil = mysqli_stmt_get_result($stmt);
        $user  = mysqli_fetch_assoc($hasil);

        if ($user && password_verify($password, $user['password'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['nama']    = $user['nama'];
            $_SESSION['role']    = $user['role'];
            $_SESSION['flash']   = "Selamat, Anda berhasil login!";

            header("Location: " . ($user['role'] == 'admin' ? "admin/index.php" : "dashboard.php"));
            exit;
        } else {
            $pesan = "Email atau password salah.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="min-h-screen bg-slate-100 flex items-center justify-center p-4">
    <div class="w-full max-w-md bg-white rounded-2xl shadow-lg p-8">
        <div class="text-center mb-6">
            <h1 class="text-2xl font-bold text-slate-800">Pengaduan Masyarakat</h1>
            <p class="text-sm text-slate-500 mt-1">Silakan login untuk melanjutkan</p>
        </div>

        <?php if ($sukses != "") { ?>
            <div class="mb-4 rounded-lg bg-green-50 border border-green-200 text-green-700 text-sm px-4 py-3">
                <?= htmlspecialchars($sukses) ?>
            </div>
        <?php } ?>

        <?php if ($pesan != "") { ?>
            <div class="mb-4 rounded-lg bg-red-50 border border-red-200 text-red-700 text-sm px-4 py-3">
                <?= htmlspecialchars($pesan) ?>
            </div>
        <?php } ?>

        <form method="post" class="space-y-4">
            <input type="hidden" name="token" value="<?= $_SESSION['token'] ?>">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Email</label>
                <input type="email" name="email" required value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Password</label>
                <input type="password" name="password" required
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <button type="submit" name="login"
                class="w-full rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2.5 transition">
                Login
            </button>
        </form>

        <p class="text-center text-sm text-slate-500 mt-6">
            Belum punya akun?
            <a href="register.php" class="text-blue-600 font-medium hover:underline">Daftar</a>
        </p>
    </div>
</body>
</html>
