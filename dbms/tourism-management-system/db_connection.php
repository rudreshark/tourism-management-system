<?php
$host = '127.0.0.1';
$port = 33066; // Reverted to 33066 as we are running a custom MariaDB instance
$user = 'root';
$password = 'rudresh';
$database = 'tourism_db';

$conn = new mysqli($host, $user, $password, $database, $port);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
