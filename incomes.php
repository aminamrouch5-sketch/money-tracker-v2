<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Incomes - Money Tracker</title>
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
    <a href="login.php" class="hidden lg:flex items-center gap-2 text-blue-100 hover:text-white px-4 py-2">
      Log out
    </a>
  </aside>

  <!-- المحتوى الرئيسي -->
  <main class="flex-1 p-5 lg:p-8 space-y-6">

    <!-- الهيدر العلوي -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
      <div>
        <h1 class="text-2xl lg:text-3xl font-bold">Incomes</h1>
        <p class="text-sm text-gray-500">All the money you received.</p>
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
        <h2 class="text-lg font-bold">Your incomes</h2>
        <button class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-2.5 rounded-lg">
          + Add an income
        </button>
      </div>

      <!-- شريط الفلاتر -->
      <form class="flex flex-wrap items-end gap-4">
        <div class="w-full sm:w-44">
          <label class="block text-xs font-semibold text-gray-600 mb-1">Category</label>
          <select class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm bg-white outline-none focus:border-blue-600">
            <option>All categories</option>
            <option>Salary</option>
            <option>Freelance</option>
            <option>Gift</option>
          </select>
        </div>

        <div class="w-full sm:w-40">
          <label class="block text-xs font-semibold text-gray-600 mb-1">From</label>
          <input type="date" value="2026-10-01"
                 class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm outline-none focus:border-blue-600">
        </div>

        <div class="w-full sm:w-40">
          <label class="block text-xs font-semibold text-gray-600 mb-1">To</label>
          <input type="date" value="2026-12-31"
                 class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm outline-none focus:border-blue-600">
        </div>

        <div class="w-full sm:w-44">
          <label class="block text-xs font-semibold text-gray-600 mb-1">Sort by</label>
          <select class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm bg-white outline-none focus:border-blue-600">
            <option>Date, newest first</option>
            <option>Date, oldest first</option>
            <option>Amount, highest first</option>
            <option>Amount, lowest first</option>
          </select>
        </div>

        <div class="flex items-center gap-3">
          <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-5 py-2 rounded-lg">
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
          <tbody class="divide-y">
            <tr>
              <td class="py-3 pr-4">15/12/2026</td>
              <td class="py-3 pr-4">Freelance project</td>
              <td class="py-3 pr-4"><span class="bg-blue-50 text-blue-700 text-xs px-2.5 py-1 rounded-full">Freelance</span></td>
              <td class="py-3 pr-4 text-right font-semibold text-blue-700">+ 1 200,00 DH</td>
              <td class="py-3 text-right space-x-2">
                <button class="text-blue-600 hover:text-blue-800" title="Edit">
                  <svg class="w-4 h-4 inline" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                  </svg>
                </button>
                <button class="text-red-500 hover:text-red-700" title="Delete">
                  <svg class="w-4 h-4 inline" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M9 7V4a1 1 0 011-1h4a1 1 0 011 1v3m-7 0h10" />
                  </svg>
                </button>
              </td>
            </tr>
            <tr>
              <td class="py-3 pr-4">01/12/2026</td>
              <td class="py-3 pr-4">Salary</td>
              <td class="py-3 pr-4"><span class="bg-blue-50 text-blue-700 text-xs px-2.5 py-1 rounded-full">Salary</span></td>
              <td class="py-3 pr-4 text-right font-semibold text-blue-700">+ 1 800,00 DH</td>
              <td class="py-3 text-right space-x-2">
                <button class="text-blue-600 hover:text-blue-800" title="Edit">
                  <svg class="w-4 h-4 inline" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                  </svg>
                </button>
                <button class="text-red-500 hover:text-red-700" title="Delete">
                  <svg class="w-4 h-4 inline" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M9 7V4a1 1 0 011-1h4a1 1 0 011 1v3m-7 0h10" />
                  </svg>
                </button>
              </td>
            </tr>
            <tr>
              <td class="py-3 pr-4">20/11/2026</td>
              <td class="py-3 pr-4">Birthday gift</td>
              <td class="py-3 pr-4"><span class="bg-blue-50 text-blue-700 text-xs px-2.5 py-1 rounded-full">Gift</span></td>
              <td class="py-3 pr-4 text-right font-semibold text-blue-700">+ 500,00 DH</td>
              <td class="py-3 text-right space-x-2">
                <button class="text-blue-600 hover:text-blue-800" title="Edit">
                  <svg class="w-4 h-4 inline" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                  </svg>
                </button>
                <button class="text-red-500 hover:text-red-700" title="Delete">
                  <svg class="w-4 h-4 inline" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M9 7V4a1 1 0 011-1h4a1 1 0 011 1v3m-7 0h10" />
                  </svg>
                </button>
              </td>
            </tr>
            <tr>
              <td class="py-3 pr-4">01/11/2026</td>
              <td class="py-3 pr-4">Salary</td>
              <td class="py-3 pr-4"><span class="bg-blue-50 text-blue-700 text-xs px-2.5 py-1 rounded-full">Salary</span></td>
              <td class="py-3 pr-4 text-right font-semibold text-blue-700">+ 1 800,00 DH</td>
              <td class="py-3 text-right space-x-2">
                <button class="text-blue-600 hover:text-blue-800" title="Edit">
                  <svg class="w-4 h-4 inline" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                  </svg>
                </button>
                <button class="text-red-500 hover:text-red-700" title="Delete">
                  <svg class="w-4 h-4 inline" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M9 7V4a1 1 0 011-1h4a1 1 0 011 1v3m-7 0h10" />
                  </svg>
                </button>
              </td>
            </tr>
            <tr>
              <td class="py-3 pr-4">12/10/2026</td>
              <td class="py-3 pr-4">Logo design</td>
              <td class="py-3 pr-4"><span class="bg-blue-50 text-blue-700 text-xs px-2.5 py-1 rounded-full">Freelance</span></td>
              <td class="py-3 pr-4 text-right font-semibold text-blue-700">+ 900,00 DH</td>
              <td class="py-3 text-right space-x-2">
                <button class="text-blue-600 hover:text-blue-800" title="Edit">
                  <svg class="w-4 h-4 inline" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                  </svg>
                </button>
                <button class="text-red-500 hover:text-red-700" title="Delete">
                  <svg class="w-4 h-4 inline" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M9 7V4a1 1 0 011-1h4a1 1 0 011 1v3m-7 0h10" />
                  </svg>
                </button>
              </td>
            </tr>
            <tr>
              <td class="py-3 pr-4">01/10/2026</td>
              <td class="py-3 pr-4">Salary</td>
              <td class="py-3 pr-4"><span class="bg-blue-50 text-blue-700 text-xs px-2.5 py-1 rounded-full">Salary</span></td>
              <td class="py-3 pr-4 text-right font-semibold text-blue-700">+ 1 800,00 DH</td>
              <td class="py-3 text-right space-x-2">
                <button class="text-blue-600 hover:text-blue-800" title="Edit">
                  <svg class="w-4 h-4 inline" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                  </svg>
                </button>
                <button class="text-red-500 hover:text-red-700" title="Delete">
                  <svg class="w-4 h-4 inline" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M9 7V4a1 1 0 011-1h4a1 1 0 011 1v3m-7 0h10" />
                  </svg>
                </button>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- أسفل الجدول: العدد والمجموع -->
      <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 pt-3 border-t text-sm">
        <p class="text-gray-500">6 incomes in this period</p>
        <p class="text-gray-500">
          Total <span class="font-bold text-blue-700 ml-1">8 000,00 DH</span>
        </p>
      </div>

    </div>

  </main>

</body>
</html>