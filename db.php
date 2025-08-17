<?php
// db.php — always connect to the `web_app` database
$host   = "localhost";
$user   = "root";
$pass   = "";
$dbname = "web_app";

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// Unicode-safe
$conn->set_charset("utf8mb4");

// Extra safety: force the active DB
$conn->query('USE `web_app`');
