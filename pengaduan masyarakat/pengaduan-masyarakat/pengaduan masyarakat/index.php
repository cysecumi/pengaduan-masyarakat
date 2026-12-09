<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Layanan Pengaduan Masyarakat</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-white text-slate-700">

<!--NAVBAR-->
<header class="fixed top-0 inset-x-0 z-50 bg-white shadow-sm">
    <div class="w-full flex items-center justify-between px-5 md:px-8 h-20">
        <a href="index.php" class="flex items-center gap-2.5">
            <img src="img/logo_pengaduan.png" alt="Logo" class="h-9 w-auto">
            <span class="font-extrabold text-slate-800">Pengaduan Masyarakat</span>
        </a>

        <!-- Menu desktop -->
        <nav class="hidden md:flex items-center gap-8 text-sm font-medium">
            <a href="#home" class="text-blue-600">Home</a>
            <a href="#tentang" class="hover:text-blue-600 transition">Tentang</a>
            <a href="#prosedur" class="hover:text-blue-600 transition">Prosedur</a>
            <a href="#kontak" class="hover:text-blue-600 transition">Kontak</a>
        </nav>

        <!-- Tombol menu mobile -->
        <button id="menuBtn" class="md:hidden p-2 rounded-lg hover:bg-slate-100" aria-label="Menu">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
        </button>
    </div>

    
    <div id="mobileMenu" class="hidden md:hidden border-t border-slate-100 bg-white px-5 py-3 space-y-2 text-sm font-medium">
        <a href="#home" class="block py-1.5 text-blue-600">Home</a>
        <a href="#tentang" class="block py-1.5">Tentang</a>
        <a href="#prosedur" class="block py-1.5">Prosedur</a>
        <a href="#kontak" class="block py-1.5">Kontak</a>
    </div>
</header>

<!--HERO-->
<section id="home" class="relative bg-linear-to-br from-blue-800 via-blue-700 to-blue-600 pt-20 overflow-hidden">
    <div class="max-w-3xl mx-auto px-5 pt-20 pb-24 md:pt-28 md:pb-32">

        <!-- Teks -->
        <div class="text-white text-center">
            <h1 class="text-4xl md:text-6xl font-extrabold leading-tight">
                Layanan Pengaduan Masyarakat!
            </h1>
            <p class="mt-5 text-blue-100 max-w-xl mx-auto md:text-lg">
                Sampaikan laporan atau keluhan Anda dengan mudah, cepat, dan transparan.
                Pantau tanggapan dari pihak kelurahan langsung dari satu tempat.
            </p>
            <div class="mt-8 flex items-center justify-center gap-4">
                <a href="register.php"
                   class="px-8 py-3 rounded-full bg-blue-500 hover:bg-blue-400 text-white font-bold shadow-lg shadow-blue-900/30 transition">
                    Daftar
                </a>
                <a href="login.php"
                   class="px-8 py-3 rounded-full border-2 border-white text-white font-bold hover:bg-white hover:text-blue-700 transition">
                    Masuk
                </a>
            </div>
        </div>
</section>


<section id="tentang" class="py-16 md:py-20">
    <div class="max-w-4xl mx-auto px-5 text-center">
        <h2 class="text-3xl font-extrabold text-slate-800">Tentang Layanan</h2>
        <div class="w-16 h-1 rounded-full mx-auto mt-3"></div>
        <p class="mt-6 text-slate-600 leading-relaxed">
            Aplikasi ini dibuat agar warga dapat menyampaikan pengaduan kepada pihak kelurahan
            secara online. Setiap laporan akan dicatat, ditindaklanjuti oleh petugas,
            dan statusnya bisa dipantau oleh pelapor kapan saja.
        </p>
    </div>
</section>

