<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 2){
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
<title>ISDN | Sales Operations</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
    :root {
        --primary-navy: #0f172a;
        --action-blue: #3b82f6;
        --sidebar-dark: #1e293b;
        --bg-gray: #f8fafc;
        --success: #10b981;
    }

    body {
        margin: 0;
        font-family: 'Inter', sans-serif;
        background-color: var(--bg-gray);
        color: #1e293b;
    }

    /* Sidebar - Professional Uniformity */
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
        color: var(--action-blue);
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
    }

    .sidebar a:hover, .sidebar a.active {
        background-color: var(--sidebar-dark);
        color: #fff;
    }

    .sidebar a.logout {
        margin-top: 50px;
        color: #f87171;
        background: rgba(239, 68, 68, 0.1);
        text-align: center;
    }

    /* Main Content */
    .main-content {
        margin-left: 250px;
        padding: 50px;
    }

    .header-box {
        margin-bottom: 40px;
    }

    .header-box h2 {
        font-size: 1.8rem;
        margin: 0;
        color: var(--primary-navy);
    }

    .header-box p {
        color: #64748b;
        margin-top: 5px;
    }

    /* Sales KPI Cards */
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
        transition: 0.3s;
    }

    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
    }

    .card h3 {
        margin: 0;
        font-size: 0.85rem;
        text-transform: uppercase;
        color: #64748b;
        letter-spacing: 0.05em;
    }

    .card .value {
        font-size: 2.5rem;
        font-weight: 800;
        margin: 15px 0 5px 0;
        color: var(--primary-navy);
    }

    .card .label {
        font-size: 0.85rem;
        font-weight: 600;
        color: var(--success);
    }

    @media (max-width: 768px) {
        .sidebar { display: none; }
        .main-content { margin-left: 0; padding: 20px; }
    }
</style>
</head>
<body>

<div class="sidebar">
    <h2>ISDN Sales</h2>
    <a href="sales_dashboard.php" class="active">Overview</a>
    <a href="place_order.php">New Order</a>
    <a href="view_orders.php">Order History</a>
    <a href="products.php">Price List</a>
    <a class="logout" href="logout.php">Logout</a>
</div>

<div class="main-content">
    <div class="header-box">
        <h2>Sales Performance: <?= htmlspecialchars($_SESSION['name']) ?></h2>
        <p>Monitor order volume and inventory availability in real-time.</p>
    </div>

    

    <div class="cards">
        <div class="card">
            <h3>National Orders</h3>
            <div class="value">
                <?php 
                $res = $conn->query("SELECT COUNT(*) as total FROM orders");
                echo $res->fetch_assoc()['total'];
                ?>
            </div>
            <div class="label">Processed Successfully</div>
        </div>

        <div class="card">
            <h3>Available SKUs</h3>
            <div class="value">
                <?php 
                $res = $conn->query("SELECT COUNT(*) as total FROM products");
                echo $res->fetch_assoc()['total'];
                ?>
            </div>
            <div class="label" style="color: var(--action-blue);">Ready for Dispatch</div>
        </div>
    </div>
</div>

</body>
</html>