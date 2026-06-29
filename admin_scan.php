<?php
session_start();
include "config.php";

// Pastikan hanya admin boleh akses
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EasyPark Admin | Terminal Scanner</title>

    <script src="https://unpkg.com/html5-qrcode"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            /* Light Theme Palette */
            --primary: #2563eb;
            --bg-main: #f8fafc;
            --card-bg: #ffffff;
            --text-main: #1e293b;
            --text-muted: #64748b;
            --border: #e2e8f0;
            --error-red: #ef4444;
            --success: #10b981;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Inter', 'Segoe UI', sans-serif; }

        body {
            min-height: 100vh;
            background: var(--bg-main);
            color: var(--text-main);
            display: flex; flex-direction: column; align-items: center;
        }

        /* --- NAVBAR LIGHT --- */
        .navbar {
            width: 100%; background: #ffffff;
            padding: 18px 6%; display: flex; justify-content: space-between; align-items: center;
            border-bottom: 1px solid var(--border); position: sticky; top: 0; z-index: 1001;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .nav-brand { font-weight: 800; font-size: 1.2rem; color: var(--primary); letter-spacing: 1px; }
        .back-btn { 
            text-decoration: none; color: var(--text-main); background: var(--bg-main); 
            padding: 10px 20px; border-radius: 12px; border: 1px solid var(--border); 
            font-size: 0.9rem; font-weight: 600; transition: 0.3s;
        }
        .back-btn:hover { background: var(--primary); color: #fff; border-color: var(--primary); }

        .container { width: 100%; max-width: 500px; padding: 40px 20px; }

        .box {
            background: var(--card-bg);
            padding: 40px 30px; border-radius: 30px; border: 1px solid var(--border);
            text-align: center; box-shadow: 0 10px 25px rgba(0,0,0,0.05);
        }

        /* --- TABS LIGHT --- */
        .tabs { display: flex; gap: 5px; margin-bottom: 25px; background: #f1f5f9; padding: 6px; border-radius: 18px; }
        .tab-btn { 
            flex: 1; padding: 12px; border: none; background: transparent; 
            color: var(--text-muted); font-weight: 700; border-radius: 14px; 
            cursor: pointer; transition: 0.3s; 
        }
        .tab-btn.active { background: #ffffff; color: var(--primary); box-shadow: 0 4px 6px rgba(0,0,0,0.05); }

        #reader { 
            width: 100%; border-radius: 20px; overflow: hidden; 
            background: #f1f5f9; border: 2px solid var(--border); 
        }

        /* Scan Box Overlay Customization */
        #reader__scan_region { background: #fff !important; }

        .upload-area {
            display: flex; flex-direction: column; align-items: center; justify-content: center;
            border: 2px dashed var(--primary); background: rgba(37, 99, 235, 0.03);
            padding: 50px 20px; border-radius: 20px; cursor: pointer; transition: 0.3s;
        }
        .upload-area:hover { background: rgba(37, 99, 235, 0.07); }

        #error-msg { 
            margin-top: 20px; background: #fef2f2; color: var(--error-red); 
            padding: 15px; border-radius: 12px; border: 1px solid #fee2e2; 
            display: none; font-weight: 600; font-size: 0.9rem;
        }

        /* Loading Overlay Light */
        #loading {
            display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(255,255,255,0.9); backdrop-filter: blur(8px);
            z-index: 9999; justify-content: center; align-items: center; flex-direction: column;
        }
        .spinner { 
            width: 50px; height: 50px; border: 5px solid #e2e8f0; 
            border-top: 5px solid var(--primary); border-radius: 50%; 
            animation: spin 1s linear infinite; 
        }
        @keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }

        .section { display: none; }
        .section.active { display: block; }
        
        h2 { font-size: 1.5rem; color: var(--text-main); font-weight: 800; }
        p { color: var(--text-muted); }
    </style>
</head>
<body>

<div id="loading">
    <div class="spinner"></div>
    <p style="margin-top: 15px; font-weight: 800; color: var(--primary); letter-spacing: 0.5px;">PROSES DATA...</p>
</div>

<nav class="navbar">
    <div class="nav-brand"><i class="fas fa-qrcode"></i> TERMINAL SCANNER</div>
    <a href="admin_home.php" class="back-btn"><i class="fas fa-chevron-left"></i> Kembali</a>
</nav>

<div class="container">
    <div class="box">
        <h2 style="margin-bottom: 10px;">Imbas QR Ahli</h2>
        <p style="font-size: 0.85rem; margin-bottom: 25px;">Sila halakan kod QR pengguna ke kamera sistem.</p>

        <div class="tabs">
            <button class="tab-btn active" id="btn-camera" onclick="switchTab('camera')">Kamera</button>
            <button class="tab-btn" id="id-btn-file" onclick="switchTab('file')">Muat Naik</button>
        </div>

        <div id="cameraSection" class="section active">
            <div id="reader"></div>
        </div>

        <div id="fileSection" class="section">
            <label class="upload-area">
                <i class="fas fa-image" style="font-size: 2.5rem; color: var(--primary); margin-bottom: 15px;"></i>
                <span style="font-weight: 700; color: var(--text-main);">Klik untuk pilih Gambar QR</span>
                <input type="file" id="fileInput" accept="image/*" hidden>
            </label>
        </div>

        <div id="error-msg"></div>
    </div>
</div>

<audio id="beep" src="https://www.soundjay.com/buttons/beep-07.mp3" preload="auto"></audio>

<script>
let scanner = new Html5Qrcode("reader");
let isScanning = false;

const UI_PAGE = "result.php"; 

function switchTab(type) {
    document.getElementById("btn-camera").classList.toggle("active", type === "camera");
    document.getElementById("id-btn-file").classList.toggle("active", type === "file");
    document.getElementById("cameraSection").classList.toggle("active", type === "camera");
    document.getElementById("fileSection").classList.toggle("active", type === "file");
    hideError();
    if (type === "camera") {
        startCamera();
    } else {
        stopCamera();
    }
}

function handleSuccess(decodedText) {
    document.getElementById("beep").play();
    document.getElementById("loading").style.display = "flex";
    
    setTimeout(() => {
        window.location.href = `${UI_PAGE}?code=${encodeURIComponent(decodedText)}`;
    }, 500);
}

function startCamera() {
    if (isScanning) return;
    Html5Qrcode.getCameras().then(cameras => {
        if (cameras && cameras.length > 0) {
            scanner.start(
                { facingMode: "environment" },
                { fps: 15, qrbox: { width: 250, height: 250 } },
                (decodedText) => {
                    isScanning = false;
                    scanner.stop().then(() => handleSuccess(decodedText));
                }
            ).then(() => isScanning = true)
             .catch(err => showError("Gagal akses kamera. Sila pastikan kebenaran diberikan."));
        }
    });
}

function stopCamera() {
    if (isScanning) {
        scanner.stop().then(() => {
            isScanning = false;
        }).catch(err => console.error(err));
    }
}

function showError(msg) {
    let err = document.getElementById("error-msg");
    err.innerHTML = `<i class="fas fa-exclamation-circle"></i> ${msg}`;
    err.style.display = "block";
}

function hideError() {
    document.getElementById("error-msg").style.display = "none";
}

document.getElementById("fileInput").addEventListener("change", function(e){
    const file = e.target.files[0];
    if (!file) return;
    
    const fileScanner = new Html5Qrcode("reader");
    fileScanner.scanFile(file, true)
        .then(decodedText => handleSuccess(decodedText))
        .catch(err => showError("Gambar tidak mengandungi kod QR yang sah."));
});

window.onload = startCamera;
</script>
</body>
</html>