<section id="prosedur" class="py-16 md:py-20 bg-slate-50">
    <div class="max-w-6xl mx-auto px-5">
        <div class="text-center">
            <h2 class="text-3xl font-extrabold text-slate-800">Prosedur Pengaduan</h2>
            <div class="w-16 h-1 rounded-full mx-auto mt-3"></div>
        </div>

        <div class="mt-12 grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="bg-white rounded-2xl p-6 shadow-sm hover:shadow-lg transition text-center">
                <div class="w-12 h-12 mx-auto rounded-full bg-blue-100 text-blue-700 font-extrabold flex items-center justify-center">1</div>
                <h3 class="mt-4 font-bold text-slate-800">Daftar Akun</h3>
                <p class="mt-2 text-sm text-slate-500">Buat akun dengan email Anda lalu login.</p>
            </div>
            <div class="bg-white rounded-2xl p-6 shadow-sm hover:shadow-lg transition text-center">
                <div class="w-12 h-12 mx-auto rounded-full bg-blue-100 text-blue-700 font-extrabold flex items-center justify-center">2</div>
                <h3 class="mt-4 font-bold text-slate-800">Tulis Laporan</h3>
                <p class="mt-2 text-sm text-slate-500">Isi pengaduan beserta keterangan dan foto bila ada.</p>
            </div>
            <div class="bg-white rounded-2xl p-6 shadow-sm hover:shadow-lg transition text-center">
                <div class="w-12 h-12 mx-auto rounded-full bg-blue-100 text-blue-700 font-extrabold flex items-center justify-center">3</div>
                <h3 class="mt-4 font-bold text-slate-800">Diproses Petugas</h3>
                <p class="mt-2 text-sm text-slate-500">Laporan diverifikasi dan ditindaklanjuti oleh petugas.</p>
            </div>
            <div class="bg-white rounded-2xl p-6 shadow-sm hover:shadow-lg transition text-center">
                <div class="w-12 h-12 mx-auto rounded-full bg-blue-100 text-blue-700 font-extrabold flex items-center justify-center">4</div>
                <h3 class="mt-4 font-bold text-slate-800">Lihat Tanggapan</h3>
                <p class="mt-2 text-sm text-slate-500">Pantau status dan tanggapan langsung di dashboard.</p>
            </div>
        </div>

        <div class="mt-12 text-center">
            <a href="register.php"
               class="inline-block px-8 py-3 rounded-full bg-blue-600 hover:bg-blue-700 text-white font-bold shadow-lg shadow-blue-600/30 transition">
                Mulai Buat Laporan
            </a>
        </div>
    </div>
</section>


<footer id="kontak" class="bg-slate-900 text-slate-300">
    <div class="max-w-6xl mx-auto px-5 py-12 grid md:grid-cols-3 gap-8 text-sm">
        <div>
            <p class="text-xl font-extrabold text-white">Pengaduan<span class="text-blue-400">.</span></p>
            <p class="mt-3 text-slate-400">Layanan pengaduan masyarakat Kelurahan.</p>
        </div>
        <div>
            <p class="font-bold text-white">Kontak</p>
            <ul class="mt-3 space-y-1.5 text-slate-400">
                <li>Alamat: (isi alamat kantor kelurahan)</li>
                <li>Telepon: (isi nomor telepon)</li>
                <li>Email: (isi email resmi)</li>
            </ul>
        </div>
        <div>
            <p class="font-bold text-white">Tautan</p>
            <ul class="mt-3 space-y-1.5">
                <li><a href="login.php" class="hover:text-white transition">Masuk</a></li>
                <li><a href="register.php" class="hover:text-white transition">Daftar</a></li>
            </ul>
        </div>
    </div>
</footer>

<script>
    // Buka / tutup menu mobile
    const btn = document.getElementById('menuBtn');
    const menu = document.getElementById('mobileMenu');
    btn.addEventListener('click', () => menu.classList.toggle('hidden'));
    menu.querySelectorAll('a').forEach(a => a.addEventListener('click', () => menu.classList.add('hidden')));
</script>

</body>
</html>