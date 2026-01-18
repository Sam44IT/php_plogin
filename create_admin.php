<?php
declare(strict_types=1);
require_once "includes/db.php";

$username = "admin";
$password = "Admin@123";

$hash = password_hash($password, PASSWORD_DEFAULT);

$stmt = $mysqli->prepare("INSERT INTO admins (username, password_hash) VALUES (?, ?)");
$stmt->bind_param("ss", $username, $hash);

if ($stmt->execute()) {
  echo "Admin created. Username: admin, Password: Admin@123";
} else {
  echo "Admin creation failed or already exists.";
}
$stmt->close();
