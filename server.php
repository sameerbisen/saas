<?php


// Database connection
$host = "localhost";
$db_user = "u357097444_saasdata";        // change if needed
$db_pass = "Relaxmode@123";            // change if needed
$db_name = "u357097444_saasdata"; // change to your database name

$conn = new mysqli($host, $db_user, $db_pass, $db_name);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

?>