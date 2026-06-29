<?php
session_start();
// Jika user dah login, terus bawa ke dashboard
if (isset($_SESSION['user_id'])) {
    header("Location: user_home.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EasyPark | Smart Parking Solution</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --bg-dark: #001a21; 
            --bg-gradient: radial-gradient(circle at center, #004d61 0%, #001a21 100%);
            --card-bg: rgba(255, 255, 255, 0.06);
            --card-border: rgba(255, 255, 255, 0.1);
            --primary: #00D2FF; 
            --accent-gold: #f1c40f; 
            --text-main: #e2e8f0;
            --text-muted: #94a3b8;
            --white: #ffffff;
            --transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        * {
            margin: 0; padding: 0; box-sizing: border-box;
            font-family: 'Plus Jakarta Sans', sans-serif;
            scroll-behavior: smooth;
        }

        body {
            background: var(--bg-dark);
            background-image: var(--bg-gradient);
            background-attachment: fixed;
            color: var(--text-main);
            line-height: 1.6;
            overflow-x: hidden;
        }

        /* --- NAVIGATION --- */
        nav {
            height: 80px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 8%;
            background: rgba(0, 26, 33, 0.8);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
            border-bottom: 1px solid var(--card-border);
        }

        .logo {
            font-size: 1.5rem;
            font-weight: 800;
            color: var(--white);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 10px;
            text-transform: uppercase;
        }

        .logo i { color: var(--primary); }

        .btn-login {
            background: var(--white);
            color: var(--bg-dark) !important;
            padding: 12px 28px;
            border-radius: 12px;
            font-weight: 700;
            text-decoration: none;
            transition: var(--transition);
        }

        .btn-login:hover {
            background: var(--primary);
            box-shadow: 0 0 20px rgba(0, 210, 255, 0.5);
        }

        /* --- HERO SECTION (CENTERED) --- */
        .hero {
            padding: 180px 8% 100px;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center; /* Center mendatar */
            align-items: center;     /* Center menegak */
            text-align: center;
            position: relative;
        }

        .hero-content {
            max-width: 850px;
            z-index: 2;
        }

        .hero h1 {
            font-size: clamp(2.5rem, 6vw, 4.5rem);
            line-height: 1.1;
            font-weight: 800;
            margin-bottom: 20px;
            color: var(--white);
            letter-spacing: -2px;
        }

        .hero h1 span {
            color: var(--accent-gold);
            text-shadow: 0 0 20px rgba(241, 196, 15, 0.3);
        }

        .hero p {
            font-size: clamp(1rem, 2vw, 1.2rem);
            color: var(--text-muted);
            margin: 0 auto 40px;
            max-width: 650px;
            opacity: 0.9;
        }

        /* --- CTA BUTTONS --- */
        .cta-group {
            display: flex;
            justify-content: center;
            gap: 15px;
            flex-wrap: wrap;
        }

        .btn {
            padding: 18px 38px;
            border-radius: 50px;
            font-weight: 700;
            text-decoration: none;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            gap: 10px;
            text-transform: uppercase;
            font-size: 0.9rem;
        }

        .btn-main {
            background: var(--primary);
            color: var(--bg-dark);
            box-shadow: 0 10px 25px rgba(0, 210, 255, 0.3);
        }

        .btn-main:hover {
            transform: translateY(-5px);
            background: var(--white);
            box-shadow: 0 15px 35px rgba(0, 210, 255, 0.5);
        }

        .btn-outline {
            border: 1px solid var(--card-border);
            color: var(--white);
            background: rgba(255, 255, 255, 0.05);
        }

        .btn-outline:hover {
            background: var(--card-border);
            border-color: var(--primary);
        }

        /* --- HERO VISUAL (MOCKUP) --- */
        .hero-visual {
            margin-top: 60px;
            width: 100%;
            max-width: 900px;
            position: relative;
            animation: fadeInUp 1s ease-out;
        }

        .mockup-img {
            width: 100%;
            border-radius: 20px;
            border: 1px solid var(--card-border);
            box-shadow: 0 30px 60px rgba(0,0,0,0.5);
            background: var(--bg-dark);
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(40px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* --- FEATURES --- */
        .features { 
            padding: 100px 8%; 
            background: rgba(0,0,0,0.1);
        }

        .feature-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            margin-top: 50px;
        }

        .feature-card {
            background: var(--card-bg);
            border: 1px solid var(--card-border);
            padding: 40px;
            border-radius: 25px;
            transition: var(--transition);
        }

        .feature-card:hover {
            transform: translateY(-10px);
            border-color: var(--primary);
            background: var(--card-hover);
        }

        .icon-box {
            font-size: 2.5rem;
            color: var(--primary);
            margin-bottom: 20px;
        }

        /* --- FOOTER --- */
        footer {
            padding: 60px 8%;
            text-align: center;
            border-top: 1px solid var(--card-border);
        }
    </style>
</head>
<body>

    <nav>
        <a href="#" class="logo"><i class="fas fa-parking"></i> EasyPark</a>
        <div class="nav-links">
            <a href="login.php" class="btn-login">Login</a>
        </div>
    </nav>

    <section class="hero">
        <div class="hero-content">
            <h1>Parking Made <br><span>Smarter & Faster</span></h1>
            <p>Sistem pengurusan parkir digital yang direka khas untuk Kolej Vokasional. Pantau aktiviti, urus e-wallet, dan imbas QR dalam satu platform moden.</p>
            
            <div class="cta-group">
                <a href="register.php" class="btn btn-main">
                    Mula Sekarang <i class="fas fa-rocket"></i>
                </a>
                <a href="#features" class="btn btn-outline">Ketahui Lanjut</a>
            </div>
        </div>

        <div class="hero-visual">
            <img src="car-stock-photo.jpg" alt="EasyPark Dashboard" class="mockup-img">
        </div>
    </section>

    <section id="features" class="features">
        <h2 style="text-align:center; font-size: 2.5rem; font-weight: 800;">Kenapa Pilih Kami?</h2>
        
        <div class="feature-grid">
            <div class="feature-card">
                <div class="icon-box"><i class="fas fa-qrcode"></i></div>
                <h3>QR Entry System</h3>
                <p>Proses keluar masuk tanpa tiket fizikal. Hanya imbas kod QR unik anda di terminal.</p>
            </div>

            <div class="feature-card">
                <div class="icon-box"><i class="fas fa-wallet"></i></div>
                <h3>Digital Wallet</h3>
                <p>Tambah nilai kredit secara atas talian dan bayar yuran parkir secara automatik.</p>
            </div>

            <div class="feature-card">
                <div class="icon-box"><i class="fas fa-shield-alt"></i></div>
                <h3>Secure</h3>
                <p>Keselamatan data pengguna diutamakan dengan penyulitan (encryption) token 20-aksara.</p>
            </div>
        </div>
    </section>

    <footer>
        <p style="opacity: 0.6;">&copy; 2026 EasyPark Smart System.</p>
    </footer>

</body>
</html>