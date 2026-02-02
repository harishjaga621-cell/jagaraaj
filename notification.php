<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}
$host = "localhost";
$user = "root";
$pass = "";
$db   = "isdn_db";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}

$user_id = $_SESSION['user_id'];

// Mark notifications as read
$conn->query("
    UPDATE notifications SET status='Read'
    WHERE user_id=$user_id
");

$result = $conn->query("
    SELECT * FROM notifications
    WHERE user_id=$user_id
    ORDER BY notification_id DESC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ISDN | Alerts & Notifications</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-navy: #0f172a;
            --isdn-blue: #2563eb;
            --bg-gray: #f8fafc;
            --text-main: #334155;
            --border-soft: #e2e8f0;
        }

        body {
            margin: 0;
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-gray);
            color: var(--text-main);
        }

        /* Sidebar - Consistent Corporate Design */
        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            width: 250px;
            height: 100vh;
            background-color: var(--primary-navy);
            padding: 25px;
            box-sizing: border-box;
            color: #fff;
            z-index: 1000;
        }

        .sidebar h2 {
            font-size: 1.1rem;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 40px;
            color: var(--isdn-blue);
            text-align: center;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            padding-bottom: 15px;
        }

        .sidebar a {
            display: block;
            color: #94a3b8;
            text-decoration: none;
            padding: 12px 15px;
            border-radius: 8px;
            margin-bottom: 8px;
            transition: 0.3s;
            font-size: 0.95rem;
        }

        .sidebar a:hover {
            background-color: rgba(255,255,255,0.05);
            color: #fff;
        }

        .sidebar a.logout {
            margin-top: 50px;
            background-color: rgba(239, 68, 68, 0.1);
            color: #f87171;
            text-align: center;
        }

        /* Main Content */
        .main-content {
            margin-left: 250px;
            padding: 50px;
            max-width: 900px;
        }

        .header-flex {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .header-flex h2 {
            margin: 0;
            font-size: 1.75rem;
            color: var(--primary-navy);
        }

        /* Notification Feed */
        .notification-feed {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .notif-card {
            background: #fff;
            padding: 20px;
            border-radius: 12px;
            display: flex;
            align-items: flex-start;
            gap: 15px;
            border: 1px solid var(--border-soft);
            transition: all 0.2s ease;
        }

        .notif-card:hover {
            border-color: var(--isdn-blue);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }

        /* Message Icon Placeholder */
        .notif-icon {
            width: 40px;
            height: 40px;
            background: #eff6ff;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--isdn-blue);
            font-weight: bold;
            flex-shrink: 0;
        }

        .notif-content {
            flex-grow: 1;
        }

        .notif-content p {
            margin: 0 0 5px 0;
            font-size: 1rem;
            line-height: 1.5;
            color: var(--text-main);
        }

        .notif-meta {
            font-size: 0.8rem;
            color: #94a3b8;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .status-dot {
            width: 8px;
            height: 8px;
            background: var(--isdn-blue);
            border-radius: 50%;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .sidebar { display: none; }
            .main-content { margin-left: 0; padding: 20px; }
        }
    </style>
</head>
<body>

<div class="sidebar">
    <h2>ISDN System</h2>
    <a href="admin_dashboard.php">Dashboard</a>
    <a href="view_orders.php">Manage Orders</a>
    <a href="inventory.php">Inventory Status</a>
    <a class="logout" href="logout.php">Logout</a>
</div>

<div class="main-content">
    <div class="header-flex">
        <h2>System Alerts</h2>
        <span style="font-size: 0.85rem; background: #e2e8f0; padding: 5px 12px; border-radius: 20px;">
            <?= $result->num_rows ?> Total Notifications
        </span>
    </div>

    <div class="notification-feed">
        <?php if($result->num_rows > 0): ?>
            <?php while($n = $result->fetch_assoc()): ?>
                <div class="notif-card">
                    <div class="notif-icon">i</div>
                    <div class="notif-content">
                        <p><?= htmlspecialchars($n['message']) ?></p>
                        <div class="notif-meta">
                            <span><?= date('M d, Y • H:i', strtotime($n['created_at'])) ?></span>
                            <?php if($n['status'] == 'Unread'): ?>
                                <span class="status-dot"></span>
                                <span style="color: var(--isdn-blue); font-weight: 600;">New Alert</span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div style="text-align: center; padding: 50px; color: #94a3b8;">
                <p>No new alerts for your account.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

</body>
</html>