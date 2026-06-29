<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EasyPark | Login</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<style>
    :root {
        --primary: #00BFFF;
        --accent: #004d61;
        --white: #ffffff;
    }

    * {
        margin: 0; padding: 0; box-sizing: border-box;
        font-family: 'Inter', 'Segoe UI', system-ui, sans-serif;
    }

    body {
        display: flex; justify-content: center; align-items: center; 
        min-height: 100vh;
        background: linear-gradient(135deg, #004d61 0%, #00BFFF 100%);
        background-attachment: fixed;
        overflow-x: hidden;
        position: relative;
        padding: 20px; /* Jarak selamat untuk mobile */
    }

    /* Dekorasi Latar Belakang */
    body::before, body::after {
        content: '';
        position: absolute;
        width: 300px; height: 300px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.08);
        z-index: 0;
    }
    body::before { top: -100px; left: -100px; }
    body::after { bottom: -100px; right: -100px; }

    .login-container {
        background: rgba(255, 255, 255, 0.12);
        backdrop-filter: blur(25px);
        -webkit-backdrop-filter: blur(25px);
        padding: 50px 40px;
        border-radius: 30px;
        box-shadow: 0 25px 50px rgba(0, 0, 0, 0.2);
        border: 1px solid rgba(255, 255, 255, 0.25);
        width: 100%;
        max-width: 440px;
        z-index: 1;
        position: relative;
    }

    h2 { 
        text-align: center; color: white; 
        font-size: 2.2rem; margin-bottom: 8px;
        font-weight: 800; letter-spacing: -1px;
    }
    
    .subtitle { 
        text-align: center; color: rgba(255,255,255,0.8);
        margin-bottom: 35px; font-size: 0.95rem; 
    }

    .input-group { margin-bottom: 25px; position: relative; }

    .input-group label {
        color: white; font-size: 0.8rem;
        font-weight: 600; text-transform: uppercase;
        margin-left: 5px; margin-bottom: 8px; display: block;
    }

    .input-group input {
        width: 100%;
        padding: 14px 18px;
        padding-right: 50px;
        border-radius: 12px;
        border: 1px solid rgba(255,255,255,0.2);
        background: rgba(255, 255, 255, 0.1);
        color: white;
        outline: none;
        font-size: 16px; /* Saiz ni elakkan auto-zoom pada iPhone */
        transition: 0.3s;
    }

    .input-group input:focus {
        background: rgba(255, 255, 255, 0.2);
        border-color: var(--white);
    }

    .toggle-password {
        position: absolute;
        right: 18px; bottom: 14px;
        color: white; cursor: pointer; opacity: 0.7;
    }

    .options {
        display: flex; justify-content: space-between;
        color: white; font-size: 0.85rem; margin-bottom: 30px;
    }

    .options label { display: flex; align-items: center; gap: 8px; cursor: pointer; }
    .options a { color: white; text-decoration: none; opacity: 0.8; }

    .login-btn {
        width: 100%; padding: 16px; border: none;
        border-radius: 15px; background: var(--white);
        color: var(--accent); font-weight: 800;
        cursor: pointer; transition: 0.3s;
        text-transform: uppercase;
    }

    .login-btn:hover { transform: translateY(-3px); background: #f8f8f8; }

    .register-link { text-align: center; margin-top: 25px; color: white; font-size: 0.9rem; }
    .register-link a { color: #f1c40f; font-weight: 700; text-decoration: none; }

    /* --- RESPONSIVE FIX --- */
    @media (max-width: 480px) {
        body {
            padding: 20px; /* Kekalkan padding sekeliling skrin */
        }
        .login-container {
            padding: 40px 25px; /* Kecilkan padding dalam kotak */
            border-radius: 25px; /* Kekalkan bucu bulat */
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.2);
        }
        h2 { font-size: 1.8rem; }
        .subtitle { font-size: 0.85rem; }
    }
</style>
</head>
<body>

<div class="login-container">
    <form method="POST" action="proses_login.php">
        <h2>EasyPark</h2>
        <p class="subtitle">Log Masuk Di Sini</p>

        <div class="input-group">
            <label>Username</label>
            <input type="text" name="username" placeholder="Enter username" required>
        </div>

        <div class="input-group">
            <label>Kata Laluan</label>
            <input type="password" name="password" id="password" placeholder="••••••••" required autocomplete="current-password">
            <i class="fa-solid fa-eye toggle-password" id="eye-icon"></i>
        </div>

        <div class="options">
            <label><input type="checkbox" name="remember"> Ingatkan saya</label>
            <a href="forgot_password.php">Lupa Kata Laluan?</a>
        </div>

        <button type="submit" class="login-btn">Log Masuk</button>

        <div class="register-link">
            Pengguna Baharu? <a href="register.php">Cipta Akaun</a>
        </div>
    </form>
</div>

<script>
    // JS dikekalkan tanpa gangguan struktur
    const passwordInput = document.getElementById("password");
    const eyeIcon = document.getElementById("eye-icon");

    eyeIcon.addEventListener("click", function () {
        if (passwordInput.type === "password") {
            passwordInput.type = "text";
            eyeIcon.classList.replace("fa-eye", "fa-eye-slash");
        } else {
            passwordInput.type = "password";
            eyeIcon.classList.replace("fa-eye-slash", "fa-eye");
        }
    });
</script>

<!--admin/1234-->

</body>
</html>