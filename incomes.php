<?php
require './includes/auth.php';
require './config/database.php';
function validateDate($date, $format = 'Y-m-d') {
    if (!is_string($date)) return false;
    $d = DateTime::createFromFormat($format, $date);
    return $d && $d->format($format) === $date;
};


function renderTransactionRows(array $sqlrows)
{
    foreach ($sqlrows as $tr) {
        $safeId         = (int) ($tr['id'] ?? 0);
        $safeCategoryId = (int) ($tr['category_id'] ?? 0);
        $safeType       = htmlspecialchars((string) ($tr['type'] ?? 'income'), ENT_QUOTES, 'UTF-8');
        $safeDate       = htmlspecialchars((string) ($tr['transiction_date'] ?? ''), ENT_QUOTES, 'UTF-8');
        $safeDesc       = htmlspecialchars((string) ($tr['descriptions'] ?? ''), ENT_QUOTES, 'UTF-8');
        $safeCategory   = htmlspecialchars((string) ($tr['name'] ?? ''), ENT_QUOTES, 'UTF-8');
        $safeAmount     = htmlspecialchars((string) ($tr['amount'] ?? ''), ENT_QUOTES, 'UTF-8');

        echo <<<HTML
            <tr>
                <td class="py-3 pr-4">{$safeDate}</td>
                <td class="py-3 pr-4">{$safeDesc}</td>
                <td class="py-3 pr-4"><span class="bg-blue-50 text-blue-700 text-xs px-2.5 py-1 rounded-full">{$safeCategory}</span></td>
                <td class="py-3 pr-4 text-right font-semibold text-blue-700">+ {$safeAmount} DH</td>
                <td class="py-3 text-right space-x-2">
                    <button type="button" class="editButt text-blue-600 hover:text-blue-800" title="Edit" data-id="{$safeId}" data-type="{$safeType}" data-date="{$safeDate}" data-category-id="{$safeCategoryId}" data-desc="{$safeDesc}" data-amount="{$safeAmount}">
                        <svg class="w-4 h-4 inline" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                        </svg>
                    </button>
                    <button type="button" class="deleteButt text-red-500 hover:text-red-700" title="Delete" data-id="{$safeId}" data-type="{$safeType}">
                        <svg class="w-4 h-4 inline" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M9 7V4a1 1 0 011-1h4a1 1 0 011 1v3m-7 0h10" />
                        </svg>
                    </button>
                </td>
            </tr>
HTML;
    }
}



$userid = $_SESSION['id'];
$user_name = $_SESSION['name'];
$user_nickname = $_SESSION['nickname'];
$user_email = $_SESSION['email'];

$query = 'SELECT id, name FROM categories WHERE user_id IS NULL OR user_id = ?';
$stmt = $conn->prepare($query);
$stmt->execute([$userid]);
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);

$query = "SELECT transictions.*,categories.name from transictions,categories WHERE type='income' AND categories.id=transictions.category_id AND transictions.user_id = ?;";
$stmt = $conn->prepare($query);
$stmt->execute([$userid]);
$transictions = $stmt->fetchAll(PDO::FETCH_ASSOC);


$query = "SELECT SUM(amount) FROM transictions WHERE type='income' AND user_id = ?";
$stmt = $conn->prepare($query);
$stmt->execute([$userid]);
$sumIncome = $stmt->fetch(PDO::FETCH_ASSOC)['SUM(amount)'] ?? 0;

$query = "SELECT COUNT(id) AS c FROM transictions WHERE type='income' AND user_id = ?";
$stmt = $conn->prepare($query);
$stmt->execute([$userid]);
$countIncome = $stmt->fetch(PDO::FETCH_ASSOC)['c'];

