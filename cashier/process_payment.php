<?php

include "../config/db.php";

$order_id = $_POST["order_id"];
$payment_method = $_POST["payment_method"];

/*
AMBIL ORDER
*/

$query = mysqli_query(
$conn,
"SELECT * FROM orders WHERE id='$order_id'"
);

$order = mysqli_fetch_assoc($query);

/*
INSERT PAYMENT + SIMPAN TANGGAL BAYAR
*/

mysqli_query(

$conn,

"INSERT INTO payments

(order_id,payment_method,amount_paid,payment_status,paid_at)

VALUES

(

'$order_id',

'$payment_method',

'".$order["total_amount"]."',

'paid',

NOW()

)"

);

/*
UPDATE ORDER STATUS
*/

mysqli_query(

$conn,

"UPDATE orders

SET status='completed'

WHERE id='$order_id'"

);

?>

<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Payment Success</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container py-5">

<div class="card shadow border-0 text-center">

<div class="card-body p-5">

<h2>✅ Payment Success</h2>

<p>Transaction saved successfully</p>

<a href="dashboard.php" class="btn btn-dark">

Back Dashboard

</a>

</div>

</div>

</div>

</body>

</html>