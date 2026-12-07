<?php 

DEFINE('DB_USER', 'abra240');
DEFINE('DB_PASSWORD', 'OmenDarkeningShifter');
DEFINE('DB_HOST', 'localhost');
DEFINE('DB_NAME', 'abra240ict301');

//Make connections
$dbc = @mysqli_connect(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME)
OR die('Could not connect to mySQL' . mysqli_error());

?> 