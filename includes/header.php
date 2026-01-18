<?php
declare(strict_types=1);
if (session_status() === PHP_SESSION_NONE) { session_start(); }
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= isset($pageTitle) ? htmlspecialchars($pageTitle) : "Novatech University" ?></title>

  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <script defer src="assets/app.js"></script>
</head>
<body class="min-h-screen bg-slate-50 text-slate-900 flex flex-col">
  <header class="sticky top-0 z-40 bg-white border-b">
    <div class="max-w-6xl mx-auto px-4 py-3 flex items-center justify-between">
      <a href="index.php" class="flex items-center gap-2">
  <img
    src="assets/images/logo.png"
    alt="Novatech University logo"
    class="h-10 w-auto sm:h-9"
  >
  <span class="font-semibold text-sm sm:text-base">
    Novatech University
  </span>
</a>

      <nav class="relative">
  <!-- Desktop navigation -->
  <div class="hidden md:flex items-center gap-4 text-sm">
    <a class="hover:underline" href="index.php">Home</a>
    <a class="hover:underline" href="register.php">Register</a>
    <a class="hover:underline" href="login.php">Login</a>
    <?php if (!empty($_SESSION["role"])): ?>
      <a class="hover:underline" href="logout.php">Logout</a>
    <?php endif; ?>
  </div>

  <!-- Mobile hamburger button -->
  <button
    type="button"
    class="md:hidden inline-flex items-center justify-center p-2 rounded-lg border"
    aria-label="Open menu"
    onclick="toggleMobileMenu()">
    <i class="fa-solid fa-bars text-lg"></i>
  </button>
</nav>

    </div>
  </header>

  <div
  id="mobileMenu"
  class="hidden md:hidden fixed inset-0 z-50 bg-black/40"
  onclick="closeMobileMenu()">

  <div
    class="absolute top-0 right-0 w-64 h-full bg-white shadow-lg p-4"
    onclick="event.stopPropagation()">

    <div class="flex items-center justify-between mb-4">
      <span class="font-semibold">Menu</span>
      <button
        type="button"
        aria-label="Close menu"
        onclick="closeMobileMenu()">
        <i class="fa-solid fa-xmark text-lg"></i>
      </button>
    </div>

    <div class="flex flex-col gap-3 text-sm">
      <a href="index.php" class="py-2 border-b">Home</a>
      <a href="register.php" class="py-2 border-b">Register</a>
      <a href="login.php" class="py-2 border-b">Login</a>

      <?php if (!empty($_SESSION["role"])): ?>
        <a href="logout.php" class="py-2 text-red-600">Logout</a>
      <?php endif; ?>
    </div>
  </div>
</div>


  <main class="flex-1">
