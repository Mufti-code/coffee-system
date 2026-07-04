<?php

session_start();
include "../config/db.php";

$table_id = $_GET["table"];
$total = 0;

?>

<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Your Cart</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

.cart-card{

    border-radius:18px;

}

.qty-btn{

    width:40px;

    height:40px;

    font-size:20px;

    padding:0;

}

.sticky-checkout{

    position:sticky;

    bottom:0;

}

</style>

</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-dark shadow">

<div class="container-fluid">

<span class="navbar-brand">

🛒 Your Cart

</span>

</div>

</nav>

<div class="container py-4">

<?php if(!isset($_SESSION["cart"]) || empty($_SESSION["cart"])){ ?>

<div class="card shadow border-0 cart-card">

<div class="card-body text-center p-5">

<h3>Cart Kosong</h3>

<p>

Belum ada menu dipilih.

</p>

<a

href="index.php?table=<?php echo $table_id; ?>"

class="btn btn-dark"

>

Back To Menu

</a>

</div>

</div>

<?php } else { ?>

<!-- ITEM LOOP -->

<?php foreach($_SESSION["cart"] as $menu_id => $qty){

$query = mysqli_query(
$conn,
"SELECT * FROM menu WHERE id='$menu_id'"
);

$item = mysqli_fetch_assoc($query);

$subtotal = $item["price"] * $qty;
$total += $subtotal;

?>

<div class="card shadow border-0 mb-3 cart-card">

<div class="card-body">

<div class="d-flex justify-content-between">

<div>

<h5>

<?php echo $item["name"]; ?>

</h5>

<p class="text-muted mb-1">

Rp <?php echo number_format($item["price"]); ?>

</p>

<p>

Subtotal :

<strong>

Rp <?php echo number_format($subtotal); ?>

</strong>

</p>

</div>

<a

href="remove_cart.php?menu=<?php echo $menu_id; ?>&table=<?php echo $table_id; ?>"

class="btn btn-outline-danger"

>

✕ Remove

</a>

</div>

<hr>

<div class="d-flex align-items-center gap-2">

<a

href="update_cart.php?menu=<?php echo $menu_id; ?>&action=minus&table=<?php echo $table_id; ?>"

class="btn btn-secondary qty-btn"

>

-

</a>

<span>

<b>Qty : <?php echo $qty; ?></b>

</span>

<a

href="update_cart.php?menu=<?php echo $menu_id; ?>&action=plus&table=<?php echo $table_id; ?>"

class="btn btn-secondary qty-btn"

>

+

</a>

</div>

</div>

</div>

<?php } ?>

<!-- CHECKOUT BOX -->

<div class="card shadow border-0 cart-card sticky-checkout">

<div class="card-body">

<h3>

Total :

Rp <?php echo number_format($total); ?>

</h3>

<a

href="checkout.php?table=<?php echo $table_id; ?>"

class="btn btn-success btn-lg w-100 mt-3"

>

Checkout Order

</a>

<a

href="index.php?table=<?php echo $table_id; ?>"

class="btn btn-dark w-100 mt-2"

>

Add More Menu

</a>

</div>

</div>

<?php } ?>

</div>

</body>

</html>