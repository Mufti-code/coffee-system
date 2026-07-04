<?php

include "../includes/auth_check.php";
include "../config/db.php";

$query = mysqli_query($conn,"SELECT * FROM menu");

?>

<!DOCTYPE html>
<html>

<head>

<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Manage Menu</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-dark shadow">

<div class="container-fluid">

<span class="navbar-brand">

☕ Iskandar Muda Coffee

</span>

</div>

</nav>

<div class="container py-4">

<h2>Manage Menu</h2>

<a href="add_menu.php" class="btn btn-success mb-3">

+ Add Menu

</a>

<div class="table-responsive">

<table class="table table-bordered bg-white shadow">

<tr>

<th>ID</th>
<th>Name</th>
<th>Price</th>
<th>Stock</th>
<th>Action</th>

</tr>

<?php while($menu = mysqli_fetch_assoc($query)){ ?>

<tr>

<td><?php echo $menu["id"]; ?></td>

<td><?php echo $menu["name"]; ?></td>

<td>Rp <?php echo $menu["price"]; ?></td>

<td><?php echo $menu["stock"]; ?></td>

<td>

<a href="edit_menu.php?id=<?php echo $menu["id"]; ?>" class="btn btn-warning btn-sm">

Edit

</a>

<a href="delete_menu.php?id=<?php echo $menu["id"]; ?>" class="btn btn-danger btn-sm">

Delete

</a>

</td>

</tr>

<?php } ?>

</table>

</div>

<a href="dashboard.php" class="btn btn-secondary">

Back

</a>

</div>

</body>

</html>