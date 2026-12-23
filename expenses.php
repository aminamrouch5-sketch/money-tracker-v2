<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Expenses - Money Tracker</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="min-h-screen flex flex-col lg:flex-row bg-gray-50 text-gray-900">

  <!-- الشريط الجانبي (Desktop) / شريط علوي (Mobile) -->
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
        <a href="login.php" class="lg:hidden text-sm text-blue-100 hover:text-white">Log out</a>
      </div>

      <!-- روابط التنقل -->
      <nav class="flex lg:flex-col gap-2 overflow-x-auto">
        <a href="dashboard.php" class="text-blue-100 hover:bg-blue-700 px-4 py-2.5 rounded-lg whitespace-nowrap">
          Dashboard
        </a>
        <a href="incomes.php" class="text-blue-100 hover:bg-blue-700 px-4 py-2.5 rounded-lg whitespace-nowrap">
          Incomes
        </a>
        <a href="expenses.php" class="bg-white text-blue-900 font-semibold px-4 py-2.5 rounded-lg whitespace-nowrap">
          Expenses
        </a>
        <a href="categories.php" class="text-blue-100 hover:bg-blue-700 px-4 py-2.5 rounded-lg whitespace-nowrap">
          Categories
        </a>
      </nav>
    </div>

    <!-- تسجيل الخروج (Desktop) -->
    <a href="login.php" class="hidden lg:flex items-center gap-2 text-blue-100 hover:text-white px-4 py-2">
      Log out
    </a>
  </aside>

  <!-- المحتوى الرئيسي -->
  <main class="flex-1 p-5 lg:p-8 space-y-6">

    <!-- الهيدر العلوي -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
      <div>
        <h1 class="text-2xl lg:text-3xl font-bold">Expenses</h1>
        <p class="text-sm text-gray-500">All the money you spent.</p>
      </div>

      <div class="flex items-center gap-3">
        <div class="w-10 h-10 rounded-full bg-blue-100 text-blue-800 font-bold flex items-center justify-center text-sm">
          SB
        </div>
        <div class="text-sm">
          <p class="font-semibold">Salma Benali</p>
          <p class="text-gray-500 text-xs">salma@test.ma</p>
        </div>
      </div>
    </div>

    <!-- الكارت الرئيسي (الفلاتر + الجدول) -->
    <div class="bg-white border border-gray-200 rounded-xl p-5 lg:p-6 space-y-6">

      <!-- العنوان + زر الإضافة -->
      <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <h2 class="text-lg font-bold">Your expenses</h2>
        <button class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-2.5 rounded-lg">
          + Add an expense
        </button>
      </div>

      <!-- شريط الفلاتر -->
      <form method="get" class="flex flex-wrap items-end gap-4">
        <div class="w-full sm:w-44">
          <label class="block text-xs font-semibold text-gray-600 mb-1">Category</label>
          <select name="category" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm bg-white outline-none focus:border-blue-600">
            <option value="">All categories</option>
            <option value="Food">Food</option>
            <option value="Transport">Transport</option>
            <option value="Sport">Sport</option>
          </select>
        </div>

        <div class="w-full sm:w-40">
          <label class="block text-xs font-semibold text-gray-600 mb-1">From</label>
          <input type="date" name="from" value="2026-10-01"
                 class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm outline-none focus:border-blue-600">
        </div>

        <div class="w-full sm:w-40">
          <label class="block text-xs font-semibold text-gray-600 mb-1">To</label>
          <input type="date" name="to" value="2026-12-31"
                 class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm outline-none focus:border-blue-600">
        </div>

        <div class="w-full sm:w-44">
          <label class="block text-xs font-semibold text-gray-600 mb-1">Sort by</label>
          <select name="sort" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm bg-white outline-none focus:border-blue-600">
            <option value="date_desc">Date, newest first</option>
            <option value="date_asc">Date, oldest first</option>
            <option value="amount_desc">Amount, highest first</option>
            <option value="amount_asc">Amount, lowest first</option>
          </select>
        </div>

        <div class="flex items-center gap-3">
          <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-5 py-2 rounded-lg">
            Filter
          </button>
          <a href="expenses.php" class="text-sm font-medium text-blue-600 hover:text-blue-800">
            Reset
          </a>
        </div>
      </form>

      <!-- جدول المصاريف -->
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
          <tbody class="divide-y">
            <tr>
              <td class="py-3 pr-4">18/12/2026</td>
              <td class="py-3 pr-4">Groceries</td>
              <td class="py-3 pr-4"><span class="bg-blue-50 text-blue-700 text-xs px-2.5 py-1 rounded-full">Food</span></td>
              <td class="py-3 pr-4 text-right font-semibold">- 250,00 DH</td>
              <td class="py-3 text-right space-x-2">
                <a href="edit_expense.php?id=1" class="text-blue-600 hover:text-blue-800" title="Edit">
                  <svg class="w-4 h-4 inline" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                  </svg>
                </a>
                <a href="delete_expense.php?id=1" class="text-red-500 hover:text-red-700" title="Delete">
                  <svg class="w-4 h-4 inline" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M9 7V4a1 1 0 011-1h4a1 1 0 011 1v3m-7 0h10" />
                  </svg>
                </a>
              </td>
            </tr>
            <tr>
              <td class="py-3 pr-4">12/12/2026</td>
              <td class="py-3 pr-4">Train ticket</td>
              <td class="py-3 pr-4"><span class="bg-blue-50 text-blue-700 text-xs px-2.5 py-1 rounded-full">Transport</span></td>
              <td class="py-3 pr-4 text-right font-semibold">- 180,00 DH</td>
              <td class="py-3 text-right space-x-2">
                <a href="edit_expense.php?id=2" class="text-blue-600 hover:text-blue-800" title="Edit">
                  <svg class="w-4 h-4 inline" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                  </svg>
                </a>
                <a href="delete_expense.php?id=2" class="text-red-500 hover:text-red-700" title="Delete">
                  <svg class="w-4 h-4 inline" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M9 7V4a1 1 0 011-1h4a1 1 0 011 1v3m-7 0h10" />
                  </svg>
                </a>
              </td>
            </tr>
            <tr>
              <td class="py-3 pr-4">10/12/2026</td>
              <td class="py-3 pr-4">Fuel</td>
              <td class="py-3 pr-4"><span class="bg-blue-50 text-blue-700 text-xs px-2.5 py-1 rounded-full">Transport</span></td>
              <td class="py-3 pr-4 text-right font-semibold">- 300,00 DH</td>
              <td class="py-3 text-right space-x-2">
                <a href="edit_expense.php?id=3" class="text-blue-600 hover:text-blue-800" title="Edit">
                  <svg class="w-4 h-4 inline" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                  </svg>
                </a>
                <a href="delete_expense.php?id=3" class="text-red-500 hover:text-red-700" title="Delete">
                  <svg class="w-4 h-4 inline" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M9 7V4a1 1 0 011-1h4a1 1 0 011 1v3m-7 0h10" />
                  </svg>
                </a>
              </td>
            </tr>
            <tr>
              <td class="py-3 pr-4">08/12/2026</td>
              <td class="py-3 pr-4">Gym membership</td>
              <td class="py-3 pr-4"><span class="bg-blue-50 text-blue-700 text-xs px-2.5 py-1 rounded-full">Sport</span></td>
              <td class="py-3 pr-4 text-right font-semibold">- 100,00 DH</td>
              <td class="py-3 text-right space-x-2">
                <a href="edit_expense.php?id=4" class="text-blue-600 hover:text-blue-800" title="Edit">
                  <svg class="w-4 h-4 inline" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                  </svg>
                </a>
                <a href="delete_expense.php?id=4" class="text-red-500 hover:text-red-700" title="Delete">
                  <svg class="w-4 h-4 inline" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M9 7V4a1 1 0 011-1h4a1 1 0 011 1v3m-7 0h10" />
                  </svg>
                </a>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- أسفل الجدول: العدد والمجموع -->
      <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 pt-3 border-t text-sm">
        <p class="text-gray-500">4 expenses in this period</p>
        <p class="text-gray-500">
          Total <span class="font-bold text-gray-900 ml-1">830,00 DH</span>
        </p>
      </div>

    </div>

  </main>

</body>
</html>