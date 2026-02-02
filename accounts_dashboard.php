<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 6){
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
    <title>ISDN | Accounts Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        /* Modern CSS Reset & Variables */
        :root {
            --primary-bg: #f0f2f5;
            --sidebar-color: #1e293b;
            --sidebar-hover: #334155;
            --accent-blue: #3b82f6;
            --accent-red: #ef4444;
            --text-main: #1e293b;
            --card-white: #ffffff;
        }

        body {
            margin: 0;
            font-family: 'Inter', sans-serif;
            background-color: var(--primary-bg);
            color: var(--text-main);
        }

        /* Sidebar - Strategic Navigation */
        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            width: 260px;
            height: 100vh;
            background-color: var(--sidebar-color);
            padding: 24px;
            box-sizing: border-box;
            color: #fff;
            box-shadow: 4px 0 10px rgba(0,0,0,0.05);
            z-index: 100;
        }

        .sidebar h2 {
            margin-top: 0;
            font-size: 1.4rem;
            font-weight: 600;
            letter-spacing: 1px;
            margin-bottom: 40px;
            padding-bottom: 20px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            text-align: center;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            color: #cbd5e1;
            text-decoration: none;
            padding: 14px 16px;
            border-radius: 8px;
            margin-bottom: 8px;
            transition: all 0.2s ease;
            font-weight: 400;
        }

        .sidebar a:hover {
            background-color: var(--sidebar-hover);
            color: #fff;
            transform: translateX(5px);
        }

        .sidebar a.logout {
            margin-top: 50px;
            background-color: rgba(239, 68, 68, 0.1);
            color: #f87171;
            justify-content: center;
        }

        .sidebar a.logout:hover {
            background-color: var(--accent-red);
            color: #fff;
        }

        /* Main Content Area */
        .main-content {
            margin-left: 260px;
            padding: 40px;
            max-width: 1200px;
        }

        .main-content h2 {
            margin-top: 0;
            font-size: 1.8rem;
            font-weight: 600;
            color: #0f172a;
            margin-bottom: 30px;
        }

        /* Stats Cards - Replacing Manual Reporting */
        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 24px;
            margin-top: 10px;
        }

        .card {
            background-color: var(--card-white);
            padding: 30px;
            border-radius: 16px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            border: 1px solid rgba(0,0,0,0.05);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
        }

        .card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: var(--accent-blue);
        }

        .card h3 {
            margin: 0;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #64748b;
            font-weight: 600;
        }

        .card p {
            font-size: 2.2rem;
            font-weight: 600;
            margin: 15px 0 0 0;
            color: var(--text-main);
        }

        .card .currency {
            font-size: 1.2rem;
            color: #94a3b8;
            margin-right: 4px;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
                padding: 15px;
            }
            .main-content {
                margin-left: 0;
                padding: 20px;
            }
            .sidebar a.logout {
                margin-top: 10px;
            }
        }
    </style>
</head>
<body>

<div class="sidebar">
    <h2>ISDN System</h2>
    <a href="accounts_dashboard.php">Dashboard Overview</a>
    <a href="view_orders.php">Sales & Orders</a>
    <a href="report.php">Financial Reports</a>
    <a class="logout" href="logout.php">Sign Out</a>
</div>

<div class="main-content">
    <h2>Welcome back, <?= htmlspecialchars($_SESSION['name']) ?></h2>

    <div class="cards">
        <div class="card">
            <h3>Total Orders Received</h3>
            <p>
                <?php 
                $res = $conn->query("SELECT COUNT(*) as total FROM orders");
                $row = $res->fetch_assoc();
                echo $row['total'];
                ?>
            </p>
        </div>

        <div class="card">
            <h3>Total Gross Revenue</h3>
            <p>
                <span class="currency">LKR</span>
                <?php 
                $res = $conn->query("SELECT SUM(total_amount) as total FROM orders");
                $row = $res->fetch_assoc();
                echo number_format($row['total'], 2);
                ?>
            </p>
        </div>
    </div>
</div>

</body>
</html>