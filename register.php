<?php
declare(strict_types=1);
$pageTitle = "Student Registration";
require_once "includes/db.php";
require_once "includes/header.php";

$errors = [];
$old = [
  "first_name" => "", "last_name" => "", "second_name" => "",
  "username" => "", "phone" => "", "course" => "", "email" => "",
  "gender" => "", "year_of_study" => ""
];

function post(string $key): string {
  return trim((string)($_POST[$key] ?? ""));
}

$showSuccessModal = false;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  foreach ($old as $k => $_) { $old[$k] = post($k); }
  $password = (string)($_POST["password"] ?? "");
  $confirm  = (string)($_POST["confirm_password"] ?? "");

  foreach (["first_name","last_name","second_name","username","phone","course","email","gender","year_of_study"] as $field) {
    if ($old[$field] === "") {
      $errors[$field] = "Required field.";
    }
  }

  if ($old["email"] !== "") {
    if (!filter_var($old["email"], FILTER_VALIDATE_EMAIL)) {
      $errors["email"] = "Invalid email format.";
    } else {
      $domain = strtolower(substr(strrchr($old["email"], "@") ?: "", 1));
      if (!in_array($domain, ["gmail.com", "yahoo.com"], true)) {
        $errors["email"] = "Email must use gmail.com or yahoo.com.";
      }
    }
  }

  if ($old["phone"] !== "" && !preg_match("/^[0-9+\s-]{7,20}$/", $old["phone"])) {
    $errors["phone"] = "Phone number format not accepted.";
  }

  if ($password === "") { $errors["password"] = "Required field."; }
  if ($confirm === "") { $errors["confirm_password"] = "Required field."; }
  if ($password !== "" && $confirm !== "" && $password !== $confirm) {
    $errors["confirm_password"] = "Passwords do not match.";
  }
  if ($password !== "" && strlen($password) < 6) {
    $errors["password"] = "Password must be at least 6 characters.";
  }

  if (empty($errors)) {
    $stmt = $mysqli->prepare("SELECT id FROM students WHERE username = ? OR email = ? LIMIT 1");
    $stmt->bind_param("ss", $old["username"], $old["email"]);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result && $result->num_rows > 0) {
      $errors["username"] = "Username or email already exists.";
    }
    $stmt->close();
  }

  if (empty($errors)) {
    $hash = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $mysqli->prepare(
      "INSERT INTO students (first_name,last_name,second_name,username,phone,course,email,gender,year_of_study,password_hash)
       VALUES (?,?,?,?,?,?,?,?,?,?)"
    );
    $stmt->bind_param(
      "ssssssssss",
      $old["first_name"], $old["last_name"], $old["second_name"],
      $old["username"], $old["phone"], $old["course"], $old["email"],
      $old["gender"], $old["year_of_study"], $hash
    );

    if ($stmt->execute()) {
      $showSuccessModal = true;
      foreach ($old as $k => $_) { $old[$k] = ""; }
    } else {
      $errors["general"] = "Registration failed. Try again.";
    }
    $stmt->close();
  }
}

function fieldError(array $errors, string $key): string {
  return isset($errors[$key]) ? "<p class=\"text-sm text-red-600 mt-1\">".htmlspecialchars($errors[$key])."</p>" : "";
}
function value(array $old, string $key): string {
  return htmlspecialchars($old[$key] ?? "");
}
?>

