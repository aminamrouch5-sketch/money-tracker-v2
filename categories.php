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
        <a href="login.php" class="lg:hidden text-sm text-blue-100">Log out</a>
      </div>

      <nav class="flex lg:flex-col gap-2 overflow-x-auto">
        <a href="dashboard.php" class="text-blue-100 hover:bg-blue-700 px-4 py-2.5 rounded-lg whitespace-nowrap">Dashboard</a>
        <a href="incomes.php" class="text-blue-100 hover:bg-blue-700 px-4 py-2.5 rounded-lg whitespace-nowrap">Incomes</a>
        <a href="expenses.php" class="text-blue-100 hover:bg-blue-700 px-4 py-2.5 rounded-lg whitespace-nowrap">Expenses</a>
        <a href="categories.php" class="bg-white text-blue-900 font-semibold px-4 py-2.5 rounded-lg whitespace-nowrap">Categories</a>
      </nav>
    </div>

    <a href="login.php" class="hidden lg:block text-blue-100 hover:text-white px-4 py-2">Log out</a>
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
        <span class="w-10 h-10 rounded-full bg-blue-100 text-blue-800 font-bold flex items-center justify-center text-sm">SB</span>
        <div class="text-sm">
          <p class="font-semibold">Salma Benali</p>
          <p class="text-gray-500 text-xs">salma@test.ma</p>
        </div>
      </div>
    </div>

    <!-- Alert -->
    <div class="bg-red-50 border border-red-200 text-red-700 text-sm rounded-xl px-4 py-3 flex items-center gap-2">
      <span class="w-5 h-5 rounded-full border border-red-500 flex items-center justify-center text-xs font-bold">!</span>
      <span>This category is used by transactions, so it cannot be deleted.</span>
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
            <tbody class="divide-y">
              <tr>
                <td class="py-3.5 pr-4 font-medium">Food <span class="ml-2 bg-gray-100 text-gray-600 text-xs px-2.5 py-0.5 rounded-full">Common</span></td>
                <td class="py-3.5"></td>
              </tr>
              <tr>
                <td class="py-3.5 pr-4 font-medium">Salary <span class="ml-2 bg-gray-100 text-gray-600 text-xs px-2.5 py-0.5 rounded-full">Common</span></td>
                <td class="py-3.5"></td>
              </tr>
              <tr>
                <td class="py-3.5 pr-4 font-medium">Transport</td>
                <td class="py-3.5 text-right space-x-3">
                  <a href="edit_category.php?id=1" class="text-blue-600">✎</a>
                  <a href="delete_category.php?id=1" class="text-red-500">🗑</a>
                </td>
              </tr>
              <tr>
                <td class="py-3.5 pr-4 font-medium">Sport</td>
                <td class="py-3.5 text-right space-x-3">
                  <a href="edit_category.php?id=2" class="text-blue-600">✎</a>
                  <a href="delete_category.php?id=2" class="text-red-500">🗑</a>
                </td>
              </tr>
              <tr>
                <td class="py-3.5 pr-4 font-medium">Freelance</td>
                <td class="py-3.5 text-right space-x-3">
                  <a href="edit_category.php?id=3" class="text-blue-600">✎</a>
                  <a href="delete_category.php?id=3" class="text-red-500">🗑</a>
                </td>
              </tr>
              <tr>
                <td class="py-3.5 pr-4 font-medium">Gift</td>
                <td class="py-3.5 text-right space-x-3">
                  <a href="edit_category.php?id=4" class="text-blue-600">✎</a>
                  <a href="delete_category.php?id=4" class="text-red-500">🗑</a>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </section>

      <!-- Add form -->
      <section class="bg-white border border-gray-200 rounded-xl p-5 lg:p-6">
        <h2 class="text-lg font-bold mb-4">New category</h2>
        <form action="add_category.php" method="post" class="space-y-4">
          <div>
            <label for="name" class="block text-sm font-semibold text-gray-800 mb-1">Name</label>
            <input id="name" name="name" type="text" required placeholder="Health"
                   class="w-full border border-gray-300 rounded-lg px-3.5 py-2.5 text-sm outline-none focus:border-blue-600">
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

</body>
</html>