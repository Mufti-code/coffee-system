<?php

session_start();

include "../config/db.php";

$email = $_POST["email"];
$password = $_POST["password"];

$query = mysqli_query(
$conn,
"SELECT * FROM users WHERE email='$email'"
);

$user = mysqli_fetch_assoc($query);

if($user){

if($password == $user["password"]){

$_SESSION["user"] = $user;

if($user["role"] == "admin"){

header("Location: ../admin/dashboard.php");

}

elseif($user["role"] == "cashier"){

header("Location: ../cashier/dashboard.php");

}

elseif($user["role"] == "kitchen"){

header("Location: ../kitchen/dashboard.php");

}

}

else{

echo "Wrong Password";

}

}

else{

echo "User Not Found";

}