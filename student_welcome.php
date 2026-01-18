<?php
declare(strict_types=1);
$pageTitle = "Welcome";
require_once "includes/header.php";

if (empty($_SESSION["role"]) || $_SESSION["role"] !== "student") {
  header("Location: login.php");
  exit;
}

$fname = (string)($_SESSION["student_first_name"] ?? "Student");
?>

<section class="max-w-6xl mx-auto px-4 py-8 sm:py-10">
  <div class="max-w-xl mx-auto bg-white border rounded-2xl shadow-sm p-6">
    <h1 class="text-xl font-semibold">Welcome <?= htmlspecialchars($fname) ?> to Novatech University</h1>
    <p class="text-sm text-slate-600 mt-2">
      Student access does not include viewing registered students or editing records.
    </p>
    <div class="mt-6">
      <a class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-slate-900 text-white" href="logout.php">
        <i class="fa-solid fa-arrow-right-from-bracket"></i>
        Logout
      </a>
    </div>
  </div>
</section>

<?php require_once "includes/footer.php"; ?>
