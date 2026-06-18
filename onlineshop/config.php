<?php

// Database connection
$conn = mysqli_connect("localhost","root","","pastimes");

if(!$conn){
    die("Connection failed");
}

// Add this line for your base URL
define('BASE_URL', 'http://localhost/ONLINESHOP');

?>