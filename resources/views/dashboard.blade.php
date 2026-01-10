@extends('layouts.app')

@section('content')

{{-- TOP BAR --}}
<div class="flex items-start justify-between mb-6">
    <div>
        <div class="text-sm text-slate-400">Selamat datang kembali</div>
        <div class="text-2xl font-bold text-slate-900">Dashboard Keuangan</div>
    </div>

    <div class="flex items-center gap-3">
        {{-- Filter Bulan --}}
        <button class="h-10 px-4 rounded-xl bg-white border border-slate-100 text-sm text-slate-600
                       flex items-center gap-2 shadow-sm hover:bg-slate-50">
            Bulan Ini
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" class="opacity-70">
                <path d="M7 10l5 5 5-5" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
            </svg>
        </button>

        {{-- Tambah transaksi --}}
        <button class="h-10 px-4 rounded-xl bg-emerald-600 text-white text-sm font-medium
                       flex items-center gap-2 shadow-sm hover:bg-emerald-700">
            <span class="text-lg leading-none">+</span>
            Tambah Transaksi
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" class="opacity-90">
                <path d="M7 10l5 5 5-5" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
            </svg>
        </button>

        {{-- Export --}}
        <button class="h-10 px-4 rounded-xl bg-white border border-slate-100 text-sm text-slate-600
                       shadow-sm hover:bg-slate-50">
            Export Ringkasan
        </button>

        {{-- User --}}
        <div class="flex items-center gap-2 pl-2">
            <div class="w-8 h-8 rounded-full bg-emerald-50 border border-emerald-100 flex items-center justify-center text-emerald-700 text-sm font-semibold">
                R
            </div>
            <div class="text-sm font-medium text-slate-700">Rusdi Sudiyanto</div>
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" class="opacity-70">
                <path d="M7 10l5 5 5-5" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
            </svg>
        </div>
    </div>
</div>


{{-- SUMMARY CARDS --}}
<div class="grid grid-cols-4 gap-4 mb-5">

    {{-- Saldo Berjalan (Hijau) --}}
    <div class="bg-emerald-700 text-white rounded-2xl p-5 shadow-sm">
        <div class="text-xs opacity-80 tracking-wide">SALDO BERJALAN</div>
        {{-- [DINAMIS] Menggunakan variabel $totalBalance --}}
        <div class="text-2xl font-bold mt-2">Rp {{ number_format($totalBalance ?? 0, 0, ',', '.') }}</div>
        <div class="inline-flex mt-3 px-3 py-1 rounded-full text-xs bg-white/15">
            Sehat
        </div>
    </div>

    {{-- Total Pemasukan --}}
    <div class="bg-white rounded-2xl p-5 border border-slate-100 shadow-sm">
        <div class="text-xs text-slate-400 tracking-wide">TOTAL PEMASUKAN</div>
        <div class="text-xl font-bold mt-2 text-slate-900">Rp 2.500.000</div>
        <div class="text-xs text-slate-400 mt-1">Bulan ini</div>
    </div>

    {{-- Total Pengeluaran --}}
    <div class="bg-white rounded-2xl p-5 border border-slate-100 shadow-sm">
        <div class="text-xs text-slate-400 tracking-wide">TOTAL PENGELUARAN</div>
        <div class="text-xl font-bold mt-2 text-slate-900">Rp 545.000</div>
        <div class="text-xs text-slate-400 mt-1">Bulan ini</div>
    </div>

    {{-- Kesehatan Finansial --}}
    <div class="bg-white rounded-2xl p-5 border border-slate-100 shadow-sm">
        <div class="text-xs text-slate-400 tracking-wide">KESEHATAN FINANSIAL</div>
        <div class="text-xl font-bold mt-2 text-emerald-600">78%</div>
        <div class="text-xs text-emerald-600 mt-1">
            Pengeluaran 22% <span class="text-slate-400">(Sangat baik)</span>
        </div>
    </div>
</div>

