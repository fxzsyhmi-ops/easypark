<?php
session_start();
include "config.php";

// CHECK LOGIN
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

/* =========================
   GET LAST 10 PARKING HISTORY
========================= */
$stmt = $connect->prepare("
    SELECT check_in, check_out, status
    FROM parking
    WHERE user_id = ?
    ORDER BY parking_id DESC
    LIMIT 10
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Parking History - EasyPark</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>
        :root {
            --primary-blue: #00BFFF;
            --dark-blue: #004d61;
            --glass: rgba(255, 255, 255, 0.12);
            --glass-border: rgba(255, 255, 255, 0.2);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', system-ui, sans-serif; }

        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #004d61 0%, #00BFFF 100%);
            background-attachment: fixed;
            padding: 40px 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        /* HEADER AREA - MATCHING MAILBOX */
        .header-container {
            width: 100%;
            max-width: 800px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            color: white;
        }

        .header-container h2 {
            font-size: 1.8rem;
            font-weight: 800;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .back-btn {
            background: var(--glass);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid var(--glass-border);
            padding: 8px 18px;
            border-radius: 12px;
            color: white;
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 600;
            transition: 0.3s;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .back-btn:hover {
            background: rgba(255, 255, 255, 0.2);
            transform: translateX(-3px);
        }

        /* HISTORY LIST */
        .history-list {
            width: 100%;
            max-width: 800px;
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .history-item {
            background: var(--glass);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            border: 1px solid var(--glass-border);
            padding: 20px 25px;
            border-radius: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: white;
            transition: 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .history-item:hover {
            background: rgba(255, 255, 255, 0.18);
            transform: scale(1.01);
        }

        /* LEFT SIDE: INFO */
        .info-side {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .info-side .title {
            font-size: 1.1rem;
            font-weight: 800;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .info-side .time-range {
            font-size: 0.85rem;
            color: rgba(255, 255, 255, 0.7);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .info-side .date-stamp {
            font-size: 0.75rem;
            color: rgba(255, 255, 255, 0.5);
            margin-top: 4px;
        }

        /* RIGHT SIDE: BADGE */
        .status-badge {
            padding: 6px 14px;
            border-radius: 10px;
            font-size: 0.7rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            background: rgba(255, 255, 255, 0.15);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .status-badge.active {
            color: #00ff88;
            border-color: rgba(0, 255, 136, 0.3);
        }

        .status-badge.completed {
            color: rgba(255, 255, 255, 0.8);
        }

        /* EMPTY STATE */
        .empty-state {
            text-align: center;
            padding: 100px 0;
            color: rgba(255, 255, 255, 0.4);
        }

        .empty-state i { font-size: 3rem; margin-bottom: 15px; }

        @media (max-width: 600px) {
            .history-item {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }
            .status-badge {
                align-self: flex-end;
            }
        }
    </style>
</head>
<body>

    <div class="header-container">
        <h2><i class="fas fa-history"></i> History</h2>
        <a href="user_home.php" class="back-btn"><i class="fas fa-arrow-left"></i> Back</a>
    </div>

    <div class="history-list">
        <?php if ($result->num_rows > 0): ?>
            
            <?php while ($row = $result->fetch_assoc()): ?>
                <div class="history-item">
                    <div class="info-side">
                        <div class="title">
                            <i class="fas <?= ($row['status']=='IN') ? 'fa-clock' : 'fa-parking' ?>" style="color: <?= ($row['status']=='IN') ? '#00ff88' : 'white' ?>;"></i>
                            Parking Session
                        </div>
                        
                        <div class="time-range">
                            <span><i class="far fa-calendar-alt"></i> <?= date('d M Y', strtotime($row['check_in'])) ?></span>
                            <span>•</span>
                            <span><i class="far fa-clock"></i> <?= date('h:i A', strtotime($row['check_in'])) ?></span>
                            <?php if ($row['check_out']): ?>
                                <span>-</span>
                                <span><?= date('h:i A', strtotime($row['check_out'])) ?></span>
                            <?php endif; ?>
                        </div>

                        <div class="date-stamp">
                            Status: <?= ($row['status']=='IN') ? 'In Progress' : 'Checked Out' ?>
                        </div>
                    </div>

                    <div class="status-badge <?= ($row['status']=='IN') ? 'active' : 'completed' ?>">
                        <?= ($row['status']=='IN') ? 'Active' : 'Read' ?>
                    </div>
                </div>
            <?php endwhile; ?>

        <?php else: ?>
            <div class="empty-state">
                <i class="fas fa-folder-open"></i>
                <p>No parking sessions recorded yet.</p>
            </div>
        <?php endif; ?>
    </div>

</body>
</html>