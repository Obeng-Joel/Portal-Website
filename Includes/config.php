<?php 
$host = 'localhost';
$username = 'root';
$password  = '';
$database = 'student_portal';

// Establishing Connection

$conn = mysqli_connect($host, $username, $password, $database);

// checking the connection

if (!$conn) {
  die("connection failed: ".mysqli_connect_error());
};

mysqli_set_charset($conn, "utf8mb4");
?>