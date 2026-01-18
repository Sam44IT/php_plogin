<?php
declare(strict_types=1);
$pageTitle = "Student Login";
require_once "includes/db.php";
require_once "includes/header.php";

$err = "";
$username = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $username = trim((string)($_POST["username"] ?? ""));
  $password = (string)($_POST["password"] ?? "");

  if ($username === "" || $password === "") {
    $err = "Enter username and password.";
  } else {
    $stmt = $mysqli->prepare("SELECT id, first_name, password_hash FROM students WHERE username = ? LIMIT 1");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $res = $stmt->get_result();
    $row = $res ? $res->fetch_assoc() : null;
    $stmt->close();

    if (!$row || !password_verify($password, $row["password_hash"])) {
      $err = "Invalid credentials.";
    } else {
      $_SESSION["role"] = "student";
      $_SESSION["student_id"] = (int)$row["id"];
      $_SESSION["student_first_name"] = (string)$row["first_name"];
      header("Location: student_welcome.php");
      exit;
    }
  }
}
?>

<section class="max-w-6xl mx-auto px-4 py-8 sm:py-10">
  <div class="max-w-xl mx-auto bg-white border rounded-2xl shadow-sm p-6">
    <h1 class="text-xl font-semibold">Student Login</h1>

    <?php if ($err !== ""): ?>
      <div class="mt-4 p-3 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm">
        <?= htmlspecialchars($err) ?>
      </div>
    <?php endif; ?>

    <form class="mt-6 grid gap-4" method="post">
      <label class="grid gap-1">
        <span class="text-sm font-medium">Username (Registration number) <span class="text-red-600">*</span></span>
        <input name="username" value="<?= htmlspecialchars($username) ?>" class="px-3 py-2 rounded-xl border focus:outline-none focus:ring" required>
      </label>

      <div class="grid gap-1">
        <span class="text-sm font-medium">Password <span class="text-red-600">*</span></span>
        <div class="relative">
          <input id="stu_password" name="password" type="password" class="w-full px-3 py-2 rounded-xl border focus:outline-none focus:ring pr-10" required>
          <button type="button" class="absolute right-3 top-2.5 text-slate-500"
                  onclick="togglePassword('stu_password','stu_eye')" aria-label="Toggle password">
            <i id="stu_eye" class="fa-solid fa-eye"></i>
          </button>
        </div>
      </div>

      <button class="mt-2 inline-flex items-center justify-center gap-2 px-4 py-3 rounded-xl bg-slate-900 text-white hover:bg-slate-800" type="submit">
        <i class="fa-solid fa-right-to-bracket"></i>
        Login
      </button>
      <p class="text-sm text-slate-600 mt-4 text-center">
  Forgot your password?
  <a href="forgot_password.php" class="underline text-slate-900">
    Reset here
  </a>
</p>

    </form>
  </div>
</section>

<?php require_once "includes/footer.php"; ?>
