<?php
require './includes/auth.php';
require './config/database.php';

$userid        = $_SESSION['id'];
$user_name     = htmlspecialchars($_SESSION['name'], ENT_QUOTES, 'UTF-8');
$user_nickname = htmlspecialchars($_SESSION['nickname'], ENT_QUOTES, 'UTF-8');
$user_email    = htmlspecialchars($_SESSION['email'], ENT_QUOTES, 'UTF-8');

// common categories (user_id NULL) + my own
$query = 'SELECT id, name, user_id FROM categories
          WHERE user_id = ?
          ORDER BY name';
$stmt = $conn->prepare($query);
$stmt->execute([$userid]);
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Categories - Money Tracker</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen flex flex-col lg:flex-row bg-gray-50 text-gray-900">

  <!-- Sidebar -->
  <aside class="bg-blue-800 text-white lg:w-64 p-4 lg:p-6 flex lg:flex-col justify-between">
    <div class="w-full">
      <div class="flex items-center justify-between lg:justify-start gap-3 mb-4 lg:mb-8">
        <div class="flex items-center gap-3">
          <span class="w-9 h-9 bg-white text-blue-800 rounded-lg flex items-center justify-center font-bold">MT</span>
          <span class="text-lg font-bold">Money Tracker</span>
        </div>
        <a href="logout.php" class="lg:hidden text-sm text-blue-100">Log out</a>
      </div>

      <nav class="flex lg:flex-col gap-2 overflow-x-auto">
        <a href="dashboard.php" class="text-blue-100 hover:bg-blue-700 px-4 py-2.5 rounded-lg whitespace-nowrap">Dashboard</a>
        <a href="incomes.php" class="text-blue-100 hover:bg-blue-700 px-4 py-2.5 rounded-lg whitespace-nowrap">Incomes</a>
        <a href="expenses.php" class="text-blue-100 hover:bg-blue-700 px-4 py-2.5 rounded-lg whitespace-nowrap">Expenses</a>
        <a href="categories.php" class="bg-white text-blue-900 font-semibold px-4 py-2.5 rounded-lg whitespace-nowrap">Categories</a>
      </nav>
    </div>

    <a href="logout.php" class="hidden lg:block text-blue-100 hover:text-white px-4 py-2">Log out</a>
  </aside>

  <!-- Main -->
  <main class="flex-1 p-5 lg:p-8 space-y-6">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
      <div>
        <h1 class="text-2xl lg:text-3xl font-bold">Categories</h1>
        <p class="text-sm text-gray-500">Common categories and your own.</p>
      </div>
      <div class="flex items-center gap-3">
        <span class="w-10 h-10 rounded-full bg-blue-100 text-blue-800 font-bold flex items-center justify-center text-sm"><?= mb_substr($user_name, 0, 1, 'UTF-8') ?></span>
        <div class="text-sm">
          <p class="font-semibold"><?= $user_name . " " . $user_nickname ?></p>
          <p class="text-gray-500 text-xs"><?= $user_email ?></p>
        </div>
      </div>
    </div>

    <!-- Alert (hidden until an error happens) -->
    <div id="alertBox" class="hidden bg-red-50 border border-red-200 text-red-700 text-sm rounded-xl px-4 py-3 flex items-center gap-2">
      <span class="w-5 h-5 rounded-full border border-red-500 flex items-center justify-center text-xs font-bold">!</span>
      <span id="alertText"></span>
    </div>

    <!-- Content -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">

      <!-- List -->
      <section class="lg:col-span-2 bg-white border border-gray-200 rounded-xl p-5 lg:p-6">
        <h2 class="text-lg font-bold mb-4">Your categories</h2>

        <div class="overflow-x-auto">
          <table class="w-full text-sm text-left">
            <thead class="text-xs text-gray-500 uppercase border-b">
              <tr>
                <th class="py-3 pr-4">Name</th>
                <th class="py-3 text-right">Actions</th>
              </tr>
            </thead>
            <tbody class="categories divide-y">
              <?php foreach ($categories as $c): ?>
                <?php $safeId = (int) $c['id']; $safeName = htmlspecialchars($c['name'], ENT_QUOTES, 'UTF-8'); ?>
                <?php if ($c['user_id'] === null): ?>
                  <tr>
                    <td class="py-3.5 pr-4 font-medium"><?= $safeName ?> <span class="ml-2 bg-gray-100 text-gray-600 text-xs px-2.5 py-0.5 rounded-full">Common</span></td>
                    <td class="py-3.5"></td>
                  </tr>
                <?php else: ?>
                  <tr>
                    <td class="py-3.5 pr-4 font-medium"><?= $safeName ?></td>
                    <td class="py-3.5 text-right space-x-3">
                      <button type="button" class="editButt text-blue-600" title="Edit" data-id="<?= $safeId ?>" data-name="<?= $safeName ?>">✎</button>
                      <button type="button" class="deleteButt text-red-500" title="Delete" data-id="<?= $safeId ?>">🗑</button>
                    </td>
                  </tr>
                <?php endif; ?>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </section>

      <!-- Add form -->
      <section class="bg-white border border-gray-200 rounded-xl p-5 lg:p-6">
        <h2 class="text-lg font-bold mb-4">New category</h2>
        <form id="addForm" action="add_category.php" method="post" class="space-y-4" novalidate>
          <div>
            <label for="name" class="block text-sm font-semibold text-gray-800 mb-1">Name</label>
            <input id="name" name="name" type="text" placeholder="Health"
                   class="w-full border border-gray-300 rounded-lg px-3.5 py-2.5 text-sm outline-none focus:border-blue-600">
            <span class="error hidden text-xs text-red-600 mt-1 block">Name must be 3–30 letters.</span>
          </div>
          <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-2.5 rounded-lg">
            + Add category
          </button>
        </form>
        <p class="text-xs text-gray-500 mt-4">
          Common categories are shared and cannot be edited. Only your own categories show the edit and delete buttons.
        </p>
      </section>

    </div>
  </main>

  <dialog id="editDialog" class="fixed inset-0 m-auto w-full max-w-sm rounded-2xl border border-slate-200 bg-white p-5 shadow-xl backdrop:bg-slate-950/50 backdrop:backdrop-blur-xs">
    <form id="editForm" class="space-y-3" novalidate>
      <h2 class="text-base font-semibold text-slate-900">Edit category</h2>
      <input type="hidden" name="id" id="editId">
      <input type="text" name="name" id="editName" placeholder="Name" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-blue-600 focus:outline-none">
      <span class="error hidden text-xs text-red-600 block">Name must be 3–30 letters.</span>
      <div class="flex justify-end gap-2 pt-2">
        <button type="button" onclick="editDialog.close()" class="rounded-lg px-3 py-1.5 text-sm font-medium text-slate-600 hover:bg-slate-100">Cancel</button>
        <button type="submit" class="rounded-lg bg-blue-600 px-4 py-1.5 text-sm font-medium text-white hover:bg-blue-700">Save</button>
      </div>
    </form>
  </dialog>

  <dialog id="deleteDialog" class="fixed inset-0 m-auto w-full max-w-xs rounded-2xl border border-slate-200 bg-white p-5 shadow-xl backdrop:bg-slate-950/50 backdrop:backdrop-blur-xs">
    <form id="deleteForm" class="space-y-4">
      <input type="hidden" name="id" id="deleteId">
      <div class="space-y-1">
        <h2 class="text-base font-semibold text-slate-900">Delete category?</h2>
        <p class="text-sm text-slate-500">This action can't be undone.</p>
      </div>
      <div class="flex justify-end gap-2">
        <button type="button" onclick="deleteDialog.close()" class="rounded-lg px-3 py-1.5 text-sm font-medium text-slate-600 hover:bg-slate-100">Cancel</button>
        <button type="submit" class="rounded-lg bg-red-600 px-4 py-1.5 text-sm font-medium text-white hover:bg-red-700">Delete</button>
      </div>
    </form>
  </dialog>

  <script>
    const NAME_REGEX = /^[A-Za-z][A-Za-z ]{2,29}$/;

    const alertBox = document.getElementById('alertBox');
    const alertText = document.getElementById('alertText');

    const addForm = document.getElementById('addForm');
    const addName = document.getElementById('name');
    const addError = addName.nextElementSibling;

    const tbody = document.querySelector('tbody.categories');
    const editDialog = document.getElementById('editDialog');
    const editForm = document.getElementById('editForm');
    const deleteDialog = document.getElementById('deleteDialog');
    const deleteForm = document.getElementById('deleteForm');

    const editId = document.getElementById('editId');
    const editName = document.getElementById('editName');
    const editError = editName.nextElementSibling;
    const deleteId = document.getElementById('deleteId');

    function showAlert(message) {
      alertText.textContent = message;
      alertBox.classList.remove('hidden');
    }

    // error coming back from add_category.php (name already used)
    if (new URLSearchParams(window.location.search).get('error') === '1') {
      showAlert('This category name already exists.');
    }

    // same messages for PATCH and DELETE
    function handleError(res) {
      if (res.status === 409) {
        showAlert('This category is used by transactions or the name already exists.');
      } else if (res.status === 404) {
        showAlert('Category not found.');
      } else {
        showAlert('Invalid data.');
      }
    }

    addForm.addEventListener('submit', (e) => {
      const ok = NAME_REGEX.test(addName.value.trim());
      addError.classList.toggle('hidden', ok);
      if (!ok) e.preventDefault();
    });

    tbody.addEventListener('click', (e) => {
      const button = e.target.closest('.editButt, .deleteButt');
      if (!button) return;

      const d = button.dataset;
      if (button.classList.contains('editButt')) {
        editId.value = d.id ?? '';
        editName.value = d.name ?? '';
        editError.classList.add('hidden');
        editDialog.showModal();
      } else if (button.classList.contains('deleteButt')) {
        deleteId.value = d.id ?? '';
        deleteDialog.showModal();
      }
    });

    editForm.addEventListener('submit', async (e) => {
      e.preventDefault();
      const ok = NAME_REGEX.test(editName.value.trim());
      editError.classList.toggle('hidden', ok);
      if (!ok) return;

      const body = new URLSearchParams(new FormData(editForm));
      const res = await fetch('add_category.php', {
        method: 'PATCH',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body,
      });
      if (res.ok) {
        editDialog.close();
        location.reload();
      } else {
        editDialog.close();
        handleError(res);
      }
    });

    deleteForm.addEventListener('submit', async (e) => {
      e.preventDefault();
      const body = new URLSearchParams(new FormData(deleteForm));
      const res = await fetch('add_category.php', {
        method: 'DELETE',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body,
      });
      if (res.ok) {
        deleteDialog.close();
        location.reload();
      } else {
        deleteDialog.close();
        handleError(res);
      }
    });
  </script>
</body>
</html>
