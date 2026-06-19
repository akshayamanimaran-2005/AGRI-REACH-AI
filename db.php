<?php
$conn = new mysqli("localhost", "root", "", "enam");
if ($conn->connect_error) {
    die("Database connection failed");
}
?>
