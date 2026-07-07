<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BIODATA</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: linear-gradient(135deg, rgb(0, 123, 255), rgb(0, 200, 150));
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

        /* Hamburger (mobile) */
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

        /* Mobile nav open state */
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
            max-width: 500px;
            width: 100%;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.2);
            color: white;
        }

        h1 {
            font-size: 1.8rem;
            font-weight: 800;
            letter-spacing: 1px;
            margin-bottom: 6px;
            text-shadow: 0 2px 6px rgba(0,0,0,0.2);
        }

        h3 {
            font-size: 1rem;
            font-weight: 600;
            opacity: 0.9;
            margin-bottom: 16px;
        }

        .welcome {
            font-size: 1.4rem;
            font-weight: 700;
            margin: 16px 0;
            text-shadow: 0 2px 4px rgba(0,0,0,0.15);
        }

        .photo {
            margin: 20px auto;
        }

        .photo img {
            width: 160px;
            height: 200px;
            border-radius: 16px;
            object-fit: cover;
            border: 4px solid rgba(255, 255, 255, 0.7);
            box-shadow: 0 4px 16px rgba(0,0,0,0.25);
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
            padding: 7px 0;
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

        .salam {
            font-size: 0.95rem;
            line-height: 1.8;
            margin: 16px 0;
            opacity: 0.95;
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
        <a href="#" class="nav-brand">🏠 GongSIpacai</a>

        <ul class="nav-links" id="navLinks">
            <li><a href="#" class="active">Beranda</a></li>
            <li><a href="#biodata">Biodata</a></li>
            <li><a href="{{ route('login') }}">Siakad</a></li>
            <li><a href="{{ route('transaksi.index') }}">Transaksi</a></li>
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
            <h1>🏠 Halaman Utama</h1>
            <h3>GongSIpacai SiManiGa</h3>

            <p class="welcome">🎉 Selamat Datang!!!</p>

            <h3>Perkenalkan:</h3>

            <div class="biodata" id="biodata">
                <p><span class="label">👤 Nama</span> <span>Muhammad Syahid Fadhilah</span></p>
                <p><span class="label">🎓 NIM</span> <span>2455201110014</span></p>
                <p><span class="label">🎂 Umur</span> <span>15 Tahun</span></p>
                <p><span class="label">⚖️ Berat Badan</span> <span>45 Kg</span></p>
                <p><span class="label">📏 Tinggi Badan</span> <span>198 Cm</span></p>
                <p><span class="label">👨‍🏫 Status</span> <span>Mahasiswa UMBJM</span></p>
            </div>

            <div class="photo">
                <img src="1.jpeg" alt="Foto Syahid">
            </div>

            <p class="salam">Salam Kenal Dan Salam Santun untuk kalian <b>Semua</b> 🙏</p>
            <p class="salam">Kami Senang Anda Tiba disini dan menikmati <i>kesenangan anda 🫠🫠🫠</i></p>

            <a href="./halaman-2" class="btn">Klik →</a>
        </div>
    </main>

    <script>
        const hamburger = document.getElementById('hamburger');
        const navLinks = document.getElementById('navLinks');

        hamburger.addEventListener('click', () => {
            navLinks.classList.toggle('open');
        });

        // Tutup menu saat link diklik (mobile)
        navLinks.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', () => {
                navLinks.classList.remove('open');
            });
        });
    </script>

</body>
</html>