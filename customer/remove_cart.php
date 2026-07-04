<?php

session_start();

$menu_id = $_GET["menu"];
$table_id = $_GET["table"];

if(isset($_SESSION["cart"][$menu_id])){

    unset($_SESSION["cart"][$menu_id]);

}

/* kalau cart kosong */

if(empty($_SESSION["cart"])){

    unset($_SESSION["cart"]);

}

header("Location: cart.php?table=".$table_id);
exit;