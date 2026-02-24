<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KasOrg - Kelola Arus Kas</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet" />
    
    <style>
        body { font-family: 'Inter', sans-serif; }
        /* Transisi halus untuk mobile menu */
        #mobileMenu {
            transition: all 0.3s ease-in-out;
            max-height: 0;
            overflow: hidden;
        }
        #mobileMenu.active {
            max-height: 300px;
            padding-bottom: 1rem;
        }
    </style>
</head>

<body class="bg-gray-50 text-gray-800 antialiased">

<header class="bg-white/90 backdrop-blur-md sticky top-0 z-50 shadow-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 flex justify-between items-center">
        
        <div class="flex items-center gap-2">
            <div class="w-8 h-8 bg-green-700 rounded-lg flex items-center justify-center text-white font-bold">G</div>
            <span class="font-bold text-xl tracking-tight text-green-900">KasOrganisasi</span>
        </div>

        <nav class="hidden md:flex items-center gap-8 text-sm font-semibold">
            <a href="#features" class="text-gray-600 hover:text-green-700 transition">Fitur</a>
            <a href="#pricing" class="text-gray-600 hover:text-green-700 transition">Harga</a>
            <a href="#about" class="text-gray-600 hover:text-green-700 transition">Tentang</a>
            <a href="https://demo.filamentphp.com/login" target="_blank"
               class="bg-green-100 text-green-700 px-4 py-2 rounded-full hover:bg-green-200 transition">
               Lihat Demo
            </a>
        </nav>

        <button id="menuBtn" class="md:hidden text-2xl p-2 focus:outline-none">
            <svg id="menuIcon" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path></svg>
        </button>
    </div>

    <div id="mobileMenu" class="md:hidden px-4 bg-white border-b border-gray-100">
        <div class="flex flex-col gap-4 py-2">
            <a href="#features" class="nav-item font-medium py-2 border-b border-gray-50">Fitur</a>
            <a href="#pricing" class="nav-item font-medium py-2 border-b border-gray-50">Harga</a>
            <a href="#about" class="nav-item font-medium py-2 border-b border-gray-50">Tentang</a>
            <a href="https://filamentphp.com/demo" target="_blank" class="nav-item font-bold text-green-700 py-2">Lihat Demo</a>
        </div>
    </div>
</header>

<section class="relative overflow-hidden pt-16 pb-12 md:pt-24 md:pb-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <div data-aos="fade-up">
            <h1 class="text-4xl sm:text-5xl md:text-6xl font-extrabold text-gray-900 tracking-tight">
                Kelola Arus Kas Bisnis <br class="hidden md:block">
                <span class="text-green-700">Lebih Cerdas & Akurat</span>
            </h1>
            <p class="mt-6 text-lg md:text-xl text-gray-600 max-w-2xl mx-auto leading-relaxed">
                Platform manajemen keuangan simpel untuk membantu UMKM mengontrol arus kas secara real-time tanpa ribet.
            </p>
            <div class="mt-10 flex flex-col sm:flex-row justify-center gap-4">
                <a href="admin/login"
                   class="w-full sm:w-auto bg-green-700 text-white px-8 py-4 rounded-xl font-bold shadow-lg shadow-green-200 hover:bg-green-800 transition transform hover:-translate-y-1 text-center">
                   Login Panel Admin
                </a>
                <a href="https://filamentphp.com/demo" target="_blank"
                   class="w-full sm:w-auto border-2 border-gray-200 bg-white text-gray-700 px-8 py-4 rounded-xl font-bold hover:bg-gray-50 transition text-center">
                   Lihat Demo Gratis
                </a>
            </div>
        </div>
    </div>
</section>

