<?php
include "inc.functions.php";

$hostname = "localhost";
$username = "root";
$password = "";
$database = "northwind";


$conn = mysqli_connect($hostname, $username, $password, $database);


// test connection
// if($conn) {
//     pr($conn);
//     echo "$database connected successfully!";
// }


?>