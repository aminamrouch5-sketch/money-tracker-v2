<?php
require './includes/auth.php';
require './config/database.php';
$currentMonth = date('m');
$currentYear = date('Y');
$userid = $_SESSION['id'];
$user_name = htmlspecialchars($_SESSION['name'], ENT_QUOTES, 'UTF-8');
$user_nickname = htmlspecialchars($_SESSION['nickname'], ENT_QUOTES, 'UTF-8');
$user_email = htmlspecialchars($_SESSION['email'], ENT_QUOTES, 'UTF-8');

$query = 'SELECT SUM(amount) AS Summ FROM transictions WHERE type = ? AND user_id = ?';
$stm = $conn->prepare($query);
$stm->execute(['income',$userid]);
$SumIncome = $stm->fetch(PDO::FETCH_ASSOC)['Summ'] ?? 0;
$stm->execute(['expense',$userid]);
$SumExpense = $stm->fetch(PDO::FETCH_ASSOC)['Summ'] ?? 0;

$query = 'SELECT SUM(amount) AS Summ FROM transictions WHERE type = ? AND user_id = ? AND MONTH(transiction_date) = ? AND YEAR(transiction_date) = ?';
$stm = $conn -> prepare($query);
$stm->execute(['income',$userid,$currentMonth,$currentYear]);
$sumMonthIncome = $stm->fetch(PDO::FETCH_ASSOC)['Summ'] ?? 0;
$stm->execute(['expense',$userid,$currentMonth,$currentYear]);
$sumMonthExpense = $stm->fetch(PDO::FETCH_ASSOC)['Summ'] ?? 0;


