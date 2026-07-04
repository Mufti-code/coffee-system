<?php

session_start();

include "../config/db.php";

$table_id = $_GET["table"];

/*
AMBIL MENU YANG TERSEDIA
*/
$query = mysqli_query(
    $conn,
    "SELECT * FROM menu WHERE is_available=1"
);

/*
HITUNG TOTAL ITEM DI CART
*/
$cart_count = 0;

if(isset($_SESSION["cart"])){

    $cart_count = array_sum($_SESSION["cart"]);

}

?>

<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Order Menu</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

.menu-card{

    border-radius:16px;

    transition:0.2s;

}

.menu-card:hover{

    transform:scale(1.01);

}

.floating-cart{

    position:fixed;

    bottom:20px;

    right:20px;

    z-index:999;

    border-radius:50px;

    padding:14px 20px;

}

</style>

</head>

<body class="bg-light">

<!-- NAVBAR -->

<nav class="navbar navbar-dark bg-dark shadow">

<div class="container-fluid">

<span class="navbar-brand">

☕ Iskandar Muda Coffee

</span>

<a
href="cart.php?table=<?php echo $table_id; ?>"
class="btn btn-success"
>

🛒 Cart (<?php echo $cart_count; ?>)

</a>

</div>

</nav>

<div class="container py-4">

<h4 class="text-center mb-4">

Table <?php echo $table_id; ?>

</h4>

<div class="row">

<?php while($menu = mysqli_fetch_assoc($query)){ ?>

<div class="col-12 col-md-6 mb-3">

<div class="card shadow border-0 h-100 menu-card">

<div class="card-body">

<h5>

<?php echo $menu["name"]; ?>

</h5>

<p class="text-muted">

Rp <?php echo number_format($menu["price"]); ?>

</p>

<p>

Stock :
<strong>

<?php echo $menu["stock"]; ?>

</strong>

</p>

<?php if($menu["stock"] <= 0){ ?>

<button class="btn btn-secondary w-100" disabled>

Out of Stock

</button>

<?php } else { ?>

<a
href="add_to_cart.php?table=<?php echo $table_id; ?>&menu=<?php echo $menu["id"]; ?>"
class="btn btn-dark w-100"
>

Add To Cart

</a>

<?php } ?>

</div>

</div>

</div>

<?php } ?>

</div>

</div>

<!-- FLOATING CART MOBILE -->

<a
href="cart.php?table=<?php echo $table_id; ?>"
class="btn btn-success shadow floating-cart"
>

🛒 <?php echo $cart_count; ?>

</a>

</body>

</html>