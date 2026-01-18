<?php
declare(strict_types=1);
$pageTitle = "Home";
require_once "includes/header.php";
?>

<section class="max-w-6xl mx-auto px-4 py-8 sm:py-10">
  <div class="max-w-xl mx-auto bg-white border rounded-2xl shadow-sm p-6">
    <h1 class="text-xl font-semibold">Student Portal</h1>
    <p class="text-sm text-slate-600 mt-1">
      Choose registration for first-time students, or login for returning users and staff.
    </p>

    <div class="mt-6 grid gap-3">
      <a href="register.php"
         class="w-full inline-flex items-center justify-center gap-2 px-4 py-3 rounded-xl bg-slate-900 text-white hover:bg-slate-800">
        <i class="fa-solid fa-user-plus"></i>
        Register as Student
      </a>

      <a href="login.php"
         class="w-full inline-flex items-center justify-center gap-2 px-4 py-3 rounded-xl border bg-white hover:bg-slate-50">
        <i class="fa-solid fa-right-to-bracket"></i>
        Login
      </a>
    </div>
  </div>
</section>

<?php require_once "includes/footer.php"; ?>
