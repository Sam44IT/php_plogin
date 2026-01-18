<?php
declare(strict_types=1);
$pageTitle = "Create New Password";
require_once "includes/db.php";
require_once "includes/header.php";

if (empty($_SESSION["reset_student_id"])) {
  header("Location: student_login.php");
  exit;
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $password = (string)($_POST["password"] ?? "");
  $confirm  = (string)($_POST["confirm_password"] ?? "");

  if ($password === "" || $confirm === "") {
    $error = "All fields are required.";
  } elseif ($password !== $confirm) {
    $error = "Passwords do not match.";
  } elseif (strlen($password) < 6) {
    $error = "Password must be at least 6 characters.";
  } else {
    $hash = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $mysqli->prepare(
      "UPDATE students SET password_hash = ? WHERE id = ?"
    );
    $stmt->bind_param("si", $hash, $_SESSION["reset_student_id"]);

    if ($stmt->execute()) {
      unset($_SESSION["reset_student_id"]);
      header("Location: student_login.php");
      exit;
    }

    $error = "Password reset failed.";
    $stmt->close();
  }
}
?>

<section class="max-w-6xl mx-auto px-4 py-10">
  <div class="max-w-md mx-auto bg-white border rounded-2xl shadow-sm p-6">
    <h1 class="text-xl font-semibold">Create New Password</h1>

    <?php if ($error !== ""): ?>
      <div class="mt-4 p-3 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm">
        <?= htmlspecialchars($error) ?>
      </div>
    <?php endif; ?>

    <form class="mt-6 grid gap-4" method="post">
      <div class="grid gap-1">
        <span class="text-sm font-medium">New password</span>
        <div class="relative">
          <input id="new_pw" name="password" type="password"
                 class="w-full px-3 py-2 rounded-xl border pr-10">
          <button type="button"
                  class="absolute right-3 top-2.5 text-slate-500"
                  onclick="togglePassword('new_pw','eye1')">
            <i id="eye1" class="fa-solid fa-eye"></i>
          </button>
        </div>
      </div>

      <div class="grid gap-1">
        <span class="text-sm font-medium">Confirm password</span>
        <div class="relative">
          <input id="confirm_pw" name="confirm_password" type="password"
                 class="w-full px-3 py-2 rounded-xl border pr-10">
          <button type="button"
                  class="absolute right-3 top-2.5 text-slate-500"
                  onclick="togglePassword('confirm_pw','eye2')">
            <i id="eye2" class="fa-solid fa-eye"></i>
          </button>
        </div>
      </div>

      <button class="mt-2 w-full px-4 py-3 rounded-xl bg-slate-900 text-white">
        Save new password
      </button>
    </form>
  </div>
</section>

<?php require_once "includes/footer.php"; ?>
