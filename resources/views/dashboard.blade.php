<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#5b46c7">
    <link rel="manifest" href="{{ asset('manifest.json') }}">
    <title>WarungCS — Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        * { -webkit-tap-highlight-color: transparent; }
        html { scroll-behavior: smooth; }
    </style>
</head>
<body class="min-h-screen bg-slate-100 text-slate-800 overflow-x-hidden">

    @php
        $loggedUser = auth()->user();
        $displayUsername = $loggedUser->username ?? $loggedUser->name ?? 'User';
        $activeSection = request('section', 'all');
        $avatarUrl = !empty($loggedUser->avatar) ? asset('storage/' . $loggedUser->avatar) : null;
        $initialClock = now()->timezone('Asia/Jakarta')->format('D, d M Y H : i : s') . ' WIB';
    @endphp

    <div id="sidebar-backdrop" onclick="toggleSidebar(false)" class="fixed inset-0 z-30 bg-slate-950/50 hidden lg:hidden"></div>

    <div class="min-h-screen flex">

        {{-- SIDEBAR KIRI --}}
        <aside id="sidebar" class="fixed inset-y-0 left-0 z-40 w-64 bg-white border-r border-slate-200 text-slate-700 flex flex-col justify-between transform -translate-x-full lg:translate-x-0 lg:sticky lg:top-0 lg:h-screen lg:overflow-y-auto transition-transform duration-200 ease-out shrink-0">
            <div>
                <div class="h-14 px-4 bg-[#5b46c7] text-white flex items-center justify-between">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5">
                        <span class="w-8 h-8 rounded-lg bg-white/15 text-white font-extrabold flex items-center justify-center text-sm">W</span>
                        <span class="font-bold tracking-wide text-white text-base">WarungCS</span>
                    </a>
                    <button type="button" onclick="toggleSidebar(false)" class="lg:hidden text-white/80 hover:text-white p-1 rounded cursor-pointer">✕</button>
                </div>

                <nav class="p-3 space-y-2 text-sm">
                    <a
                        href="#top-dashboard"
                        onclick="selectDashboardSection('all'); toggleSidebar(false);"
                        class="flex items-center gap-3 px-4 py-3 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-semibold shadow-sm transition"
                    >
                        <span>🏠</span>
                        <span>Dashboard</span>
                    </a>

                    {{-- Dropdown Gudang --}}
                    <div class="pt-1">
                        <button
                            type="button"
                            id="gudang-toggle-btn"
                            onclick="toggleDropdown('gudang-submenu', 'gudang-chevron'); selectDashboardSection('gudang');"
                            class="w-full flex items-center justify-between px-4 py-3 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-semibold shadow-sm transition cursor-pointer"
                        >
                            <span class="flex items-center gap-2.5">
                                <span>📦</span>
                                <span>Gudang</span>
                            </span>
                            <svg id="gudang-chevron" class="w-4 h-4 transition-transform duration-200" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>

                        <ul id="gudang-submenu" class="mt-2 space-y-1 pl-2">
                            <li>
                                <a
                                    href="#section-nama-barang"
                                    data-section="nama-barang"
                                    onclick="selectDashboardSection('nama-barang'); toggleSidebar(false);"
                                    class="subnav-link flex items-center gap-3 px-4 py-2.5 rounded-xl text-slate-600 hover:bg-slate-100 font-medium transition"
                                >
                                    <span class="w-2 h-2 rounded-full bg-blue-600 shrink-0"></span>
                                    <span>Nama Barang</span>
                                </a>
                            </li>
                            <li>
                                <a
                                    href="#section-pencarian-barang"
                                    data-section="pencarian"
                                    onclick="selectDashboardSection('pencarian'); toggleSidebar(false);"
                                    class="subnav-link flex items-center gap-3 px-4 py-2.5 rounded-xl text-slate-600 hover:bg-slate-100 font-medium transition"
                                >
                                    <span class="w-2 h-2 rounded-full bg-blue-600 shrink-0"></span>
                                    <span>Pencarian Nama Barang</span>
                                </a>
                            </li>
                            <li>
                                <a
                                    href="#section-tabel-crud"
                                    data-section="crud"
                                    onclick="selectDashboardSection('crud'); toggleSidebar(false);"
                                    class="subnav-link flex items-center gap-3 px-4 py-2.5 rounded-xl text-slate-600 hover:bg-slate-100 font-medium transition"
                                >
                                    <span class="w-2 h-2 rounded-full bg-blue-600 shrink-0"></span>
                                    <span>Tabel CRUD Barang</span>
                                </a>
                            </li>
                        </ul>
                    </div>

                    {{-- Dropdown Laporan (Pengeluaran, Pemasukan & Catat Barang) --}}
                    <div class="pt-1">
                        <button
                            type="button"
                            id="laporan-toggle-btn"
                            onclick="toggleDropdown('laporan-submenu', 'laporan-chevron'); selectDashboardSection('laporan');"
                            class="w-full flex items-center justify-between px-4 py-3 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-semibold shadow-sm transition cursor-pointer"
                        >
                            <span class="flex items-center gap-2.5">
                                <span>📊</span>
                                <span>Laporan</span>
                            </span>
                            <svg id="laporan-chevron" class="w-4 h-4 transition-transform duration-200" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>

                        <ul id="laporan-submenu" class="mt-2 space-y-1 pl-2">
                            <li>
                                <a
                                    href="#section-pengeluaran"
                                    data-section="pengeluaran"
                                    onclick="selectDashboardSection('pengeluaran'); toggleSidebar(false);"
                                    class="subnav-link flex items-center gap-3 px-4 py-2.5 rounded-xl text-slate-600 hover:bg-slate-100 font-medium transition"
                                >
                                    <span class="w-2 h-2 rounded-full bg-blue-600 shrink-0"></span>
                                    <span>Pengeluaran</span>
                                </a>
                            </li>
                            <li>
                                <a
                                    href="#section-pemasukan"
                                    data-section="pemasukan"
                                    onclick="selectDashboardSection('pemasukan'); toggleSidebar(false);"
                                    class="subnav-link flex items-center gap-3 px-4 py-2.5 rounded-xl text-slate-600 hover:bg-slate-100 font-medium transition"
                                >
                                    <span class="w-2 h-2 rounded-full bg-blue-600 shrink-0"></span>
                                    <span>Pemasukan</span>
                                </a>
                            </li>
                            <li>
                                <a
                                    href="#section-catat-barang"
                                    data-section="catat-barang"
                                    onclick="selectDashboardSection('catat-barang'); toggleSidebar(false);"
                                    class="subnav-link flex items-center gap-3 px-4 py-2.5 rounded-xl text-slate-600 hover:bg-slate-100 font-medium transition"
                                >
                                    <span class="w-2 h-2 rounded-full bg-blue-600 shrink-0"></span>
                                    <span>Catat Barang</span>
                                </a>
                            </li>
                        </ul>
                    </div>

                    {{-- Tombol Keluar di Bawah Navigasi --}}
                    <form action="{{ route('logout') }}" method="POST" class="pt-3 mt-3 border-t border-slate-200">
                        @csrf
                        <button
                            type="submit"
                            class="w-full flex items-center gap-3 px-4 py-2.5 rounded-xl text-rose-600 hover:bg-rose-50 font-semibold transition cursor-pointer text-left"
                        >
                            <span>🚪</span>
                            <span>Keluar</span>
                        </button>
                    </form>
                </nav>
            </div>

            <div class="p-4 border-t border-slate-200 text-xs text-slate-400">
                <div>Dibuat oleh <strong class="text-slate-600">Christian Sipayung</strong></div>
                <div class="text-[11px] text-slate-400 mt-0.5">WarungCS</div>
            </div>
        </aside>

        {{-- KONTEN KANAN --}}
        <div id="top-dashboard" class="flex-1 min-w-0 flex flex-col">
            <header class="h-14 bg-[#5b46c7] text-white px-4 sm:px-6 flex items-center justify-between gap-3 shadow-sm sticky top-0 z-20">
                <button type="button" onclick="toggleSidebar()" class="p-2 rounded-lg hover:bg-white/10 transition cursor-pointer shrink-0" aria-label="Menu">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>

                <div
                    id="dashboard-live-clock"
                    class="text-xs sm:text-sm font-semibold tracking-wide bg-white/10 border border-white/15 px-3 py-1.5 rounded-lg whitespace-nowrap"
                >
                    {{ $initialClock }}
                </div>
            </header>

            <main class="flex-1 p-4 sm:p-6 space-y-5">
                <div class="text-xs sm:text-sm text-slate-500 flex items-center gap-2">
                    <span class="text-blue-600 font-medium">Home</span>
                    <span>/</span>
                    <span class="text-slate-700 font-semibold">Dashboard</span>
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

                {{-- Banner Sambutan + Avatar Bulat Bisa Ditekan Untuk Ganti Foto Profil --}}
                <div class="rounded-xl bg-white border border-slate-200 shadow-sm p-5 sm:p-6 flex items-center gap-4">
                    <form id="avatar-upload-form" action="{{ route('dashboard.avatar.update') }}" method="POST" enctype="multipart/form-data" class="shrink-0">
                        @csrf
                        <input
                            type="file"
                            id="gallery-input"
                            name="avatar"
                            accept="image/*"
                            class="hidden"
                            onchange="handleSelectedAvatar(this)"
                        >
                        <input
                            type="file"
                            id="camera-file-input"
                            accept="image/*"
                            capture="user"
                            class="hidden"
                            onchange="handleCameraFileInput(this)"
                        >

                        <button
                            type="button"
                            onclick="openAvatarSourceModal()"
                            title="Tekan untuk ganti foto profil"
                            class="relative w-14 h-14 rounded-full overflow-hidden flex items-center justify-center bg-[#5b46c7] text-white font-extrabold text-lg uppercase shadow-sm hover:opacity-90 transition cursor-pointer"
                        >
                            @if ($avatarUrl)
                                <img
                                    id="profile-avatar-img"
                                    src="{{ $avatarUrl }}"
                                    alt="Foto Profil {{ $displayUsername }}"
                                    class="w-full h-full object-cover"
                                >
                            @else
                                <span id="profile-avatar-fallback">{{ substr($displayUsername, 0, 1) }}</span>
                                <img
                                    id="profile-avatar-img"
                                    src=""
                                    alt="Foto Profil {{ $displayUsername }}"
                                    class="w-full h-full object-cover hidden"
                                >
                            @endif
                        </button>
                    </form>

                    <div>
                        <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900">
                            Hallo, selamat datang <span class="text-[red]">{{ $displayUsername }}🙌</span>
                        </h1>
                       
                    </div>
                </div>

                {{-- 4 Kartu Ringkasan --}}
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
                    <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-sm">
                        <p class="text-xs text-slate-500 font-medium">Total Nama Barang</p>
                        <p class="text-xl sm:text-2xl font-extrabold text-slate-900 mt-1">{{ $totalProducts }}</p>
                    </div>
                    <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-sm">
                        <p class="text-xs text-slate-500 font-medium">Estimasi Nilai Stok</p>
                        <p class="text-xl sm:text-2xl font-extrabold text-indigo-600 mt-1">Rp {{ number_format($totalStockValue, 0, ',', '.') }}</p>
                    </div>
                    <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-sm">
                        <p class="text-xs text-slate-500 font-medium">Total Pengeluaran</p>
                        <p class="text-xl sm:text-2xl font-extrabold text-rose-600 mt-1">Rp {{ number_format($totalExpense, 0, ',', '.') }}</p>
                    </div>
                    <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-sm">
                        <p class="text-xs text-slate-500 font-medium">Total Pemasukan</p>
                        <p class="text-xl sm:text-2xl font-extrabold text-emerald-600 mt-1">Rp {{ number_format($totalIncome, 0, ',', '.') }}</p>
                    </div>
                </div>

                {{-- KELOMPOK GUDANG --}}
                <div id="group-gudang" class="space-y-5">
                    <div id="section-nama-barang" class="scroll-mt-20 bg-white rounded-xl border border-slate-200 shadow-sm p-4 sm:p-6">
                        <h2 class="text-base sm:text-lg font-bold text-slate-900">Nama Barang</h2>
                        <p class="text-xs sm:text-sm text-slate-500 mt-0.5">Tambah nama barang dan harga baru.</p>

                        <form action="{{ route('dashboard.store') }}" method="POST" class="mt-4 grid grid-cols-1 sm:grid-cols-3 gap-3">
                            @csrf
                            <div>
                                <label for="name" class="block text-xs font-semibold text-slate-700 mb-1">Nama Barang</label>
                                <input
                                    type="text"
                                    id="name"
                                    name="name"
                                    value="{{ old('name') }}"
                                    placeholder="Contoh: Beras Ramos 5kg"
                                    required
                                    class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-base sm:text-sm focus:border-blue-600 focus:outline-none focus:ring-4 focus:ring-blue-600/15"
                                >
                            </div>

                            <div>
                                <label for="price" class="block text-xs font-semibold text-slate-700 mb-1">Harga (Rp)</label>
                                <input
                                    type="number"
                                    id="price"
                                    name="price"
                                    value="{{ old('price') }}"
                                    placeholder="Contoh: 74000"
                                    min="0"
                                    required
                                    class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-base sm:text-sm focus:border-blue-600 focus:outline-none focus:ring-4 focus:ring-blue-600/15"
                                >
                            </div>

                            <div class="flex items-end">
                                <button
                                    type="submit"
                                    class="w-full rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white font-semibold py-2.5 px-4 text-sm shadow-sm transition cursor-pointer"
                                >
                                    + Tambah Barang
                                </button>
                            </div>
                        </form>
                    </div>

                    <div id="section-tabel-crud" class="scroll-mt-20 bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
                        <div id="section-pencarian-barang" class="scroll-mt-20 p-4 sm:px-6 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                            <h2 class="text-base sm:text-lg font-bold text-slate-800">Tabel CRUD Barang (Nama Barang &amp; Harga)</h2>

                            <form action="{{ route('dashboard') }}" method="GET" class="flex items-center gap-2 w-full sm:w-auto">
                                <input type="hidden" name="section" value="pencarian">
                                <input
                                    type="text"
                                    name="search"
                                    value="{{ $search ?? '' }}"
                                    placeholder="Pencarian nama barang..."
                                    class="w-full sm:w-64 rounded-lg border border-slate-300 px-3.5 py-2 text-base sm:text-sm focus:border-blue-600 focus:outline-none focus:ring-4 focus:ring-blue-600/15"
                                >
                                <button
                                    type="submit"
                                    class="px-3.5 py-2 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-xs sm:text-sm font-semibold transition cursor-pointer shrink-0"
                                >
                                    Cari
                                </button>
                                @if (!empty($search))
                                    <a
                                        href="{{ route('dashboard', ['section' => 'crud']) }}"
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

                                                    <form action="{{ route('dashboard.destroy', $product) }}" method="POST" onsubmit="return confirm('Hapus barang ini?')">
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
                                                    Belum ada barang. Silakan isi Nama Barang dan Harga di atas.
                                                @endif
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                {{-- KELOMPOK LAPORAN --}}
                <div id="group-laporan" class="space-y-5">
                    {{-- Pengeluaran --}}
                    <div id="section-pengeluaran" class="scroll-mt-20 bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
                        <div class="p-4 sm:px-6 border-b border-slate-200 flex items-center justify-between">
                            <div>
                                <h2 class="text-base sm:text-lg font-bold text-slate-900">Laporan Pengeluaran</h2>
                                <p class="text-xs text-slate-500">Catat dan lihat daftar pengeluaran warung.</p>
                            </div>
                            <span class="text-xs sm:text-sm font-bold text-rose-600">
                                Total: Rp {{ number_format($totalExpense, 0, ',', '.') }}
                            </span>
                        </div>

                        <form action="{{ route('dashboard.laporan.store') }}" method="POST" class="p-4 sm:px-6 bg-slate-50/70 border-b border-slate-200 grid grid-cols-1 sm:grid-cols-4 gap-3">
                            @csrf
                            <input type="hidden" name="type" value="expense">

                            <div>
                                <label for="expense_title" class="block text-xs font-semibold text-slate-700 mb-1">Keterangan Pengeluaran</label>
                                <input
                                    type="text"
                                    id="expense_title"
                                    name="title"
                                    placeholder="Contoh: Beli stok kulakan"
                                    required
                                    class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-base sm:text-sm focus:border-blue-600 focus:outline-none focus:ring-4 focus:ring-blue-600/15"
                                >
                            </div>

                            <div>
                                <label for="expense_amount" class="block text-xs font-semibold text-slate-700 mb-1">Nominal (Rp)</label>
                                <input
                                    type="number"
                                    id="expense_amount"
                                    name="amount"
                                    placeholder="Contoh: 150000"
                                    min="0"
                                    required
                                    class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-base sm:text-sm focus:border-blue-600 focus:outline-none focus:ring-4 focus:ring-blue-600/15"
                                >
                            </div>

                            <div>
                                <label for="expense_date" class="block text-xs font-semibold text-slate-700 mb-1">Tanggal</label>
                                <input
                                    type="date"
                                    id="expense_date"
                                    name="report_date"
                                    value="{{ date('Y-m-d') }}"
                                    required
                                    class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-base sm:text-sm focus:border-blue-600 focus:outline-none focus:ring-4 focus:ring-blue-600/15"
                                >
                            </div>

                            <div class="flex items-end">
                                <button
                                    type="submit"
                                    class="w-full rounded-lg bg-rose-600 hover:bg-rose-700 text-white font-semibold py-2 px-4 text-sm shadow-sm transition cursor-pointer"
                                >
                                    + Catat Pengeluaran
                                </button>
                            </div>
                        </form>

                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr class="bg-slate-50 border-b border-slate-200 text-xs font-bold text-slate-600 uppercase tracking-wider">
                                        <th class="py-3 px-4 w-16">No</th>
                                        <th class="py-3 px-4">Tanggal</th>
                                        <th class="py-3 px-4">Keterangan Pengeluaran</th>
                                        <th class="py-3 px-4">Nominal</th>
                                        <th class="py-3 px-4 w-24">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100 text-xs sm:text-sm">
                                    @forelse ($expenses ?? [] as $index => $expense)
                                        <tr class="hover:bg-slate-50/80 transition">
                                            <td class="py-3 px-4 text-slate-600 font-medium">{{ $index + 1 }}</td>
                                            <td class="py-3 px-4 text-slate-600 whitespace-nowrap">{{ $expense->report_date }}</td>
                                            <td class="py-3 px-4 font-semibold text-slate-900">{{ $expense->title }}</td>
                                            <td class="py-3 px-4 font-semibold text-rose-600 whitespace-nowrap">
                                                Rp {{ number_format($expense->amount, 0, ',', '.') }}
                                            </td>
                                            <td class="py-3 px-4 whitespace-nowrap">
                                                <form action="{{ route('dashboard.laporan.destroy', $expense) }}" method="POST" onsubmit="return confirm('Hapus pengeluaran ini?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button
                                                        type="submit"
                                                        class="px-2.5 py-1 rounded bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold cursor-pointer"
                                                    >
                                                        Hapus
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="py-6 px-4 text-center text-slate-500">Belum ada data pengeluaran.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    {{-- Pemasukan --}}
                    <div id="section-pemasukan" class="scroll-mt-20 bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
                        <div class="p-4 sm:px-6 border-b border-slate-200 flex items-center justify-between">
                            <div>
                                <h2 class="text-base sm:text-lg font-bold text-slate-900">Laporan Pemasukan</h2>
                                <p class="text-xs text-slate-500">Catat dan lihat daftar pemasukan warung.</p>
                            </div>
                            <span class="text-xs sm:text-sm font-bold text-emerald-600">
                                Total: Rp {{ number_format($totalIncome, 0, ',', '.') }}
                            </span>
                        </div>

                        <form action="{{ route('dashboard.laporan.store') }}" method="POST" class="p-4 sm:px-6 bg-slate-50/70 border-b border-slate-200 grid grid-cols-1 sm:grid-cols-4 gap-3">
                            @csrf
                            <input type="hidden" name="type" value="income">

                            <div>
                                <label for="income_title" class="block text-xs font-semibold text-slate-700 mb-1">Keterangan Pemasukan</label>
                                <input
                                    type="text"
                                    id="income_title"
                                    name="title"
                                    placeholder="Contoh: Penjualan harian"
                                    required
                                    class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-base sm:text-sm focus:border-blue-600 focus:outline-none focus:ring-4 focus:ring-blue-600/15"
                                >
                            </div>

                            <div>
                                <label for="income_amount" class="block text-xs font-semibold text-slate-700 mb-1">Nominal (Rp)</label>
                                <input
                                    type="number"
                                    id="income_amount"
                                    name="amount"
                                    placeholder="Contoh: 350000"
                                    min="0"
                                    required
                                    class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-base sm:text-sm focus:border-blue-600 focus:outline-none focus:ring-4 focus:ring-blue-600/15"
                                >
                            </div>

                            <div>
                                <label for="income_date" class="block text-xs font-semibold text-slate-700 mb-1">Tanggal</label>
                                <input
                                    type="date"
                                    id="income_date"
                                    name="report_date"
                                    value="{{ date('Y-m-d') }}"
                                    required
                                    class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-base sm:text-sm focus:border-blue-600 focus:outline-none focus:ring-4 focus:ring-blue-600/15"
                                >
                            </div>

                            <div class="flex items-end">
                                <button
                                    type="submit"
                                    class="w-full rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white font-semibold py-2 px-4 text-sm shadow-sm transition cursor-pointer"
                                >
                                    + Catat Pemasukan
                                </button>
                            </div>
                        </form>

                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr class="bg-slate-50 border-b border-slate-200 text-xs font-bold text-slate-600 uppercase tracking-wider">
                                        <th class="py-3 px-4 w-16">No</th>
                                        <th class="py-3 px-4">Tanggal</th>
                                        <th class="py-3 px-4">Keterangan Pemasukan</th>
                                        <th class="py-3 px-4">Nominal</th>
                                        <th class="py-3 px-4 w-24">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100 text-xs sm:text-sm">
                                    @forelse ($incomes ?? [] as $index => $income)
                                        <tr class="hover:bg-slate-50/80 transition">
                                            <td class="py-3 px-4 text-slate-600 font-medium">{{ $index + 1 }}</td>
                                            <td class="py-3 px-4 text-slate-600 whitespace-nowrap">{{ $income->report_date }}</td>
                                            <td class="py-3 px-4 font-semibold text-slate-900">{{ $income->title }}</td>
                                            <td class="py-3 px-4 font-semibold text-emerald-600 whitespace-nowrap">
                                                Rp {{ number_format($income->amount, 0, ',', '.') }}
                                            </td>
                                            <td class="py-3 px-4 whitespace-nowrap">
                                                <form action="{{ route('dashboard.laporan.destroy', $income) }}" method="POST" onsubmit="return confirm('Hapus pemasukan ini?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button
                                                        type="submit"
                                                        class="px-2.5 py-1 rounded bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold cursor-pointer"
                                                    >
                                                        Hapus
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="py-6 px-4 text-center text-slate-500">Belum ada data pemasukan.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    {{-- Catat Barang --}}
                    <div id="section-catat-barang" class="scroll-mt-20 bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
                        <div class="p-4 sm:px-6 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                            <div>
                                <h2 class="text-base sm:text-lg font-bold text-slate-900">Catat Barang</h2>
                                <p class="text-xs text-slate-500">Catatan cepat nama barang terpisah untuk cetak/export PDF.</p>
                            </div>
                            <a
                                href="{{ route('dashboard.catat-barang.export-pdf') }}"
                                target="_blank"
                                class="inline-flex items-center justify-center px-4 py-2 rounded-lg bg-[#5b46c7] hover:bg-[#4b38ad] text-white text-xs sm:text-sm font-semibold shadow-sm transition shrink-0"
                            >
                                Export PDF
                            </a>
                        </div>

                        <form action="{{ route('dashboard.catat-barang.store') }}" method="POST" class="p-4 sm:px-6 bg-slate-50/70 border-b border-slate-200 flex flex-col sm:flex-row gap-3">
                            @csrf
                            <input
                                type="text"
                                name="name"
                                placeholder="Ketik nama barang..."
                                required
                                class="flex-1 rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-base sm:text-sm focus:border-blue-600 focus:outline-none focus:ring-4 focus:ring-blue-600/15"
                            >
                            <button
                                type="submit"
                                class="rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-5 text-sm shadow-sm transition cursor-pointer shrink-0"
                            >
                                Simpan
                            </button>
                        </form>

                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr class="bg-slate-50 border-b border-slate-200 text-xs font-bold text-slate-600 uppercase tracking-wider">
                                        <th class="py-3 px-4 w-16">No</th>
                                        <th class="py-3 px-4">Nama Barang</th>
                                        <th class="py-3 px-4 w-36">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100 text-xs sm:text-sm">
                                    @forelse ($catatBarangs ?? [] as $index => $item)
                                        <tr class="hover:bg-slate-50/80 transition">
                                            <td class="py-3 px-4 text-slate-600 font-medium">{{ $index + 1 }}</td>
                                            <td class="py-3 px-4 font-semibold text-slate-900">{{ $item->name }}</td>
                                            <td class="py-3 px-4 whitespace-nowrap">
                                                <div class="inline-flex items-center gap-1.5">
                                                    <button
                                                        type="button"
                                                        onclick="openEditCatatModal({{ $item->id }}, @js($item->name))"
                                                        class="px-2.5 py-1 rounded bg-amber-500 hover:bg-amber-600 text-white text-xs font-semibold cursor-pointer"
                                                    >
                                                        Edit
                                                    </button>
                                                    <form action="{{ route('dashboard.catat-barang.destroy', $item) }}" method="POST" onsubmit="return confirm('Hapus catatan barang ini?')">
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
                                            <td colspan="3" class="py-6 px-4 text-center text-slate-500">Belum ada nama barang yang dicatat.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    {{-- MODAL EDIT BARANG GUDANG --}}
    <div id="edit-modal" class="fixed inset-0 z-50 bg-slate-950/50 hidden items-center justify-center p-4">
        <div class="bg-white rounded-xl border border-slate-200 shadow-xl w-full max-w-md p-5">
            <div class="flex items-center justify-between pb-3 border-b border-slate-200">
                <h3 class="text-base font-bold text-slate-900">Edit Barang</h3>
                <button type="button" onclick="closeEditModal()" class="text-slate-400 hover:text-slate-700 cursor-pointer">✕</button>
            </div>
            <form id="edit-product-form" method="POST" class="mt-4 space-y-3">
                @csrf
                @method('PUT')
                <div>
                    <label for="edit_name" class="block text-xs font-semibold text-slate-700 mb-1">Nama Barang</label>
                    <input type="text" id="edit_name" name="name" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
                </div>
                <div>
                    <label for="edit_price" class="block text-xs font-semibold text-slate-700 mb-1">Harga (Rp)</label>
                    <input type="number" id="edit_price" name="price" min="0" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" onclick="closeEditModal()" class="px-4 py-2 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold cursor-pointer">Batal</button>
                    <button type="submit" class="px-4 py-2 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold cursor-pointer">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

    {{-- MODAL EDIT CATAT BARANG --}}
    <div id="edit-catat-modal" class="fixed inset-0 z-50 bg-slate-950/50 hidden items-center justify-center p-4">
        <div class="bg-white rounded-xl border border-slate-200 shadow-xl w-full max-w-md p-5">
            <div class="flex items-center justify-between pb-3 border-b border-slate-200">
                <h3 class="text-base font-bold text-slate-900">Edit Catat Barang</h3>
                <button type="button" onclick="closeEditCatatModal()" class="text-slate-400 hover:text-slate-700 cursor-pointer">✕</button>
            </div>
            <form id="edit-catat-form" method="POST" class="mt-4 space-y-3">
                @csrf
                @method('PUT')
                <div>
                    <label for="edit_catat_name" class="block text-xs font-semibold text-slate-700 mb-1">Nama Barang</label>
                    <input type="text" id="edit_catat_name" name="name" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" onclick="closeEditCatatModal()" class="px-4 py-2 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold cursor-pointer">Batal</button>
                    <button type="submit" class="px-4 py-2 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold cursor-pointer">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    {{-- MODAL PILIH SUMBER FOTO PROFIL --}}
    <div id="avatar-source-modal" class="fixed inset-0 z-50 bg-slate-950/50 hidden items-center justify-center p-4">
        <div class="bg-white rounded-xl border border-slate-200 shadow-xl w-full max-w-xs p-5 text-center space-y-3">
            <h3 class="text-base font-bold text-slate-900">Ganti Foto Profil</h3>
            <p class="text-xs text-slate-500">Pilih sumber foto yang ingin digunakan.</p>
            <div class="grid grid-cols-2 gap-2.5 pt-1">
                <button type="button" onclick="chooseGallery()" class="py-2.5 px-3 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold cursor-pointer">
                    Galeri
                </button>
                <button type="button" onclick="chooseCamera()" class="py-2.5 px-3 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold cursor-pointer">
                    Kamera
                </button>
            </div>
            <button type="button" onclick="closeAvatarSourceModal()" class="w-full py-2 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold cursor-pointer">
                Batal
            </button>
        </div>
    </div>

    <script>
        function toggleSidebar(forceState) {
            const sidebar = document.getElementById('sidebar');
            const backdrop = document.getElementById('sidebar-backdrop');
            if (!sidebar || !backdrop) return;
            const isOpen = typeof forceState === 'boolean' ? forceState : sidebar.classList.contains('-translate-x-full');
            sidebar.classList.toggle('-translate-x-full', !isOpen);
            backdrop.classList.toggle('hidden', !isOpen);
        }

        function toggleDropdown(menuId, chevronId) {
            const menu = document.getElementById(menuId);
            const chevron = document.getElementById(chevronId);
            if (!menu) return;
            menu.classList.toggle('hidden');
            if (chevron) chevron.classList.toggle('rotate-180');
        }

        function selectDashboardSection(section) {
            const gudangGroup = document.getElementById('group-gudang');
            const laporanGroup = document.getElementById('group-laporan');
            const namaBarang = document.getElementById('section-nama-barang');
            const tabelCrud = document.getElementById('section-tabel-crud');
            const pengeluaran = document.getElementById('section-pengeluaran');
            const pemasukan = document.getElementById('section-pemasukan');
            const catatBarang = document.getElementById('section-catat-barang');

            const showAll = (el) => el && el.classList.remove('hidden');
            const hideEl = (el) => el && el.classList.add('hidden');

            if (!section || section === 'all') {
                showAll(gudangGroup);
                showAll(laporanGroup);
                showAll(namaBarang);
                showAll(tabelCrud);
                showAll(pengeluaran);
                showAll(pemasukan);
                showAll(catatBarang);
                return;
            }

            if (section === 'gudang' || ['nama-barang', 'pencarian', 'crud'].includes(section)) {
                showAll(gudangGroup);
                hideEl(laporanGroup);
                if (section === 'nama-barang') {
                    showAll(namaBarang);
                    hideEl(tabelCrud);
                } else if (section === 'pencarian' || section === 'crud') {
                    hideEl(namaBarang);
                    showAll(tabelCrud);
                } else {
                    showAll(namaBarang);
                    showAll(tabelCrud);
                }
                return;
            }

            if (section === 'laporan' || ['pengeluaran', 'pemasukan', 'catat-barang'].includes(section)) {
                hideEl(gudangGroup);
                showAll(laporanGroup);
                if (section === 'pengeluaran') {
                    showAll(pengeluaran);
                    hideEl(pemasukan);
                    hideEl(catatBarang);
                } else if (section === 'pemasukan') {
                    hideEl(pengeluaran);
                    showAll(pemasukan);
                    hideEl(catatBarang);
                } else if (section === 'catat-barang') {
                    hideEl(pengeluaran);
                    hideEl(pemasukan);
                    showAll(catatBarang);
                } else {
                    showAll(pengeluaran);
                    showAll(pemasukan);
                    showAll(catatBarang);
                }
            }
        }

        function openEditModal(id, name, price) {
            const modal = document.getElementById('edit-modal');
            const form = document.getElementById('edit-product-form');
            document.getElementById('edit_name').value = name;
            document.getElementById('edit_price').value = price;
            form.action = `/dashboard/${id}`;
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeEditModal() {
            const modal = document.getElementById('edit-modal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        function openEditCatatModal(id, name) {
            const modal = document.getElementById('edit-catat-modal');
            const form = document.getElementById('edit-catat-form');
            document.getElementById('edit_catat_name').value = name;
            form.action = `/dashboard/catat-barang/${id}`;
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeEditCatatModal() {
            const modal = document.getElementById('edit-catat-modal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        function openAvatarSourceModal() {
            const modal = document.getElementById('avatar-source-modal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeAvatarSourceModal() {
            const modal = document.getElementById('avatar-source-modal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        function chooseGallery() {
            closeAvatarSourceModal();
            document.getElementById('gallery-input').click();
        }

        function chooseCamera() {
            closeAvatarSourceModal();
            document.getElementById('camera-file-input').click();
        }

        function previewAndSubmitAvatar(file) {
            if (!file) return;
            const img = document.getElementById('profile-avatar-img');
            const fallback = document.getElementById('profile-avatar-fallback');
            if (img) {
                img.src = URL.createObjectURL(file);
                img.classList.remove('hidden');
            }
            if (fallback) fallback.classList.add('hidden');
            document.getElementById('avatar-upload-form').submit();
        }

        function handleSelectedAvatar(input) {
            if (input.files && input.files[0]) {
                previewAndSubmitAvatar(input.files[0]);
            }
        }

        function handleCameraFileInput(input) {
            if (input.files && input.files[0]) {
                const galleryInput = document.getElementById('gallery-input');
                const dt = new DataTransfer();
                dt.items.add(input.files[0]);
                galleryInput.files = dt.files;
                previewAndSubmitAvatar(input.files[0]);
            }
        }

        document.addEventListener('DOMContentLoaded', () => {
            selectDashboardSection(@js($activeSection));
        });

        // Jam Real-Time WIB di Header Dashboard
        (function () {
            const clockEl = document.getElementById('dashboard-live-clock');
            if (!clockEl) return;

            const days = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
            const months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
            const pad2 = (n) => String(n).padStart(2, '0');

            function updateClock() {
                const now = new Date();
                const utcMs = now.getTime() + (now.getTimezoneOffset() * 60000);
                const wib = new Date(utcMs + (7 * 3600000));

                const dayName = days[wib.getDay()];
                const dateNum = pad2(wib.getDate());
                const monthName = months[wib.getMonth()];
                const year = wib.getFullYear();
                const hours = pad2(wib.getHours());
                const minutes = pad2(wib.getMinutes());
                const seconds = pad2(wib.getSeconds());

                clockEl.textContent = `${dayName}, ${dateNum} ${monthName} ${year} ${hours} : ${minutes} : ${seconds} WIB`;
            }

            updateClock();
            setInterval(updateClock, 1000);
        })();
    </script>
</body>
</html>