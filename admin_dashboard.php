<?php
declare(strict_types=1);
$pageTitle = "Admin Dashboard";
require_once "includes/db.php";
require_once "includes/header.php";

if (empty($_SESSION["role"]) || $_SESSION["role"] !== "admin") {
  header("Location: login.php");
  exit;
}

$msg = (string)($_GET["msg"] ?? "");

$res = $mysqli->query("SELECT id, first_name, last_name, second_name, username, phone, course, email, gender, year_of_study, created_at FROM students ORDER BY id DESC");
$students = $res ? $res->fetch_all(MYSQLI_ASSOC) : [];
?>

<section class="max-w-6xl mx-auto px-4 py-8 sm:py-10">
  <div class="bg-white border rounded-2xl shadow-sm p-6">
    <div class="flex items-center justify-between gap-3">
      <h1 class="text-xl font-semibold">Registered Students</h1>
      <a class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-slate-900 text-white" href="logout.php">
        <i class="fa-solid fa-arrow-right-from-bracket"></i>
        Logout
      </a>
    </div>

    <?php if ($msg !== ""): ?>
      <div class="mt-4 p-3 rounded-xl bg-green-50 border border-green-200 text-green-800 text-sm">
        <?= htmlspecialchars($msg) ?>
      </div>
    <?php endif; ?>

    <div class="overflow-x-auto">
      <table class="min-w-[1100px] w-full text-xs sm:text-sm">
        <thead class="bg-slate-100">
          <tr class="text-left">
            <th class="p-3">First</th>
            <th class="p-3">Last</th>
            <th class="p-3">Second</th>
            <th class="p-3">Username</th>
            <th class="p-3">Phone</th>
            <th class="p-3">Course</th>
            <th class="p-3">Email</th>
            <th class="p-3">Gender</th>
            <th class="p-3">Year</th>
            <th class="p-3">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($students)): ?>
            <tr><td class="p-3 text-slate-600" colspan="10">No students registered.</td></tr>
          <?php endif; ?>

          <?php foreach ($students as $s): ?>
            <tr class="border-t">
              <td class="p-3"><?= htmlspecialchars($s["first_name"]) ?></td>
              <td class="p-3"><?= htmlspecialchars($s["last_name"]) ?></td>
              <td class="p-3"><?= htmlspecialchars($s["second_name"]) ?></td>
              <td class="p-3"><?= htmlspecialchars($s["username"]) ?></td>
              <td class="p-3"><?= htmlspecialchars($s["phone"]) ?></td>
              <td class="p-3"><?= htmlspecialchars($s["course"]) ?></td>
              <td class="p-3"><?= htmlspecialchars($s["email"]) ?></td>
              <td class="p-3"><?= htmlspecialchars($s["gender"]) ?></td>
              <td class="p-3"><?= htmlspecialchars($s["year_of_study"]) ?></td>
              <td class="p-3">
                <div class="flex flex-col sm:flex-row gap-2">
                  <a class="px-3 py-2 rounded-xl border hover:bg-slate-50"
                     href="edit_student.php?id=<?= (int)$s["id"] ?>">
                    <i class="fa-solid fa-pen-to-square"></i> Edit
                  </a>

                  <button class="px-3 py-2 rounded-xl border hover:bg-slate-50"
                          type="button"
                          onclick="document.getElementById('del_id').value='<?= (int)$s["id"] ?>'; openModal('deleteModal');">
                    <i class="fa-solid fa-trash"></i> Delete
                  </button>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</section>

<div id="deleteModal" class="hidden fixed inset-0 items-center justify-center bg-black/40 p-4">
  <div class="w-full max-w-md bg-white rounded-2xl p-6 border">
    <h2 class="text-lg font-semibold"><i class="fa-solid fa-triangle-exclamation"></i> Confirm deletion</h2>
    <p class="text-sm text-slate-700 mt-2">Are you sure you want to delete the student details?</p>

    <form class="mt-5 flex justify-end gap-2" method="post" action="delete_student.php">
      <input type="hidden" id="del_id" name="id" value="">
      <button type="button" class="px-4 py-2 rounded-xl border" onclick="closeModal('deleteModal')">Cancel</button>
      <button type="submit" class="px-4 py-2 rounded-xl bg-slate-900 text-white">Yes, delete</button>
    </form>
  </div>
</div>

<?php require_once "includes/footer.php"; ?>
