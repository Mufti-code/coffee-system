<?php

session_start();

$menu_id = $_GET["menu"];
$action = $_GET["action"];
$table_id = $_GET["table"];

if(isset($_SESSION["cart"][$menu_id])){

    if($action == "plus"){

        $_SESSION["cart"][$menu_id]++;

    }

    if($action == "minus"){

        $_SESSION["cart"][$menu_id]--;

        if($_SESSION["cart"][$menu_id] <= 0){

            unset($_SESSION["cart"][$menu_id]);

        }

    }

}

if(empty($_SESSION["cart"])){

    unset($_SESSION["cart"]);

}

header("Location: cart.php?table=".$table_id);
exit;