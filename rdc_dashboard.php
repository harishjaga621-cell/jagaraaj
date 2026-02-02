<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 3){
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
    <title>ISDN | RDC Command Center</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-navy: #0f172a;
            --sidebar-dark: #1e293b;
            --isdn-blue: #3b82f6;
            --bg-gray: #f8fafc;
            --success: #10b981;
            --warning: #f59e0b;
        }

        body {
            margin: 0;
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-gray);
            color: #1e293b;
        }

        /* Sidebar - Consistent with Logistics/Admin */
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
            color: var(--isdn-blue);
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
            justify-content: center;
        }

        /* Main Area */
        .main-content {
            margin-left: 250px;
            padding: 50px;
        }

        .header-box {
            margin-bottom: 40px;
        }

        .header-box h2 {
            font-size: 1.8rem;
            font-weight: 700;
            margin: 0;
            color: var(--primary-navy);
        }

        .header-box p {
            color: #64748b;
            margin-top: 8px;
        }

        /* RDC Metrics */
        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
        }

        .card {
            background: #fff;
            padding: 30px;
            border-radius: 16px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            border: 1px solid #e2e8f0;
            transition: 0.3s ease;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        }

        .card h3 {
            margin: 0;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #64748b;
        }

        .card .value {
            font-size: 2.8rem;
            font-weight: 800;
            margin: 15px 0 5px 0;
            color: var(--primary-navy);
        }

        .card .label {
            font-size: 0.9rem;
            font-weight: 500;
        }

        .card.inventory { border-top: 4px solid var(--isdn-blue); }
        .card.orders { border-top: 4px solid var(--warning); }

        .card .label.green { color: var(--success); }
        .card .label.amber { color: var(--warning); }

        /* Responsive Mobile Layout */
        @media (max-width: 768px) {
            .sidebar { display: none; }
            .main-content { margin-left: 0; padding: 20px; }
        }
    </style>
</head>
<body>

<div class="sidebar">
    <h2>ISDN RDC</h2>
    <a href="rdc_dashboard.php" class="active">Command Center</a>
    <a href="inventory.php">Local Stock</a>
    <a href="view_orders.php">Regional Orders</a>
    <a class="logout" href="logout.php">Logout</a>
</div>

<div class="main-content">
    <div class="header-box">
        <h2>RDC Operations: <?= htmlspecialchars($_SESSION['name']) ?></h2>
        <p>Live regional distribution metrics and inventory synchronization.</p>
    </div>

    <div class="cards">
        <div class="card inventory">
            <h3>Managed SKUs</h3>
            <div class="value">
                <?php 
                $res = $conn->query("SELECT COUNT(*) as total FROM inventory");
                $row = $res->fetch_assoc();
                echo $row['total'];
                ?>
            </div>
            <div class="label green">Active Product Lines</div>
        </div>

        <div class="card orders">
            <h3>Awaiting Dispatch</h3>
            <div class="value">
                <?php 
                // Counts orders currently in 'Pending' state for this region
                $res_orders = $conn->query("SELECT COUNT(*) as pending FROM orders WHERE order_status = 'Pending'");
                $row_orders = $res_orders->fetch_assoc();
                echo $row_orders['pending'];
                ?>
            </div>
            <div class="label amber">Action Required: Immediate</div>
        </div>
    </div>
</div>

</body>
</html>