<?php

include "../config/db.php";

$id = $_GET["id"];
$status = $_GET["status"];

/* UPDATE STATUS */

mysqli_query(

$conn,

"UPDATE orders

SET status='$status'

WHERE id='$id'"

);

header("Location: dashboard.php");