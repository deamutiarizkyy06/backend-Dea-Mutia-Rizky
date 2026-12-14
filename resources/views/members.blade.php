<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Manage Members - Digital Library</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 font-sans text-slate-800">
    <div class="flex h-screen overflow-hidden">
        <!-- SIDEBAR -->
        <div class="w-64 bg-white border-r border-slate-200 flex flex-col justify-between">
            <div>
                <div class="p-6 flex items-center space-x-2 border-b border-slate-100">
                    <div class="w-8 h-8 bg-blue-600 rounded-lg flex items-center justify-center text-white font-bold text-sm">DL</div>
                    <span class="font-bold text-slate-900">Digital Library</span>
                </div>
                <div class="px-4 py-6 space-y-1">
                    <a href="/dashboard" class="flex items-center px-4 py-3 hover:bg-slate-50 text-slate-600 rounded-xl font-medium text-sm">Dashboard</a>
                    <a href="/buku" class="flex items-center px-4 py-3 hover:bg-slate-50 text-slate-600 rounded-xl font-medium text-sm">Books</a>
                    <a href="/authors" class="flex items-center px-4 py-3 hover:bg-slate-50 text-slate-600 rounded-xl font-medium text-sm">Authors</a>
                    <a href="/members" class="flex items-center px-4 py-3 bg-blue-50 text-blue-600 rounded-xl font-medium text-sm">Members</a>
                    <a href="/publishers" class="flex items-center px-4 py-3 hover:bg-slate-50 text-slate-600 rounded-xl font-medium text-sm">Publishers</a>
                    <a href="/loans" class="flex items-center px-4 py-3 hover:bg-slate-50 text-slate-600 rounded-xl font-medium text-sm">Loan & Return</a>
                </div>
            </div>
        </div>

        <!-- MAIN CONTENT -->
        <div class="flex-1 p-8 overflow-y-auto">
            <h1 class="text-2xl font-bold text-slate-900 mb-6">👥 Kelola Data Anggota (Members)</h1>

            @if(session('success'))
                <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl text-sm">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm mb-8">
                <h2 class="text-lg font-bold text-slate-800 mb-4">➕ Tambah Anggota Baru</h2>
                <form action="/members" method="POST" class="space-y-4">
                    @csrf 
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Nama Lengkap</label>
                            <input type="text" name="name" placeholder="Contoh: Dea Mutia" class="w-full border border-slate-300 rounded-xl px-4 py-2.5 text-sm focus:outline-blue-600" required>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Email</label>
                            <input type="email" name="email" placeholder="dea@email.com" class="w-full border border-slate-300 rounded-xl px-4 py-2.5 text-sm focus:outline-blue-600" required>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase mb-1">No Telepon</label>
                            <input type="text" name="phone" placeholder="08123456789" class="w-full border border-slate-300 rounded-xl px-4 py-2.5 text-sm focus:outline-blue-600">
                        </div>
                    </div>
                    <div class="pt-2">
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-medium px-6 py-2.5 rounded-xl text-sm transition shadow-sm">+ Simpan Anggota</button>
                    </div>
                </form>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="p-6 border-b border-slate-100 font-bold text-slate-900">Daftar Anggota</div>
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-slate-400 text-xs uppercase">
                            <th class="py-3 px-6 font-semibold">No</th>
                            <th class="py-3 px-6 font-semibold">Nama</th>
                            <th class="py-3 px-6 font-semibold">Email</th>
                            <th class="py-3 px-6 font-semibold">Telepon</th>
                            <th class="py-3 px-6 font-semibold text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700 text-sm">
                        @forelse($members as $index => $member)
                        <tr class="hover:bg-slate-50/50">
                            <td class="py-4 px-6 text-slate-500">{{ $index + 1 }}</td>
                            <td class="py-4 px-6 font-medium text-slate-900">{{ $member->name }}</td>
                            <td class="py-4 px-6 text-slate-600">{{ $member->email }}</td>
                            <td class="py-4 px-6 text-slate-600">{{ $member->phone ?? '-' }}</td>
                            <td class="py-4 px-6 text-center">
                                <form action="/members/{{ $member->id }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus anggota ini?')" class="inline-block">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="bg-red-50 hover:bg-red-100 text-red-600 px-3 py-1.5 rounded-xl text-xs font-semibold transition">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="5" class="py-8 text-center text-slate-400">Belum ada data anggota.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>