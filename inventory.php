<?php
session_start();
if(!isset($_SESSION['user_id']) || ($_SESSION['role_id'] != 1 && $_SESSION['role_id'] != 3)){ 
    // Admin and RDC only
    header("Location: index.php");
    exit;
}

$host = "localhost";
$user = "root";
$pass = "";
$db   = "isdn_db";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) die("Database Connection Failed: ".$conn->connect_error);

$message = '';
if(isset($_POST['update_inventory'])){
    $inventory_id = $_POST['inventory_id'];
    $quantity = $_POST['quantity'];

    $stmt = $conn->prepare("UPDATE inventory SET quantity=?, updated_at=NOW() WHERE inventory_id=?");
    $stmt->bind_param("ii", $quantity, $inventory_id);

    if($stmt->execute()){
        $message = "Inventory updated successfully!";
    } else {
        $message = "Error: ".$conn->error;
    }
}

// Fetch all inventory
$res = $conn->query("SELECT * FROM inventory ORDER BY inventory_id ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ISDN | RDC Inventory Control</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-navy: #0f172a;
            --sidebar-dark: #1e293b;
            --accent-blue: #2563eb;
            --bg-gray: #f8fafc;
            --success-green: #10b981;
            --danger-red: #ef4444;
            --border-color: #e2e8f0;
        }

        body {
            margin: 0;
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-gray);
            color: #1e293b;
        }

        /* Sidebar Navigation */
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
            color: var(--accent-blue);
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

        .sidebar a:hover, .sidebar a.active {
            background-color: var(--sidebar-dark);
            color: #fff;
        }

        /* Main Layout */
        .main-content {
            margin-left: 250px;
            padding: 50px;
        }

        .header-section {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .header-section h2 {
            margin: 0;
            font-size: 1.75rem;
            color: var(--primary-navy);
        }

        /* Table Card Container */
        .inventory-card {
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
            border: 1px solid var(--border-color);
            overflow: hidden;
        }

        table {
            width: 100%;
            border-collapse: collapse;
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
            border-bottom: 2px solid var(--border-color);
        }

        td {
            padding: 16px 18px;
            border-bottom: 1px solid #f1f5f9;
            font-size: 0.95rem;
        }

        /* Status Badge */
        .stock-badge {
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 700;
        }
        .healthy { background: #ecfdf5; color: var(--success-green); }
        .low { background: #fef2f2; color: var(--danger-red); }

        /* Form Inputs */
        input[type="number"] {
            width: 80px;
            padding: 8px;
            border: 1px solid var(--border-color);
            border-radius: 6px;
            font-family: inherit;
            font-weight: 600;
        }

        button[name="update_inventory"] {
            background-color: var(--accent-blue);
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 6px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.2s;
        }

        button:hover { background-color: #1d4ed8; }

        .alert {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-weight: 500;
            text-align: center;
        }
        .alert-success { background: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; }

        @media (max-width: 1024px) {
            .sidebar { width: 70px; padding: 10px; }
            .sidebar h2, .sidebar a span { display: none; }
            .main-content { margin-left: 70px; }
        }
    </style>
</head>
<body>

<div class="sidebar">
    <h2>ISDN RDC</h2>
    <a href="rdc_dashboard.php">Overview</a>
    <a href="inventory.php" class="active">Stock Management</a>
    <a href="rdc_orders.php">Incoming Orders</a>
    <a href="logout.php" style="color: #f87171; margin-top: 50px;">Logout</a>
</div>

<div class="main-content">
    <div class="header-section">
        <h2>Regional Inventory Control</h2>
        <div style="font-size: 0.9rem; color: #64748b;">Current RDC: <strong>Central Province</strong></div>
    </div>

    <?php if($message): ?>
        <div class="alert alert-success">✓ <?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    

    <div class="inventory-card">
        <table>
            <thead>
                <tr>
                    <th>SKU ID</th>
                    <th>Product Description</th>
                    <th>Current Level</th>
                    <th>Stock Status</th>
                    <th>Last Sync</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $res->fetch_assoc()): ?>
                <tr>
                    <form method="POST">
                        <td style="font-weight: 600; color: #64748b;">#<?= $row['inventory_id'] ?></td>
                        <td style="font-weight: 500;"><?= htmlspecialchars($row['product_name']) ?></td>
                        <td>
                            <input type="number" name="quantity" value="<?= $row['quantity'] ?>" required>
                        </td>
                        <td>
                            <?php if($row['quantity'] > 20): ?>
                                <span class="stock-badge healthy">HEALTHY</span>
                            <?php else: ?>
                                <span class="stock-badge low">LOW STOCK</span>
                            <?php endif; ?>
                        </td>
                        <td style="color: #94a3b8; font-size: 0.85rem;">
                            <?= date('d M, H:i', strtotime($row['updated_at'])) ?>
                        </td>
                        <td>
                            <input type="hidden" name="inventory_id" value="<?= $row['inventory_id'] ?>">
                            <button type="submit" name="update_inventory">Sync Stock</button>
                        </td>
                    </form>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>