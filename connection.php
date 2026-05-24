<?php
$db_server   = "sql100.infinityfree.com";
$db_username = "if0_38450349";
$db_password = "REPLACE_WITH_DB_PASSWORD"; // change if you exposed it
$db_name     = "if0_38450349_portfolioz";

$db_connect = mysqli_connect($db_server, $db_username, $db_password, $db_name);

if (!$db_connect) {
  die("Database connection failed: " . mysqli_connect_error());
}
?>
