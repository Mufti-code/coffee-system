<?php

include "../config/db.php";

/* disable foreign key sementara */
mysqli_query($conn,"SET FOREIGN_KEY_CHECKS=0");

/* hapus data transaksi */
mysqli_query($conn,"TRUNCATE TABLE order_items");
mysqli_query($conn,"TRUNCATE TABLE payments");
mysqli_query($conn,"TRUNCATE TABLE orders");

/* enable lagi */
mysqli_query($conn,"SET FOREIGN_KEY_CHECKS=1");

header("Location: dashboard.php");