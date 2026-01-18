<?php
declare(strict_types=1);
$pageTitle = "Edit Student";
require_once "includes/db.php";
require_once "includes/header.php";

if (empty($_SESSION["role"]) || $_SESSION["role"] !== "admin") {
  header("Location: login.php");
  exit;
}

$id = (int)($_GET["id"] ?? 0);
if ($id <= 0) { header("Location: admin_dashboard.php"); exit; }

$errors = [];
$msg = "";

$stmt = $mysqli->prepare("SELECT id, first_name, last_name, second_name, username, phone, course, email, gender, year_of_study FROM students WHERE id = ? LIMIT 1");
$stmt->bind_param("i", $id);
$stmt->execute();
$res = $stmt->get_result();
$student = $res ? $res->fetch_assoc() : null;
$stmt->close();

if (!$student) { header("Location: admin_dashboard.php"); exit; }

function post(string $key): string { return trim((string)($_POST[$key] ?? "")); }

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $student["first_name"] = post("first_name");
  $student["last_name"] = post("last_name");
  $student["second_name"] = post("second_name");
  $student["username"] = post("username");
  $student["phone"] = post("phone");
  $student["course"] = post("course");
  $student["email"] = post("email");
  $student["gender"] = post("gender");
  $student["year_of_study"] = post("year_of_study");
  $newPassword = (string)($_POST["new_password"] ?? "");
$confirmNew  = (string)($_POST["confirm_new_password"] ?? "");

if ($newPassword !== "" || $confirmNew !== "") {
  if ($newPassword === "" || $confirmNew === "") {
    $errors["new_password"] = "Both password fields are required.";
  } elseif ($newPassword !== $confirmNew) {
    $errors["new_password"] = "Passwords do not match.";
  } elseif (strlen($newPassword) < 6) {
    $errors["new_password"] = "Password must be at least 6 characters.";
  }
}


  foreach (["first_name","last_name","second_name","username","phone","course","email","gender","year_of_study"] as $field) {
    if ($student[$field] === "") { $errors[$field] = "Required field."; }
  }

  if ($student["email"] !== "" && filter_var($student["email"], FILTER_VALIDATE_EMAIL)) {
    $domain = strtolower(substr(strrchr($student["email"], "@") ?: "", 1));
    if (!in_array($domain, ["gmail.com", "yahoo.com"], true)) {
      $errors["email"] = "Email must use gmail.com or yahoo.com.";
    }
  } elseif ($student["email"] !== "") {
    $errors["email"] = "Invalid email format.";
  }

  if (empty($errors)) {
    $stmt = $mysqli->prepare("SELECT id FROM students WHERE (username = ? OR email = ?) AND id <> ? LIMIT 1");
    $stmt->bind_param("ssi", $student["username"], $student["email"], $id);
    $stmt->execute();
    $dup = $stmt->get_result();
    if ($dup && $dup->num_rows > 0) { $errors["username"] = "Username or email already exists."; }
    $stmt->close();
  }

  if (empty($errors)) {

  if ($newPassword !== "") {
    $hashed = password_hash($newPassword, PASSWORD_DEFAULT);

    $stmt = $mysqli->prepare(
      "UPDATE students
       SET first_name=?, last_name=?, second_name=?, username=?, phone=?, course=?, email=?, gender=?, year_of_study=?, password_hash=?
       WHERE id=?"
    );

    $stmt->bind_param(
      "ssssssssssi",
      $student["first_name"], $student["last_name"], $student["second_name"],
      $student["username"], $student["phone"], $student["course"], $student["email"],
      $student["gender"], $student["year_of_study"], $hashed, $id
    );

  } else {

    $stmt = $mysqli->prepare(
      "UPDATE students
       SET first_name=?, last_name=?, second_name=?, username=?, phone=?, course=?, email=?, gender=?, year_of_study=?
       WHERE id=?"
    );

    $stmt->bind_param(
      "sssssssssi",
      $student["first_name"], $student["last_name"], $student["second_name"],
      $student["username"], $student["phone"], $student["course"], $student["email"],
      $student["gender"], $student["year_of_study"], $id
    );
  }

  if ($stmt->execute()) {
    header("Location: admin_dashboard.php?msg=" . urlencode("Student details updated successfully."));
    exit;
  }

  $errors["general"] = "Update failed.";
}

}

function fe(array $errors, string $k): string {
  return isset($errors[$k]) ? "<p class=\"text-sm text-red-600 mt-1\">".htmlspecialchars($errors[$k])."</p>" : "";
}
?>