<section class="max-w-6xl mx-auto px-4 py-8 sm:py-10">
  <div class="max-w-xl mx-auto bg-white border rounded-2xl shadow-sm p-6">
    <h1 class="text-xl font-semibold">Student Registration</h1>
    <p class="text-sm text-slate-600 mt-1">All fields marked with <span class="text-red-600">*</span> are required.</p>

    <?php if (!empty($errors["general"])): ?>
      <div class="mt-4 p-3 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm">
        <?= htmlspecialchars($errors["general"]) ?>
      </div>
    <?php endif; ?>

    <form class="mt-6 grid gap-4" method="post" novalidate>
      <label class="grid gap-1">
        <span class="text-sm font-medium">First name <span class="text-red-600">*</span></span>
        <input name="first_name" value="<?= value($old,"first_name") ?>" class="px-3 py-2 rounded-xl border focus:outline-none focus:ring" required>
        <?= fieldError($errors,"first_name") ?>
      </label>

      <label class="grid gap-1">
        <span class="text-sm font-medium">Last name <span class="text-red-600">*</span></span>
        <input name="last_name" value="<?= value($old,"last_name") ?>" class="px-3 py-2 rounded-xl border focus:outline-none focus:ring" required>
        <?= fieldError($errors,"last_name") ?>
      </label>

      <label class="grid gap-1">
        <span class="text-sm font-medium">Second name <span class="text-red-600">*</span></span>
        <input name="second_name" value="<?= value($old,"second_name") ?>" class="px-3 py-2 rounded-xl border focus:outline-none focus:ring" required>
        <?= fieldError($errors,"second_name") ?>
      </label>

      <label class="grid gap-1">
        <span class="text-sm font-medium">Username (Registration number) <span class="text-red-600">*</span></span>
        <input name="username" value="<?= value($old,"username") ?>" class="px-3 py-2 rounded-xl border focus:outline-none focus:ring" required>
        <?= fieldError($errors,"username") ?>
      </label>

      <label class="grid gap-1">
        <span class="text-sm font-medium">Phone number <span class="text-red-600">*</span></span>
        <input name="phone" value="<?= value($old,"phone") ?>" class="px-3 py-2 rounded-xl border focus:outline-none focus:ring" required>
        <?= fieldError($errors,"phone") ?>
      </label>

      <label class="grid gap-1">
        <span class="text-sm font-medium">Course <span class="text-red-600">*</span></span>
        <input name="course" value="<?= value($old,"course") ?>" class="px-3 py-2 rounded-xl border focus:outline-none focus:ring" required>
        <?= fieldError($errors,"course") ?>
      </label>

      <label class="grid gap-1">
        <span class="text-sm font-medium">Email (gmail.com or yahoo.com) <span class="text-red-600">*</span></span>
        <input name="email" type="email" value="<?= value($old,"email") ?>" class="px-3 py-2 rounded-xl border focus:outline-none focus:ring" required>
        <?= fieldError($errors,"email") ?>
      </label>

      <label class="grid gap-1">
        <span class="text-sm font-medium">Gender <span class="text-red-600">*</span></span>
        <select name="gender" class="px-3 py-2 rounded-xl border bg-white focus:outline-none focus:ring" required>
          <option value="">Select</option>
          <option value="Male" <?= ($old["gender"]==="Male") ? "selected" : "" ?>>Male</option>
          <option value="Female" <?= ($old["gender"]==="Female") ? "selected" : "" ?>>Female</option>
          <option value="Other" <?= ($old["gender"]==="Other") ? "selected" : "" ?>>Other</option>
        </select>
        <?= fieldError($errors,"gender") ?>
      </label>

      <label class="grid gap-1">
        <span class="text-sm font-medium">Year of study <span class="text-red-600">*</span></span>
        <select name="year_of_study" class="px-3 py-2 rounded-xl border bg-white focus:outline-none focus:ring" required>
          <option value="">Select</option>
          <?php for ($i=1; $i<=5; $i++): ?>
            <option value="<?= $i ?>" <?= ($old["year_of_study"]===(string)$i) ? "selected" : "" ?>><?= $i ?></option>
          <?php endfor; ?>
        </select>
        <?= fieldError($errors,"year_of_study") ?>
      </label>

      <div class="grid gap-1">
        <span class="text-sm font-medium">Password <span class="text-red-600">*</span></span>
        <div class="relative">
          <input id="reg_password" name="password" type="password" class="w-full px-3 py-2 rounded-xl border focus:outline-none focus:ring pr-10" required>
          <button type="button" class="absolute right-3 top-2.5 text-slate-500"
                  onclick="togglePassword('reg_password','reg_eye1')" aria-label="Toggle password">
            <i id="reg_eye1" class="fa-solid fa-eye"></i>
          </button>
        </div>
        <?= fieldError($errors,"password") ?>
      </div>

      <div class="grid gap-1">
        <span class="text-sm font-medium">Confirm password <span class="text-red-600">*</span></span>
        <div class="relative">
          <input id="reg_confirm" name="confirm_password" type="password" class="w-full px-3 py-2 rounded-xl border focus:outline-none focus:ring pr-10" required>
          <button type="button" class="absolute right-3 top-2.5 text-slate-500"
                  onclick="togglePassword('reg_confirm','reg_eye2')" aria-label="Toggle confirm password">
            <i id="reg_eye2" class="fa-solid fa-eye"></i>
          </button>
        </div>
        <?= fieldError($errors,"confirm_password") ?>
      </div>

      <button class="mt-2 inline-flex items-center justify-center gap-2 px-4 py-3 rounded-xl bg-slate-900 text-white hover:bg-slate-800" type="submit">
        <i class="fa-solid fa-paper-plane"></i>
        Submit
      </button>
    </form>

    <p class="text-sm text-slate-600 mt-4">
      Already registered? <a class="text-slate-900 underline" href="login.php">Login</a>
    </p>
  </div>
</section>

<div id="successModal" class="hidden fixed inset-0 items-center justify-center bg-black/40 p-4">
  <div class="w-full max-w-md bg-white rounded-2xl p-6 border">
    <h2 class="text-lg font-semibold"><i class="fa-solid fa-circle-check"></i> Success</h2>
    <p class="text-sm text-slate-700 mt-2">Details submitted successfully.</p>
    <p class="text-sm text-slate-700 mt-2">Proceed to login.</p>
    <div class="mt-5 flex justify-end gap-2">
      <a class="px-4 py-2 rounded-xl bg-slate-900 text-white" href="login.php">Go to Login</a>
    </div>
  </div>
</div>

<?php if ($showSuccessModal): ?>
<script>
  document.addEventListener("DOMContentLoaded", function () {
    openModal("successModal");
  });
</script>
<?php endif; ?>

<?php require_once "includes/footer.php"; ?>
