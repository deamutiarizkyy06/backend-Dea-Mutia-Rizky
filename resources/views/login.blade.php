<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>02 Login - Digital Library</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 font-sans min-h-screen flex flex-col justify-between p-8">
    <!-- Top Nav -->
    <div class="max-w-7xl mx-auto w-full flex justify-between items-center">
        <div class="flex items-center space-x-2">
            <div class="w-8 h-8 bg-blue-600 rounded-lg flex items-center justify-center text-white font-bold">DL</div>
            <span class="font-bold text-lg text-slate-900">Digital Library</span>
        </div>
        <a href="/" class="text-sm font-semibold text-slate-600 hover:text-blue-600">&larr; Back to welcome</a>
    </div>

    <!-- Login Card -->
    <div class="max-w-md mx-auto w-full bg-white p-8 rounded-2xl shadow-xl border border-slate-200 my-auto">
        <div class="text-center mb-6">
            <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-full flex items-center justify-center mx-auto mb-3 shadow-inner">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                </svg>
            </div>
            <h2 class="text-2xl font-bold text-slate-900">Welcome back</h2>
            <p class="text-sm text-slate-500 mt-1">Log in to access Digital Library workspace.</p>
        </div>

        <form action="/dashboard" method="GET" class="space-y-4">
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Email address</label>
                <input type="email5" class="w-full px-4 py-3 rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-600 text-sm" value="lina.mutia@digilib.com" required>
            </div>
            <div>
                <div class="flex justify-between items-center mb-1">
                    <label class="block text-xs font-bold text-slate-700 uppercase">Password</label>
                    <a href="#" class="text-xs text-blue-600 hover:underline">Forgot password?</a>
                </div>
                <input type="password" class="w-full px-4 py-3 rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-600 text-sm" value="********" required>
            </div>
            <button type="submit" class="w-full py-3.5 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-xl shadow-md transition text-sm">
                Log in
            </button>
        </form>
        <p class="text-center text-xs text-slate-400 mt-6">Protected by reCAPTCHA and Subject to Privacy Policy.</p>
    </div>

    <!-- Footer -->
    <div class="max-w-7xl mx-auto w-full text-center text-xs text-slate-400">
        &copy; 2026 Digital Library Inc. Study project UI.
    </div>
</body>
</html>