<section class="max-w-6xl mx-auto px-4 py-8 sm:py-10">
  <div class="max-w-xl mx-auto bg-white border rounded-2xl shadow-sm p-6">
    <div class="flex items-center justify-between">
      <h1 class="text-xl font-semibold">Edit Student</h1>
      <a class="text-sm underline" href="admin_dashboard.php">Back</a>
    </div>

    <?php if (!empty($errors["general"])): ?>
      <div class="mt-4 p-3 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm">
        <?= htmlspecialchars($errors["general"]) ?>
      </div>
    <?php endif; ?>

    <form class="mt-6 grid gap-4" method="post">
      <label class="grid gap-1">
        <span class="text-sm font-medium">First name <span class="text-red-600">*</span></span>
        <input name="first_name" value="<?= htmlspecialchars($student["first_name"]) ?>" class="px-3 py-2 rounded-xl border focus:outline-none focus:ring">
        <?= fe($errors,"first_name") ?>
      </label>

      <label class="grid gap-1">
        <span class="text-sm font-medium">Last name <span class="text-red-600">*</span></span>
        <input name="last_name" value="<?= htmlspecialchars($student["last_name"]) ?>" class="px-3 py-2 rounded-xl border focus:outline-none focus:ring">
        <?= fe($errors,"last_name") ?>
      </label>

      <label class="grid gap-1">
        <span class="text-sm font-medium">Second name <span class="text-red-600">*</span></span>
        <input name="second_name" value="<?= htmlspecialchars($student["second_name"]) ?>" class="px-3 py-2 rounded-xl border focus:outline-none focus:ring">
        <?= fe($errors,"second_name") ?>
      </label>

      <label class="grid gap-1">
        <span class="text-sm font-medium">Username <span class="text-red-600">*</span></span>
        <input name="username" value="<?= htmlspecialchars($student["username"]) ?>" class="px-3 py-2 rounded-xl border focus:outline-none focus:ring">
        <?= fe($errors,"username") ?>
      </label>

      <label class="grid gap-1">
        <span class="text-sm font-medium">Phone <span class="text-red-600">*</span></span>
        <input name="phone" value="<?= htmlspecialchars($student["phone"]) ?>" class="px-3 py-2 rounded-xl border focus:outline-none focus:ring">
        <?= fe($errors,"phone") ?>
      </label>

      <label class="grid gap-1">
        <span class="text-sm font-medium">Course <span class="text-red-600">*</span></span>
        <input name="course" value="<?= htmlspecialchars($student["course"]) ?>" class="px-3 py-2 rounded-xl border focus:outline-none focus:ring">
        <?= fe($errors,"course") ?>
      </label>

      <label class="grid gap-1">
        <span class="text-sm font-medium">Email <span class="text-red-600">*</span></span>
        <input name="email" value="<?= htmlspecialchars($student["email"]) ?>" class="px-3 py-2 rounded-xl border focus:outline-none focus:ring">
        <?= fe($errors,"email") ?>
      </label>

      <label class="grid gap-1">
        <span class="text-sm font-medium">Gender <span class="text-red-600">*</span></span>
        <select name="gender" class="px-3 py-2 rounded-xl border bg-white focus:outline-none focus:ring">
          <option value="Male" <?= ($student["gender"]==="Male") ? "selected" : "" ?>>Male</option>
          <option value="Female" <?= ($student["gender"]==="Female") ? "selected" : "" ?>>Female</option>
          <option value="Other" <?= ($student["gender"]==="Other") ? "selected" : "" ?>>Other</option>
        </select>
        <?= fe($errors,"gender") ?>
      </label>

      <label class="grid gap-1">
        <span class="text-sm font-medium">Year of study <span class="text-red-600">*</span></span>
        <select name="year_of_study" class="px-3 py-2 rounded-xl border bg-white focus:outline-none focus:ring">
          <?php for ($i=1; $i<=5; $i++): ?>
            <option value="<?= $i ?>" <?= ($student["year_of_study"]===(string)$i) ? "selected" : "" ?>><?= $i ?></option>
          <?php endfor; ?>
        </select>
        <?= fe($errors,"year_of_study") ?>
      </label>

      <div class="grid gap-1">
  <span class="text-sm font-medium">
    New password (leave blank to keep current)
  </span>
  <div class="relative">
    <input
      id="new_password"
      name="new_password"
      type="password"
      class="w-full px-3 py-2 rounded-xl border focus:outline-none focus:ring pr-10"
    >
    <button
      type="button"
      class="absolute right-3 top-2.5 text-slate-500"
      onclick="togglePassword('new_password','new_eye')">
      <i id="new_eye" class="fa-solid fa-eye"></i>
    </button>
  </div>
</div>

<div class="grid gap-1">
  <span class="text-sm font-medium">
    Confirm new password
  </span>
  <div class="relative">
    <input
      id="confirm_new_password"
      name="confirm_new_password"
      type="password"
      class="w-full px-3 py-2 rounded-xl border focus:outline-none focus:ring pr-10"
    >
    <button
      type="button"
      class="absolute right-3 top-2.5 text-slate-500"
      onclick="togglePassword('confirm_new_password','confirm_eye')">
      <i id="confirm_eye" class="fa-solid fa-eye"></i>
    </button>
  </div>
</div>


      <button class="mt-2 inline-flex items-center justify-center gap-2 px-4 py-3 rounded-xl bg-slate-900 text-white hover:bg-slate-800" type="submit">
        <i class="fa-solid fa-floppy-disk"></i>
        Save changes
      </button>
    </form>
  </div>
</section>

<?php require_once "includes/footer.php"; ?>
