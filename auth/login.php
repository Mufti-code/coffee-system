<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Login</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container">

<div class="row vh-100 justify-content-center align-items-center">

<div class="col-lg-4 col-md-6">

<div class="card shadow-lg border-0 rounded-4">

<div class="card-body p-4">

<h2 class="text-center mb-4">

☕ Iskandar Muda Coffee

</h2>

<p class="text-center text-muted">

POS Management System

</p>

<form action="login_process.php" method="POST">

<div class="mb-3">

<label>Email</label>

<input
type="email"
name="email"
class="form-control form-control-lg"
required
>

</div>

<div class="mb-3">

<label>Password</label>

<input
type="password"
name="password"
class="form-control form-control-lg"
required
>

</div>

<button class="btn btn-dark btn-lg w-100">

Login

</button>

</form>

</div>

</div>

</div>

</div>

</div>

</body>

</html>