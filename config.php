<?php
$servername = "localhost";
$username   = "root";
$password   = "";
$dbname     = "enam";  // your database name

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}
?>
