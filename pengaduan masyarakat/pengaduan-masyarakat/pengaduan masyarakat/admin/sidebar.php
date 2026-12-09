<?php
// Dipakai di semua halaman admin. Butuh session_start() dan $koneksi.
$aktif = basename($_SERVER['PHP_SELF']);

// Jumlah pengaduan yang masih menunggu (untuk badge)
$qBadge = mysqli_query($koneksi, "SELECT COUNT(*) FROM pengaduan WHERE status='menunggu'");
$jumlahMenunggu = $qBadge ? (int) mysqli_fetch_row($qBadge)[0] : 0;

// [label, link, ikon, badge]
$menu = [
    'Menu Utama' => [
        ['Dashboard', 'index.php', 'M3 12l9-9 9 9M5 10v10h5v-6h4v6h5V10', 0],
        ['Pengaduan', 'index.php#daftar-pengaduan', 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 7h6m-6 4h6', $jumlahMenunggu],
    ],
    'Data Master' => [
        ['Kategori', 'kategori.php', 'M7 7h.01M7 3h5a2 2 0 011.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A2 2 0 013 12V7a4 4 0 014-4z', 0],
        ['Pengguna', 'pengguna.php', 'M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z', 0],
    ],
    'Lainnya' => [
        ['Laporan', 'laporan.php', 'M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z', 0],
    ],
];
?>
<!-- Sidebar -->
<aside id="sidebar"
       class="fixed inset-y-0 left-0 z-40 w-60 flex flex-col bg-slate-800 text-slate-300 transform -translate-x-full md:translate-x-0 transition-transform">
    <div class="px-5 py-5 border-b border-slate-700 flex items-center justify-between">
        <div class="text-white font-bold text-lg leading-tight">Pengaduan<br>Masyarakat</div>
        <!-- Tombol tutup (khusus HP) -->
        <button type="button" class="md:hidden text-xl px-2" aria-label="Tutup menu"
                onclick="document.getElementById('sidebar').classList.add('-translate-x-full')">✕</button>
    </div>

    <!-- Profil admin -->
    <div class="flex items-center gap-3 px-5 py-4 border-b border-slate-700">
        <div class="w-10 h-10 rounded-full bg-blue-600 text-white font-bold flex items-center justify-center shrink-0">
            <?= htmlspecialchars(strtoupper(substr($_SESSION['nama'], 0, 1))) ?>
        </div>
        <div class="min-w-0">
            <p class="text-sm font-bold text-white truncate"><?= htmlspecialchars($_SESSION['nama']) ?></p>
            <p class="text-xs text-slate-400">Administrator</p>
        </div>
    </div>

    <nav class="flex-1 overflow-y-auto py-2 text-sm">
        <?php foreach ($menu as $grup => $items) { ?>
            <p class="px-5 pt-4 pb-2 text-[11px] uppercase tracking-wider text-slate-500"><?= $grup ?></p>
            <?php foreach ($items as [$label, $link, $ikon, $badge]) { ?>
                <a href="<?= $link ?>"
                   class="flex items-center gap-3 px-5 py-3 font-bold border-l-4 <?= $link === $aktif ? 'bg-slate-900 text-white border-blue-500' : 'border-transparent hover:bg-slate-700 hover:text-white' ?>">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="<?= $ikon ?>" />
                    </svg>
                    <span class="flex-1"><?= $label ?></span>
                    <?php if ($badge > 0) { ?>
                        <span class="rounded-full bg-orange-500 text-white text-xs px-2 py-0.5"><?= $badge ?></span>
                    <?php } ?>
                </a>
            <?php } ?>
        <?php } ?>
    </nav>

    <!-- Logout -->
    <div class="border-t border-slate-700 py-2 text-sm">
        <a href="../logout.php"
           class="flex items-center gap-3 px-5 py-3 font-bold hover:bg-red-600 hover:text-white transition">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
            </svg>
            Logout
        </a>
    </div>
</aside>