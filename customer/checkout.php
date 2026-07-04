<?php

session_start();

include "../config/db.php";

/*
CEK CART
*/

if(!isset($_SESSION["cart"]) || empty($_SESSION["cart"])){

die("Cart is empty");

}

$table_id = $_GET["table"];

$total = 0;

/*
CREATE ORDER
STATUS DEFAULT = pending
*/

mysqli_query(

$conn,

"INSERT INTO orders(table_id,status)

VALUES(

'$table_id',

'pending'

)"

);

$order_id = mysqli_insert_id($conn);

/*
INSERT ORDER ITEMS
*/

foreach($_SESSION["cart"] as $menu_id => $qty){

$query = mysqli_query(

$conn,

"SELECT * FROM menu

WHERE id='$menu_id'"

);

$item = mysqli_fetch_assoc($query);

$subtotal = $item["price"] * $qty;

$total += $subtotal;

/*
SAVE ITEM
*/

mysqli_query(

$conn,

"INSERT INTO order_items

(order_id,menu_id,quantity,price,subtotal)

VALUES

(

'$order_id',

'$menu_id',

'$qty',

'".$item["price"]."',

'$subtotal'

)"

);

}

/*
UPDATE TOTAL ORDER
*/

mysqli_query(

$conn,

"UPDATE orders

SET total_amount='$total'

WHERE id='$order_id'"

);

/*
CLEAR CART
*/

unset($_SESSION["cart"]);

?>

<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Order Success</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container py-5 text-center">

<div class="card shadow border-0">

<div class="card-body p-5">

<h2>

✅ Order Success

</h2>

<p class="mt-3">

Your order has been sent to kitchen.

</p>

<h4>

☕ Iskandar Muda Coffee

</h4>

<a

href="index.php?table=<?php echo $table_id; ?>"

class="btn btn-dark mt-3"

>

Order Again

</a>

</div>

</div>

</div>

</body>

</html>