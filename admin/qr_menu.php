<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Generate QR</title>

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

<h2 class="mb-4">

Generate QR Code Per Table

</h2>

<div class="row">

<?php for($i=1;$i<=20;$i++){ ?>

<div class="col-6 col-md-3 mb-3">

<a
href="generate_qr.php?table=<?php echo $i; ?>"
class="btn btn-primary w-100 p-3"
>

Table <?php echo $i; ?>

</a>

</div>

<?php } ?>

</div>

<a href="dashboard.php" class="btn btn-secondary mt-3">

Back Dashboard

</a>

</div>

</body>

</html>