<?php

session_start();

$menu_id = $_GET["menu"];
$table_id = $_GET["table"];

if(isset($_SESSION["cart"][$menu_id])){

    $_SESSION["cart"][$menu_id]++;

} else {

    $_SESSION["cart"][$menu_id] = 1;

}

header("Location: index.php?table=".$table_id);
exit;