?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard - Money Tracker</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="min-h-screen flex flex-col lg:flex-row bg-gray-50 text-gray-900">

  <aside class="bg-blue-800 text-white lg:w-64 flex flex-col justify-between p-4 lg:p-6">
    <div>
      <div class="flex items-center justify-between lg:justify-start gap-3 mb-4 lg:mb-8">
        <div class="flex items-center gap-3">
          <div class="w-9 h-9 bg-white rounded-lg flex items-center justify-center text-blue-800 font-bold">
            MT
          </div>
          <span class="text-lg font-bold">Money Tracker</span>
        </div>

        <a href="logout.php" class="lg:hidden text-sm text-blue-100 hover:text-white">Log out</a>
      </div>

      <nav class="flex lg:flex-col gap-2 overflow-x-auto">
        <a href="dashboard.php" class="bg-white text-blue-900 font-semibold px-4 py-2.5 rounded-lg whitespace-nowrap">
          Dashboard
        </a>
        <a href="incomes.php" class="text-blue-100 hover:bg-blue-700 px-4 py-2.5 rounded-lg whitespace-nowrap">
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

    <a href="logout.php" class="hidden lg:flex items-center gap-2 text-blue-100 hover:text-white px-4 py-2">
      Log out
    </a>
  </aside>

  <main class="flex-1 p-5 lg:p-8 space-y-6">

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
      <div>
        <h1 class="text-2xl lg:text-3xl font-bold">Dashboard</h1>
        <p class="text-sm text-gray-500">Hello <?= $user_name ?>, here is where you stand today.</p>
      </div>

      <div class="flex items-center gap-3">
        <div class="w-10 h-10 rounded-full bg-blue-100 text-blue-800 font-bold flex items-center justify-center text-sm">
          <?= mb_substr($user_name, 0, 1, 'UTF-8');mb_substr($user_nickname, 0, 1, 'UTF-8'); ?>
        </div>
        <div class="text-sm">
          <p class="font-semibold"><?= $user_name . " " . $user_nickname; ?></p>
          <p class="text-gray-500 text-xs"><?= $user_email;?></p>
        </div>
      </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
      <div class="bg-white border border-gray-200 rounded-xl p-5 flex items-center gap-4">
        <div class="w-10 h-10 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center font-bold">↗</div>
        <div>
          <p class="text-xs text-gray-500">Total income</p>
          <p class="text-2xl font-bold"><?=$SumIncome;?> DH</p>
        </div>
      </div>

      <div class="bg-white border border-gray-200 rounded-xl p-5 flex items-center gap-4">
        <div class="w-10 h-10 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center font-bold">↘</div>
        <div>
          <p class="text-xs text-gray-500">Total expenses</p>
          <p class="text-2xl font-bold"><?=$SumExpense;?> DH</p>
        </div>
      </div>

      <div class="bg-blue-600 text-white rounded-xl p-5 flex items-center gap-4">
        <div class="w-10 h-10 rounded-lg bg-white/20 flex items-center justify-center">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M21 12V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2h14a2 2 0 002-2v-5zm0 0h-4a2 2 0 100 4h4v-4z" />
          </svg>
        </div>
        <div>
          <p class="text-xs text-blue-100">Balance</p>
          <p class="text-2xl font-bold"><?=(float) $SumIncome - (float) $SumExpense;?> DH</p>
        </div>
      </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
      <div class="lg:col-span-2 bg-white border border-gray-200 rounded-xl p-5">
        <div class="flex items-center justify-between mb-4">
          <h2 class="font-semibold">This month</h2>
          <span class="text-xs bg-blue-50 text-blue-700 font-medium px-3 py-1 rounded-full"><?=date('F')?> <?=$currentYear?></span>
        </div>

        <div class="flex gap-8">
          <div>
            <p class="text-xs text-gray-500">Income</p>
            <p class="text-xl font-bold text-blue-700"><?=$sumMonthIncome?> DH</p>
          </div>
          <div>
            <p class="text-xs text-gray-500">Expenses</p>
            <p class="text-xl font-bold"><?=$sumMonthExpense?> DH</p>
          </div>
        </div>
      </div>

      <div class="bg-white border border-gray-200 rounded-xl p-5 flex flex-col justify-between gap-3">
        <h2 class="font-semibold">Quick actions</h2>
        <div class="space-y-3">
          <button class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-2.5 rounded-lg">
            + Add an expense
          </button>
          <button class="w-full bg-white hover:bg-gray-50 text-gray-800 border border-gray-300 font-medium py-2.5 rounded-lg">
            + Add an income
          </button>
        </div>
      </div>
    </div>

    <div class="bg-white border border-gray-200 rounded-xl p-5">
      <h2 class="font-semibold mb-4">Latest transactions</h2>

      <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
          <thead class="text-xs text-gray-500 uppercase border-b">
            <tr>
              <th class="py-3 pr-4">Date</th>
              <th class="py-3 pr-4">Description</th>
              <th class="py-3 pr-4">Category</th>
              <th class="py-3 text-right">Amount</th>
            </tr>
          </thead>
          <tbody class="divide-y">
           <?php
$query = 'SELECT transictions.*,categories.name FROM transictions LEFT JOIN categories ON transictions.category_id = categories.id ORDER BY transictions.transiction_date DESC';
$stmt  = $conn->prepare($query);
$stmt->execute();
$data  = $stmt->fetchAll(PDO::FETCH_ASSOC);
foreach ($data as $row) {
    $amount = htmlspecialchars($row['amount']);
    $date   = htmlspecialchars($row['transiction_date']);
    $name   = htmlspecialchars($row['descriptions']);
    $type   = htmlspecialchars($row['type']);
    $categoryname = htmlspecialchars($row['name']);

    if ($type === 'income') {
        $sign  = '+';
        $color = 'text-blue-700';
        $badge = 'bg-blue-50 text-blue-700';
    } else {
        $sign  = '-';
        $color = 'text-slate-900';
        $badge = 'bg-slate-100 text-slate-700';
    }

    echo <<<HTML
<tr>
  <td class="py-3 pr-4">$date</td>
  <td class="py-3 pr-4">$name</td>
  <td class="py-3 pr-4"><span class="$badge text-xs px-2.5 py-1 rounded-full">$categoryname</span></td>
  <td class="py-3 text-right font-semibold $color">$sign $amount DH</td>
</tr>
HTML;
}
?>
          </tbody>
        </table>
      </div>
    </div>

  </main>

</body>
</html>