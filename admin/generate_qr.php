<?php

$table = $_GET["table"];

/*
LINK CUSTOMER
*/

$link =

"https://coffee-system-production.up.railway.app/customer/index.php?table=".$table;

/*
ENCODE URL
*/

$encoded = urlencode($link);

/*
API QR
*/

$qr_url =

"https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=".$encoded;

?>

<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>QR Code</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container py-5">

<div class="card shadow border-0 text-center">

<div class="card-body p-4">

<h2>

QR Code Table <?php echo $table; ?>

</h2>

<p class="text-muted">

Scan to order at

<br>

☕ Iskandar Muda Coffee

</p>

<img
src="<?php echo $qr_url; ?>"
class="img-fluid"
>

<br><br>

<a
href="<?php echo $qr_url; ?>"
download
class="btn btn-success"
>

Download QR

</a>

<br><br>

<a
href="qr_menu.php"
class="btn btn-secondary"
>

Back

</a>

</div>

</div>

</div>

</body>

</html>