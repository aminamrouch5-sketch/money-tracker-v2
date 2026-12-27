<?php 
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        header('Location: login.php?error=1');
        exit;
    };

    require './config/database.php';

    $query = 'SELECT id,name,nickname,email,password FROM users WHERE email = ? LIMIT 1';
    $stmt = $conn->prepare($query);
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    if(!$user || !password_verify($password, $user['password'])){
    header('Location: /login.php?error=2');
    exit;
    };
    session_start();
    print_r($user);
    $_SESSION['id'] = $user['id'];
    $_SESSION['name'] = $user['name'];
    $_SESSION['nickname'] = $user['nickname'];
    $_SESSION['email']= $user['email'];
    print_r($_SESSION);
    header("Location: dashboard.php");
    };

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - Money Tracker</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="min-h-screen flex flex-col lg:flex-row bg-white font-sans antialiased">

  <header class="hidden lg:flex lg:w-1/2 relative overflow-hidden flex-col justify-between p-12 xl:p-16 text-white bg-gradient-to-br from-[#1338B1] via-[#173EB8] to-[#1D4ED8]">

    <!-- الدوائر الزرقاء الخلفية المطابقة للصورة -->
    <div class="pointer-events-none absolute -bottom-32 -right-24 w-[480px] h-[480px] rounded-full bg-blue-500/20"></div>
    <div class="pointer-events-none absolute bottom-16 right-16 w-[300px] h-[300px] rounded-full bg-blue-400/20"></div>

    <!-- الشعار في الأعلى (للكمبيوتر) -->
    <div class="relative z-10 flex items-center gap-3">
      <div class="w-10 h-10 bg-white rounded-xl flex items-center justify-center shadow-sm">
        <svg class="w-6 h-6 text-[#173EB8]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" d="M21 12V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2h14a2 2 0 002-2v-5zm0 0h-4a2 2 0 100 4h4v-4z" />
        </svg>
      </div>
      <span class="text-xl font-bold tracking-tight">Money Tracker</span>
    </div>

    <!-- العنوان والوصف والقائمة -->
    <div class="relative z-10 max-w-md my-auto">
      <h1 class="text-4xl xl:text-5xl font-extrabold leading-tight mb-5">
        Take control<br>of your money.
      </h1>

      <p class="text-blue-100 text-base xl:text-lg leading-relaxed mb-8">
        Create your account and keep every income and expense in one place.
      </p>

      <ul class="space-y-4 text-blue-50 text-sm xl:text-base">
        <li class="flex items-center gap-3">
          <span class="w-6 h-6 rounded-full bg-white/15 flex items-center justify-center shrink-0">
            <svg class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
            </svg>
          </span>
          <span>Your own private space</span>
        </li>
        <li class="flex items-center gap-3">
          <span class="w-6 h-6 rounded-full bg-white/15 flex items-center justify-center shrink-0">
            <svg class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
            </svg>
          </span>
          <span>Incomes, expenses and categories</span>
        </li>
        <li class="flex items-center gap-3">
          <span class="w-6 h-6 rounded-full bg-white/15 flex items-center justify-center shrink-0">
            <svg class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
            </svg>
          </span>
          <span>Clear totals and balance</span>
        </li>
      </ul>
    </div>

    <!-- مساحة فارغة أسفل لضبط التمركز مثل الصورة -->
    <div class="relative z-10 h-6"></div>
  </header>

  <!-- القسم الأيمن: نموذج تسجيل الدخول -->
  <main class="flex-1 flex items-center justify-center p-6 sm:p-10 lg:p-16 lg:w-1/2">
    <div class="w-full max-w-[400px]">

      <!-- الشعار في الهاتف والتابلت فقط (يختفي في الكمبيوتر) -->
      <div class="flex lg:hidden items-center gap-3 mb-10">
        <div class="w-10 h-10 bg-blue-600 rounded-xl flex items-center justify-center shadow-sm">
          <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M21 12V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2h14a2 2 0 002-2v-5zm0 0h-4a2 2 0 100 4h4v-4z" />
          </svg>
        </div>
        <span class="text-xl font-bold text-gray-900 tracking-tight">Money Tracker</span>
      </div>

      <!-- عنوان الفورم -->
      <div class="mb-8">
        <h2 class="text-3xl font-extrabold text-gray-900 tracking-tight">Log in</h2>
        <p class="text-gray-500 text-sm mt-2">Enter your email and password.</p>
      </div>

      <form method="post" id="loginForm" class="space-y-5" novalidate>

        <!-- حقل الإيميل -->
        <div>
          <label for="email" class="block text-sm font-semibold text-gray-800 mb-1.5">Email</label>
          <div class="relative">
            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
              </svg>
            </span>
            <input type="email" id="email" name="email" placeholder="you@example.com"
                   class="w-full pl-11 pr-4 py-2.5 text-sm text-gray-900 bg-white border border-gray-300 rounded-lg
                          outline-none transition
                          focus:border-blue-500 focus:ring-4 focus:ring-blue-500/15">
          </div>
          <span id="emailError" class="block mt-1 text-xs font-medium text-red-600" role="alert"></span>
        </div>

        <!-- حقل كلمة المرور -->
        <div>
          <label for="password" class="block text-sm font-semibold text-gray-800 mb-1.5">Password</label>
          <div class="relative">
            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
              </svg>
            </span>
            <input type="password" id="password" name="password" placeholder="••••••••"
                   class="w-full pl-11 pr-4 py-2.5 text-sm text-gray-900 bg-white border border-gray-300 rounded-lg
                          outline-none transition
                          focus:border-blue-500 focus:ring-4 focus:ring-blue-500/15">
          </div>
          <span id="passwordError" class="block mt-1 text-xs font-medium text-red-600" role="alert"></span>
        </div>

        <!-- زر الدخول -->
        <button type="submit"
                class="w-full bg-[#1D63EC] hover:bg-blue-700 active:bg-blue-800 text-white font-semibold text-sm
                       py-3 rounded-lg transition shadow-sm mt-2">
          Log in
        </button>

        <!-- رابط التسجيل -->
        <p class="text-center text-sm text-gray-500 pt-2">
          No account?
          <a href="register.php" class="text-[#1D63EC] hover:text-blue-700 font-semibold">Register</a>
          <span id="Error" class="block mt-1 text-xs font-medium text-red-600" role="alert"></span>
        </p>

      </form>
    </div>
  </main>

  <script src="./js/login.js" type="module" defer></script>
</body>
</html>