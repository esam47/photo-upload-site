<?php
$host = "localhost";
$user = "root";     // your MySQL username
$pass = "";         // your MySQL password
$db   = "photo_site";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

session_start();
