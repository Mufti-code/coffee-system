<?php

include "../config/db.php";

$id = $_GET["id"];

$query = mysqli_query($conn,"SELECT * FROM menu WHERE id='$id'");

$data = mysqli_fetch_assoc($query);

if(isset($_POST["update"])){

$name = $_POST["name"];
$price = $_POST["price"];
$stock = $_POST["stock"];

mysqli_query(

$conn,

"UPDATE menu

SET name='$name',

price='$price',

stock='$stock'

WHERE id='$id'"

);

header("Location: menu.php");

}

?>

<!DOCTYPE html>
<html>

<head>

<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Edit Menu</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container py-4">

<div class="card shadow">

<div class="card-body">

<h3>Edit Menu</h3>

<form method="POST">

<input
type="text"
name="name"
value="<?php echo $data["name"]; ?>"
class="form-control mb-3"
>

<input
type="number"
name="price"
value="<?php echo $data["price"]; ?>"
class="form-control mb-3"
>

<input
type="number"
name="stock"
value="<?php echo $data["stock"]; ?>"
class="form-control mb-3"
>

<button name="update" class="btn btn-primary w-100">

Update Menu

</button>

</form>

</div>

</div>

</div>

</body>

</html>