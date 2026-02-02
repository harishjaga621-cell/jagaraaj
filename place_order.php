<?php
session_start();

// Login check
if(!isset($_SESSION['user_id'])){
    header("Location: index.php");
    exit;
}

// DB connection
$host = "localhost";
$user = "root";
$pass = "";
$db   = "isdn_db";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) die("DB Error: ".$conn->connect_error);

$message = '';

// Fetch products
$products_res = $conn->query("SELECT * FROM products");

// Fetch drivers (role_id = 5)
$drivers_res = $conn->query("SELECT user_id, name FROM users WHERE role_id=5");
$drivers = [];
while($d = $drivers_res->fetch_assoc()){
    $drivers[] = $d;
}

if(isset($_POST['place_order'])){

    $product_id = (int)$_POST['product_id'];
    $quantity   = (int)$_POST['quantity'];
    $customer_name  = trim($_POST['customer_name']);
    $customer_email = trim($_POST['customer_email']);

    // Check product exists
    $stmt = $conn->prepare("SELECT name, stock, price FROM products WHERE product_id=?");
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $product = $stmt->get_result()->fetch_assoc();

    if(!$product){
        $message = "Product not found!";
    } elseif($quantity > $product['stock']){
        $message = "Cannot place order. Only {$product['stock']} units available.";
    } elseif(count($drivers) == 0){
        $message = "No drivers available to assign!";
    } else {
        $total_amount = $product['price'] * $quantity;

        // Insert order
        $stmt2 = $conn->prepare("INSERT INTO orders (customer_name, customer_email, total_amount, order_status) VALUES (?, ?, ?, 'Pending')");
        $stmt2->bind_param("ssd", $customer_name, $customer_email, $total_amount);
        $stmt2->execute();
        $order_id = $stmt2->insert_id;

        // Update product stock
        $new_stock = $product['stock'] - $quantity;
        $stmt3 = $conn->prepare("UPDATE products SET stock=? WHERE product_id=?");
        $stmt3->bind_param("ii", $new_stock, $product_id);
        $stmt3->execute();

        // Assign driver (round-robin)
        $driver_index = $order_id % count($drivers);
        $driver_id = $drivers[$driver_index]['user_id'];

        // Insert delivery record
        $stmt4 = $conn->prepare("INSERT INTO delivery (order_id, driver_id, status) VALUES (?, ?, 'Pending')");
        $stmt4->bind_param("ii", $order_id, $driver_id);
        $stmt4->execute();

        $message = "Order placed successfully! Assigned to driver: ".$drivers[$driver_index]['name'];
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ISDN | Procurement Portal</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-navy: #0f172a;
            --isdn-blue: #2563eb;
            --bg-gray: #f8fafc;
            --border-soft: #e2e8f0;
        }

        body {
            margin: 0;
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-gray);
            color: #1e293b;
            display: flex;
        }

        /* Sidebar - Uniform with System */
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
            color: var(--isdn-blue);
            text-align: center;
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

        /* Main Content Container */
        .main-content {
            margin-left: 250px;
            padding: 50px;
            width: 100%;
            display: flex;
            justify-content: center;
        }

        .order-container {
            background: #fff;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
            border: 1px solid var(--border-soft);
            width: 100%;
            max-width: 550px;
        }

        .order-container h2 {
            margin-top: 0;
            font-size: 1.75rem;
            color: var(--primary-navy);
            text-align: center;
            margin-bottom: 10px;
        }

        .order-container p.subtitle {
            text-align: center;
            color: #64748b;
            margin-bottom: 30px;
            font-size: 0.95rem;
        }

        /* Form Styling */
        form {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        label {
            font-size: 0.85rem;
            font-weight: 600;
            color: #475569;
        }

        input, select {
            padding: 14px;
            font-size: 1rem;
            border: 1.5px solid var(--border-soft);
            border-radius: 10px;
            background: #fcfcfd;
            transition: 0.2s;
        }

        input:focus, select:focus {
            border-color: var(--isdn-blue);
            outline: none;
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1);
        }

        button {
            padding: 16px;
            background-color: var(--isdn-blue);
            color: #fff;
            font-size: 1rem;
            font-weight: 700;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            transition: 0.3s;
            margin-top: 10px;
        }

        button:hover {
            background-color: #1d4ed8;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.2);
        }

        .alert {
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 25px;
            font-size: 0.95rem;
            font-weight: 500;
            text-align: center;
        }

        .alert-info {
            background-color: #ecfdf5;
            color: #065f46;
            border: 1px solid #a7f3d0;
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
    <a href="customer_dashboard.php">Dashboard</a>
    <a href="place_order.php" style="color: #fff; background: rgba(255,255,255,0.1);">New Order</a>
    <a href="view_orders.php">My Orders</a>
    <a href="logout.php" style="margin-top: 50px; color: #f87171;">Logout</a>
</div>

<div class="main-content">
    <div class="order-container">
        <h2>Place New Order</h2>
        <p class="subtitle">Request products from the nearest distribution center.</p>

        <?php if($message): ?>
            <div class="alert alert-info">✓ <?= htmlspecialchars($message) ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label>Billing Entity</label>
                <input type="text" name="customer_name" value="<?= htmlspecialchars($_SESSION['name'] ?? '') ?>" required>
            </div>

            <div class="form-group">
                <label>Contact Email</label>
                <input type="email" name="customer_email" value="<?= htmlspecialchars($_SESSION['email'] ?? '') ?>" required>
            </div>

            <div class="form-group">
                <label>Select Inventory Item</label>
                <select name="product_id" required>
                    <option value="">Choose a product...</option>
                    <?php while($row = $products_res->fetch_assoc()): ?>
                        <option value="<?= $row['product_id'] ?>">
                            <?= htmlspecialchars($row['name']) ?> — LKR <?= number_format($row['price'], 2) ?> 
                            (Stock: <?= $row['stock'] ?>)
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="form-group">
                <label>Order Quantity</label>
                <input type="number" name="quantity" placeholder="0" min="1" required>
            </div>

            <button type="submit" name="place_order">Confirm & Dispatch Order</button>
        </form>
    </div>
</div>

</body>
</html>