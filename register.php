<?php
session_start();
$host = "localhost";
$user = "root";
$pass = "";
$db   = "isdn_db";

$conn = new mysqli($host,$user,$pass,$db);
if($conn->connect_error) die("DB Error: ".$conn->connect_error);

$message = '';
if(isset($_POST['register'])){
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role_id = $_POST['role_id'];

    // Check duplicate email
    $check = $conn->prepare("SELECT user_id FROM users WHERE email=?");
    $check->bind_param("s",$email);
    $check->execute();
    $check->store_result();
    if($check->num_rows > 0){
        $message = "Email already registered!";
    } else {
        $stmt = $conn->prepare("INSERT INTO users (name,email,password,role_id) VALUES (?,?,?,?)");
        $stmt->bind_param("sssi",$name,$email,$password,$role_id);
        if($stmt->execute()){
            $message = "Registered successfully!";
            header("Location: index.php");
            exit;
        } else {
            $message = "Error: ".$conn->error;
        }
    }
}

// Roles list
$roles = [1=>'Admin',2=>'Sales',3=>'RDC',4=>'Logistics',5=>'Driver',6=>'Accounts',7=>'Customer'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>ISDN | Join the Network</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
    :root {
        --isdn-blue: #2563eb;
        --isdn-green: #10b981;
        --navy: #0f172a;
        --text-slate: #475569;
    }

    body {
        margin: 0;
        font-family: 'Inter', sans-serif;
        background: #f8fafc;
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 100vh;
        color: var(--navy);
    }

    .register-card {
        background: #fff;
        padding: 40px;
        border-radius: 20px;
        box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1);
        width: 100%;
        max-width: 450px;
        border: 1px solid #e2e8f0;
    }

    .logo-area {
        text-align: center;
        margin-bottom: 30px;
    }

    .logo-area h1 {
        margin: 0;
        font-size: 1.5rem;
        letter-spacing: -0.5px;
        color: var(--isdn-blue);
    }

    .logo-area p {
        color: var(--text-slate);
        font-size: 0.9rem;
        margin-top: 5px;
    }

    form {
        display: flex;
        flex-direction: column;
        gap: 18px;
    }

    .input-group {
        display: flex;
        flex-direction: column;
        gap: 5px;
        text-align: left;
    }

    label {
        font-size: 0.8rem;
        font-weight: 600;
        color: var(--text-slate);
        margin-left: 5px;
    }

    input, select {
        padding: 12px 16px;
        font-size: 1rem;
        border: 1.5px solid #e2e8f0;
        border-radius: 10px;
        background: #fcfcfd;
        transition: 0.2s;
        font-family: inherit;
    }

    input:focus, select:focus {
        border-color: var(--isdn-blue);
        outline: none;
        box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1);
    }

    button {
        margin-top: 10px;
        padding: 14px;
        background: var(--isdn-blue);
        color: #fff;
        font-size: 1rem;
        font-weight: 700;
        border: none;
        border-radius: 10px;
        cursor: pointer;
        transition: 0.3s;
    }

    button:hover {
        background: #1d4ed8;
        transform: translateY(-1px);
    }

    .alert {
        padding: 12px;
        background: #fef2f2;
        color: #991b1b;
        border-radius: 8px;
        font-size: 0.85rem;
        margin-bottom: 20px;
        border: 1px solid #fee2e2;
    }

    .footer-link {
        text-align: center;
        margin-top: 25px;
        font-size: 0.9rem;
        color: var(--text-slate);
    }

    .footer-link a {
        color: var(--isdn-blue);
        text-decoration: none;
        font-weight: 600;
    }
</style>
</head>
<body>

<div class="register-card">
    <div class="logo-area">
        <h1>IslandLink Registration</h1>
        <p>Assign your role within the distribution network</p>
    </div>

    <?php if($message): ?>
        <div class="alert"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    

    <form method="POST">
        <div class="input-group">
            <label>Full Name</label>
            <input type="text" name="name" placeholder="e.g. Kamal Perera" required>
        </div>

        <div class="input-group">
            <label>Corporate Email</label>
            <input type="email" name="email" placeholder="name@isdn.lk" required>
        </div>

        <div class="input-group">
            <label>Secure Password</label>
            <input type="password" name="password" placeholder="••••••••" required>
        </div>

        <div class="input-group">
            <label>Operational Role</label>
            <select name="role_id" required>
                <option value="">Select your department...</option>
                <?php foreach($roles as $id=>$role): ?>
                    <option value="<?= $id ?>"><?= $role ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <button type="submit" name="register">Initialize Account</button>
    </form>

    <div class="footer-link">
        Already part of the network? <a href="index.php">Login here</a>
    </div>
</div>

</body>
</html>