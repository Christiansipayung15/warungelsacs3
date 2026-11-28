<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#5b46c7">
    <link rel="manifest" href="{{ asset('manifest.json') }}">
    <title>WarungCS — Gudang</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        * { -webkit-tap-highlight-color: transparent; }
    </style>
</head>
<body class="min-h-screen bg-slate-100 text-slate-800 overflow-x-hidden">

    @php
        $loggedUser = auth()->user();
        $displayUsername = $loggedUser->username ?? $loggedUser->name ?? 'User';
    @endphp

    <div id="sidebar-backdrop" onclick="toggleSidebar(false)" class="fixed inset-0 z-30 bg-slate-950/50 hidden lg:hidden"></div>

    <div class="min-h-screen flex">

        {{-- SIDEBAR KIRI --}}
        <aside id="sidebar" class="fixed inset-y-0 left-0 z-40 w-64 bg-slate-800 text-slate-200 flex flex-col justify-between transform -translate-x-full lg:translate-x-0 lg:static transition-transform duration-200 ease-out shrink-0">
            <div>
                <div class="h-14 px-4 bg-slate-900 flex items-center justify-between border-b border-slate-700/70">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5">
                        <span class="w-8 h-8 rounded-lg bg-indigo-600 text-white font-extrabold flex items-center justify-center text-sm">W</span>
                        <span class="font-bold tracking-wide text-white text-base">WarungCS</span>
                    </a>
                    <button type="button" onclick="toggleSidebar(false)" class="lg:hidden text-slate-400 hover:text-white p-1 rounded cursor-pointer">✕</button>
                </div>

                <div class="p-3">
                    <div class="rounded-lg bg-indigo-600 text-white px-3.5 py-2.5 text-xs font-bold uppercase tracking-wider">
                        Warung Panel
                    </div>

                    <nav class="mt-2 space-y-1 text-sm">
                        <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg text-slate-300 hover:bg-slate-700/60 hover:text-white transition">
                            <span>🏠</span>
                            <span>Dashboard</span>
                        </a>
                        <a href="{{ route('warehouse') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg bg-slate-900/80 text-white font-semibold border-l-4 border-indigo-500">
                            <span>📦</span>
                            <span>Gudang</span>
                        </a>

                        {{-- Tombol Keluar di bawah navigasi --}}
                        <form action="{{ route('logout') }}" method="POST" class="pt-2 mt-2 border-t border-slate-700/70">
                            @csrf
                            <button type="submit" class="w-full flex items-center gap-3 px-3.5 py-2.5 rounded-lg text-rose-300 hover:bg-rose-500/15 hover:text-rose-200 font-semibold transition cursor-pointer text-left">
                                <span>🚪</span>
                                <span>Keluar</span>
                            </button>
                        </form>
                    </nav>
                </div>
            </div>

            <div class="p-4 border-t border-slate-700/70 text-xs text-slate-400">
                <div>Dibuat oleh <strong class="text-slate-200">Christian Sipayung</strong></div>
                <div class="text-[11px] text-slate-500 mt-0.5">WarungCS</div>
            </div>
        </aside>

        {{-- KONTEN KANAN --}}
        <div class="flex-1 min-w-0 flex flex-col">
            <header class="h-14 bg-[#5b46c7] text-white px-4 sm:px-6 flex items-center justify-between shadow-sm sticky top-0 z-20">
                <div class="flex items-center gap-3">
                    <button type="button" onclick="toggleSidebar()" class="p-2 rounded-lg hover:bg-white/10 transition cursor-pointer" aria-label="Menu">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                    <span class="font-bold text-sm sm:text-base">WarungCS — Gudang</span>
                </div>

                <div class="flex items-center gap-2.5">
                    <span class="text-xs bg-white/15 px-3 py-1 rounded-full font-medium">{{ $displayUsername }}</span>
                    <div class="w-8 h-8 rounded-full bg-amber-300 text-slate-900 font-extrabold text-xs flex items-center justify-center uppercase">
                        {{ substr($displayUsername, 0, 1) }}
                    </div>
                </div>
            </header>

            <main class="flex-1 p-4 sm:p-6 space-y-5">

                <div class="text-xs sm:text-sm text-slate-500 flex items-center gap-2">
                    <a href="{{ route('dashboard') }}" class="text-indigo-600 hover:underline font-medium">Dashboard</a>
                    <span>/</span>
                    <span class="text-slate-700 font-semibold">Gudang</span>
                </div>

                @if (session('status'))
                    <div class="rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-xs sm:text-sm font-medium text-emerald-800">
                        {{ session('status') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-xs sm:text-sm text-red-700">
                        <ul class="list-disc list-inside space-y-0.5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- Form Tambah Nama Barang & Harga --}}
                <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-4 sm:p-6">
                    <h1 class="text-lg sm:text-xl font-extrabold text-slate-900">Gudang — Tambah Barang</h1>
                    <p class="text-xs sm:text-sm text-slate-500 mt-0.5">Masukkan nama barang dan harga untuk menambah data ke gudang.</p>

                    <form action="{{ route('warehouse.store') }}" method="POST" class="mt-4 grid grid-cols-1 sm:grid-cols-3 gap-3">
                        @csrf
                        <div>
                            <label for="name" class="block text-xs font-semibold text-slate-700 mb-1">Nama Barang</label>
                            <input
                                type="text"
                                id="name"
                                name="name"
                                value="{{ old('name') }}"
                                placeholder="Contoh: Indomie Goreng"
                                required
                                class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-base sm:text-sm focus:border-indigo-600 focus:outline-none focus:ring-4 focus:ring-indigo-600/15"
                            >
                        </div>

                        <div>
                            <label for="price" class="block text-xs font-semibold text-slate-700 mb-1">Harga (Rp)</label>
                            <input
                                type="number"
                                id="price"
                                name="price"
                                value="{{ old('price') }}"
                                placeholder="Contoh: 3500"
                                min="0"
                                required
                                class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-base sm:text-sm focus:border-indigo-600 focus:outline-none focus:ring-4 focus:ring-indigo-600/15"
                            >
                        </div>

                        <div class="flex items-end">
                            <button
                                type="submit"
                                class="w-full rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white font-semibold py-2.5 px-4 text-sm shadow-sm transition cursor-pointer"
                            >
                                + Simpan Barang
                            </button>
                        </div>
                    </form>
                </div>

                {{-- Pencarian Nama Barang & Tabel CRUD Nama Barang + Harga --}}
                <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
                    <div class="p-4 sm:px-6 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                        <h2 class="text-base sm:text-lg font-bold text-slate-800">Daftar Nama Barang &amp; Harga</h2>

                        {{-- Form Pencarian Nama Barang --}}
                        <form action="{{ route('warehouse') }}" method="GET" class="flex items-center gap-2 w-full sm:w-auto">
                            <input
                                type="text"
                                name="search"
                                value="{{ $search ?? '' }}"
                                placeholder="Cari nama barang..."
                                class="w-full sm:w-64 rounded-lg border border-slate-300 px-3.5 py-2 text-base sm:text-sm focus:border-indigo-600 focus:outline-none focus:ring-4 focus:ring-indigo-600/15"
                            >
                            <button
                                type="submit"
                                class="px-3.5 py-2 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white text-xs sm:text-sm font-semibold transition cursor-pointer shrink-0"
                            >
                                Cari
                            </button>
                            @if (!empty($search))
                                <a
                                    href="{{ route('warehouse') }}"
                                    class="px-3 py-2 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs sm:text-sm font-semibold transition shrink-0"
                                >
                                    Reset
                                </a>
                            @endif
                        </form>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-slate-50 border-b border-slate-200 text-xs font-bold text-slate-600 uppercase tracking-wider">
                                    <th class="py-3 px-4 w-16">No</th>
                                    <th class="py-3 px-4">Nama Barang</th>
                                    <th class="py-3 px-4">Harga</th>
                                    <th class="py-3 px-4 w-40">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-xs sm:text-sm">
                                @forelse ($products as $index => $product)
                                    <tr class="hover:bg-slate-50/80 transition">
                                        <td class="py-3 px-4 text-slate-600 font-medium">{{ $index + 1 }}</td>
                                        <td class="py-3 px-4 font-semibold text-slate-900">{{ $product->name }}</td>
                                        <td class="py-3 px-4 font-semibold text-emerald-700 whitespace-nowrap">
                                            Rp {{ number_format($product->price, 0, ',', '.') }}
                                        </td>
                                        <td class="py-3 px-4 whitespace-nowrap">
                                            <div class="inline-flex items-center gap-1.5">
                                                <button
                                                    type="button"
                                                    onclick="openEditModal({{ $product->id }}, @js($product->name), {{ $product->price }})"
                                                    class="px-2.5 py-1 rounded bg-amber-500 hover:bg-amber-600 text-white text-xs font-semibold cursor-pointer"
                                                >
                                                    Edit
                                                </button>

                                                <form action="{{ route('warehouse.destroy', $product) }}" method="POST" onsubmit="return confirm('Hapus barang ini?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button
                                                        type="submit"
                                                        class="px-2.5 py-1 rounded bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold cursor-pointer"
                                                    >
                                                        Hapus
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="py-8 px-4 text-center text-slate-500">
                                            @if (!empty($search))
                                                Tidak ada barang dengan nama "{{ $search }}".
                                            @else
                                                Belum ada data barang di gudang. Silakan tambah barang di atas.
                                            @endif
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

            </main>

            <footer class="px-4 sm:px-6 py-3 bg-white border-t border-slate-200 text-xs text-slate-500 flex items-center justify-between">
                <span>Dibuat oleh <strong class="text-slate-700">Christian Sipayung</strong></span>
                <span>WarungCS</span>
            </footer>
        </div>
    </div>

    {{-- Modal Edit Nama Barang & Harga --}}
    <div id="edit-modal" class="fixed inset-0 z-50 bg-slate-950/60 hidden items-center justify-center p-4">
        <div class="bg-white rounded-xl border border-slate-200 shadow-xl w-full max-w-md p-5">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <h3 class="text-base font-bold text-slate-900">Edit Barang</h3>
                <button type="button" onclick="closeEditModal()" class="text-slate-400 hover:text-slate-700 cursor-pointer">✕</button>
            </div>

            <form id="edit-product-form" method="POST" class="mt-4 space-y-3.5">
                @csrf
                @method('PUT')

                <div>
                    <label for="edit_name" class="block text-xs font-semibold text-slate-700 mb-1">Nama Barang</label>
                    <input
                        type="text"
                        id="edit_name"
                        name="name"
                        required
                        class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-base sm:text-sm focus:border-indigo-600 focus:outline-none focus:ring-4 focus:ring-indigo-600/15"
                    >
                </div>

                <div>
                    <label for="edit_price" class="block text-xs font-semibold text-slate-700 mb-1">Harga (Rp)</label>
                    <input
                        type="number"
                        id="edit_price"
                        name="price"
                        min="0"
                        required
                        class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-base sm:text-sm focus:border-indigo-600 focus:outline-none focus:ring-4 focus:ring-indigo-600/15"
                    >
                </div>

                <div class="pt-2 flex items-center justify-end gap-2">
                    <button type="button" onclick="closeEditModal()" class="px-4 py-2 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs sm:text-sm font-semibold cursor-pointer">
                        Batal
                    </button>
                    <button type="submit" class="px-4 py-2 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white text-xs sm:text-sm font-semibold cursor-pointer">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function toggleSidebar(forceState) {
            const sidebar = document.getElementById('sidebar');
            const backdrop = document.getElementById('sidebar-backdrop');
            if (!sidebar || !backdrop) return;
            const shouldOpen = typeof forceState === 'boolean' ? forceState : sidebar.classList.contains('-translate-x-full');
            sidebar.classList.toggle('-translate-x-full', !shouldOpen);
            backdrop.classList.toggle('hidden', !shouldOpen);
        }

        function openEditModal(id, name, price) {
            const modal = document.getElementById('edit-modal');
            const form = document.getElementById('edit-product-form');
            const nameInput = document.getElementById('edit_name');
            const priceInput = document.getElementById('edit_price');

            form.action = `/gudang/${id}`;
            nameInput.value = name;
            priceInput.value = price;

            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeEditModal() {
            const modal = document.getElementById('edit-modal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    </script>
</body>
</html>