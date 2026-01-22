<?php
$servername = "127.0.0.1";
$username = "root";
$password = "";
$dbname = "registerUser";

$conn = mysqli_connect(
    "127.127.126.30",
    "root",
    "",
    "registerUser",
    3306
);

if (!$conn) {
    die("Connection Failed: " . mysqli_connect_error());
} 