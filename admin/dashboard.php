<?php

include "../includes/auth_check.php";
include "../config/db.php";

$sales = mysqli_fetch_assoc(mysqli_query(
$conn,
"SELECT SUM(amount_paid) as total FROM payments WHERE payment_status='paid'"
));

$orders = mysqli_fetch_assoc(mysqli_query(
$conn,
"SELECT COUNT(*) as total FROM orders WHERE status='completed'"
));

?>

<!DOCTYPE html>
<html>

<head>

<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-dark shadow">

<div class="container-fluid">

<span class="navbar-brand">

☕ Iskandar Muda Coffee

</span>

</div>

</nav>

<div class="container py-4">

<h2>

Owner Dashboard

</h2>

<div class="row mt-4">

<div class="col-12 col-md-6 mb-3">

<div class="card shadow border-0">

<div class="card-body">

<h5>Total Revenue</h5>

<h2>

Rp <?php echo $sales["total"] ?? 0; ?>

</h2>

</div>

</div>

</div>

<div class="col-12 col-md-6 mb-3">

<div class="card shadow border-0">

<div class="card-body">

<h5>Total Orders</h5>

<h2>

<?php echo $orders["total"]; ?>

</h2>

</div>

</div>

</div>

</div>

<div class="mt-3">

<a href="menu.php" class="btn btn-primary btn-lg">

Manage Menu

</a>

<a href="qr_menu.php" class="btn btn-dark btn-lg">

Generate QR

</a>

<a href="reports.php" class="btn btn-success btn-lg">

Sales Report

</a>

<a href="reset_data.php"
class="btn btn-warning btn-lg">

Reset Test Data

</a>
</a>

<a href="../auth/logout.php" class="btn btn-danger btn-lg">

Logout

</a>

</div>

</div>

</body>

</html>