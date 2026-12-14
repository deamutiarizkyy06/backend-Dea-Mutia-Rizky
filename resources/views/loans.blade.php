<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Manage Loans - Digital Library</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 font-sans text-slate-800">
    @php
        /** @var \Illuminate\Database\Eloquent\Collection<\App\Models\Loan> $loans */
    @endphp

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
                    <a href="/dashboard" class="flex items-center px-4 py-3 hover:bg-slate-50 text-slate-600 rounded-xl font-medium text-sm">Dashboard</a>
                    <a href="/buku" class="flex items-center px-4 py-3 hover:bg-slate-50 text-slate-600 rounded-xl font-medium text-sm">Books</a>
                    <a href="/members" class="flex items-center px-4 py-3 hover:bg-slate-50 text-slate-600 rounded-xl font-medium text-sm">Members</a>
                    <a href="/publishers" class="flex items-center px-4 py-3 hover:bg-slate-50 text-slate-600 rounded-xl font-medium text-sm">Publishers</a>
                    <a href="/loans" class="flex items-center px-4 py-3 bg-blue-50 text-blue-600 rounded-xl font-medium text-sm">Loan & Return</a>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="flex-1 p-8 overflow-y-auto">
            <h1 class="text-2xl font-bold text-slate-900 mb-6">📖 Kelola Data Peminjaman (Loans)</h1>
            
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-slate-400 text-xs uppercase tracking-wider">
                            <th class="py-3 px-6 font-semibold">No</th>
                            <th class="py-3 px-6 font-semibold">ID Peminjaman</th>
                            <th class="py-3 px-6 font-semibold">Tanggal Pinjam</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700 text-sm">
                        @forelse($loans as $index => $loan)
                        <tr class="hover:bg-slate-50/50 transition">
                            <td class="py-4 px-6 text-slate-500">{{ $index + 1 }}</td>
                            <td class="py-4 px-6 font-medium text-slate-900">#{{ $loan->id }}</td>
                            <td class="py-4 px-6 text-slate-600">{{ $loan->created_at ?? '-' }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="py-6 px-6 text-center text-slate-400">Belum ada data peminjaman.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>