{{-- QUICK MENU --}}
    <div class="grid grid-cols-6 gap-4 mb-7">

        <a href="{{ route('pengeluaran.index') }}"
            class="group bg-white border border-slate-100 rounded-2xl py-4 text-sm font-medium text-slate-600 shadow-sm text-center transition-all duration-200 hover:bg-emerald-50 hover:-translate-y-1 hover:shadow-md">
                <span class="transition-colors duration-200 group-hover:text-emerald-600">
                Pengeluaran
            </span>
        </a>

        <a href="{{ route('pemasukan.index') }}"
            class="group bg-white border border-slate-100 rounded-2xl py-4 text-sm font-medium text-slate-600 shadow-sm text-center transition-all duration-200 hover:bg-emerald-50 hover:-translate-y-1 hover:shadow-md">
                <span class="transition-colors duration-200 group-hover:text-emerald-600">
                Pemasukan
            </span>
        </a>

        <a href="{{ route('accounts.index') }}"
            class="group bg-white border border-slate-100 rounded-2xl py-4 text-sm font-medium text-slate-600 shadow-sm text-center transition-all duration-200 hover:bg-emerald-50 hover:-translate-y-1 hover:shadow-md">
                <span class="transition-colors duration-200 group-hover:text-emerald-600">
                Akun Keuangan
            </span>
        </a>

        <a href="{{ route('budgets.index') }}"
            class="group bg-white border border-slate-100 rounded-2xl py-4 text-sm font-medium text-slate-600 shadow-sm text-center transition-all duration-200 hover:bg-emerald-50 hover:-translate-y-1 hover:shadow-md">
                <span class="transition-colors duration-200 group-hover:text-emerald-600">
                Anggaran
            </span>
        </a>

    <a href="{{ route('saving_goals.index') }}"
       class="group bg-white border border-slate-100 rounded-2xl py-4 text-sm font-medium text-slate-600 shadow-sm 
              text-center transition-all duration-200
              hover:bg-emerald-50 hover:-translate-y-1 hover:shadow-md">
        <span class="transition-colors duration-200 group-hover:text-emerald-600">
            Saving Goals
        </span>
    </a>

    <a href="#"
       class="group bg-white border border-slate-100 rounded-2xl py-4 text-sm font-medium text-slate-600 shadow-sm 
              text-center transition-all duration-200
              hover:bg-emerald-50 hover:-translate-y-1 hover:shadow-md">
        <span class="transition-colors duration-200 group-hover:text-emerald-600">
            Laporan
        </span>
    </a>

</div>




{{-- GRAFIK --}}
<div class="mb-3 text-sm font-semibold text-slate-700">Grafik Keuangan</div>

<div class="grid grid-cols-2 gap-5 mb-8">

    {{-- Line Chart --}}
    <div class="bg-white border border-slate-100 rounded-2xl p-5 shadow-sm">
        <div class="flex items-center justify-between mb-4">
            <div class="font-semibold text-slate-800">Trend Pemasukan vs Pengeluaran</div>
            <div class="flex items-center gap-2">
                <button class="px-3 h-8 rounded-full bg-emerald-600 text-white text-xs font-medium">7 Hari</button>
                <button class="px-3 h-8 rounded-full bg-white border border-slate-100 text-slate-600 text-xs font-medium">Bulan Ini</button>
            </div>
        </div>
        <div class="h-[240px]">
            <canvas id="lineChart"></canvas>
        </div>
        <div class="flex items-center gap-6 mt-4 text-sm">
            <div class="flex items-center gap-2 text-emerald-600">
                <span class="w-2.5 h-2.5 rounded-full bg-emerald-600 inline-block"></span>
                Pemasukan
            </div>
            <div class="flex items-center gap-2 text-rose-500">
                <span class="w-2.5 h-2.5 rounded-full bg-rose-500 inline-block"></span>
                Pengeluaran
            </div>
        </div>
    </div>

    {{-- Pie Chart --}}
    <div class="bg-white border border-slate-100 rounded-2xl p-5 shadow-sm">
        <div class="font-semibold text-slate-800 mb-4">Komposisi Pengeluaran</div>
        <div class="h-[240px] flex items-center justify-center">
            <canvas id="pieChart" class="max-w-[360px]"></canvas>
        </div>

        {{-- Legend --}}
        <div class="grid grid-cols-3 gap-3 mt-4 text-xs text-slate-600">
            <div class="flex items-center gap-2"><span class="w-2.5 h-2.5 rounded bg-orange-500"></span> Transportasi</div>
            <div class="flex items-center gap-2"><span class="w-2.5 h-2.5 rounded bg-emerald-600"></span> Pendidikan</div>
            <div class="flex items-center gap-2"><span class="w-2.5 h-2.5 rounded bg-rose-500"></span> Hiburan</div>
            <div class="flex items-center gap-2"><span class="w-2.5 h-2.5 rounded bg-slate-800"></span> Makanan & Minuman</div>
            <div class="flex items-center gap-2"><span class="w-2.5 h-2.5 rounded bg-amber-500"></span> Belanja</div>
        </div>
    </div>

