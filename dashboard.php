<?php
require_once 'config.php';

$farmer_name = 'Farmer';
if (isset($_GET['id'])) {
    try {
        $stmt = $pdo->prepare('SELECT CONCAT(first_name, " ", last_name) AS name FROM farmers WHERE id = ?');
        $stmt->execute([$_GET['id']]);
        $farmer = $stmt->fetch();
        if ($farmer) {
            $farmer_name = $farmer['name'];
        }
    } catch (PDOException $e) {
        $farmer_name = 'Farmer (Start XAMPP MySQL + import farmer_register.sql)';
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Farmer Dashboard</title>
    <style>
        body {
            margin:0;
            font-family: Arial;
        }
        header {
            background:#0aa64f;
            color:white;
            padding:20px;
            text-align:center;
        }
        .container {
            display:flex;
            justify-content:center;
            gap:30px;
            margin-top:50px;
            flex-wrap:wrap;
        }
        .card {
            width:200px;
            height:120px;
            background:white;
            display:flex;
            align-items:center;
            justify-content:center;
            border:2px solid black;
            cursor:pointer;
            font-size:18px;
            font-weight:bold;
        }
        .card:hover {
            background:lightblue;
        }
    </style>
</head>
<body>

<header>
    <h1>Welcome <?php echo htmlspecialchars($farmer_name); ?>!</h1>
</header>

<div class="container">
    <div class="card">Farm Policy</div>
    <div class="card">Claim Crop</div>
    <div class="card">Payment</div>
    <div class="card">Insurance Agent</div>
</div>

</body>
</html>
