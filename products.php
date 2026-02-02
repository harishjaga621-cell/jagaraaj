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
    <title>ISDN | Product Master List</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-navy: #0f172a;
            --sidebar-dark: #1e293b;
            --accent-blue: #3b82f6;
            --bg-gray: #f8fafc;
            --success-green: #10b981;
            --warning-amber: #f59e0b;
        }

        body {
            margin: 0;
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-gray);
            color: #1e293b;
        }

        /* Sidebar - Uniform Corporate Branding */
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
            display: block;
            color: #94a3b8;
            text-decoration: none;
            padding: 12px 15px;
            border-radius: 8px;
            margin-bottom: 8px;
            transition: 0.3s;
        }

        .sidebar a:hover {
            background-color: var(--sidebar-dark);
            color: #fff;
        }

        /* Main Content */
        .main-content {
            margin-left: 250px;
            padding: 50px;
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
            font-weight: 700;
        }

        /* Modern Table Card */
        .table-container {
            background: #fff;
            padding: 25px;
            border-radius: 16px;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
            border: 1px solid #e2e8f0;
        }

        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
        }

        th {
            background-color: #f8fafc;
            color: #64748b;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.05em;
            padding: 18px;
            text-align: left;
            border-bottom: 2px solid #f1f5f9;
        }

        td {
            padding: 16px 18px;
            border-bottom: 1px solid #f1f5f9;
            font-size: 0.95rem;
        }

        .price-tag {
            font-weight: 600;
            color: var(--primary-navy);
        }

        .stock-indicator {
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 700;
        }

        .in-stock { background: #ecfdf5; color: var(--success-green); }
        .low-stock { background: #fff7ed; color: var(--warning-amber); }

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
    <a href="products.php" style="background: var(--sidebar-dark); color: #fff;">Product Master</a>
    <a href="view_orders.php">Active Orders</a>
    <a href="inventory.php">Inventory Control</a>
    <a href="logout.php" style="color: #f87171; margin-top: 50px;">Logout</a>
</div>

<div class="main-content">
    <div class="header-flex">
        <h2>Product Master List</h2>
        <div style="font-size: 0.85rem; color: #64748b;">
            Total Managed SKUs: <strong><?php echo $conn->query("SELECT product_id FROM products")->num_rows; ?></strong>
        </div>
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>SKU ID</th>
                    <th>Product Name</th>
                    <th>Unit Price (LKR)</th>
                    <th>National Stock</th>
                    <th>Availability</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $res = $conn->query("SELECT * FROM products ORDER BY name ASC");
                while($row = $res->fetch_assoc()){
                    $stock_class = ($row['stock'] > 10) ? 'in-stock' : 'low-stock';
                    $stock_label = ($row['stock'] > 10) ? 'AVAILABLE' : 'LOW STOCK';
                    
                    echo "<tr>
                            <td style='color: #94a3b8; font-weight: 600;'>#PRD-".$row['product_id']."</td>
                            <td style='font-weight: 500;'>".htmlspecialchars($row['name'])."</td>
                            <td class='price-tag'>".number_format($row['price'], 2)."</td>
                            <td>".htmlspecialchars($row['stock'])." Units</td>
                            <td><span class='stock-indicator $stock_class'>$stock_label</span></td>
                          </tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>