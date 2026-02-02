<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 1){ // Admin only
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

$message = '';
if(isset($_POST['add_product'])){
    $name = $_POST['name'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];

    $stmt = $conn->prepare("INSERT INTO products (name, price, stock) VALUES (?,?,?)");
    $stmt->bind_param("sdi", $name, $price, $stock);

    if($stmt->execute()){
        $message = "Product added successfully!";
    } else {
        $message = "Error: ".$conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ISDN | Add Product Portfolio</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-navy: #1e293b;
            --sidebar-active: #334155;
            --isdn-blue: #2563eb;
            --success-green: #10b981;
            --bg-gray: #f8fafc;
            --border-color: #e2e8f0;
        }

        body {
            margin: 0;
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-gray);
            color: #334155;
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
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
        }

        .sidebar h2 {
            font-size: 1.2rem;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 40px;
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
            font-weight: 500;
        }

        .sidebar a:hover, .sidebar a.active {
            background-color: var(--sidebar-active);
            color: #fff;
        }

        .sidebar a.logout {
            margin-top: 40px;
            background-color: rgba(239, 68, 68, 0.1);
            color: #f87171;
            text-align: center;
        }

        .sidebar a.logout:hover {
            background-color: #ef4444;
            color: #fff;
        }

        /* Main Content Layout */
        .main-content {
            margin-left: 250px;
            padding: 50px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .header-section {
            width: 100%;
            max-width: 600px;
            margin-bottom: 30px;
        }

        .header-section h2 {
            margin: 0;
            font-size: 1.75rem;
            color: var(--primary-navy);
        }

        .header-section p {
            color: #64748b;
            margin-top: 5px;
        }

        /* Modern Form Card */
        .form-card {
            width: 100%;
            max-width: 600px;
            background-color: #fff;
            padding: 40px;
            border-radius: 16px;
            box-shadow: 0 10px 15px -3px rgba(0,0,0,0.05);
            border: 1px solid var(--border-color);
        }

        form {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .input-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .input-group label {
            font-size: 0.85rem;
            font-weight: 600;
            color: #475569;
        }

        form input {
            padding: 14px;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            font-size: 1rem;
            background-color: #fcfcfd;
            transition: all 0.2s;
        }

        form input:focus {
            border-color: var(--isdn-blue);
            outline: none;
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1);
            background-color: #fff;
        }

        /* Submit Button */
        form button {
            margin-top: 10px;
            padding: 16px;
            background-color: var(--isdn-blue);
            color: #fff;
            font-size: 1rem;
            font-weight: 600;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: 0.3s;
            box-shadow: 0 4px 6px -1px rgba(37, 99, 235, 0.2);
        }

        form button:hover {
            background-color: #1d4ed8;
            transform: translateY(-1px);
        }

        /* Inventory Success Alert */
        .alert {
            padding: 16px;
            border-radius: 8px;
            text-align: center;
            margin-bottom: 25px;
            font-weight: 500;
            border: 1px solid transparent;
        }

        .alert-success {
            background-color: #ecfdf5;
            color: #065f46;
            border-color: #a7f3d0;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .sidebar { width: 100%; height: auto; position: relative; }
            .main-content { margin-left: 0; padding: 20px; }
            .form-card { padding: 25px; }
        }
    </style>
</head>
<body>

<div class="sidebar">
    <h2>ISDN Admin</h2>
    <a href="admin_dashboard.php">Dashboard Overview</a>
    <a href="products.php">Inventory List</a>
    <a href="add_product.php" class="active">Add New Item</a>
    <a href="view_orders.php">Logistics/Orders</a>
    <a class="logout" href="logout.php">System Logout</a>
</div>

<div class="main-content">
    <div class="header-section">
        <h2>Add New Product</h2>
        <p>Register new SKU into the IslandLink Central Distribution Network.</p>
    </div>

    <div class="form-card">
        <?php if($message): ?>
            <div class="alert alert-success">
                <strong>Success:</strong> <?= htmlspecialchars($message) ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div class="input-group">
                <label>Product Description</label>
                <input type="text" name="name" placeholder="e.g. Household Cleaning Liquid 500ml" required>
            </div>
            
            <div class="input-group">
                <label>Unit Wholesale Price (LKR)</label>
                <input type="number" step="0.01" name="price" placeholder="0.00" required>
            </div>

            <div class="input-group">
                <label>Opening Stock Quantity</label>
                <input type="number" name="stock" placeholder="Enter total units" required>
            </div>

            <button type="submit" name="add_product">Update Central Inventory</button>
        </form>
    </div>
</div>

</body>
</html>