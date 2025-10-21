<?php

 
define('BASE_PATH','http://localhost:8070/bnk/index.php');
define('DB_HOST', 'localhost');
define('DB_NAME', 'bnkq');
define('DB_USER','mani');
define('DB_PASSWORD','mani');

$con=mysqli_connect(DB_HOST,DB_USER,DB_PASSWORD) or die("Failed to connect to MySQL: " . mysqli_error($con));
$db=mysqli_select_db($con,DB_NAME) or die("Failed to connect to MySQL: " . mysqli_error($con));

?>