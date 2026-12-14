<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>01 Welcome - Digital Library</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800 font-sans min-h-screen flex flex-col justify-between p-8">
    <!-- Top Nav -->
    <div class="max-w-7xl mx-auto w-full flex justify-between items-center">
        <div class="flex items-center space-x-2">
            <div class="w-8 h-8 bg-blue-600 rounded-lg flex items-center justify-center text-white font-bold">DL</div>
            <span class="font-bold text-lg text-slate-900">Digital Library</span>
        </div>
        <a href="/login" class="text-sm font-semibold text-blue-600 hover:text-blue-700">Sign in &rarr;</a>
    </div>

    <!-- Hero Section -->
    <div class="max-w-7xl mx-auto w-full grid grid-cols-1 md:grid-cols-2 gap-8 items-center my-auto py-12">
        <div class="space-y-6">
            <h1 class="text-5xl font-extrabold text-slate-900 tracking-tight leading-tight">
                Your library. <br><span class="text-blue-600">Beautifully organized.</span>
            </h1>
            <p class="text-slate-600 text-lg">
                Powerful workspace for every book, member, and loan. Streamline library operations together in one single platform.
            </p>
            <div class="flex space-x-4">
                <a href="/login" class="px-6 py-3.5 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-xl shadow-lg transition">
                    Get Started &rarr;
                </a>
            </div>
        </div>
        <div class="bg-white p-4 rounded-2xl shadow-xl border border-slate-200">
            <img src="https://images.unsplash.com/photo-1521587760476-6c12a4b040da?auto=format&fit=crop&w=800&q=80" alt="Library preview" class="rounded-xl object-cover h-72 w-full">
        </div>
    </div>

    <!-- Footer -->
    <div class="max-w-7xl mx-auto w-full text-center text-xs text-slate-400">
        &copy; 2026 Digital Library Inc. All rights reserved.
    </div>
</body>
</html>