</div>


{{-- ANGGARAN, TARGET & AKUN --}}
<div class="mb-3 text-sm font-semibold text-slate-700">Anggaran, Target & Akun</div>

<div class="grid grid-cols-3 gap-5 mb-8">

    {{-- Anggaran Kategori Kritis --}}
    <div class="bg-white border border-slate-100 rounded-2xl p-5 shadow-sm">
        <div class="flex items-center justify-between mb-4">
            <div class="font-semibold">Anggaran Kategori Kritis</div>
            <a href="#" class="text-xs text-emerald-600 font-medium hover:underline">Lihat semua →</a>
        </div>

        <div class="text-sm font-semibold">Hiburan</div>
        <div class="flex items-center gap-2 mt-2">
            <span class="px-2 py-1 text-[11px] rounded-full bg-rose-50 text-rose-600 border border-rose-100 font-medium">
                ● Terlampaui
            </span>
        </div>

        <div class="mt-4">
            <div class="flex items-center justify-between text-xs text-slate-400 mb-2">
                <span>Rp 350.000 / Rp 300.000</span>
                <span class="text-rose-500 font-semibold">Lebih Rp 50.000</span>
            </div>
            <div class="w-full h-2 rounded-full bg-slate-100 overflow-hidden">
                <div class="h-full w-[85%] bg-emerald-600 rounded-full"></div>
            </div>
        </div>
    </div>

    {{-- Target Tabungan --}}
<div class="bg-white border border-slate-100 rounded-2xl p-5 shadow-sm">
    <div class="flex items-center justify-between mb-4">
        <div class="font-semibold">Target Tabungan</div>
        <a href="{{ route('saving_goals.index') }}" class="text-xs text-emerald-600 font-medium hover:underline">
            Lihat semua →
        </a>
    </div>

    @if($goals->count())
        @foreach($goals->take(2) as $goal)
            <div class="mb-4">
                <div class="text-sm font-semibold">{{ $goal['name'] }}</div>
                <div class="mt-2">
                    <div class="flex items-center justify-between text-xs text-slate-400 mb-1">
                        <span>Rp {{ number_format($goal['saved'],0,',','.') }}</span>
                        <span class="text-emerald-600 font-semibold">{{ $goal['percent'] }}%</span>
                    </div>

                    <div class="w-full h-2 rounded-full bg-slate-100 overflow-hidden">
                        <div class="h-full bg-emerald-600 rounded-full" style="width: {{ $goal['percent'] }}%"></div>
                    </div>

                    <div class="flex items-center justify-between text-xs text-slate-400 mt-1">
                        <span></span>
                        <span>Rp {{ number_format($goal['target'],0,',','.') }}</span>
                    </div>
                </div>
            </div>
        @endforeach
    @else
        <div class="text-sm text-slate-400">Belum ada target tabungan</div>
    @endif
