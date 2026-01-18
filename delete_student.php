<?php
declare(strict_types=1);
require_once "includes/db.php";
session_start();

if (empty($_SESSION["role"]) || $_SESSION["role"] !== "admin") {
  header("Location: login.php");
  exit;
}

$id = (int)($_POST["id"] ?? 0);
if ($id <= 0) {
  header("Location: admin_dashboard.php");
  exit;
}

$stmt = $mysqli->prepare("DELETE FROM students WHERE id = ? LIMIT 1");
$stmt->bind_param("i", $id);
$stmt->execute();
$stmt->close();

header("Location: admin_dashboard.php?msg=" . urlencode("Certain student has been deleted successfully."));
exit;
