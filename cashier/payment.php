<?php

include "../config/db.php";

$order_id = $_GET["id"];

$query = mysqli_query(

$conn,

"SELECT * FROM orders WHERE id='$order_id'"

);

$order = mysqli_fetch_assoc($query);

?>

<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Payment</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container py-5">

<div class="card shadow border-0">

<div class="card-body">

<h3>

Payment Order #<?php echo $order_id; ?>

</h3>

<hr>

<h4>

Total : Rp <?php echo $order["total_amount"]; ?>

</h4>

<form action="process_payment.php" method="POST">

<input
type="hidden"
name="order_id"
value="<?php echo $order_id; ?>"
>

<select name="payment_method" class="form-select mt-3">

<option value="cash">Cash</option>

<option value="qris">QRIS</option>

<option value="transfer">Transfer</option>

</select>

<button class="btn btn-success btn-lg w-100 mt-3">

Confirm Payment

</button>

</form>

</div>

</div>

</div>

</body>

</html>