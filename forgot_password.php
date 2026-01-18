<?php
declare(strict_types=1);
$pageTitle = "Forgot Password";
require_once "includes/db.php";
require_once "includes/header.php";

$error = "";
$success = "";
$username = "";
$email = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $username = trim((string)($_POST["username"] ?? ""));
  $email    = trim((string)($_POST["email"] ?? ""));

  if ($username === "" || $email === "") {
    $error = "All fields are required.";
  } else {
    $stmt = $mysqli->prepare(
      "SELECT id FROM students WHERE username = ? AND email = ? LIMIT 1"
    );
    $stmt->bind_param("ss", $username, $email);
    $stmt->execute();
    $res = $stmt->get_result();
    $row = $res ? $res->fetch_assoc() : null;
    $stmt->close();

    if (!$row) {
      $error = "No matching student record found.";
    } else {
      $_SESSION["reset_student_id"] = (int)$row["id"];
      header("Location: reset_password.php");
      exit;
    }
  }
}
?>

<section class="max-w-6xl mx-auto px-4 py-10">
  <div class="max-w-md mx-auto bg-white border rounded-2xl shadow-sm p-6">
    <h1 class="text-xl font-semibold">Reset Password</h1>
    <p class="text-sm text-slate-600 mt-1">
      Enter your registration number and email.
    </p>

    <?php if ($error !== ""): ?>
      <div class="mt-4 p-3 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm">
        <?= htmlspecialchars($error) ?>
      </div>
    <?php endif; ?>

    <form class="mt-6 grid gap-4" method="post">
      <label class="grid gap-1">
        <span class="text-sm font-medium">Registration number</span>
        <input name="username" value="<?= htmlspecialchars($username) ?>"
               class="px-3 py-2 rounded-xl border focus:outline-none focus:ring">
      </label>

      <label class="grid gap-1">
        <span class="text-sm font-medium">Email address</span>
        <input name="email" type="email" value="<?= htmlspecialchars($email) ?>"
               class="px-3 py-2 rounded-xl border focus:outline-none focus:ring">
      </label>

      <button class="mt-2 w-full inline-flex items-center justify-center gap-2 px-4 py-3 rounded-xl bg-slate-900 text-white">
        Continue
      </button>
    </form>
  </div>
</section>

<?php require_once "includes/footer.php"; ?>
