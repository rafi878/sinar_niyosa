<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gradient-to-r from-indigo-500 via-purple-500 to-pink-500 min-h-screen flex items-center justify-center">
    <div class="w-full max-w-md bg-white rounded-2xl shadow-2xl p-8">
        <h2 class="text-2xl font-bold text-center text-indigo-600 mb-6">Reset Password</h2>
        <p class="text-gray-600 text-center mb-6">Enter your new password below to reset your account.</p>

        <form class="space-y-4">
            <div>
                <label class="block text-gray-700">Email</label>
                <input type="email" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-indigo-500" placeholder="you@example.com">
            </div>
            <div>
                <label class="block text-gray-700">New Password</label>
                <input type="password" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-indigo-500" placeholder="••••••••">
            </div>
            <div>
                <label class="block text-gray-700">Confirm Password</label>
                <input type="password" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-indigo-500" placeholder="••••••••">
            </div>

            <button type="submit" class="w-full py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700">Reset Password</button>
        </form>

        <div class="mt-6 text-center">
            <a href="login.html" class="text-sm text-indigo-600 hover:underline">Back to Login</a>
        </div>
    </div>
</body>

</html>