if (isset($_GET['select'], $_GET['from'], $_GET['sort'], $_GET['to'])) {
    $select = (string) $_GET['select'];
    $from   = (string) $_GET['from'];
    $sort   = (string) $_GET['sort'];
    $to     = (string) $_GET['to'];

    $selectValidated = preg_match('/^[0-9]+$/', $select) === 1;
    $dateValidated   = validateDate($from) && validateDate($to);
    $sortValidated   = in_array($sort, ['new-old', 'old-new', 'decroissant', 'croissant'], true);

    if (!$selectValidated || !$dateValidated || !$sortValidated) {
        header('Location: incomes.php');
        exit;
    }

    $categoryId = (int) $select;

    $check = $conn->prepare('SELECT 1 FROM categories WHERE id = ? AND (user_id IS NULL OR user_id = ?)');
    $check->execute([$categoryId, $userid]);
    if (!$check->fetch()) {
        header('Location: incomes.php');
        exit;
    }

    $sortOrder = match ($sort) {
        'croissant'   => 'ORDER BY t.amount ASC',
        'decroissant' => 'ORDER BY t.amount DESC',
        'new-old'     => 'ORDER BY t.transiction_date DESC',
        'old-new'     => 'ORDER BY t.transiction_date ASC',
        default       => 'ORDER BY t.id ASC',
    };

    // 3. Query transactions
    $query = "SELECT t.*, c.name
              FROM transictions t
              INNER JOIN categories c ON c.id = t.category_id
              WHERE t.type = 'income'
                AND c.id = ?
                AND t.user_id = ?
                AND t.transiction_date BETWEEN ? AND ?
              {$sortOrder}";

    $stmt = $conn->prepare($query);
    $stmt->execute([$categoryId, $userid, $from, $to]);
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Incomes - Money Tracker</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="min-h-screen flex flex-col lg:flex-row bg-gray-50 text-gray-900">

  <aside class="bg-blue-800 text-white lg:w-64 flex flex-col justify-between p-4 lg:p-6">
    <div>
      <!-- الشعار -->
      <div class="flex items-center justify-between lg:justify-start gap-3 mb-4 lg:mb-8">
        <div class="flex items-center gap-3">
          <div class="w-9 h-9 bg-white rounded-lg flex items-center justify-center text-blue-800 font-bold">
            MT
          </div>
          <span class="text-lg font-bold">Money Tracker</span>
        </div>

        <!-- تسجيل خروج سريع في الهاتف -->
        <a href="logout.php" class="lg:hidden text-sm text-blue-100 hover:text-white">Log out</a>
      </div>

      <!-- روابط التنقل -->
      <nav class="flex lg:flex-col gap-2 overflow-x-auto">
        <a href="dashboard.php" class="text-blue-100 hover:bg-blue-700 px-4 py-2.5 rounded-lg whitespace-nowrap">
          Dashboard
        </a>
        <a href="incomes.php" class="bg-white text-blue-900 font-semibold px-4 py-2.5 rounded-lg whitespace-nowrap">
          Incomes
        </a>
        <a href="expenses.php" class="text-blue-100 hover:bg-blue-700 px-4 py-2.5 rounded-lg whitespace-nowrap">
          Expenses
        </a>
        <a href="categories.php" class="text-blue-100 hover:bg-blue-700 px-4 py-2.5 rounded-lg whitespace-nowrap">
          Categories
        </a>
      </nav>
    </div>

    <!-- تسجيل الخروج (Desktop) -->
    <a href="logout.php" class="hidden lg:flex items-center gap-2 text-blue-100 hover:text-white px-4 py-2">
      Log out
    </a>
  </aside>

  <!-- المحتوى الرئيسي -->
  <main class="flex-1 p-5 lg:p-8 space-y-6 items-center">


    <!-- الكارت الرئيسي (الفلاتر + الجدول) -->
    <div class="bg-white border border-gray-200 rounded-xl p-5 lg:p-6 space-y-6">

      <!-- العنوان + قائمة الإضافة -->
      <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <h2 class="text-lg font-bold">Your incomes</h2>

        <div class="relative inline-block text-left">
          <button type="button" onclick="toggleAddMenu()"
            class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-2.5 rounded-lg inline-flex items-center gap-2">
            <span>+ Add an income</span>
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
            </svg>
          </button>

          <div id="addIncomeMenu"
            class="hidden absolute right-0 mt-2 w-48 bg-white border border-gray-200 rounded-xl shadow-lg py-1 z-20 text-sm">
            <button type="button" onclick="openIncomeDialog()"
              class="w-full text-left px-4 py-2.5 hover:bg-gray-50 text-gray-800 font-medium">
              Add income modal
            </button>
            <button type="button" onclick="openIncomeDialog('Salary')"
              class="w-full text-left px-4 py-2.5 hover:bg-gray-50 text-gray-700">
              Quick salary income
            </button>
            <button type="button" onclick="document.getElementById('importDialog').showModal(); closeAddMenu();"
              class="w-full text-left px-4 py-2.5 hover:bg-gray-50 text-gray-700">
              Import CSV
            </button>
          </div>
        </div>
      </div>

      <!-- شريط الفلاتر -->
      <form class="flex flex-wrap items-end gap-4" method="GET">
        <div class="w-full sm:w-44">
          <label class="block text-xs font-semibold text-gray-600 mb-1">Category</label>
          <select
            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm bg-white outline-none focus:border-blue-600" name="select">
            <?php foreach ($data as $row): ?>
              <option value="<?= (int) $row['id']; ?>">
                <?= htmlspecialchars($row['name'], ENT_QUOTES, 'UTF-8'); ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="w-full sm:w-40">
          <label class="block text-xs font-semibold text-gray-600 mb-1">From</label>
          <input type="date" value="2026-10-01" name="from"
            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm outline-none focus:border-blue-600">
        </div>

        <div class="w-full sm:w-40">
          <label class="block text-xs font-semibold text-gray-600 mb-1"  >To</label>
          <input type="date" value="2026-12-31" name="to"
            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm outline-none focus:border-blue-600">
        </div>

        <div class="w-full sm:w-44">
          <label class="block text-xs font-semibold text-gray-600 mb-1">Sort by</label>
          <select name="sort"
            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm bg-white outline-none focus:border-blue-600">
            <option value="new-old">Date, newest first</option>
            <option value="old-new">Date, oldest first</option>
            <option value="decroissant">Amount, highest first</option>
            <option value="croissant">Amount, lowest first</option>
          </select>
        </div>

        <div class="flex items-center gap-3">
          <button type="submit"
            class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-5 py-2 rounded-lg">
            Filter
          </button>
          <button type="reset" class="text-sm font-medium text-blue-600 hover:text-blue-800">
            Reset
          </button>
        </div>
      </form>

      <!-- جدول المداخيل -->
      <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
          <thead class="text-xs text-gray-500 uppercase border-b">
            <tr>
              <th class="py-3 pr-4">Date</th>
              <th class="py-3 pr-4">Description</th>
              <th class="py-3 pr-4">Category</th>
              <th class="py-3 pr-4 text-right">Amount</th>
              <th class="py-3 text-right">Actions</th>
            </tr>
          </thead>
          <tbody class="transictions divide-y">
            <?php
            if (isset($_GET['select'], $_GET['from'], $_GET['sort'], $_GET['to'])) {
              renderTransactionRows($rows);
            
            }else{
              renderTransactionRows($transictions);}
            ?>

          </tbody>
        </table>
      </div>

      <!-- أسفل الجدول: العدد والمجموع -->
      <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 pt-3 border-t text-sm">
        <p class="text-gray-500"><?= $countIncome ?> incomes in this period</p>
        <p class="text-gray-500">
          Total <span class="font-bold text-blue-700 ml-1"><?= $sumIncome ?> DH</span>
        </p>
      </div>

    </div>

    <div class="text-center">
      <span class="inline-block bg-blue-50 text-blue-700 text-base font-medium px-4 py-1.5 rounded-full">Income
        transaction added successfully</span>
    </div>

  </main>
  <dialog id="incomeDialog"
    class="fixed inset-0 m-auto backdrop:bg-slate-900/50 bg-white rounded-xl p-6 w-full max-w-sm shadow-lg">
    <form id="incomeForm" method="POST" action="transictions.php" class="space-y-4" novalidate>
      <h2 class="text-lg font-semibold text-slate-900">Add Income</h2>

      <input type="hidden" name="type" value="income">

      <div>
        <input type="date" name="transiction_date" class="w-full border rounded-lg px-3 py-2 text-sm">
      </div>

      <div>
        <select name="category_id" class="w-full border rounded-lg px-3 py-2 text-sm bg-white">
          <?php foreach ($data as $row): ?>
            <option value="<?= (int) $row['id']; ?>">
              <?= htmlspecialchars($row['name'], ENT_QUOTES, 'UTF-8'); ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <div>
        <input type="text" name="descriptions" placeholder="Description"
          class="w-full border rounded-lg px-3 py-2 text-sm">
        <span class="error hidden text-xs text-red-600 mt-1 block">Description must be 2–100 characters.</span>
      </div>

      <div>
        <input type="number" name="amount" step="0.01" placeholder="Amount (DH)"
          class="w-full border rounded-lg px-3 py-2 text-sm font-semibold text-blue-700">
        <span class="error hidden text-xs text-red-600 mt-1 block">Enter a number up to 5000.</span>
      </div>

      <div class="flex justify-end gap-2 pt-1">
        <button type="button" onclick="incomeDialog.close()"
          class="px-3 py-2 text-sm text-slate-600 hover:bg-slate-100 rounded-lg">Cancel</button>
        <button type="submit"
          class="px-4 py-2 text-sm font-medium bg-blue-700 text-white rounded-lg hover:bg-blue-800">Save</button>
      </div>
    </form>
  </dialog>
  <dialog id="editDialog" class="fixed inset-0 m-auto w-full max-w-sm rounded-2xl border border-slate-200 bg-white p-5 shadow-xl backdrop:bg-slate-950/50 backdrop:backdrop-blur-xs">
    <form id="editForm" class="space-y-3">
      <h2 class="text-base font-semibold text-slate-900">Edit transaction</h2>
      <input type="hidden" name="id" id="editId">
      <input type="hidden" name="type" id="editType">
      <input type="date" name="transiction_date" id="editDate" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-blue-600 focus:outline-none">
      <select name="category_id" id="editCategory" class="w-full border rounded-lg px-3 py-2 text-sm bg-white">
        <?php foreach ($data as $row): ?>
          <option value="<?= (int) $row['id']; ?>">
            <?= htmlspecialchars($row['name'], ENT_QUOTES, 'UTF-8'); ?>
          </option>
        <?php endforeach; ?>
      </select>
      <input type="text" name="descriptions" id="editDesc" placeholder="Description" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-blue-600 focus:outline-none">
      <input type="number" name="amount" id="editAmount" step="0.01" placeholder="0.00" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm tabular-nums focus:border-blue-600 focus:outline-none">
      <div class="flex justify-end gap-2 pt-2">
        <button type="button" onclick="editDialog.close()" class="rounded-lg px-3 py-1.5 text-sm font-medium text-slate-600 hover:bg-slate-100">Cancel</button>
        <button type="submit" class="rounded-lg bg-blue-600 px-4 py-1.5 text-sm font-medium text-white hover:bg-blue-700">Save</button>
      </div>
    </form>
  </dialog>

  <dialog id="deleteDialog" class="fixed inset-0 m-auto w-full max-w-xs rounded-2xl border border-slate-200 bg-white p-5 shadow-xl backdrop:bg-slate-950/50 backdrop:backdrop-blur-xs">
    <form id="deleteForm" class="space-y-4">
      <input type="hidden" name="id" id="deleteId">
      <input type="hidden" name="type" id="deleteType">
      <div class="space-y-1">
        <h2 class="text-base font-semibold text-slate-900">Delete transaction?</h2>
        <p class="text-sm text-slate-500">This action can't be undone.</p>
      </div>
      <div class="flex justify-end gap-2">
        <button type="button" onclick="deleteDialog.close()" class="rounded-lg px-3 py-1.5 text-sm font-medium text-slate-600 hover:bg-slate-100">Cancel</button>
        <button type="submit" class="rounded-lg bg-red-600 px-4 py-1.5 text-sm font-medium text-white hover:bg-red-700">Delete</button>
      </div>
    </form>
  </dialog>
  <script>
    const menu = document.getElementById('addIncomeMenu');
    const dialog = document.getElementById('incomeDialog');
    const form = document.getElementById('incomeForm');

    const descInput = document.querySelector('#incomeForm input[name="descriptions"]');
    const amountInput = document.querySelector('#incomeForm input[name="amount"]');
    const categorySelect = document.querySelector('#incomeForm select[name="category_id"]');

    const descError = descInput.nextElementSibling;
    const amountError = amountInput.nextElementSibling;

    function toggleAddMenu() {
      menu.classList.toggle('hidden');
    }

    function openIncomeDialog(categoryName = 'Freelance') {
      menu.classList.add('hidden');

      for (let i = 0; i < categorySelect.options.length; i++) {
        if (categorySelect.options[i].text === categoryName) {
          categorySelect.selectedIndex = i;
          break;
        }
      }

      dialog.showModal();
    }

    form.addEventListener('submit', function (event) {
      const desc = descInput.value.trim();
      const amount = Number(amountInput.value);

      const descOk = desc.length >= 2 && desc.length <= 100;
      const amountOk = amount > 0 && amount <= 5000;

      descError.classList.toggle('hidden', descOk);
      amountError.classList.toggle('hidden', amountOk);

      if (!descOk || !amountOk) {
        event.preventDefault();
      }
    });
  </script>
  <script>
    const tbody = document.querySelector('tbody.transictions');
    const editDialog = document.getElementById('editDialog');
    const editForm = document.getElementById('editForm');
    const deleteDialog = document.getElementById('deleteDialog');
    const deleteForm = document.getElementById('deleteForm');

    const editId = document.getElementById('editId');
    const editType = document.getElementById('editType');
    const editDate = document.getElementById('editDate');
    const editCategory = document.getElementById('editCategory');
    const editDesc = document.getElementById('editDesc');
    const editAmount = document.getElementById('editAmount');

    const deleteId = document.getElementById('deleteId');
    const deleteType = document.getElementById('deleteType');

    tbody.addEventListener('click', (e) => {
      const button = e.target.closest('.editButt, .deleteButt');
      if (!button) return;

      const d = button.dataset;

      if (button.classList.contains('editButt')) {
        editId.value = d.id ?? '';
        editType.value = d.type ?? 'income';
        editDate.value = d.date ?? '';
        if (d.categoryId) editCategory.value = d.categoryId;
        editDesc.value = d.desc ?? '';
        editAmount.value = d.amount ?? '';
        editDialog.showModal();
      } else if (button.classList.contains('deleteButt')) {
        deleteId.value = d.id ?? '';
        deleteType.value = d.type ?? 'income';
        deleteDialog.showModal();
      }
    });

    editForm.addEventListener('submit', async (e) => {
      e.preventDefault();
      const body = new URLSearchParams(new FormData(editForm));
      console.log(body)
      const res = await fetch('transictions.php', {
        method: 'PATCH',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body,
      });
      if (res.ok) {
        editDialog.close();
        location.reload();
      }
    });

    deleteForm.addEventListener('submit', async (e) => {
      e.preventDefault();
      const body = new URLSearchParams(new FormData(deleteForm));
      const res = await fetch('transictions.php', {
        method: 'DELETE',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body,
      });
      if (res.ok) {
        deleteDialog.close();
        location.reload();
      }
    });
  </script>
</body>
</html>