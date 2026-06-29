<?php
session_start();
include "config.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// 1. Tarik data personal user
$stmt = $connect->prepare("SELECT name, username, email, phone_no, profile_pic FROM user WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

$name = $user['name'];
$username = $user['username'];
$email = $user['email'];
$phone_no = $user['phone_no'];
$profile_pic = $user['profile_pic'];

// 2. Tarik SEMUA kenderaan user dari table baru
$stmt_v = $connect->prepare("SELECT * FROM user_vehicles WHERE user_id = ?");
$stmt_v->bind_param("i", $user_id);
$stmt_v->execute();
$vehicles_result = $stmt_v->get_result();
$vehicles = $vehicles_result->fetch_all(MYSQLI_ASSOC);

$initial = strtoupper(substr($username, 0, 1));
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EasyPark | Edit Profile</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>
        /* CSS HIGHLIGHT */
        @keyframes highlightFade {
            0% { 
                box-shadow: 0 0 0 10px rgba(241, 196, 15, 0.4); 
                background: rgba(241, 196, 15, 0.15);
                transform: scale(1.02);
            }
            100% { 
                box-shadow: 0 0 0 0px transparent; 
                background: rgba(0, 0, 0, 0.1); 
                transform: scale(1);
            }
        }

        .highlight-active {
            animation: highlightFade 3s ease-out forwards;
            border: 2px solid #f1c40f !important;
        }

        :root {
            --primary-blue: #00BFFF;
            --dark-blue: #004d61;
            --glass: rgba(255, 255, 255, 0.15);
            --glass-border: rgba(255, 255, 255, 0.25);
            --success: #2ecc71;
            --danger: #ff4757;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', system-ui, sans-serif; }

        body {
            min-height: 100vh;
            display: flex; flex-direction: column; align-items: center; justify-content: flex-start;
            background: linear-gradient(135deg, #004d61 0%, #00BFFF 100%);
            background-attachment: fixed; padding: 20px;
        }

        /* --- MINI NAV --- */
        .top-nav {
            width: 100%; max-width: 580px;
            display: flex; justify-content: flex-start;
            margin-bottom: 15px;
        }

        .back-link-top {
            color: white; text-decoration: none; font-size: 0.9rem; 
            font-weight: 600; display: flex; align-items: center; gap: 8px;
            background: rgba(255,255,255,0.1); padding: 10px 20px;
            border-radius: 50px; border: 1px solid var(--glass-border);
            backdrop-filter: blur(10px); transition: 0.3s;
        }
        .back-link-top:hover { background: rgba(255,255,255,0.2); transform: translateX(-5px); }

        .container {
            width: 100%; max-width: 580px; 
            background: var(--glass); backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            padding: 40px 30px; border-radius: 40px; text-align: center;
            color: white; border: 1px solid var(--glass-border);
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.2); margin-bottom: 40px;
        }

        h2 { margin-bottom: 30px; font-weight: 800; font-size: 2rem; letter-spacing: -0.5px; }

        /* --- AVATAR SECTION --- */
        .avatar-section { margin-bottom: 35px; position: relative; }
        .avatar, .avatar-placeholder {
            width: 130px; height: 130px; border-radius: 50%;
            border: 4px solid rgba(255,255,255,0.5); margin: 0 auto 15px;
            display: flex; justify-content: center; align-items: center;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            object-fit: cover;
        }
        .avatar-placeholder { font-size: 55px; background: var(--dark-blue); }

        .btn-group-avatar { display: flex; flex-direction: column; gap: 10px; max-width: 220px; margin: 0 auto; }
        
        button {
            width: 100%; padding: 12px 20px; border: none;
            border-radius: 50px; font-weight: 700; cursor: pointer;
            transition: 0.3s; font-size: 0.9rem;
        }

        .change-pic-btn { background: rgba(255,255,255,0.2); color: white; border: 1px solid var(--glass-border); }
        .change-pic-btn:hover { background: rgba(255,255,255,0.3); }
        .delete-btn { background: var(--danger); color: white; }
        .delete-btn:hover { opacity: 0.9; transform: scale(0.98); }
        .save-btn { 
            background: white; color: var(--dark-blue); margin-top: 30px; 
            font-size: 1rem; padding: 16px; text-transform: uppercase; letter-spacing: 1px;
        }
        .save-btn:hover { transform: translateY(-3px); box-shadow: 0 10px 20px rgba(0,0,0,0.2); }

        /* --- FORM STYLES --- */
        .profile-form { text-align: left; }
        .input-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; }
        .input-group { margin-bottom: 18px; }
        .full-width { grid-column: span 2; }

        label { 
            display: block; font-size: 0.7rem; font-weight: 800; 
            text-transform: uppercase; margin-bottom: 8px; margin-left: 12px; 
            opacity: 0.8; letter-spacing: 0.5px;
        }

        input {
            width: 100%; padding: 14px 18px; border: 1px solid var(--glass-border);
            border-radius: 18px; background: rgba(255,255,255,0.1); color: white; outline: none;
            transition: 0.3s;
        }
        input:focus { background: rgba(255,255,255,0.2); border-color: white; }

        hr { margin: 35px 0; border: 0; border-top: 1px solid rgba(255, 255, 255, 0.15); }

        /* --- VEHICLE CARDS --- */
        .section-header {
            font-size: 0.85rem; font-weight: 800; color: white;
            margin-bottom: 20px; display: flex; align-items: center; gap: 10px;
            text-transform: uppercase; letter-spacing: 1px;
        }

        .vehicle-card {
            background: rgba(0, 0, 0, 0.1); border: 1px solid var(--glass-border);
            border-radius: 25px; padding: 20px; margin-bottom: 15px;
            display: flex; align-items: center; gap: 15px; transition: 0.3s;
        }
        .vehicle-card:hover { background: rgba(0, 0, 0, 0.15); }

        .add-vehicle-btn { 
            background: var(--dark-blue); color: white; border: 1px solid var(--glass-border);
            margin-bottom: 20px; 
        }
        .add-vehicle-btn:hover { background: #005d75; }

        .radio-container { display: flex; align-items: center; justify-content: center; padding: 0 5px; }
        .radio-container input[type="radio"] { 
            width: 24px; height: 24px; cursor: pointer; accent-color: var(--success); 
        }
    </style>
</head>

<body>

<nav class="top-nav">
    <a href="user_home.php" class="back-link-top">
        <i class="fas fa-arrow-left"></i> Return to Dashboard
    </a>
</nav>

<div class="container">
    <h2>Edit Profile</h2>

    <div class="avatar-section">
        <?php if (!empty($profile_pic) && file_exists($profile_pic)) { ?>
            <img src="<?= $profile_pic ?>" class="avatar" alt="Profile">
            <div class="btn-group-avatar">
                <form action="delete_avatar.php" method="POST" onsubmit="return confirm('Delete profile picture?')">
                    <button type="submit" class="delete-btn"><i class="fas fa-trash-alt"></i> Delete Picture</button>
                </form>
            </div>
        <?php } else { ?>
            <div class="avatar-placeholder"><?= $initial ?></div>
        <?php } ?>

        <div class="btn-group-avatar" style="margin-top:10px">
            <form action="upload_avatar.php" method="POST" enctype="multipart/form-data">
                <input type="file" name="avatar" id="hidden-file-input" style="display:none" onchange="this.form.submit()">
                <button type="button" class="change-pic-btn" onclick="document.getElementById('hidden-file-input').click();">
                    <i class="fas fa-camera"></i> Change Picture
                </button>
            </form>
        </div>
    </div>

    <hr>

    <form action="update_profile.php" method="POST" class="profile-form">
        
        <div class="input-grid">
            <div class="input-group full-width">
                <label>Full Name</label>
                <input type="text" name="name" value="<?= htmlspecialchars($name) ?>" required>
            </div>
            
            <div class="input-group">
                <label>Username</label>
                <input type="text" name="username" value="<?= htmlspecialchars($username) ?>" required>
            </div>

            <div class="input-group">
                <label>Phone Number</label>
                <input type="text" name="phone_no" value="<?= htmlspecialchars($phone_no) ?>" required>
            </div>

            <div class="input-group full-width">
                <label>Email Address</label>
                <input type="email" name="email" value="<?= htmlspecialchars($email) ?>" required>
            </div>
        </div>

        <hr>

        <div class="section-header"><i class="fas fa-car"></i> My Vehicles (Select Active)</div>
        
        <div id="my-vehicle-section" style="border-radius: 30px; padding: 10px; transition: 0.5s;">
            <div id="vehicle-container">
                <?php 
                if (count($vehicles) > 0) {
                    foreach ($vehicles as $index => $v) { ?>
                        <div class="vehicle-card">
                            <div class="radio-container">
                                <input type="radio" name="active_vehicle_index" value="<?= $index ?>" <?= $v['is_active'] ? 'checked' : '' ?>>
                            </div>
                            <div style="flex: 1;">
                                <div class="input-group" style="margin-bottom: 10px;">
                                    <label style="font-size: 0.6rem;">Plate Number</label>
                                    <input type="text" name="vehicle_plate[]" value="<?= htmlspecialchars($v['plate_no']) ?>" placeholder="ABC 1234">
                                </div>
                                <div class="input-group" style="margin-bottom: 0;">
                                    <label style="font-size: 0.6rem;">Vehicle Model</label>
                                    <input type="text" name="vehicle_model[]" value="<?= htmlspecialchars($v['model']) ?>" placeholder="e.g. Proton Saga">
                                </div>
                            </div>
                        </div>
                    <?php } 
                } else { ?>
                    <div class="vehicle-card">
                        <div class="radio-container">
                            <input type="radio" name="active_vehicle_index" value="0" checked>
                        </div>
                        <div style="flex: 1;">
                            <div class="input-group" style="margin-bottom: 10px;">
                                <label style="font-size: 0.6rem;">Plate Number</label>
                                <input type="text" name="vehicle_plate[]" placeholder="Plate No">
                            </div>
                            <div class="input-group" style="margin-bottom: 0;">
                                <label style="font-size: 0.6rem;">Vehicle Model</label>
                                <input type="text" name="vehicle_model[]" placeholder="Model">
                            </div>
                        </div>
                    </div>
                <?php } ?>
            </div>

            <button type="button" class="add-vehicle-btn" onclick="addVehicleField()">
                <i class="fas fa-plus-circle"></i> Add Another Vehicle
            </button>
        </div>

        <hr>

        <div class="section-header"><i class="fas fa-shield-alt"></i> Security (optional)</div>
        <div class="input-grid">
            <div class="input-group">
                <label>New Password</label>
                <input type="password" name="new_password" placeholder="••••••••">
            </div>
            <div class="input-group">
                <label>Confirm Password</label>
                <input type="password" name="confirm_password" placeholder="••••••••">
            </div>
        </div>

        <button type="submit" class="save-btn">Save All Changes</button>
    </form>
</div>

<script>
    function addVehicleField() {
        const container = document.getElementById('vehicle-container');
        const index = container.getElementsByClassName('vehicle-card').length;
        const card = document.createElement('div');
        card.className = 'vehicle-card';
        card.innerHTML = `
            <div class="radio-container">
                <input type="radio" name="active_vehicle_index" value="${index}">
            </div>
            <div style="flex: 1;">
                <div class="input-group" style="margin-bottom: 10px;">
                    <label style="font-size: 0.6rem;">Plate Number</label>
                    <input type="text" name="vehicle_plate[]" placeholder="Plate No">
                </div>
                <div class="input-group" style="margin-bottom: 0;">
                    <label style="font-size: 0.6rem;">Vehicle Model</label>
                    <input type="text" name="vehicle_model[]" placeholder="Model">
                </div>
            </div>
        `;
        container.appendChild(card);
    }

    window.onload = function() {
        const urlParams = new URLSearchParams(window.location.search);
        
        if (urlParams.has('first_time')) {
            const vehicleSection = document.getElementById('my-vehicle-section');
            
            if (vehicleSection) {
                setTimeout(() => {
                    vehicleSection.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    vehicleSection.classList.add('highlight-active');
                }, 300);
                
                setTimeout(() => {
                    const cleanUrl = window.location.protocol + "//" + window.location.host + window.location.pathname;
                    window.history.replaceState({path: cleanUrl}, '', cleanUrl);
                }, 3000);
            }
        }
    }
</script>

</body>
</html>