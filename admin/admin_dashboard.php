<?php
include 'db.php';

// Get counts
$boys_count = $conn->query("SELECT COUNT(*) AS total FROM boys_hostels")->fetch_assoc()['total'];
$girls_count = $conn->query("SELECT COUNT(*) AS total FROM girls_hostels")->fetch_assoc()['total'];
$rental_count = $conn->query("SELECT COUNT(*) AS total FROM rental_homes")->fetch_assoc()['total'];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard - Nivas</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background: #f5f5f5;
        }
        h1 {
            text-align: center;
            margin-bottom: 30px;
        }
        .dashboard {
            display: flex;
            justify-content: center;
            gap: 20px;
            flex-wrap: wrap;
        }
        .card {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0px 3px 8px rgba(0,0,0,0.1);
            text-align: center;
            width: 250px;
        }
        .card h2 {
            margin-bottom: 10px;
        }
        .card p {
            font-size: 16px;
            margin-bottom: 20px;
        }
        .btn {
            display: inline-block;
            padding: 8px 12px;
            margin: 5px;
            border: none;
            border-radius: 6px;
            background: #4CAF50;
            color: white;
            text-decoration: none;
            font-size: 14px;
            transition: background 0.3s;
        }
        .btn:hover {
            background: #45a049;
        }
        .btn.secondary {
            background: #2196F3;
        }
        .btn.secondary:hover {
            background: #1976D2;
        }
    </style>
</head>
<body>

<h1>🏠 Nivas Admin Dashboard</h1>

<div class="dashboard">
    <div class="card">
        <h2>Boys Hostels</h2>
        <p>Total: <?php echo $boys_count; ?></p>
        <a href="add_boys_hostel.php" class="btn">Add</a>
        <a href="display_boys_hostel.php" class="btn secondary">View</a>
    </div>

    <div class="card">
        <h2>Girls Hostels</h2>
        <p>Total: <?php echo $girls_count; ?></p>
        <a href="add_girls_hostel.php" class="btn">Add</a>
        <a href="display_girls_hostel.php" class="btn secondary">View</a>
    </div>

    <div class="card">
        <h2>Rental Homes</h2>
        <p>Total: <?php echo $rental_count; ?></p>
        <a href="add_rental_home.php" class="btn">Add</a>
        <a href="display_rental_home.php" class="btn secondary">View</a>
    </div>
</div>

</body>
</html>
