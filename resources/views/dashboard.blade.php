<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>03 Dashboard & Search - Digital Library</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 font-sans text-slate-800">
    <div class="flex h-screen overflow-hidden">
       <!-- SIDEBAR -->
        <div class="w-64 bg-white border-r border-slate-200 flex flex-col justify-between">
            <div>
                <!-- Brand -->
                <div class="p-6 flex items-center space-x-2 border-b border-slate-100">
                    <div class="w-8 h-8 bg-blue-600 rounded-lg flex items-center justify-center text-white font-bold text-sm">DL</div>
                    <span class="font-bold text-slate-900">Digital Library</span>
                </div>
                <!-- Menu Links -->
                <div class="px-4 py-6 space-y-1">
                    <a href="/dashboard" class="flex items-center px-4 py-3 hover:bg-slate-50 text-slate-600 rounded-xl font-medium text-sm transition">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                        Dashboard
                    </a>
                    <a href="/buku" class="flex items-center px-4 py-3 hover:bg-slate-50 text-slate-600 rounded-xl font-medium text-sm transition">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                        Books
                    </a>
                    <!-- 👇 MENU AUTHORS YANG DITAMBAHKAN -->
                    <a href="/authors" class="flex items-center px-4 py-3 hover:bg-slate-50 text-slate-600 rounded-xl font-medium text-sm transition">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                        Authors
                    </a>
                    <a href="/members" class="flex items-center px-4 py-3 hover:bg-slate-50 text-slate-600 rounded-xl font-medium text-sm transition">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                        Members
                    </a>
                    <a href="/publishers" class="flex items-center px-4 py-3 hover:bg-slate-50 text-slate-600 rounded-xl font-medium text-sm transition">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                        Publishers
                    </a>
                    <a href="/loans" class="flex items-center px-4 py-3 hover:bg-slate-50 text-slate-600 rounded-xl font-medium text-sm transition">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
                        Loan & Return
                    </a>
                </div>
            </div>
            <!-- User Profile Box in Sidebar -->
            <div class="p-4 border-t border-slate-100">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-3">
                        <div class="w-9 h-9 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center font-bold text-sm">DM</div>
                        <div>
                            <p class="text-xs font-bold text-slate-900">Dea Mutia</p>
                            <p class="text-[10px] text-slate-500">Administrator</p>
                        </div>
                    </div>
                    <a href="/" class="text-slate-400 hover:text-red-600 text-xs font-semibold">Logout</a>
                </div>
            </div>
        </div>

        <!-- MAIN CONTENT AREA -->
        <div class="flex-1 flex flex-col overflow-y-auto">
            <!-- Top Bar -->
            <header class="bg-white border-b border-slate-200 h-16 flex items-center justify-between px-8">
                <div class="text-sm font-semibold text-slate-500">Workspace / <span class="text-slate-900 font-bold">Overview</span></div>
                <div class="text-xs text-slate-400 bg-slate-100 px-3 py-1.5 rounded-lg font-medium">Tuesday, November 3, 2026</div>
            </header>

            <!-- Content Body -->
            <div class="p-8 space-y-8">
                <!-- Greeting & Action -->
                <div class="flex justify-between items-center">
                    <div>
                        <h1 class="text-2xl font-bold text-slate-900">Good morning, Dea!</h1>
                        <p class="text-sm text-slate-500 mt-0.5">Here's what's happening in your library today.</p>
                    </div>
                    <button class="px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-xl shadow-md transition flex items-center">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                        New Quick Book
                    </button>
                </div>

                <!-- Statistics Grid -->
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
    <!-- Total Books -->
    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
        <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">TOTAL BOOKS</p>
        <h3 class="text-3xl font-ext500 text-slate-900 mt-2">{{ $totalBooks }}</h3>
        <p class="text-xs text-emerald-600 font-medium mt-1">📚 Total seluruh buku tersimpan</p>
    </div>

    <!-- Active Members -->
    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
        <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">ACTIVE MEMBERS</p>
        <h3 class="text-3xl font-ext500 text-slate-900 mt-2">{{ $totalMembers }}</h3>
        <p class="text-xs text-emerald-600 font-medium mt-1">Anggota terdaftar</p>
    </div>

    <!-- Active Loans -->
    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
        <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">ACTIVE LOANS</p>
        <h3 class="text-3xl font-extrabold text-slate-900 mt-2">{{ $activeLoans ?? 0 }}</h3>
        <p class="text-xs text-blue-600 font-medium mt-1">Sedang dipinjam</p>
    </div>

    <!-- Returns Due -->
    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
        <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">RETURNS DUE</p>
        <h3 class="text-3xl font-extrabold text-slate-900 mt-2">{{ $returnsDue ?? 0 }}</h3>
        <p class="text-xs text-amber-600 font-medium mt-1">Jatuh tempo hari ini</p>
    </div>
</div>

            </div>
        </div>

    </div>
</body>
</html>