<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WANGLIN</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: linear-gradient(135deg, #007bff, #00c896);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            font-family: 'Segoe UI', sans-serif;
        }

        /* ===== NAVBAR ===== */
        nav {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.3);
            padding: 0 30px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 60px;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .nav-brand {
            color: white;
            font-size: 1.1rem;
            font-weight: 800;
            letter-spacing: 1px;
            text-decoration: none;
        }

        .nav-links {
            display: flex;
            gap: 6px;
            list-style: none;
        }

        .nav-links a {
            color: rgba(255, 255, 255, 0.85);
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 600;
            padding: 7px 16px;
            border-radius: 50px;
            transition: all 0.3s ease;
        }

        .nav-links a:hover,
        .nav-links a.active {
            background: rgba(255, 255, 255, 0.25);
            color: white;
        }

        .hamburger {
            display: none;
            flex-direction: column;
            gap: 5px;
            cursor: pointer;
            background: none;
            border: none;
            padding: 4px;
        }

        .hamburger span {
            display: block;
            width: 24px;
            height: 2px;
            background: white;
            border-radius: 2px;
            transition: all 0.3s ease;
        }

        .nav-links.open {
            display: flex;
        }

        @media (max-width: 600px) {
            .nav-links {
                display: none;
                flex-direction: column;
                position: absolute;
                top: 60px;
                left: 0;
                right: 0;
                background: rgba(0, 100, 220, 0.95);
                backdrop-filter: blur(12px);
                padding: 12px 16px;
                border-bottom: 1px solid rgba(255,255,255,0.2);
                gap: 4px;
            }

            .nav-links a {
                display: block;
                padding: 10px 16px;
            }

            .hamburger {
                display: flex;
            }
        }

        /* ===== MAIN CONTENT ===== */
        main {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 40px 20px;
        }

        .card {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 24px;
            padding: 40px 50px;
            text-align: center;
            max-width: 480px;
            width: 100%;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.2);
            color: white;
        }

        h1 {
            font-size: 1.6rem;
            font-weight: 800;
            letter-spacing: 1px;
            margin-bottom: 20px;
            text-shadow: 0 2px 6px rgba(0,0,0,0.2);
        }

        .welcome-text {
            font-size: 0.95rem;
            line-height: 1.7;
            margin-bottom: 16px;
            opacity: 0.95;
        }

        .photo {
            margin: 20px auto;
            display: inline-block;
            padding: 8px;
            background: rgba(255, 255, 255, 0.2);
            border: 3px solid rgba(255, 255, 255, 0.7);
            border-radius: 16px;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.3),
                        inset 0 0 10px rgba(255, 255, 255, 0.1);
        }

        .photo img {
            width: 160px;
            height: 200px;
            border-radius: 10px;
            object-fit: cover;
            display: block;
        }

        .biodata {
            background: rgba(255, 255, 255, 0.2);
            border-radius: 16px;
            padding: 20px 24px;
            margin: 20px 0;
            text-align: left;
        }

        .biodata p {
            font-size: 0.95rem;
            padding: 6px 0;
            border-bottom: 1px solid rgba(255,255,255,0.2);
            display: flex;
            justify-content: space-between;
        }

        .biodata p:last-child {
            border-bottom: none;
        }

        .biodata span.label {
            font-weight: 700;
            opacity: 0.85;
        }

        .btn {
            display: inline-block;
            margin-top: 24px;
            padding: 12px 36px;
            background: white;
            color: #007bff;
            font-weight: 700;
            font-size: 1rem;
            border-radius: 50px;
            text-decoration: none;
            box-shadow: 0 4px 14px rgba(0,0,0,0.2);
            transition: all 0.3s ease;
        }

        .btn:hover {
            background: #007bff;
            color: white;
            transform: translateY(-2px);
        }
    </style>
</head>
<body>

    <!-- NAVIGASI -->
    <nav>
        <a href="halaman-satu" class="nav-brand">🏠 GongSIpacai</a>

        <ul class="nav-links" id="navLinks">
            <li><a href="halaman-satu">Beranda</a></li>
            <li><a href="halaman-satu#biodata">Biodata</a></li>
            <li><a href="#" class="active">Halaman 2</a></li>
            <li><a href="#kontak">Kontak</a></li>
        </ul>

        <button class="hamburger" id="hamburger" aria-label="Buka menu">
            <span></span>
            <span></span>
            <span></span>
        </button>
    </nav>

    <!-- KONTEN UTAMA -->
    <main>
        <div class="card">
            <h1>🌟 SELAMAT DATANG WAHAI PERMISA</h1>

            <p class="welcome-text">
                Selamat Datang Teman-Teman Sekalian yang saya cintai dan saya sayangi 💙
            </p>

            <p class="welcome-text">
                Perkenalkan Nama Saya <b>Jamal Afraezi</b> biasa dipanggil <b>RAJA</b> 👑
            </p>

            <div class="photo">
                <img src="image.png" alt="Foto Jamal">
            </div>

            <div class="biodata">
                <p><span class="label">👤 NAMA</span> <span>Jamal Afraezi</span></p>
                <p><span class="label">🎂 UMUR</span> <span>19 Tahun</span></p>
                <p><span class="label">📏 TINGGI</span> <span>200 CM</span></p>
                <p><span class="label">⚖️ BERAT</span> <span>60 KG</span></p>
            </div>

            <a href="halaman-satu" class="btn">← Kembali</a>
        </div>
    </main>

    <script>
        const hamburger = document.getElementById('hamburger');
        const navLinks = document.getElementById('navLinks');

        hamburger.addEventListener('click', () => {
            navLinks.classList.toggle('open');
        });

        navLinks.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', () => {
                navLinks.classList.remove('open');
            });
        });
    </script>

</body>
</html>