<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>UMKM | Kopi Tepi Pantai</title>

        <!-- import -->
        <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
        <link href="https://fonts.googleapis.com/css2?family=Epilogue:wght@400;500;700;800;900&display=swap" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,Fill@100..70,0..1&display=swap" rel="stylesheet">
       <script id="tailwind-config">
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                   colors: {
                        'primary': '#d47311',
                        'background-light': '#f9f7f6',
                        'background-dark': '#221910',
                        'esspreso-dark': '#1a1512',
                        'forest-accent': '#2d3a3a'
                    },
                    fontFamily: {
                    "display": ['Epilogue', 'sans-serif'],
                    },
                    borderRadius: {
                        'DEFAULT': '0.05rem',
                        'lg': '1rem',
                        'xl': '1.5rem',
                        'full': '9999px',
                    }
                }
            }
        }
        </script>
<style type="text/tailwindcss">
    body {
        font-family: 'Epilogue', sans-serif;
        min-height: 100vh;
    }
    .glass-nav {
        background: rgba(26, 21, 18, 0.85);
        backdrop-filter: blur(16px);
        -webkit-backdrop-filter: blur(16px);
    }
    .hero-gradient{
        background: linear-gradient(to right, rgba(26, 21, 18, 0.9) 0%, rgba(26, 21, 18, 0.4) 50%, transparent 100%);
    }
    </style>
<style>
    body {
        min-height: max(884px, 100dvh);
    }
    </style>

<!-- responsive -->
<style id="responsive-fixes">
:root{--vh:1vh}
*{box-sizing:border-box}
html,body{height:100%;overflow-x:hidden}
body{min-height:100dvh!important}

/* custom vh for mobile */
section.relative.h-screen {
    height: calc(var(--vh, 1vh) * 100) !important;
}

/* skala headline */
section.relative h1{
    font-size:clamp(2rem, 6vw, 6rem) !important;
}
section.relative p,
section.relative.text-xl{
    font-size:clamp(1rem, 2.4vw, 1.125rem) !important;
}

/*pastikan object cover benar benar responsive*/
img.object-cover{
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
}

/*override kelas yang memberi fixed height besar*/
[class*="h-[600px]"]{
    height: clamp(320px, 45vh, 600px) !important;
}