</div>




    {{-- Saldo per Akun --}}
    <div class="bg-white border border-slate-100 rounded-2xl p-5 shadow-sm">
        <div class="flex items-center justify-between mb-4">
            <div class="font-semibold">Saldo per Akun</div>
            <a href="{{ route('accounts.index') }}" class="text-xs text-emerald-600 font-medium hover:underline">Lihat semua →</a>
        </div>

        {{-- [DINAMIS] List Akun dengan Scroll --}}
        {{-- max-h-[250px] agar tingginya pas dengan kotak di sebelahnya --}}
        <div class="space-y-3 max-h-[250px] overflow-y-auto pr-1">
            @if(isset($accounts) && count($accounts) > 0)
                @foreach($accounts as $acc)
                    <div class="bg-[#F6F8FB] border border-slate-100 rounded-2xl p-4 flex items-center justify-between">
                        <div>
                            <div class="text-sm font-semibold">{{ $acc->name }}</div>
                            <div class="text-xs text-slate-400">{{ $acc->type }}</div>
                        </div>
                        <div class="text-sm font-semibold">Rp {{ number_format($acc->balance, 0, ',', '.') }}</div>
                    </div>
                @endforeach
            @else
                <div class="text-center py-4 text-xs text-slate-400 italic">Belum ada akun</div>
            @endif
        </div>
    </div>

</div>


{{-- INSIGHT --}}
<div class="mb-3 text-sm font-semibold text-slate-700">Insight Minggu Ini</div>

<div class="grid grid-cols-3 gap-5 mb-6">

    <div class="bg-white border border-slate-100 rounded-2xl p-5 shadow-sm">
        <div class="text-[11px] text-slate-400 tracking-wide">PENGELUARAN TERBESAR</div>
        <div class="text-lg font-bold mt-1">Rp 100.000</div>
        <div class="text-xs text-slate-400">Belanja</div>
    </div>

    <div class="bg-white border border-slate-100 rounded-2xl p-5 shadow-sm">
        <div class="text-[11px] text-slate-400 tracking-wide">KATEGORI TERBANYAK</div>
        <div class="text-lg font-bold mt-1">Makanan & Minuman</div>
        <div class="text-xs text-slate-400">3 Transaksi</div>
    </div>

    <div class="bg-white border border-slate-100 rounded-2xl p-5 shadow-sm">
        <div class="text-[11px] text-slate-400 tracking-wide">PERINGATAN ANGGARAN</div>
        <div class="text-lg font-bold mt-1">Anggaran hampir habis</div>
        <div class="text-xs text-slate-400">Klik untuk detail</div>
    </div>

</div>


<div class="grid grid-cols-2 gap-5">

    {{-- Pengeluaran Terbaru --}}
    <div class="bg-white border border-slate-100 rounded-2xl p-5 shadow-sm">
        <div class="flex items-center justify-between mb-4">
            <div class="font-semibold">Pengeluaran Terbaru</div>
            <a href="#" class="text-xs text-emerald-600 font-medium hover:underline">Lihat semua →</a>
        </div>

        <div class="flex items-start justify-between bg-[#F6F8FB] border border-slate-100 rounded-2xl p-4">
            <div>
                <div class="text-sm font-semibold">Makanan & Minuman</div>
                <div class="text-xs text-slate-400">22 Des 2025</div>
            </div>
            <div class="text-sm font-semibold text-rose-500">-Rp 35.000</div>
        </div>
    </div>

    {{-- Pemasukan Terbaru --}}
    <div class="bg-white border border-slate-100 rounded-2xl p-5 shadow-sm">
        <div class="flex items-center justify-between mb-4">
            <div class="font-semibold">Pemasukan Terbaru</div>
            <a href="#" class="text-xs text-emerald-600 font-medium hover:underline">Lihat semua →</a>
        </div>

        <div class="flex items-start justify-between bg-[#F6F8FB] border border-slate-100 rounded-2xl p-4">
            <div>
                <div class="text-sm font-semibold">Uang saku</div>
                <div class="text-xs text-slate-400">15 Okt 2025</div>
            </div>
            <div class="text-sm font-semibold text-emerald-600">+Rp 1.200.000</div>
        </div>
    </div>

