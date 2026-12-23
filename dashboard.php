<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard - Money Tracker</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="min-h-screen flex flex-col lg:flex-row bg-gray-50 text-gray-900">

  <!-- الشريط الجانبي (Desktop) / شريط علوي بسيط (Mobile) -->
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

        <!-- زر تسجيل خروج سريع في الهاتف -->
        <a href="login.php" class="lg:hidden text-sm text-blue-100 hover:text-white">Log out</a>
      </div>

      <!-- روابط التنقل -->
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
        <h1 class="text-2xl lg:text-3xl font-bold">Dashboard</h1>
        <p class="text-sm text-gray-500">Hello Salma, here is where you stand today.</p>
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

    <!-- الكروت الثلاثة العلوية -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
      <div class="bg-white border border-gray-200 rounded-xl p-5 flex items-center gap-4">
        <div class="w-10 h-10 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center font-bold">↗</div>
        <div>
          <p class="text-xs text-gray-500">Total income</p>
          <p class="text-2xl font-bold">12 500,00 DH</p>
        </div>
      </div>

      <div class="bg-white border border-gray-200 rounded-xl p-5 flex items-center gap-4">
        <div class="w-10 h-10 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center font-bold">↘</div>
        <div>
          <p class="text-xs text-gray-500">Total expenses</p>
          <p class="text-2xl font-bold">8 340,00 DH</p>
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
          <p class="text-2xl font-bold">4 160,00 DH</p>
        </div>
      </div>
    </div>

    <!-- ملخص هذا الشهر + الإجراءات السريعة -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
      <div class="lg:col-span-2 bg-white border border-gray-200 rounded-xl p-5">
        <div class="flex items-center justify-between mb-4">
          <h2 class="font-semibold">This month</h2>
          <span class="text-xs bg-blue-50 text-blue-700 font-medium px-3 py-1 rounded-full">December 2026</span>
        </div>

        <div class="flex gap-8">
          <div>
            <p class="text-xs text-gray-500">Income</p>
            <p class="text-xl font-bold text-blue-700">3 000,00 DH</p>
          </div>
          <div>
            <p class="text-xs text-gray-500">Expenses</p>
            <p class="text-xl font-bold">1270,00 DH</p>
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

    <!-- جدول آخر العمليات -->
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
            <tr>
              <td class="py-3 pr-4">18/12/2026</td>
              <td class="py-3 pr-4">Groceries</td>
              <td class="py-3 pr-4"><span class="bg-blue-50 text-blue-700 text-xs px-2.5 py-1 rounded-full">Food</span></td>
              <td class="py-3 text-right font-semibold">- 250,00 DH</td>
            </tr>
            <tr>
              <td class="py-3 pr-4">15/12/2026</td>
              <td class="py-3 pr-4">Freelance project</td>
              <td class="py-3 pr-4"><span class="bg-blue-50 text-blue-700 text-xs px-2.5 py-1 rounded-full">Freelance</span></td>
              <td class="py-3 text-right font-semibold text-blue-700">+ 1 200,00 DH</td>
            </tr>
            <tr>
              <td class="py-3 pr-4">12/12/2026</td>
              <td class="py-3 pr-4">Train ticket</td>
              <td class="py-3 pr-4"><span class="bg-blue-50 text-blue-700 text-xs px-2.5 py-1 rounded-full">Transport</span></td>
              <td class="py-3 text-right font-semibold">- 180,00 DH</td>
            </tr>
            <tr>
              <td class="py-3 pr-4">10/12/2026</td>
              <td class="py-3 pr-4">Fuel</td>
              <td class="py-3 pr-4"><span class="bg-blue-50 text-blue-700 text-xs px-2.5 py-1 rounded-full">Transport</span></td>
              <td class="py-3 text-right font-semibold">- 300,00 DH</td>
            </tr>
            <tr>
              <td class="py-3 pr-4">08/12/2026</td>
              <td class="py-3 pr-4">Gym membership</td>
              <td class="py-3 pr-4"><span class="bg-blue-50 text-blue-700 text-xs px-2.5 py-1 rounded-full">Sport</span></td>
              <td class="py-3 text-right font-semibold">- 100,00 DH</td>
            </tr>
            <tr>
              <td class="py-3 pr-4">01/12/2026</td>
              <td class="py-3 pr-4">Salary</td>
              <td class="py-3 pr-4"><span class="bg-blue-50 text-blue-700 text-xs px-2.5 py-1 rounded-full">Salary</span></td>
              <td class="py-3 text-right font-semibold text-blue-700">+ 1 800,00 DH</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

  </main>

</body>
</html>