</style>    
    </style>
    </head>
    <body class="bg-background-light text-esspreso-dark">
        <!-- Navigation -->
        <nav class="glass-nav fixed w-full top-0 z-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 flex justify-between items-center">
                <div class="text-2xl font-bold text-primary">☕ Kopi Tepi Pantai</div>
                <div class="hidden md:flex gap-8">
                    <a href="#home" class="text-white hover:text-primary transition">Home</a>
                    <a href="#tentang" class="text-white hover:text-primary transition">Tentang</a>
                    <a href="#produk" class="text-white hover:text-primary transition">Produk</a>
                    <a href="#kontak" class="text-white hover:text-primary transition">Kontak</a>
                </div>
                <button class="md:hidden text-white">☰</button>
            </div>
        </nav>

        <!-- Hero Section -->
        <section id="home" class="relative h-screen pt-20 flex items-center overflow-hidden">
            <div class="absolute inset-0 hero-gradient z-0"></div>
            <div class="absolute inset-0 bg-cover bg-center opacity-30" style="background-image: url('https://images.unsplash.com/photo-1559056199-641a0ac8b3f4?w=1200&q=80')"></div>
            
            <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full">
                <div class="max-w-2xl">
                    <h1 class="text-5xl md:text-7xl font-900 text-white mb-6 leading-tight">
                        Kopi Tepi Pantai
                    </h1>
                    <p class="text-xl md:text-2xl text-gray-300 mb-8">
                        Nikmati cita rasa kopi premium dengan cerita yang menghubungkan budaya lokal dan keindahan pantai
                    </p>
                    <div class="flex gap-4">
                        <button class="bg-primary hover:bg-orange-600 text-white px-8 py-3 rounded-lg font-bold transition">
                            Jelajahi Produk
                        </button>
                        <button class="border-2 border-white text-white hover:bg-white hover:text-esspreso-dark px-8 py-3 rounded-lg font-bold transition">
                            Pelajari Lebih Lanjut
                        </button>
                    </div>
                </div>
            </div>
        </section>

        <!-- About Section -->
        <section id="tentang" class="py-20 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <h2 class="text-4xl font-900 text-esspreso-dark mb-12 text-center">Tentang Kami</h2>
                <div class="grid md:grid-cols-2 gap-12 items-center">
                    <div>
                        <img src="https://images.unsplash.com/photo-1447933601403-0c6688bcf566?w=600&q=80" alt="Tentang Kami" class="rounded-xl shadow-lg">
                    </div>
                    <div>
                        <h3 class="text-2xl font-bold text-primary mb-4">Cerita Kami</h3>
                        <p class="text-gray-700 mb-6 text-lg leading-relaxed">
                            Kopi Tepi Pantai lahir dari passion kami untuk menghadirkan pengalaman kopi yang autentik. Kami memilih biji kopi terbaik dari perkebunan lokal dan mengolahnya dengan keahlian yang telah diwariskan turun-temurun.
                        </p>
                        <p class="text-gray-700 mb-6 text-lg leading-relaxed">
                            Setiap cangkir kopi kami adalah perpaduan sempurna antara rasa, aroma, dan cerita dari tanah Indonesia yang kaya.
                        </p>
                        <div class="grid grid-cols-3 gap-4">
                            <div class="text-center">
                                <div class="text-3xl font-bold text-primary">100%</div>
                                <p class="text-sm text-gray-600">Lokal</p>
                            </div>
                            <div class="text-center">
                                <div class="text-3xl font-bold text-primary">5+</div>
                                <p class="text-sm text-gray-600">Tahun</p>
                            </div>
                            <div class="text-center">
                                <div class="text-3xl font-bold text-primary">1000+</div>
                                <p class="text-sm text-gray-600">Pelanggan</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Products Section -->
        <section id="produk" class="py-20 bg-background-light">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <h2 class="text-4xl font-900 text-esspreso-dark mb-12 text-center">Produk Unggulan</h2>
                <div class="grid md:grid-cols-3 gap-8">
                    <!-- Product 1 -->
                    <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-2xl transition">
                        <img src="https://images.unsplash.com/photo-1559056199-641a0ac8b3f4?w=400&q=80" alt="Arabika Premium" class="w-full h-48 object-cover">
                        <div class="p-6">
                            <h3 class="text-2xl font-bold text-esspreso-dark mb-2">Arabika Premium</h3>
                            <p class="text-gray-600 mb-4">Biji kopi pilihan dengan karakter rasa kompleks dan aroma yang kaya</p>
                            <div class="flex justify-between items-center">
                                <span class="text-2xl font-bold text-primary">Rp 85.000</span>
                                <button class="bg-primary hover:bg-orange-600 text-white px-4 py-2 rounded-lg transition">
                                    Pesan
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Product 2 -->
                    <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-2xl transition">
                        <img src="https://images.unsplash.com/photo-1447933601403-0c6688bcf566?w=400&q=80" alt="Robusta Kuat" class="w-full h-48 object-cover">
                        <div class="p-6">
                            <h3 class="text-2xl font-bold text-esspreso-dark mb-2">Robusta Kuat</h3>
                            <p class="text-gray-600 mb-4">Kopi dengan body yang tebal dan finishing yang berkesan</p>
                            <div class="flex justify-between items-center">
                                <span class="text-2xl font-bold text-primary">Rp 65.000</span>
                                <button class="bg-primary hover:bg-orange-600 text-white px-4 py-2 rounded-lg transition">
                                    Pesan
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Product 3 -->
                    <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-2xl transition">
                        <img src="https://images.unsplash.com/photo-1505778276668-fc7ee4d8cf19?w=400&q=80" alt="Blend Spesial" class="w-full h-48 object-cover">
                        <div class="p-6">
                            <h3 class="text-2xl font-bold text-esspreso-dark mb-2">Blend Spesial</h3>
                            <p class="text-gray-600 mb-4">Perpaduan sempurna Arabika dan Robusta untuk cita rasa optimal</p>
                            <div class="flex justify-between items-center">
                                <span class="text-2xl font-bold text-primary">Rp 75.000</span>
                                <button class="bg-primary hover:bg-orange-600 text-white px-4 py-2 rounded-lg transition">
                                    Pesan
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Features Section -->
        <section class="py-20 bg-esspreso-dark text-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <h2 class="text-4xl font-900 mb-12 text-center">Mengapa Memilih Kami?</h2>
                <div class="grid md:grid-cols-4 gap-8">
                    <div class="text-center">
                        <div class="text-5xl mb-4">🌾</div>
                        <h3 class="text-xl font-bold mb-3">Bahan Berkualitas</h3>
                        <p class="text-gray-400">Biji kopi terbaik pilihan dari perkebunan lokal</p>
                    </div>
                    <div class="text-center">
                        <div class="text-5xl mb-4">⚙️</div>
                        <h3 class="text-xl font-bold mb-3">Proses Tradisional</h3>
                        <p class="text-gray-400">Metode roasting yang telah teruji waktu</p>
                    </div>
                    <div class="text-center">
                        <div class="text-5xl mb-4">🎯</div>
                        <h3 class="text-xl font-bold mb-3">Konsistensi Rasa</h3>
                        <p class="text-gray-400">Kualitas yang sama di setiap produksi</p>
                    </div>
                    <div class="text-center">
                        <div class="text-5xl mb-4">🚚</div>
                        <h3 class="text-xl font-bold mb-3">Pengiriman Cepat</h3>
                        <p class="text-gray-400">Sampai ke tangan Anda dalam kondisi prima</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Contact Section -->
        <section id="kontak" class="py-20 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <h2 class="text-4xl font-900 text-esspreso-dark mb-12 text-center">Hubungi Kami</h2>
                <div class="grid md:grid-cols-2 gap-12">
                    <div>
                        <h3 class="text-2xl font-bold text-primary mb-6">Informasi Kontak</h3>
                        <div class="space-y-6">
                            <div class="flex gap-4">
                                <div class="text-2xl text-primary">📍</div>
                                <div>
                                    <h4 class="font-bold text-esspreso-dark">Lokasi</h4>
                                    <p class="text-gray-600">Pantai, Indonesia</p>
                                </div>
                            </div>
                            <div class="flex gap-4">
                                <div class="text-2xl text-primary">📞</div>
                                <div>
                                    <h4 class="font-bold text-esspreso-dark">Telepon</h4>
                                    <p class="text-gray-600">+62 812-3456-7890</p>
                                </div>
                            </div>
                            <div class="flex gap-4">
                                <div class="text-2xl text-primary">📧</div>
                                <div>
                                    <h4 class="font-bold text-esspreso-dark">Email</h4>
                                    <p class="text-gray-600">info@kopitepipantai.com</p>
                                </div>
                            </div>
                            <div class="flex gap-4">
                                <div class="text-2xl text-primary">⏰</div>
                                <div>
                                    <h4 class="font-bold text-esspreso-dark">Jam Operasional</h4>
                                    <p class="text-gray-600">Senin - Minggu: 08:00 - 20:00</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div>
                        <form class="space-y-4">
                            <input type="text" placeholder="Nama Anda" class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-primary focus:outline-none">
                            <input type="email" placeholder="Email Anda" class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-primary focus:outline-none">
                            <textarea placeholder="Pesan Anda" rows="4" class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-primary focus:outline-none"></textarea>
                            <button type="submit" class="w-full bg-primary hover:bg-orange-600 text-white font-bold py-3 rounded-lg transition">
                                Kirim Pesan
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </section>

        <!-- Footer -->
        <footer class="bg-esspreso-dark text-white py-12">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid md:grid-cols-3 gap-8 mb-8">
                    <div>
                        <h3 class="text-2xl font-bold text-primary mb-4">☕ Kopi Tepi Pantai</h3>
                        <p class="text-gray-400">Membawa keindahan pantai dalam setiap tegukan kopi</p>
                    </div>
                    <div>
                        <h4 class="font-bold mb-4">Quick Links</h4>
                        <ul class="space-y-2 text-gray-400">
                            <li><a href="#home" class="hover:text-primary transition">Home</a></li>
                            <li><a href="#tentang" class="hover:text-primary transition">Tentang</a></li>
                            <li><a href="#produk" class="hover:text-primary transition">Produk</a></li>
                            <li><a href="#kontak" class="hover:text-primary transition">Kontak</a></li>
                        </ul>
                    </div>
                    <div>
                        <h4 class="font-bold mb-4">Ikuti Kami</h4>
                        <div class="flex gap-4">
                            <a href="#" class="text-primary hover:text-orange-400 transition">Facebook</a>
                            <a href="#" class="text-primary hover:text-orange-400 transition">Instagram</a>
                            <a href="#" class="text-primary hover:text-orange-400 transition">Twitter</a>
                        </div>
                    </div>
                </div>
                <hr class="border-gray-700 mb-8">
                <div class="text-center text-gray-400">
                    <p>&copy; 2026 Kopi Tepi Pantai. Semua hak cipta dilindungi.</p>
                </div>
            </div>
        </footer>
    </body>
</html>