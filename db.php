<?php
$host = "localhost";
$user = "root";
$pass = ""; // Change this if your MySQL has a password
$db   = "wbms";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