</div>

@endsection


@push('scripts')
<script>
    // LINE CHART (pemasukan vs pengeluaran)
    const lc = document.getElementById('lineChart');
    new Chart(lc, {
        type: 'line',
        data: {
            labels: ['16 Des','17','18','19','20','21','22'],
            datasets: [
                {
                    label: 'Pemasukan',
                    data: [20, 15, 10, 300, 40, 20, 520],
                    borderColor: '#059669',
                    backgroundColor: 'rgba(5,150,105,0.10)',
                    borderWidth: 2,
                    tension: 0.45,
                    pointRadius: 3,
                    pointBackgroundColor: '#059669'
                },
                {
                    label: 'Pengeluaran',
                    data: [30, 20, 110, 40, 70, 35, 60],
                    borderColor: '#f43f5e',
                    backgroundColor: 'rgba(244,63,94,0.08)',
                    borderWidth: 2,
                    tension: 0.45,
                    pointRadius: 3,
                    pointBackgroundColor: '#f43f5e'
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                x: { grid: { display: false }, ticks: { color: '#94a3b8', font: { size: 11 } } },
                y: { grid: { color: 'rgba(148,163,184,0.25)' }, ticks: { color: '#94a3b8', font: { size: 11 } } }
            }
        }
    });

    // PIE CHART (komposisi pengeluaran)
    const pc = document.getElementById('pieChart');
    new Chart(pc, {
        type: 'pie',
        data: {
            labels: ['Transportasi','Pendidikan','Hiburan','Makanan & Minuman','Belanja'],
            datasets: [{
                data: [22, 18, 25, 20, 15],
                backgroundColor: ['#f97316','#059669','#f43f5e','#0f172a','#f59e0b'],
                borderColor: '#ffffff',
                borderWidth: 2,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } }
        }
    });
</script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    fetch('/api/dashboard/goals-progress', {
        headers: {
            'Accept': 'application/json',
            'Authorization': 'Bearer {{ auth()->user()->currentAccessToken()?->plainTextToken }}'
        }
    })
    .then(res => res.json())
    .then(res => {
        const container = document.getElementById('savingGoalsContainer');
        container.innerHTML = '';

        if (!res.data || res.data.length === 0) {
            container.innerHTML = `<div class="text-sm text-slate-400">Belum ada target tabungan</div>`;
            return;
        }

        res.data.forEach(goal => {
            const percent = Math.round(goal.progress_percent);
            const html = `
                <div>
                    <div class="text-sm font-semibold">${goal.name}</div>
                    <div class="mt-4">
                        <div class="flex items-center justify-between text-xs text-slate-400 mb-2">
                            <span>Rp ${goal.saved_amount.toLocaleString('id-ID')}</span>
                            <span class="text-emerald-600 font-semibold">${percent}%</span>
                        </div>
                        <div class="w-full h-2 rounded-full bg-slate-100 overflow-hidden">
                            <div class="h-full bg-emerald-600 rounded-full" style="width: ${percent}%"></div>
                        </div>
                        <div class="flex items-center justify-between text-xs text-slate-400 mt-2">
                            <span></span>
                            <span>Rp ${goal.target_amount.toLocaleString('id-ID')}</span>
                        </div>
                    </div>
                </div>
            `;
            container.insertAdjacentHTML('beforeend', html);
        });
    })
    .catch(err => {
        console.error(err);
        document.getElementById('savingGoalsContainer').innerHTML =
            `<div class="text-sm text-rose-500">Gagal memuat target tabungan</div>`;
    });
});
</script>

@endpush
