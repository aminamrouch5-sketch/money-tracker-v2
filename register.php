<!DOCTYPE html>
<html lang="en">






  <?php
        require './config/database.php';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = trim($_POST['first_name'] ?? '');
    $nickname = trim($_POST['nick_name'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $tz = new DateTimeZone('Africa/Casablanca'); 
    $now = new DateTimeImmutable('now', $tz);
    $sqlDatetime = $now->format('Y-m-d H:i:s'); 

    $nameValid     = preg_match('/^[a-zA-Z]/', $name);
    $nickValid     = preg_match('/^[a-zA-Z]/', $nickname);
    $emailValid    = filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    $passwordValid = preg_match('/^(?=.*[A-Za-z])(?=.*\d).{8,}$/', $password);

    if ($name === '' ||$nickname === '' || $email === '' || $password === '' || !$nameValid || !$nickValid ||!$emailValid || !$passwordValid) {
        header('Location: /register.php?error=bad_request');
        header('x-Error: bad_request');
        exit;
    }

    $passwordHash = password_hash($password, PASSWORD_DEFAULT);
    $check = $conn->prepare('SELECT 1 FROM users WHERE email = ?');
    $check->execute([$email]);
    if ($check->fetch()) {
      header('Location: register.php?error=email_taken');
      exit;
    }
    $query = 'INSERT INTO users (name,nickname,date_create,email,password) VALUES (?,?,?,?,?)';
    $command = $conn->prepare($query);
    $command->execute([$name,$nickname,$sqlDatetime,$email,$passwordHash]);
    header('Location: login.php');



}
 
 
 ?>



















<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register - Money Tracker</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen flex bg-white">

  <!-- Left Side (Desktop only) -->
  <header class="hidden lg:flex lg:w-1/2 bg-blue-800 text-white p-14 flex-col justify-between relative overflow-hidden">

    <!-- Background circles -->
    <div class="w-96 h-96 bg-blue-600/30 rounded-full absolute -bottom-24 -right-20"></div>
    <div class="w-72 h-72 bg-blue-500/20 rounded-full absolute bottom-16 right-16"></div>

    <!-- Logo -->
    <div class="flex items-center gap-3 relative z-10">
      <div class="w-10 h-10 bg-white rounded-xl flex items-center justify-center">
        <svg class="w-6 h-6 text-blue-800" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <path d="M21 12V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2h14a2 2 0 002-2v-5zm0 0h-4a2 2 0 100 4h4v-4z" />
        </svg>
      </div>
      <span class="text-xl font-bold">Money Tracker</span>
    </div>

    <!-- Text content -->
    <div class="max-w-md relative z-10">
      <h1 class="text-5xl font-bold leading-tight mb-5">
        Take control<br>of your money. 
      </h1>

      <p class="text-blue-100 text-lg mb-8">
        Create your account and keep every income and expense in one place.
      </p>

      <ul class="space-y-4 text-blue-50">
        <li class="flex items-center gap-3">
          <span class="w-6 h-6 rounded-full bg-white/20 flex items-center justify-center text-xs">✓</span>
          <span>Your own private space</span>
        </li>
        <li class="flex items-center gap-3">
          <span class="w-6 h-6 rounded-full bg-white/20 flex items-center justify-center text-xs">✓</span>
          <span>Incomes, expenses and categories</span>
        </li>
        <li class="flex items-center gap-3">
          <span class="w-6 h-6 rounded-full bg-white/20 flex items-center justify-center text-xs">✓</span>
          <span>Clear totals and balance</span>
        </li>
      </ul>
    </div>

    <div></div>
  </header>

  <!-- Right Side (Form) -->
  <main class="flex-1 flex items-center justify-center p-6 lg:w-1/2">
    <div class="w-full max-w-md">

      <!-- Logo (Mobile & Tablet only) -->
      <div class="flex lg:hidden items-center gap-3 mb-10">
        <div class="w-10 h-10 bg-blue-600 rounded-xl flex items-center justify-center">
          <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path d="M21 12V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2h14a2 2 0 002-2v-5zm0 0h-4a2 2 0 100 4h4v-4z" />
          </svg>
        </div>
        <span class="text-xl font-bold text-gray-900">Money Tracker</span>
      </div>

      <!-- Title -->
      <h2 class="text-3xl font-bold text-gray-900">Create an account</h2>
      <p class="text-gray-500 mt-2 mb-8">It takes less than a minute.</p>

      <!-- Register Form -->
      <form method="post" class="space-y-5" id="registerForm" novalidate>
        <div>
          <label for="first_name" class="block text-sm font-semibold text-gray-800 mb-1">First name</label>
          <div class="relative">
            <svg class="w-5 h-5 text-gray-400 absolute left-3 top-3" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
              <path d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
            </svg>
            <input type="text" id="first_name" name="first_name" placeholder="Salma"
                   class="w-full border border-gray-300 rounded-lg pl-10 pr-4 py-2.5 outline-none focus:border-blue-600">
            <span id="firstError" class="block mt-1 text-xs font-medium text-red-600" role="alert"></span>
          </div>
        </div>
        <!-- Full name -->
        <div>
          <label for="nick_name" class="block text-sm font-semibold text-gray-800 mb-1">Nick name</label>
          <div class="relative">
            <svg class="w-5 h-5 text-gray-400 absolute left-3 top-3" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
              <path d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
            </svg>
            <input type="text" id="nick_name" name="nick_name" placeholder="Benali"
                   class="w-full border border-gray-300 rounded-lg pl-10 pr-4 py-2.5 outline-none focus:border-blue-600">
            <span id="nickError" class="block mt-1 text-xs font-medium text-red-600" role="alert"></span>
          </div>
        </div>

        <!-- Email -->
        <div>
          <label for="email" class="block text-sm font-semibold text-gray-800 mb-1">Email</label>
          <div class="relative">
            <svg class="w-5 h-5 text-gray-400 absolute left-3 top-3" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
              <path d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
            </svg>
            <input type="email" id="email" name="email" placeholder="salma@test.ma"
                   class="w-full border border-gray-300 rounded-lg pl-10 pr-4 py-2.5 outline-none focus:border-blue-600">
                   <span id="emailError" class="block mt-1 text-xs font-medium text-red-600" role="alert"></span>
          </div>
        </div>

        <!-- Password -->
        <div>
          <label for="password" class="block text-sm font-semibold text-gray-800 mb-1">Password</label>
          <div class="relative">
            <svg class="w-5 h-5 text-gray-400 absolute left-3 top-3" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
              <path d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
            </svg>
            <input type="password" id="password" name="password" placeholder="••••••••"
                   class="w-full border border-gray-300 rounded-lg pl-10 pr-4 py-2.5 outline-none focus:border-blue-600">
                  <span id="passwordError" class="block mt-1 text-xs font-medium text-red-600" role="alert"></span>
          </div>
         
        </div>

        <!-- Submit Button -->
        <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-lg">
          Register
        </button>

        <!-- Login Link -->
        <p class="text-center text-sm text-gray-500">
          Already have an account?
          <a href="login.php" class="text-blue-600 font-semibold">Log in</a>
          <span id="ErrorEmail" class="block mt-1 text-xs font-medium text-red-600" role="alert">Email Already Existes</span>

        </p>

      </form>
    </div>
  </main>
<script src="./js/register.js" type="module" defer></script>
</body>
</html>