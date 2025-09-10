<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login & Register</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-r from-indigo-500 via-purple-500 to-pink-500 min-h-screen flex items-center justify-center">
  <div class="w-full max-w-4xl bg-white rounded-2xl shadow-2xl flex overflow-hidden">
    <!-- Left: Illustration -->
    <div class="hidden md:flex w-1/2 bg-gradient-to-br from-indigo-600 to-purple-600 items-center justify-center p-10 text-white">
      <div class="text-center">
        <h1 class="text-4xl font-bold mb-4">Welcome Back!</h1>
        <p class="text-lg">Login to access your dashboard or register to create a new account.</p>
      </div>
    </div>

    <!-- Right: Forms -->
    <div class="w-full md:w-1/2 p-8">
      <!-- Tabs -->
      <div class="flex justify-center mb-6">
        <button id="loginTab" class="px-4 py-2 font-semibold text-indigo-600 border-b-2 border-indigo-600 focus:outline-none">Login</button>
        <button id="registerTab" class="px-4 py-2 font-semibold text-gray-600 border-b-2 border-transparent hover:text-indigo-600 focus:outline-none">Register</button>
      </div>

      <!-- Login Form -->
      <form id="loginForm" class="space-y-4">
        <div>
          <label class="block text-gray-700">Email</label>
          <input type="email" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-indigo-500" placeholder="you@example.com">
        </div>
        <div>
          <label class="block text-gray-700">Password</label>
          <input type="password" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-indigo-500" placeholder="••••••••">
        </div>
        <div class="flex justify-between items-center text-sm">
          <label><input type="checkbox"> Remember me</label>
          <a href="#" class="text-indigo-600 hover:underline">Forgot password?</a>
        </div>
        <button type="submit" class="w-full py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">Login</button>
      </form>

      <!-- Register Form -->
      <form id="registerForm" class="space-y-4 hidden">
        <div>
          <label class="block text-gray-700">Nama</label>
          <input type="text" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-indigo-500" placeholder="Nama lengkap">
        </div>
        <div>
          <label class="block text-gray-700">Email</label>
          <input type="email" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-indigo-500" placeholder="you@example.com">
        </div>
        <div>
          <label class="block text-gray-700">Password</label>
          <input type="password" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-indigo-500" placeholder="••••••••">
        </div>
        <div>
          <label class="block text-gray-700">Alamat</label>
          <textarea class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-indigo-500" placeholder="Alamat lengkap"></textarea>
        </div>
        <button type="submit" class="w-full py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700">Register</button>
      </form>
    </div>
  </div>

  <script>
    const loginTab = document.getElementById('loginTab');
    const registerTab = document.getElementById('registerTab');
    const loginForm = document.getElementById('loginForm');
    const registerForm = document.getElementById('registerForm');

    loginTab.addEventListener('click', () => {
      loginForm.classList.remove('hidden');
      registerForm.classList.add('hidden');
      loginTab.classList.add('text-indigo-600', 'border-indigo-600');
      loginTab.classList.remove('text-gray-600', 'border-transparent');
      registerTab.classList.remove('text-indigo-600', 'border-indigo-600');
      registerTab.classList.add('text-gray-600', 'border-transparent');
    });

    registerTab.addEventListener('click', () => {
      registerForm.classList.remove('hidden');
      loginForm.classList.add('hidden');
      registerTab.classList.add('text-indigo-600', 'border-indigo-600');
      registerTab.classList.remove('text-gray-600', 'border-transparent');
      loginTab.classList.remove('text-indigo-600', 'border-indigo-600');
      loginTab.classList.add('text-gray-600', 'border-transparent');
    });
  </script>
</body>
</html>
