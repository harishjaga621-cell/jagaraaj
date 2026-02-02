<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 1){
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
    <title>ISDN | Executive Admin Control</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-navy: #0f172a;
            --sidebar-width: 260px;
            --accent-blue: #2563eb;
            --bg-light: #f1f5f9;
            --card-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.1), 0 2px 4px -2px rgb(0 0 0 / 0.1);
        }

        body {
            margin: 0;
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-light);
            color: #1e293b;
        }

        /* Sidebar - Extended for all Admin Features */
        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            width: var(--sidebar-width);
            height: 100vh;
            background-color: var(--primary-navy);
            padding: 20px;
            box-sizing: border-box;
            color: #fff;
            overflow-y: auto;
            z-index: 1000;
        }

        .sidebar h2 {
            font-size: 1.25rem;
            font-weight: 700;
            text-align: center;
            padding: 20px 0;
            margin-bottom: 20px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            color: #38bdf8; /* Sky blue accent */
        }

        .sidebar a {
            display: flex;
            align-items: center;
            color: #94a3b8;
            text-decoration: none;
            padding: 12px 15px;
            border-radius: 8px;
            margin-bottom: 4px;
            transition: all 0.2s ease;
            font-size: 0.95rem;
        }

        .sidebar a:hover {
            background-color: rgba(255,255,255,0.05);
            color: #fff;
            transform: translateX(4px);
        }

        .sidebar a.active {
            background-color: var(--accent-blue);
            color: #fff;
        }

        .sidebar .logout {
            margin-top: 30px;
            background-color: rgba(239, 68, 68, 0.1);
            color: #f87171;
        }

        .sidebar .logout:hover {
            background-color: #ef4444;
            color: #fff;
        }

        /* Main Content */
        .main-content {
            margin-left: var(--sidebar-width);
            padding: 40px;
        }

        .welcome-header {
            margin-bottom: 40px;
        }

        .welcome-header h2 {
            font-size: 1.75rem;
            font-weight: 600;
            margin: 0;
            color: var(--primary-navy);
        }

        .welcome-header p {
            color: #64748b;
            margin: 5px 0 0 0;
        }

        /* Dashboard Grid */
        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
        }

        .card {
            background: #fff;
            padding: 30px;
            border-radius: 16px;
            box-shadow: var(--card-shadow);
            border: 1px solid rgba(226, 232, 240, 0.8);
            display: flex;
            flex-direction: column;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        /* Card Visual Accents */
        .card::after {
            content: '';
            position: absolute;
            right: -20px;
            bottom: -20px;
            width: 100px;
            height: 100px;
            background: var(--accent-blue);
            opacity: 0.03;
            border-radius: 50%;
        }

        .card h3 {
            margin: 0;
            font-size: 0.875rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #64748b;
        }

        .card p {
            font-size: 2.5rem;
            font-weight: 700;
            margin: 15px 0 0 0;
            color: var(--primary-navy);
        }

        /* Specific card colors for ISDN metrics */
        .card-products { border-top: 4px solid #3b82f6; }
        .card-orders { border-top: 4px solid #10b981; }
        .card-users { border-top: 4px solid #f59e0b; }

        /* Responsive */
        @media (max-width: 1024px) {
            .sidebar { width: 80px; padding: 10px; }
            .sidebar h2, .sidebar span { display: none; }
            .main-content { margin-left: 80px; }
        }

        @media (max-width: 768px) {
            .sidebar { display: none; }
            .main-content { margin-left: 0; padding: 20px; }
        }
    </style>
</head>
<body>

<div class="sidebar">
    <h2>ISDN GLOBAL</h2>
    <a href="admin_dashboard.php" class="active">Dashboard</a>
    <a href="add_product.php">Add Products</a>
    <a href="view_orders.php">Order Tracking</a>
    <a href="inventory.php">Inventory Control</a>
    <a href="driver_dashboard.php">Fleet Mgmt</a>
    <a href="driver_deliveries.php">Delivery Status</a>
    <a href="report.php">Business Intelligence</a>
    <a href="notification.php">Alerts</a>
    <a class="logout" href="logout.php">Logout</a>
</div>

<div class="main-content">
    <div class="welcome-header">
        <h2>Executive Overview</h2>
        <p>Real-time data from across all five Regional Distribution Centres.</p>
    </div>

    <div class="cards">
        <div class="card card-products">
            <h3>Total SKUs</h3>
            <p><?php 
                $res = $conn->query("SELECT COUNT(*) as total FROM products");
                $row = $res->fetch_assoc();
                echo $row['total']; 
            ?></p>
        </div>

        <div class="card card-orders">
            <h3>Live Orders</h3>
            <p><?php 
                $res = $conn->query("SELECT COUNT(*) as total FROM orders");
                $row = $res->fetch_assoc();
                echo $row['total']; 
            ?></p>
        </div>

        <div class="card card-users">
            <h3>Platform Users</h3>
            <p><?php 
                $res = $conn->query("SELECT COUNT(*) as total FROM users");
                $row = $res->fetch_assoc();
                echo $row['total']; 
            ?></p>
        </div>
    </div>
</div>

</body>
</html>