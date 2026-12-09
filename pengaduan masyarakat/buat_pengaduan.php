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
