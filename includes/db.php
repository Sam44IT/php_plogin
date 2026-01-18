<?php
declare(strict_types=1);

$host = "localhost";
$user = "root";
$pass = "";
$db   = "novatech";

$mysqli = new mysqli($host, $user, $pass, $db);

if ($mysqli->connect_errno) {
  http_response_code(500);
  exit("Database connection failed.");
}

$mysqli->set_charset("utf8mb4");
