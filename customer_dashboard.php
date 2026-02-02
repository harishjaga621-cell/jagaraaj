<?php
session_start();
if(!isset($_SESSION['user_id'])){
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
    <title>ISDN | Retailer Portal</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --isdn-primary: #2563eb; /* Energetic blue for retail */
            --sidebar-dark: #0f172a;
            --bg-soft: #f8fafc;
            --text-dark: #1e293b;
            --success: #10b981;
        }

        body {
            margin: 0;
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-soft);
            color: var(--text-dark);
        }

        /* Sidebar - Retailer Brand */
        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            width: 240px;
            height: 100vh;
            background-color: var(--sidebar-dark);
            padding: 25px;
            box-sizing: border-box;
            color: #fff;
            box-shadow: 4px 0 10px rgba(0,0,0,0.05);
        }

        .sidebar h2 {
            font-size: 1.2rem;
            font-weight: 700;
            text-align: center;
            margin-bottom: 40px;
            padding-bottom: 20px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            color: var(--isdn-primary);
        }

        .sidebar a {
            display: flex;
            align-items: center;
            color: #94a3b8;
            text-decoration: none;
            padding: 12px 16px;
            border-radius: 10px;
            margin-bottom: 10px;
            transition: all 0.2s;
            font-weight: 500;
        }

        .sidebar a:hover {
            background-color: rgba(255,255,255,0.05);
            color: #fff;
        }

        .sidebar a.active {
            background-color: var(--isdn-primary);
            color: #fff;
        }

        .sidebar a.logout {
            margin-top: 50px;
            border: 1px solid rgba(239, 68, 68, 0.2);
            color: #f87171;
        }

        .sidebar a.logout:hover {
            background-color: #ef4444;
            color: #fff;
        }

        /* Main Content */
        .main-content {
            margin-left: 240px;
            padding: 40px;
        }

        .header-box {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 35px;
        }

        .header-box h2 {
            margin: 0;
            font-size: 1.5rem;
            color: var(--sidebar-dark);
        }

        /* Modern Utility Cards */
        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 25px;
        }

        .card {
            background: #fff;
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
            border: 1px solid #e2e8f0;
            transition: transform 0.2s, box-shadow 0.2s;
            text-align: left;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1);
        }

        .card h3 {
            margin: 0;
            font-size: 0.9rem;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.025em;
        }

        .card p {
            font-size: 2.2rem;
            font-weight: 700;
            margin: 10px 0 0 0;
            color: var(--sidebar-dark);
        }

        /* Call to Action Card */
        .card-cta {
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            color: #fff;
        }

        .card-cta h3, .card-cta p { color: #fff; }

        .btn-order {
            display: inline-block;
            margin-top: 15px;
            padding: 10px 20px;
            background: rgba(255,255,255,0.2);
            color: #fff;
            text-decoration: none;
            border-radius: 8px;
            font-size: 0.9rem;
            font-weight: 600;
            transition: 0.3s;
        }

        .btn-order:hover {
            background: #fff;
            color: var(--isdn-primary);
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .sidebar { width: 100%; height: auto; position: relative; padding: 15px; }
            .main-content { margin-left: 0; padding: 20px; }
            .header-box { flex-direction: column; align-items: flex-start; gap: 10px; }
        }
    </style>
</head>
<body>

<div class="sidebar">
    <h2>IslandLink</h2>
    <a href="customer_dashboard.php" class="active">Overview</a>
    <a href="products.php">Product Catalog</a>
    <a href="place_order.php">New Order</a>
    <a href="view_orders.php">Order History</a>
    <a class="logout" href="logout.php">Sign Out</a>
</div>

<div class="main-content">
    <div class="header-box">
        <h2>Welcome, <?= htmlspecialchars($_SESSION['name']) ?></h2>
    </div>

    <div class="cards">
        <div class="card">
            <h3>Active Orders</h3>
            <p>
                <?php 
                   // Logic to count orders for this specific customer
                   $u_id = $_SESSION['user_id'];
                   $res = $conn->query("SELECT COUNT(*) as total FROM orders WHERE user_id = $u_id");
                   $row = $res->fetch_assoc();
                   echo $row['total'];
                ?>
            </p>
        </div>

        <div class="card card-cta">
            <h3>Need Supplies?</h3>
            <p>Ready to Stock</p>
            <a href="place_order.php" class="btn-order">Start New Order</a>
        </div>
    </div>
</div>

</body>
</html>