<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 4){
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
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ISDN | Logistics Control Tower</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-navy: #0f172a;
            --sidebar-dark: #1e293b;
            --accent-blue: #3b82f6;
            --bg-gray: #f8fafc;
            --pending-orange: #f59e0b;
            --success-green: #10b981;
        }

        body {
            margin: 0;
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-gray);
            color: #1e293b;
        }

        /* Sidebar - Logistics Focused */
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
        }

        .sidebar h2 {
            font-size: 1.1rem;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 40px;
            text-align: center;
            color: var(--accent-blue);
            border-bottom: 1px solid rgba(255,255,255,0.1);
            padding-bottom: 15px;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            color: #94a3b8;
            text-decoration: none;
            padding: 12px 15px;
            border-radius: 8px;
            margin-bottom: 8px;
            transition: 0.3s;
            font-size: 0.95rem;
        }

        .sidebar a:hover, .sidebar a.active {
            background-color: var(--sidebar-dark);
            color: #fff;
        }

        .sidebar a.logout {
            margin-top: 50px;
            color: #f87171;
            background: rgba(239, 68, 68, 0.1);
        }

        /* Main Content Area */
        .main-content {
            margin-left: 250px;
            padding: 50px;
        }

        .welcome-header {
            margin-bottom: 40px;
        }

        .welcome-header h2 {
            font-size: 1.75rem;
            font-weight: 700;
            margin: 0;
            color: var(--primary-navy);
        }

        .welcome-header p {
            color: #64748b;
            margin-top: 5px;
        }

        /* Metrics Cards */
        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 25px;
        }

        .card {
            background: #fff;
            padding: 30px;
            border-radius: 16px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            border: 1px solid #e2e8f0;
            position: relative;
            transition: transform 0.2s;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .card h3 {
            margin: 0;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #64748b;
        }

        .card p {
            font-size: 2.5rem;
            font-weight: 800;
            margin: 15px 0 0 0;
            color: var(--primary-navy);
        }

        .card.pending { border-left: 5px solid var(--pending-orange); }
        .card.completed { border-left: 5px solid var(--success-green); }

        .card .trend {
            font-size: 0.85rem;
            margin-top: 10px;
            display: block;
            color: #64748b;
        }

        /* Responsive Fix */
        @media (max-width: 768px) {
            .sidebar { display: none; }
            .main-content { margin-left: 0; padding: 20px; }
        }
    </style>
</head>
<body>

<div class="sidebar">
    <h2>ISDN LOGISTICS</h2>
    <a href="logistics_dashboard.php" class="active">Fleet Overview</a>
    <a href="delivery.php">Manage Routes</a>
    <a href="view_orders.php">Order Dispatch</a>
    <a class="logout" href="logout.php">Logout</a>
</div>

<div class="main-content">
    <div class="welcome-header">
        <h2>Operations Dashboard</h2>
        <p>Monitoring distribution health for <?= htmlspecialchars($_SESSION['name']) ?></p>
    </div>

    <div class="cards">
        <div class="card pending">
            <h3>Active Shipments</h3>
            <p>
                <?php 
                    $res = $conn->query("SELECT COUNT(*) as total FROM delivery WHERE status IN ('Pending', 'Shipped')");
                    $row = $res->fetch_assoc();
                    echo $row['total'];
                ?>
            </p>
            <span class="trend">Awaiting RDC dispatch or in transit</span>
        </div>

        <div class="card completed">
            <h3>Deliveries Completed</h3>
            <p>
                <?php 
                    $res = $conn->query("SELECT COUNT(*) as total FROM delivery WHERE status = 'Delivered'");
                    $row = $res->fetch_assoc();
                    echo $row['total'];
                ?>
            </p>
            <span class="trend">Successfully verified by drivers</span>
        </div>
    </div>
</div>

</body>
</html>