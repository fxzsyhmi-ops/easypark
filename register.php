<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EasyPark | Register</title>

<style>
    :root {
        --primary: #00BFFF;
        --accent: #004d61;
        --white: #ffffff;
        --yellow: #f1c40f;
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
        padding: 20px;
    }

    /* Dekorasi Latar Belakang */
    body::before, body::after {
        content: '';
        position: absolute;
        width: 350px; height: 350px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.08);
        z-index: 0;
    }
    body::before { top: -100px; left: -100px; }
    body::after { bottom: -100px; right: -100px; }

    .register-container {
        background: rgba(255, 255, 255, 0.12);
        backdrop-filter: blur(25px);
        -webkit-backdrop-filter: blur(25px);
        padding: 40px;
        border-radius: 30px;
        width: 100%;
        max-width: 500px; /* Kecilkan sikit sebab input dah kurang */
        border: 1px solid rgba(255, 255, 255, 0.25);
        box-shadow: 0 25px 50px rgba(0, 0, 0, 0.2);
        z-index: 1;
        position: relative;
    }

    h2 {
        color: white;
        text-align: center;
        font-size: 2.2rem;
        font-weight: 800;
        letter-spacing: -1px;
        margin-bottom: 8px;
    }

    .subtitle {
        color: rgba(255, 255, 255, 0.8);
        text-align: center;
        font-size: 0.95rem;
        margin-bottom: 30px;
    }

    .form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }

    .input-group {
        margin-bottom: 5px;
        position: relative;
    }

    .full-width {
        grid-column: span 2;
    }

    .input-group label {
        color: white;
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        margin-left: 5px;
        margin-bottom: 8px;
        display: block;
        opacity: 0.9;
    }

    .input-group input {
        width: 100%;
        padding: 12px 15px;
        border-radius: 12px;
        border: 1px solid rgba(255, 255, 255, 0.2);
        background: rgba(255, 255, 255, 0.1);
        color: white;
        outline: none;
        font-size: 1rem;
        transition: 0.3s;
    }

    .input-group input:focus {
        background: rgba(255, 255, 255, 0.2);
        border-color: white;
    }

    .register-btn {
        width: 100%;
        padding: 16px;
        margin-top: 25px;
        border: none;
        border-radius: 15px;
        background: white;
        color: var(--accent);
        font-weight: 800;
        font-size: 1rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        cursor: pointer;
        transition: 0.3s;
    }

    .register-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.15);
        background: #f8f8f8;
    }

    .back-link {
        display: inline-block;
        margin-top: 25px;
        color: white;
        text-decoration: none;
        font-size: 0.9rem;
        opacity: 0.8;
        transition: 0.3s;
    }

    .back-link:hover {
        opacity: 1;
        color: var(--yellow);
    }

    @media (max-width: 600px) {
        .form-grid {
            grid-template-columns: 1fr;
        }
        .full-width {
            grid-column: span 1;
        }
    }
</style>
</head>

<body>

<div class="register-container">
    <form method="POST" action="proses_register.php">
        <h2>EasyPark</h2>
        <p class="subtitle">Cipta akaun anda di sini</p>

        <div class="form-grid">
            <div class="input-group full-width">
                <label>Nama Penuh</label>
                <input type="text" name="name" placeholder="Masukkan nama penuh anda" required>
            </div>

            <div class="input-group full-width">
                <label>E-Mel</label>
                <input type="email" name="email" placeholder="name@example.com" required>
            </div>

            <div class="input-group">
                <label>Username</label>
                <input type="text" name="username" placeholder="johndoe123" required>
            </div>

            <div class="input-group">
                <label>No. Telefon</label>
                <input type="text" name="phone_no" placeholder="012-3456789" required>
            </div>

            <div class="input-group">
                <label>Kata Laluan</label>
                <input type="password" id="password" name="password" placeholder="••••••••" required>
            </div>

            <div class="input-group">
                <label>Sahkan Kata Laluan</label>
                <input type="password" id="confirm_password" name="confirm_password" placeholder="••••••••" required>
            </div>
        </div>

        <button type="submit" class="register-btn">Cipta Akaun</button>

        <center>
            <a href="login.php" class="back-link">← Sudah mempunyai akaun? Log Masuk</a>
        </center>
    </form>
</div>

<script>
    document.querySelector("form").addEventListener("submit", function(e){
        let p1 = document.getElementById("password").value;
        let p2 = document.getElementById("confirm_password").value;

        if(p1 !== p2){
            e.preventDefault();
            alert("Password tidak sama!");
        }
    });
</script>

</body>
</html>