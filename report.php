<?php
session_start();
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
    <title>ISDN | Executive Reports</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-navy: #0f172a;
            --isdn-blue: #2563eb;
            --isdn-green: #10b981;
            --isdn-purple: #8b5cf6;
            --bg-gray: #f8fafc;
        }

        body {
            margin: 0;
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-gray);
            color: #1e293b;
        }

        /* Sidebar Alignment */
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

        .sidebar a:hover {
            background-color: rgba(255,255,255,0.05);
            color: #fff;
        }

        /* Main Content */
        .main-content {
            margin-left: 250px;
            padding: 50px;
        }

        .header-flex {
            margin-bottom: 40px;
            text-align: left;
        }

        .header-flex h2 {
            font-size: 2rem;
            margin: 0;
            color: var(--primary-navy);
        }

        .header-flex p {
            color: #64748b;
            margin-top: 5px;
        }

        /* KPI Cards */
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
            text-align: left;
            position: relative;
            overflow: hidden;
        }

        .card h3 {
            margin: 0;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #64748b;
        }

        .card p {
            font-size: 2rem;
            font-weight: 800;
            margin: 15px 0 0 0;
            color: var(--primary-navy);
        }

        /* Specific Accents */
        .card.orders { border-bottom: 5px solid var(--isdn-blue); }
        .card.revenue { border-bottom: 5px solid var(--isdn-green); }
        .card.inventory { border-bottom: 5px solid var(--isdn-purple); }

        .trend-label {
            display: inline-block;
            margin-top: 10px;
            font-size: 0.8rem;
            color: #64748b;
        }

        @media (max-width: 768px) {
            .sidebar { display: none; }
            .main-content { margin-left: 0; padding: 20px; }
        }
    </style>
</head>
<body>

<div class="sidebar">
    <h2>IslandLink</h2>
    <a href="admin_dashboard.php">Dashboard</a>
    <a href="reports.php" style="background: rgba(255,255,255,0.1); color: #fff;">System Reports</a>
    <a href="products.php">Product Master</a>
    <a href="logout.php" style="margin-top: 50px; color: #f87171;">Logout</a>
</div>

<div class="main-content">
    <div class="header-flex">
        <h2>Performance Analytics</h2>
        <p>Comprehensive overview of national distribution metrics.</p>
    </div>

    

    <div class="cards">
        <div class="card orders">
            <h3>Transaction Volume</h3>
            <p>
                <?php 
                $res = $conn->query("SELECT COUNT(*) as total FROM orders");
                echo $res->fetch_assoc()['total'];
                ?>
            </p>
            <span class="trend-label">Total processed orders</span>
        </div>

        <div class="card revenue">
            <h3>Total Revenue</h3>
            <p>
                <span style="font-size: 1.2rem; font-weight: 600;">LKR</span>
                <?php 
                $res = $conn->query("SELECT SUM(total_amount) as total FROM orders");
                echo number_format($res->fetch_assoc()['total'], 2);
                ?>
            </p>
            <span class="trend-label">Gross earnings to date</span>
        </div>

        <div class="card inventory">
            <h3>Catalog Strength</h3>
            <p>
                <?php 
                $res = $conn->query("SELECT COUNT(*) as total FROM products");
                echo $res->fetch_assoc()['total'];
                ?>
            </p>
            <span class="trend-label">Active SKUs in system</span>
        </div>
    </div>
</div>

</body>
</html>