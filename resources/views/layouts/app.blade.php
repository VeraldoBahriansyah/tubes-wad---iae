<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title', 'FinanceMhs')</title>

    {{-- Poppins --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        html, body { font-family: 'Poppins', sans-serif; }
    </style>

    {{-- Tailwind via Vite --}}
    @vite(['resources/css/app.css','resources/js/app.js'])

    {{-- Chart.js (opsional, tapi aman diletak global kalau kamu pakai di dashboard) --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    {{-- PHOSPHOR ICONS (biar semua <i class="ph ..."> muncul) --}}
    <script src="https://unpkg.com/@phosphor-icons/web"></script>

    @stack('head')
</head>

<body class="bg-[#F5F7FA] text-slate-800">
<div class="min-h-screen flex">

    {{-- SIDEBAR --}}
    <aside class="w-[270px] bg-white border-r border-slate-100 px-5 py-6 relative">
        
        {{-- Logo --}}
        <div class="flex items-center gap-3 mb-8">
            <div class="w-10 h-10 rounded-xl bg-emerald-600 flex items-center justify-center text-white font-bold">
                F
            </div>
            <div>
                <div class="font-semibold text-slate-900 leading-tight">FinanceMhs</div>
                <div class="text-xs text-slate-400">Personal Finance</div>
            </div>
        </div>

        @php
            $navBase = "flex items-center justify-between px-4 py-3 rounded-xl text-sm font-medium border transition";
            $navInactive = "bg-white text-slate-500 hover:bg-slate-50 border-slate-100";
            $navActive = "bg-emerald-600 text-white border-emerald-600 shadow-sm";
        @endphp

        {{-- Menu --}}
        <nav class="space-y-2">
            <a href="{{ route('dashboard') }}"
               class="{{ $navBase }} {{ request()->routeIs('dashboard') ? $navActive : $navInactive }}">
                <span>Dashboard</span>
            </a>

            <a href="{{ route('pengeluaran.index') }}"
               class="{{ $navBase }} {{ request()->routeIs('pengeluaran.*') ? $navActive : $navInactive }}">
                <span>Pengeluaran</span>
            </a>

            <a href="{{ route('pemasukan.index') }}"
               class="{{ $navBase }} {{ request()->routeIs('pemasukan.*') ? $navActive : $navInactive }}">
                <span>Pemasukan</span>
            </a>

            <a href="{{ route('accounts.index') }}"
               class="{{ $navBase }} {{ request()->routeIs('accounts.*') ? $navActive : $navInactive }}">
                <span>Akun Keuangan</span>
            </a>

            {{-- nanti --}}
            <a href="{{ route('budgets.index') }}"
                class="{{ $navBase }} {{ request()->routeIs('budgets.*') ? $navActive : $navInactive }}">
                <span>Anggaran</span>
            </a>

            {{-- sesuai route:list kamu: target-tabungan => saving_goals.* --}}
            <a href="{{ route('saving_goals.index') }}"
               class="{{ $navBase }} {{ request()->routeIs('saving_goals.*') ? $navActive : $navInactive }}">
                <span>Target Tabungan</span>
            </a>

            {{-- nanti --}}
            <a href="#"
               class="{{ $navBase }} {{ $navInactive }}">
                <span>Laporan</span>
            </a>
        </nav>

        {{-- Footer card --}}
        <div class="absolute left-5 right-5 bottom-6">
                <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="w-full flex items-center justify-center gap-2 h-11 rounded-xl bg-red-50 border border-red-100 text-red-600 font-medium transition-all duration-200 hover:bg-red-600 hover:text-white hover:shadow-lg hover:shadow-red-200">
                            <i class="ph ph-sign-out text-lg"></i>
                            Logout
                        </button>
                </form>
        </div>
    </aside>

    {{-- MAIN --}}
    <main class="flex-1 px-8 py-7">
        @yield('content')
    </main>

</div>

@stack('scripts')
</body>
</html>
