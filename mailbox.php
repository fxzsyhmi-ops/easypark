<?php
session_start();
include "config.php";

/* CHECK LOGIN */
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

/* AUTO MARK AS READ */
$markRead = $connect->prepare("
    UPDATE notifications
    SET is_read = 1
    WHERE user_id = ?
");
$markRead->bind_param("i", $user_id);
$markRead->execute();

/* GET MESSAGES */
$stmt = $connect->prepare("
    SELECT id, title, message, created_at, is_read
    FROM notifications
    WHERE user_id = ?
    ORDER BY created_at DESC
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Mailbox - ParkFlow</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>
        :root {
            --primary-blue: #00BFFF;
            --dark-blue: #004d61;
            --glass: rgba(255, 255, 255, 0.15);
            --glass-border: rgba(255, 255, 255, 0.25);
            --danger: #ff4757;
            --success: #2ecc71;
        }

        * {
            margin: 0; padding: 0; box-sizing: border-box;
            font-family: 'Segoe UI', system-ui, sans-serif;
        }

        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #004d61 0%, #00BFFF 100%);
            background-attachment: fixed;
            padding: 20px;
            color: white;
        }

        .container {
            max-width: 600px;
            margin: 40px auto;
            animation: fadeIn 0.5s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(15px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding: 0 10px;
        }

        .header h2 {
            font-size: 1.8rem;
            font-weight: 800;
            letter-spacing: -0.5px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .back {
            text-decoration: none;
            color: white;
            font-size: 0.85rem;
            font-weight: 700;
            background: var(--glass);
            padding: 10px 20px;
            border-radius: 50px;
            border: 1px solid var(--glass-border);
            transition: 0.3s;
            backdrop-filter: blur(10px);
        }

        .back:hover {
            background: white;
            color: var(--dark-blue);
            transform: translateX(-5px);
        }

        /* --- NOTIFICATION CARD --- */
        .card {
            background: var(--glass);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid var(--glass-border);
            padding: 25px;
            border-radius: 30px;
            margin-bottom: 15px;
            transition: 0.3s;
            position: relative;
            overflow: hidden;
        }

        .card:hover {
            background: rgba(255, 255, 255, 0.2);
            transform: scale(1.02);
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
        }

        .title {
            font-weight: 800;
            font-size: 1.1rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
        }

        .msg {
            font-size: 0.95rem;
            line-height: 1.5;
            opacity: 0.9;
            color: #f0f0f0;
        }

        .time {
            margin-top: 15px;
            font-size: 0.75rem;
            font-weight: 700;
            opacity: 0.6;
            display: flex;
            align-items: center;
            gap: 5px;
            text-transform: uppercase;
        }

        .badge {
            padding: 5px 12px;
            border-radius: 12px;
            font-size: 0.65rem;
            font-weight: 900;
            letter-spacing: 0.5px;
        }

        .new {
            background: var(--danger);
            box-shadow: 0 5px 15px rgba(255, 71, 87, 0.3);
        }

        .read {
            background: rgba(255,255,255,0.2);
            border: 1px solid var(--glass-border);
        }

        .empty {
            text-align: center;
            padding: 60px 20px;
            background: var(--glass);
            border-radius: 30px;
        }

        .empty i {
            font-size: 3rem;
            margin-bottom: 15px;
            opacity: 0.3;
        }

        @media (max-width: 480px) {
            .header h2 { font-size: 1.5rem; }
            .card { padding: 20px; }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="header">
        <h2><i class="fas fa-envelope-open-text"></i> Mailbox</h2>
        <a href="user_home.php" class="back"><i class="fas fa-arrow-left"></i> Back</a>
    </div>

    <?php if ($result->num_rows > 0): ?>

        <?php while($row = $result->fetch_assoc()): ?>

            <div class="card">

                <div class="title">
                    <span><?= htmlspecialchars($row['title']) ?></span>

                    <span class="badge <?= $row['is_read'] ? 'read' : 'new' ?>">
                        <?= $row['is_read'] ? 'READ' : 'NEW' ?>
                    </span>
                </div>

                <div class="msg">
                    <?= htmlspecialchars($row['message']) ?>
                </div>

                <div class="time">
                    <i class="far fa-clock"></i> <?= date('d M Y, h:i A', strtotime($row['created_at'])) ?>
                </div>

            </div>

        <?php endwhile; ?>

    <?php else: ?>

        <div class="empty">
            <i class="fas fa-inbox"></i>
            <p style="font-weight: 600; opacity: 0.7;">Your mailbox is empty.</p>
        </div>

    <?php endif; ?>

</div>

</body>
</html>