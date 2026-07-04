<?php

$host = "localhost";
$user = "root";
$password = "";
$database = "coffee_system";

$conn = mysqli_connect(
    $host,
    $user,
    $password,
    $database
);

if(!$conn){

    die("Database failed : " . mysqli_connect_error());

}