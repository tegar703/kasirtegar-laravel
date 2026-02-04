<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Loka Coffee Space - Ruang Dunia Kecil</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;1,400&family=Plus+Jakarta+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">

    <!-- Icons -->
    <link rel="stylesheet" href="{{ asset('sneat/vendor/fonts/boxicons.css') }}" />

    <style>
        :root {
            --bg-dark: #1E120D;      /* Very Dark Coffee */
            --bg-card: #2B1E19;      /* Dark Brown Card */
            --primary: #D7CCC8;      /* Light Beige text */
            --accent: #A1887F;       /* Accent Brown */
            --gold: #D4AF37;         /* Gold/Bronze for icons/buttons */
            --text-light: #F5F5F5;
            --text-muted: #9E9E9E;
        }

        html { scroll-behavior: smooth; }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-dark);
            color: var(--text-light);
            line-height: 1.6;
        }

        h1, h2, h3, .serif {
            font-family: 'Playfair Display', serif;
        }

        /* Navbar */
        .navbar {
            display: flex; justify-content: space-between; align-items: center;
            padding: 1.5rem 3rem;
            position: fixed; top: 0; left: 0; right: 0; z-index: 1000;
            background: linear-gradient(to bottom, rgba(30,18,13,0.95), transparent);
            backdrop-filter: blur(10px);
            transition: 0.3s;
        }
        .navbar.scrolled {
            padding: 1rem 3rem;
            background: rgba(30,18,13,1); box-shadow: 0 4px 20px rgba(0,0,0,0.3);
        }
        .brand {
            font-size: 1.5rem; font-weight: 700; color: var(--gold);
            display: flex; align-items: center; gap: 0.5rem;
            text-decoration: none;
        }
        .nav-links {
            display: flex; gap: 2rem;
        }
        .nav-links a {
            color: var(--text-light); text-decoration: none; font-size: 0.95rem; font-weight: 500;
            transition: color 0.3s;
        }
        .nav-links a:hover { color: var(--gold); }

        .btn-order {
            background-color: var(--gold); color: #000;
            padding: 0.6rem 1.5rem; border-radius: 4px;
            text-decoration: none; font-weight: 600;
            transition: 0.3s;
        }
        .btn-order:hover { transform: translateY(-2px); box-shadow: 0 5px 15px rgba(212,175,55,0.3); }

        /* Hero Section */
        .hero {
            min-height: 100vh;
            display: flex; align-items: center;
            padding: 0 3rem;
            background:
                linear-gradient(to right, var(--bg-dark) 40%, transparent 80%),
                url('{{ asset('images/admin-kasir.png') }}'); /* Replace with actual path or placeholder */
            background-size: cover;
            background-position: center;
            position: relative;
        }
        .hero-content { max-width: 650px; z-index: 10; padding-top: 4rem; }
        .hero h1 {
            font-size: 4.5rem; line-height: 1.1; margin-bottom: 1.5rem;
            color: #fff;
        }
        .hero p {
            font-size: 1.1rem; color: var(--text-muted); margin-bottom: 2.5rem;
            max-width: 500px;
        }
        .btn-main {
            background: var(--gold); color: #1a100c;
            padding: 1rem 2.5rem; border-radius: 8px; font-weight: 600;
            text-decoration: none; display: inline-flex; align-items: center; gap: 0.5rem;
            transition: 0.3s;
        }
        .btn-main:hover { transform: translateX(5px); }

        /* Sections */
        section { padding: 6rem 3rem; }
        .section-header { text-align: center; margin-bottom: 4rem; }
        .section-header h2 { font-size: 3rem; margin-bottom: 1rem; }
        .section-header .subtitle { color: var(--gold); text-transform: uppercase; letter-spacing: 2px; font-size: 0.8rem; font-weight: 600; }

        /* About */
        .about-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 4rem; align-items: center; max-width: 1200px; margin: 0 auto; }
        .about-img { border-radius: 20px; width: 100%; box-shadow: 0 20px 40px rgba(0,0,0,0.5); }
        .stat-item h3 { font-size: 2.5rem; color: var(--gold); margin-bottom: 0.2rem; }
        .stat-item p { color: var(--text-muted); font-size: 0.9rem; }

        /* Products Card */
        .products-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 2rem; max-width: 1200px; margin: 0 auto; }
        .product-card {
            background: var(--bg-card); padding: 1.5rem; border-radius: 20px;
            border: 1px solid rgba(255,255,255,0.05); transition: 0.3s;
        }
        .product-card:hover { border-color: var(--gold); transform: translateY(-10px); }
        .product-img { width: 100%; height: 220px; object-fit: cover; border-radius: 15px; margin-bottom: 1.5rem; }
        .product-price { color: var(--gold); font-weight: 700; font-size: 1.1rem; }

        /* Contact */
        .contact-container {
            display: grid; grid-template-columns: 1fr 1.5fr; gap: 3rem;
            max-width: 1100px; margin: 0 auto;
            background: var(--bg-card); padding: 3rem; border-radius: 30px;
        }
        .info-card { display: flex; align-items: flex-start; gap: 1rem; margin-bottom: 2rem; }
        .info-icon { background: rgba(212,175,55,0.1); color: var(--gold); padding: 10px; border-radius: 10px; font-size: 1.5rem; }

        .contact-form input, .contact-form textarea {
            width: 100%; background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1);
            padding: 1rem; border-radius: 10px; color: #fff; margin-bottom: 1rem; outline: none;
        }
        .contact-form input:focus { border-color: var(--gold); }

        /* Footer */
        footer { padding: 4rem 3rem 2rem; background: #140b08; border-top: 1px solid rgba(255,255,255,0.05); }
        .footer-content { display: grid; grid-template-columns: 2fr 1fr 1fr 1fr; gap: 2rem; max-width: 1200px; margin: 0 auto; }
        .footer-logo { font-size: 1.5rem; font-weight: 700; color: var(--gold); margin-bottom: 1rem; display: block; text-decoration: none; }
        .footer-links h4 { margin-bottom: 1.5rem; color: #fff; }
        .footer-links a { display: block; color: var(--text-muted); text-decoration: none; margin-bottom: 0.8rem; transition: 0.3s; }
        .footer-links a:hover { color: var(--gold); transform: translateX(5px); }

        @media (max-width: 991px) {
            .hero h1 { font-size: 3rem; }
            .about-grid, .contact-container, .footer-content { grid-template-columns: 1fr; }
            .navbar { padding: 1rem; }
            .nav-links { display: none; }
        }
    </style>
</head>
<body>

    <nav class="navbar" id="mainNav">
        <a href="#home" class="brand"><i class='bx bxs-coffee-bean'></i> Loka Coffee Space</a>
        <div class="nav-links">
            <a href="#home">Home</a>
            <a href="#about">About</a>
            <a href="#products">Our Product</a>
            <a href="#contact">Contact Us</a>
        </div>
        <div style="display: flex; align-items: center; gap: 1rem;">
             <form action="{{ route('logout') }}" method="POST" style="margin:0;">
                @csrf
                <button type="submit" style="background:none; border:none; color: var(--text-muted); cursor:pointer; font-size: 0.9rem;">
                    Keluar
                </button>
             </form>
             <a href="{{ route('user.menu') }}" class="btn-order">Menu Pesan</a>
        </div>
    </nav>

    <!-- Home Section -->
    <header class="hero" id="home">
        <div class="hero-content">
            <h1 class="serif">Menciptakan Momen di Setiap Cangkir</h1>
            <p>
                Loka Coffee Space adalah "Ruang Dunia Kecil" tempat berkurangnya kebisingan dunia dan bermulanya cerita hangat bersama kopi pilihan terbaik.
            </p>
            <div style="display: flex; gap: 1.5rem;">
                <a href="{{ route('user.menu') }}" class="btn-main">
                    Mulai Pesan <i class='bx bx-right-arrow-alt'></i>
                </a>
                <a href="#about" style="color: #fff; text-decoration: none; display: flex; align-items: center; gap: 0.5rem; font-weight: 500;">
                    Pelajari Sejarah Kami
                </a>
            </div>
        </div>
    </header>

    <!-- About Section -->
    <section id="about">
        <div class="about-grid">
            <div style="position: relative;">
                <img src="{{ asset('images/interior.jpg') }}" class="about-img" alt="Loka Cafe Interior">
                <div style="position: absolute; bottom: -20px; right: -20px; background: var(--gold); color: #000; padding: 2rem; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.3);">
                    <h3 class="serif" style="font-size: 2rem; margin: 0;">Est. 2026</h3>
                    <p style="font-weight: 600; font-size: 0.9rem;">Racikan Berkualitas Tinggi</p>
                </div>
            </div>
            <div>
                <span class="subtitle">Cerita Kami</span>
                <h2 class="serif">Lebih dari Sekedar Kedai Kopi</h2>
                <p style="color: var(--text-muted); margin-bottom: 1.5rem;">
                    Loka diambil dari bahasa Sanskerta yang berarti "Dunia" atau "Ruang". Kami hadir sebagai ruang jeda di tengah kesibukan harian Anda, menyajikan biji kopi pilihan dari petani lokal yang dipanggang dengan teknik modern.
                </p>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; margin-top: 2rem;">
                    <div class="stat-item">
                        <h3>100%</h3>
                        <p>Kopi Arabica & Robusta Pilihan</p>
                    </div>
                    <div class="stat-item">
                        <h3>15+</h3>
                        <p>Varian Minuman Autentik</p>
                    </div>
                    <div class="stat-item">
                        <h3>5k+</h3>
                        <p>Penikmat Kopi Setia</p>
                    </div>
                    <div class="stat-item">
                        <h3>1</h3>
                        <p>Filosofi: Ruang Dunia Kecil</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Products Section -->
    <section id="products" style="background: #140b08;">
        <div class="section-header">
            <span class="subtitle">Menu Terfavorit</span>
            <h2 class="serif">Rekomendasi Loka</h2>
        </div>

        <div class="products-grid">
            @foreach($featured as $item)
            <div class="product-card">
                @if($item->gambar)
                    <img src="{{ asset('storage/barang/' . $item->gambar) }}" class="product-img" alt="{{ $item->nama }}">
                @else
                    <div class="product-img" style="display: flex; align-items: center; justify-content: center; background: rgba(255,255,255,0.05);">
                        <i class='bx bxs-coffee' style="font-size: 4rem; color: var(--accent);"></i>
                    </div>
                @endif
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.5rem;">
                    <h3 class="serif" style="font-size: 1.4rem;">{{ $item->nama }}</h3>
                    <span class="product-price">Rp {{ number_format($item->harga, 0, ',', '.') }}</span>
                </div>
                <p style="color: var(--text-muted); font-size: 0.85rem; margin-bottom: 1.5rem; height: 3rem; overflow: hidden;">
                    {{ $item->deskripsi ?? 'Nikmati racikan istimewa khas Loka Coffee Space yang menenangkan jiwa.' }}
                </p>
                <a href="{{ route('user.menu') }}" class="btn-main" style="width: 100%; justify-content: center; padding: 0.8rem;">
                    Pesan Sekarang
                </a>
            </div>
            @endforeach
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact">
        <div class="section-header">
            <span class="subtitle">Hubungi Kami</span>
            <h2 class="serif">Mari Bertegur Sapa</h2>
        </div>

        <div class="contact-container" style="grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));">
            <div class="info-card">
                <div class="info-icon"><i class='bx bx-map'></i></div>
                <div>
                    <h4 style="margin-bottom: 0.3rem;">Lokasi</h4>
                    <p style="color: var(--text-muted); font-size: 0.9rem;">Jl. Kopi No. 123, Indonesia</p>
                </div>
            </div>
            <div class="info-card">
                <div class="info-icon"><i class='bx bx-time'></i></div>
                <div>
                    <h4 style="margin-bottom: 0.3rem;">Jam Buka</h4>
                    <p style="color: var(--text-muted); font-size: 0.9rem;">Senin - Minggu<br>08:00 - 23:00 WIB</p>
                </div>
            </div>
            <div class="info-card">
                <div class="info-icon"><i class='bx bxl-instagram'></i></div>
                <div>
                    <h4 style="margin-bottom: 0.3rem;">Instagram</h4>
                    <p style="color: var(--text-muted); font-size: 0.9rem;">@lokacoffee.space</p>
                </div>
            </div>
            <div class="info-card">
                <div class="info-icon"><i class='bx bxl-whatsapp'></i></div>
                <div>
                    <h4 style="margin-bottom: 0.3rem;">WhatsApp / No. HP</h4>
                    <p style="color: var(--text-muted); font-size: 0.9rem;">+62 812-3456-7890</p>
                </div>
            </div>
        </div>
    </section>

    <footer>
        <div class="footer-content">
            <div>
                <a href="#" class="footer-logo">Loka Coffee Space</a>
                <p style="color: var(--text-muted); font-size: 0.9rem; max-width: 250px;">
                    Ruang dunia kecil untuk menikmati setiap detak waktu bersama cangkir kopi terbaik.
                </p>
                <div style="display: flex; gap: 1rem; margin-top: 1.5rem;">
                    <a href="#" style="color: var(--gold); font-size: 1.5rem;"><i class='bx bxl-instagram-alt'></i></a>
                    <a href="#" style="color: var(--gold); font-size: 1.5rem;"><i class='bx bxl-facebook-circle'></i></a>
                    <a href="#" style="color: var(--gold); font-size: 1.5rem;"><i class='bx bxl-whatsapp'></i></a>
                </div>
            </div>
            <div class="footer-links">
                <h4>Navigasi</h4>
                <a href="#home">Home</a>
                <a href="#about">About</a>
                <a href="#products">Product</a>
                <a href="#contact">Contact</a>
            </div>
            <div class="footer-links">
                <h4>Layanan</h4>
                <a href="{{ route('user.menu') }}">Reservasi</a>
                <a href="{{ route('user.menu') }}">Pesan Delivery</a>
                <a href="{{ route('user.menu') }}">Menu Offline</a>
            </div>
            <div class="footer-links">
                <h4>Legal</h4>
                <a href="#">Privasi</a>
                <a href="#">Syarat & Ketentuan</a>
            </div>
        </div>
        <div style="text-align: center; margin-top: 4rem; padding-top: 2rem; border-top: 1px solid rgba(255,255,255,0.05); color: var(--text-muted); font-size: 0.85rem;">
            &copy; {{ date('Y') }} Loka Coffee Space. Seluruh Hak Cipta Dilindungi. UKK/TA Project.
        </div>
    </footer>

    <script>
        // Navbar scroll effect
        window.addEventListener('scroll', function() {
            const nav = document.getElementById('mainNav');
            if (window.scrollY > 50) {
                nav.classList.add('scrolled');
            } else {
                nav.classList.remove('scrolled');
            }
        });
    </script>
</body>
</html>
