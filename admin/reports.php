<?php

include "../includes/auth_check.php";
include "../config/db.php";

/*
REVENUE TODAY
*/

$today = mysqli_fetch_assoc(

mysqli_query(

$conn,

"SELECT SUM(amount_paid) as total

FROM payments

WHERE payment_status='paid'

AND DATE(paid_at)=CURDATE()"

)

);

/*
MONTH REVENUE
*/

$month = mysqli_fetch_assoc(

mysqli_query(

$conn,

"SELECT SUM(amount_paid) as total

FROM payments

WHERE payment_status='paid'

AND MONTH(paid_at)=MONTH(CURDATE())

AND YEAR(paid_at)=YEAR(CURDATE())"

)

);

/*
TOTAL TRANSACTION
*/

$transaction = mysqli_fetch_assoc(

mysqli_query(

$conn,

"SELECT COUNT(*) as total

FROM payments

WHERE payment_status='paid'"

)

);

/*
TOP SELLING MENU
*/

$best_menu = mysqli_query(

$conn,

"SELECT

menu.name,

SUM(order_items.quantity) as sold

FROM order_items

JOIN menu

ON order_items.menu_id = menu.id

GROUP BY menu.id

ORDER BY sold DESC

LIMIT 5"

);

/*
PAYMENT HISTORY
*/

$history = mysqli_query(

$conn,

"SELECT

payments.payment_method,
payments.amount_paid,
payments.paid_at,

orders.id as order_id,
orders.table_id,
orders.created_at

FROM payments

JOIN orders

ON payments.order_id = orders.id

WHERE payments.payment_status='paid'

ORDER BY payments.id DESC"

);

?>

<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Sales Reports</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-dark shadow">

<div class="container-fluid">

<span class="navbar-brand">

☕ Iskandar Muda Coffee — Sales Report

</span>

</div>

</nav>

<div class="container py-4">

<h2 class="mb-4">

Sales Dashboard

</h2>

<!-- SUMMARY -->

<div class="row">

<div class="col-md-4 mb-3">

<div class="card shadow border-0">

<div class="card-body">

<h6>Revenue Today</h6>

<h3>

Rp <?php echo $today["total"] ?? 0; ?>

</h3>

</div>

</div>

</div>

<div class="col-md-4 mb-3">

<div class="card shadow border-0">

<div class="card-body">

<h6>Revenue This Month</h6>

<h3>

Rp <?php echo $month["total"] ?? 0; ?>

</h3>

</div>

</div>

</div>

<div class="col-md-4 mb-3">

<div class="card shadow border-0">

<div class="card-body">

<h6>Total Transactions</h6>

<h3>

<?php echo $transaction["total"]; ?>

</h3>

</div>

</div>

</div>

</div>

<!-- BEST SELLING -->

<div class="card shadow border-0 mt-4">

<div class="card-body">

<h4>

Top Selling Menu

</h4>

<table class="table">

<tr>

<th>Menu</th>
<th>Total Sold</th>

</tr>

<?php while($menu = mysqli_fetch_assoc($best_menu)){ ?>

<tr>

<td>

<?php echo $menu["name"]; ?>

</td>

<td>

<?php echo $menu["sold"]; ?>

</td>

</tr>

<?php } ?>

</table>

</div>

</div>

<!-- HISTORY -->

<div class="card shadow border-0 mt-4">

<div class="card-body">

<h4>

Transaction History

</h4>

<div class="table-responsive">

<table class="table table-bordered">

<tr>

<th>Order</th>
<th>Table</th>
<th>Method</th>
<th>Amount</th>
<th>Order Date</th>
<th>Paid Date</th>

</tr>

<?php while($pay = mysqli_fetch_assoc($history)){ ?>

<tr>

<td>

#<?php echo $pay["order_id"]; ?>

</td>

<td>

<?php echo $pay["table_id"]; ?>

</td>

<td>

<?php echo strtoupper($pay["payment_method"]); ?>

</td>

<td>

Rp <?php echo number_format($pay["amount_paid"]); ?>

</td>

<td>

<?php

echo date(

"d-m-Y H:i",

strtotime($pay["created_at"])

);

?>

</td>

<td>

<?php

echo date(

"d-m-Y H:i",

strtotime($pay["paid_at"])

);

?>

</td>

</tr>

<?php } ?>

</table>

</div>

</div>

</div>

<br>

<a href="dashboard.php" class="btn btn-dark">

Back Dashboard

</a>

</div>

</body>

</html>