<?php

include "../config/db.php";

if(isset($_POST["submit"])){

$name = $_POST["name"];
$price = $_POST["price"];
$stock = $_POST["stock"];

mysqli_query(
$conn,
"INSERT INTO menu(name,price,stock)

VALUES('$name','$price','$stock')"
);

header("Location: menu.php");

}

?>

<!DOCTYPE html>
<html>

<head>

<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Add Menu</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container py-4">

<div class="card shadow">

<div class="card-body">

<h3>Add Menu</h3>

<form method="POST">

<input
type="text"
name="name"
placeholder="Menu Name"
class="form-control mb-3"
required
>

<input
type="number"
name="price"
placeholder="Price"
class="form-control mb-3"
required
>

<input
type="number"
name="stock"
placeholder="Stock"
class="form-control mb-3"
required
>

<button name="submit" class="btn btn-success w-100">

Save Menu

</button>

</form>

</div>

</div>

</div>

</body>

</html>