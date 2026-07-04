<?php

include "../includes/auth_check.php";
include "../config/db.php";

/*
AMBIL ORDER READY
*/

$query = mysqli_query(

$conn,

"SELECT *

FROM orders

WHERE status='ready'

ORDER BY id DESC"

);

?>

<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Cashier Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-dark shadow">

<div class="container-fluid">

<span class="navbar-brand">

☕ Iskandar Muda Coffee — Cashier

</span>

</div>

</nav>

<div class="container py-4">

<h3 class="mb-4">

Payment Queue

</h3>

<?php while($order = mysqli_fetch_assoc($query)){ ?>

<div class="card shadow border-0 mb-3">

<div class="card-body">

<h4>

Order #<?php echo $order["id"]; ?>

</h4>

<p>

Table : <?php echo $order["table_id"]; ?>

</p>

<p>

Total : Rp <?php echo number_format($order["total_amount"]); ?>

</p>

<a
href="payment.php?id=<?php echo $order["id"]; ?>"
class="btn btn-primary btn-lg w-100"
>

Process Payment

</a>

</div>

</div>

<?php } ?>

<a href="../auth/logout.php" class="btn btn-danger w-100">

Logout

</a>

</div>

</body>

</html>