<section class="pb-20 px-4">
    <div class="max-w-5xl mx-auto" data-aos="zoom-in">
        <div class="bg-white border border-gray-100 rounded-3xl p-6 md:p-10 shadow-xl shadow-gray-200/50">
            <div class="flex justify-between items-center mb-8">
                <h3 class="text-xl font-bold">Ringkasan Keuangan</h3>
                <span class="text-xs font-bold bg-green-100 text-green-700 px-3 py-1 rounded-full uppercase">Live Update</span>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="space-y-3">
                    <div class="h-4 w-24 bg-gray-100 rounded"></div>
                    <div class="h-8 bg-gray-50 rounded-lg w-full"></div>
                </div>
                <div class="space-y-3">
                    <div class="h-4 w-24 bg-gray-100 rounded"></div>
                    <div class="h-8 bg-gray-50 rounded-lg w-full"></div>
                </div>
                <div class="space-y-3">
                    <div class="h-4 w-24 bg-gray-100 rounded"></div>
                    <div class="h-8 bg-gray-50 rounded-lg w-full"></div>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="features" class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <div class="text-center mb-16">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900">Solusi Cerdas Keuangan ORGANISASI</h2>
            <div class="w-20 h-1.5 bg-green-600 mx-auto mt-4 rounded-full"></div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            <div class="group p-8 bg-gray-50 rounded-2xl hover:bg-green-700 transition duration-300 transform hover:-translate-y-2 shadow-sm" data-aos="fade-up" data-aos-delay="100">
                <div class="text-4xl mb-4 group-hover:scale-110 transition">📊</div>
                <h3 class="font-bold text-lg group-hover:text-white">Lacak Transaksi</h3>
                <p class="text-gray-600 mt-2 text-sm group-hover:text-green-50 leading-relaxed">Pantau pemasukan dan pengeluaran harian secara real-time.</p>
            </div>

            <div class="group p-8 bg-gray-50 rounded-2xl hover:bg-green-700 transition duration-300 transform hover:-translate-y-2 shadow-sm" data-aos="fade-up" data-aos-delay="200">
                <div class="text-4xl mb-4 group-hover:scale-110 transition">📄</div>
                <h3 class="font-bold text-lg group-hover:text-white">Laporan Otomatis</h3>
                <p class="text-gray-600 mt-2 text-sm group-hover:text-green-50 leading-relaxed">Satu klik untuk mengunduh laporan PDF atau Excel yang rapi.</p>
            </div>

            <div class="group p-8 bg-gray-50 rounded-2xl hover:bg-green-700 transition duration-300 transform hover:-translate-y-2 shadow-sm" data-aos="fade-up" data-aos-delay="300">
                <div class="text-4xl mb-4 group-hover:scale-110 transition">🔒</div>
                <h3 class="font-bold text-lg group-hover:text-white">Keamanan Data</h3>
                <p class="text-gray-600 mt-2 text-sm group-hover:text-green-50 leading-relaxed">Enkripsi tingkat tinggi untuk menjaga privasi data finansial Anda.</p>
            </div>

            <div class="group p-8 bg-gray-50 rounded-2xl hover:bg-green-700 transition duration-300 transform hover:-translate-y-2 shadow-sm" data-aos="fade-up" data-aos-delay="400">
                <div class="text-4xl mb-4 group-hover:scale-110 transition">👥</div>
                <h3 class="font-bold text-lg group-hover:text-white">Multi User</h3>
                <p class="text-gray-600 mt-2 text-sm group-hover:text-green-50 leading-relaxed">Kolaborasi tim dengan hak akses yang bisa disesuaikan.</p>
            </div>
        </div>
    </div>
</section>

