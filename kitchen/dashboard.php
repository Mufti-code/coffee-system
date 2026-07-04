<?php

include "../includes/auth_check.php";
include "../config/db.php";

/* NEW ORDER */
$new_orders = mysqli_query(
$conn,
"SELECT * FROM orders
WHERE status='pending'
ORDER BY id DESC"
);

/* PREPARING */
$preparing_orders = mysqli_query(
$conn,
"SELECT * FROM orders
WHERE status='preparing'
ORDER BY id DESC"
);

/* READY */
$ready_orders = mysqli_query(
$conn,
"SELECT * FROM orders
WHERE status='ready'
ORDER BY id DESC"
);

?>

<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Kitchen Display</title>

<meta http-equiv="refresh" content="5">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
background:#f5f5f5;
}

.order-card{
border-radius:15px;
margin-bottom:15px;
}

.board{
min-height:600px;
}

</style>

</head>

<body>

<nav class="navbar navbar-dark bg-dark shadow">

<div class="container-fluid">

<span class="navbar-brand">

☕ Iskandar Muda Coffee — Kitchen Display

</span>

</div>

</nav>

<div class="container-fluid py-4">

<div class="row">

<!-- NEW -->

<div class="col-md-4 mb-3">

<div class="card border-0 shadow board">

<div class="card-header bg-danger text-white">

<h4>NEW ORDER</h4>

</div>

<div class="card-body">

<?php while($order = mysqli_fetch_assoc($new_orders)){ ?>

<div class="card order-card shadow">

<div class="card-body">

<h5>Order #<?php echo $order["id"]; ?></h5>

<p>Table <?php echo $order["table_id"]; ?></p>

<hr>

<?php

$items = mysqli_query(
$conn,
"SELECT menu.name, order_items.quantity

FROM order_items

JOIN menu ON order_items.menu_id = menu.id

WHERE order_items.order_id='".$order["id"]."'"
);

while($item = mysqli_fetch_assoc($items)){

echo "<p>".$item["name"]." x ".$item["quantity"]."</p>";

}

?>

<a
href="update_status.php?id=<?php echo $order["id"]; ?>&status=preparing"
class="btn btn-warning w-100"
>

ACCEPT ORDER

</a>

</div>

</div>

<?php } ?>

</div>

</div>

</div>

<!-- PREPARING -->

<div class="col-md-4 mb-3">

<div class="card border-0 shadow board">

<div class="card-header bg-warning">

<h4>PREPARING</h4>

</div>

<div class="card-body">

<?php while($order = mysqli_fetch_assoc($preparing_orders)){ ?>

<div class="card order-card shadow">

<div class="card-body">

<h5>Order #<?php echo $order["id"]; ?></h5>

<p>Table <?php echo $order["table_id"]; ?></p>

<hr>

<?php

$items = mysqli_query(
$conn,
"SELECT menu.name, order_items.quantity

FROM order_items

JOIN menu ON order_items.menu_id = menu.id

WHERE order_items.order_id='".$order["id"]."'"
);

while($item = mysqli_fetch_assoc($items)){

echo "<p>".$item["name"]." x ".$item["quantity"]."</p>";

}

?>

<a
href="update_status.php?id=<?php echo $order["id"]; ?>&status=ready"
class="btn btn-success w-100"
>

MARK READY

</a>

</div>

</div>

<?php } ?>

</div>

</div>

</div>

<!-- READY -->

<div class="col-md-4 mb-3">

<div class="card border-0 shadow board">

<div class="card-header bg-success text-white">

<h4>READY</h4>

</div>

<div class="card-body">

<?php while($order = mysqli_fetch_assoc($ready_orders)){ ?>

<div class="card order-card shadow">

<div class="card-body">

<h5>Order #<?php echo $order["id"]; ?></h5>

<p>Table <?php echo $order["table_id"]; ?></p>

<hr>

<strong>

Waiting Cashier Payment

</strong>

</div>

</div>

<?php } ?>

</div>

</div>

</div>

</div>

<br>

<a href="../auth/logout.php" class="btn btn-danger">

Logout

</a>

</div>

</body>

</html>