<section id="pricing" class="py-20 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <div class="text-center mb-16">
            <h2 class="text-3xl md:text-4xl font-bold">Paket Harga Transparan</h2>
            <p class="text-gray-500 mt-2">Tidak ada biaya tersembunyi</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 items-center">
            <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100 order-2 md:order-1" data-aos="fade-right">
                <h3 class="text-lg font-bold text-gray-800 mb-2">Basic</h3>
                <div class="flex items-baseline gap-1 mb-6">
                    <span class="text-3xl font-extrabold text-green-700">Rp49k</span>
                    <span class="text-gray-500 text-sm">/bln</span>
                </div>
                <ul class="space-y-4 mb-8 text-sm text-gray-600">
                    <li class="flex items-center gap-2">✅ Laporan Arus Kas</li>
                    <li class="flex items-center gap-2">✅ 1 User Terdaftar</li>
                    <li class="flex items-center gap-2">✅ Support Email</li>
                </ul>
                <a href="https://wa.me/6281331788352?text=Halo%20saya%20ingin%20informasi%20paket%20Basic%20KasOrganisasi"
                    target="_blank" class="block text-center w-full py-3 rounded-xl border-2 border-green-700 text-green-700 font-bold hover:bg-green-50 transition">Pilih Paket</a>
            </div>

            <div class="bg-green-700 p-8 rounded-3xl shadow-2xl scale-100 md:scale-110 z-10 text-white order-1 md:order-2" data-aos="zoom-in">
                <div class="bg-yellow-400 text-green-900 text-[10px] font-bold px-3 py-1 rounded-full inline-block mb-4 uppercase tracking-wider">Terpopuler</div>
                <h3 class="text-xl font-bold mb-2">Pro Business</h3>
                <div class="flex items-baseline gap-1 mb-6">
                    <span class="text-4xl font-extrabold text-white">Rp99k</span>
                    <span class="text-green-200 text-sm">/bln</span>
                </div>
                <ul class="space-y-4 mb-8 text-sm text-green-50">
                    <li class="flex items-center gap-2">✅ Semua Fitur Basic</li>
                    <li class="flex items-center gap-2">✅ Multi User (Hingga 5)</li>
                    <li class="flex items-center gap-2">✅ Laporan Otomatis Berkala</li>
                    <li class="flex items-center gap-2">✅ Prioritas Support 24/7</li>
                </ul>
                <a href="https://wa.me/6281331788352?text=Halo%20saya%20ingin%20informasi%20paket%20Pro%20Busines%20KasOrganisasi"
                    target="_blank" class="block text-center w-full bg-white text-green-700 py-4 rounded-xl font-extrabold hover:bg-gray-100 transition shadow-lg">Mulai Sekarang</a>
            </div>

            <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100 order-3" data-aos="fade-left">
                <h3 class="text-lg font-bold text-gray-800 mb-2">Enterprise</h3>
                <div class="flex items-baseline gap-1 mb-6">
                    <span class="text-3xl font-extrabold text-green-700">Custom</span>
                </div>
                <ul class="space-y-4 mb-8 text-sm text-gray-600">
                    <li class="flex items-center gap-2">✅ Semua Fitur Pro</li>
                    <li class="flex items-center gap-2">✅ User Tak Terbatas</li>
                    <li class="flex items-center gap-2">✅ Integrasi Custom API</li>
                </ul>
                <a href="https://wa.me/6281331788352?text=Halo%20saya%20ingin%20informasi%20paket%20Enterprise%20KasOrganisasi"
                    target="_blank" class="block text-center w-full py-3 rounded-xl border-2 border-green-700 text-green-700 font-bold hover:bg-green-50 transition">Hubungi Kami</a>
            </div>
        </div>
    </div>
</section>

<section id="about" class="py-20 bg-white">
    <div class="max-w-4xl mx-auto px-4 text-center">
        <h2 class="text-3xl font-bold mb-8">Tentang KasOrganisasi</h2>
        <p class="text-lg text-gray-600 leading-relaxed italic">
            "Kami percaya bahwa pengelolaan keuangan yang transparan adalah jantung dari setiap organisasi dan bisnis yang berkembang. KasOrganisasi hadir untuk memutus kerumitan pencatatan manual."
        </p>
    </div>
</section>

<footer class="bg-gray-900 py-12 text-white">
    <div class="max-w-7xl mx-auto px-4 text-center">
        <div class="font-bold text-xl mb-4">KasOrganisasi</div>
        <p class="text-gray-400 text-sm mb-8">Solusi manajemen kas Organisasi Indonesia.</p>
        <div class="border-t border-gray-800 pt-8 text-gray-500 text-xs">
            © 2026 KasOrganisasi Sinoman. All Rights Reserved.
        </div>
    </div>
</footer>

<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
<script>
    // Initialize AOS
    AOS.init({ duration: 800, once: true });

    // Responsive Mobile Menu Logic
    const menuBtn = document.getElementById("menuBtn");
    const mobileMenu = document.getElementById("mobileMenu");
    const menuIcon = document.getElementById("menuIcon");

    menuBtn.addEventListener("click", () => {
        mobileMenu.classList.toggle("active");
        
        // Change icon between Hamburger and X
        if(mobileMenu.classList.contains("active")) {
            menuIcon.innerHTML = `<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>`;
        } else {
            menuIcon.innerHTML = `<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path>`;
        }
    });

    // Close menu when clicking link
    document.querySelectorAll(".nav-item").forEach(item => {
        item.addEventListener("click", () => {
            mobileMenu.classList.remove("active");
            menuIcon.innerHTML = `<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path>`;
        });
    });
</script>

</body>
</html>
