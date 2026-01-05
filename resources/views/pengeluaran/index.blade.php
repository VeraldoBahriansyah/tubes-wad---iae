@extends('layouts.app')

@section('content')
@php
    function rupiah($n){ return 'Rp ' . number_format((float)$n, 0, ',', '.'); }
@endphp

<div class="flex items-start justify-between mb-6">
    <div>
        <div class="text-sm text-slate-400 flex items-center gap-2">
            <span class="opacity-70">⌂</span>
            <span class="opacity-60">›</span>
            <span class="text-slate-500">Pengeluaran</span>
        </div>
        <h1 class="text-3xl font-bold text-slate-900 mt-2">Pengeluaran</h1>
        <p class="text-sm text-slate-500">Ringkasan dan pencatatan pengeluaran</p>
    </div>

    <a href="{{ route('pengeluaran.create') }}"
       class="inline-flex items-center gap-2 h-11 px-5 rounded-xl bg-emerald-700 text-white font-semibold hover:bg-emerald-800 shadow">
        <span class="text-lg leading-none">+</span> Tambah Pengeluaran
    </a>
</div>

{{-- Summary Cards --}}
<div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
    <div class="bg-white border border-slate-100 rounded-2xl p-5 shadow-sm">
        <div class="text-xs text-slate-400 tracking-wide uppercase">Total Pengeluaran</div>
        <div class="mt-2 text-2xl font-bold text-slate-900">{{ rupiah($totalBulanIni) }}</div>
        <div class="text-sm text-slate-500 mt-1">{{ $jumlahTransaksi }} Transaksi bulan ini</div>
    </div>

    <div class="bg-white border border-slate-100 rounded-2xl p-5 shadow-sm">
        <div class="text-xs text-slate-400 tracking-wide uppercase">Rata-rata Harian</div>
        <div class="mt-2 text-2xl font-bold text-slate-900">{{ rupiah($rataHarian) }}</div>
        <div class="text-sm text-slate-500 mt-1">Per hari bulan ini</div>
    </div>

    <div class="bg-white border border-slate-100 rounded-2xl p-5 shadow-sm">
        <div class="text-xs text-slate-400 tracking-wide uppercase">Kategori Tertinggi</div>
        <div class="mt-2 text-2xl font-bold text-slate-900">{{ $kategoriTertinggi }}</div>
        <div class="text-sm text-slate-500 mt-1">Per hari bulan ini</div>
    </div>
</div>

{{-- FILTER BAR (disamakan dengan pemasukan) --}}
<form method="GET" action="{{ route('pengeluaran.index') }}"
      class="bg-white rounded-2xl border border-slate-100 shadow-sm p-4 mb-6">
    <div class="grid grid-cols-12 gap-3 items-center">
        {{-- Search --}}
        <div class="col-span-6">
            <input type="text"
                   name="q"
                   value="{{ request('q') }}"
                   placeholder="Cari pengeluaran..."
                   class="w-full h-11 rounded-xl border border-slate-200 bg-[#F6F8FB] px-4 text-sm outline-none focus:ring-2 focus:ring-emerald-200" />
        </div>

        {{-- Filter kategori --}}
        <div class="col-span-2">
            <select name="kategori"
                    class="w-full h-11 rounded-xl border border-slate-200 bg-[#F6F8FB] px-4 text-sm outline-none focus:ring-2 focus:ring-emerald-200">
                <option value="all">Semua Kategori</option>
                @foreach ($kategoriList as $kat)
                    <option value="{{ $kat }}" @selected(request('kategori') === $kat)>
                        {{ $kat }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Filter akun --}}
        <div class="col-span-2">
            <select name="akun"
                    class="w-full h-11 rounded-xl border border-slate-200 bg-[#F6F8FB] px-4 text-sm outline-none focus:ring-2 focus:ring-emerald-200">
                <option value="all">Semua Akun</option>
                @foreach ($akunList as $akun)
                    <option value="{{ $akun->id }}" @selected((string)request('akun') === (string)$akun->id)>
                        {{ $akun->name }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Tombol PDF --}}
        <div class="col-span-1">
            <a href="{{ route('pengeluaran.export.pdf', request()->query()) }}"
               class="w-full h-11 rounded-xl bg-white border border-slate-200 text-sm font-medium hover:bg-slate-50 flex items-center justify-center">
                PDF
            </a>
        </div>

        {{-- Tombol Excel --}}
        <div class="col-span-1">
            <a href="{{ route('pengeluaran.export.excel', request()->query()) }}"
               class="w-full h-11 rounded-xl bg-white border border-slate-200 text-sm font-medium hover:bg-slate-50 flex items-center justify-center">
                Excel
            </a>
        </div>
    </div>
</form>

{{-- Table --}}
<div class="bg-white border border-slate-100 rounded-2xl shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead class="bg-[#EEF2F6] text-slate-600">
                <tr>
                    <th class="text-left px-6 py-4 font-semibold">Kategori</th>
                    <th class="text-left px-6 py-4 font-semibold">Catatan</th>
                    <th class="text-left px-6 py-4 font-semibold">Akun</th>
                    <th class="text-left px-6 py-4 font-semibold">Metode</th>
                    <th class="text-right px-6 py-4 font-semibold">Nominal</th>
                    <th class="text-center px-6 py-4 font-semibold">Aksi</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-slate-100">
                @forelse($grouped as $date => $rows)
                    <tr class="bg-[#F6F8FB]">
                        <td colspan="6" class="px-6 py-3 text-slate-700 font-semibold">
                            {{ \Illuminate\Support\Carbon::parse($date)->translatedFormat('d F Y') }}
                        </td>
                    </tr>

                    @foreach($rows as $r)
                        <tr>
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center px-3 py-1 rounded-full bg-rose-50 text-rose-700 font-semibold border border-rose-100">
                                    {{ $r->kategori }}
                                </span>
                            </td>

                            <td class="px-6 py-4 text-slate-700">
                                {{ $r->catatan ?: '-' }}
                            </td>

                            <td class="px-6 py-4 text-slate-700">
                                {{ $r->account?->name ?? '-' }}
                            </td>

                            <td class="px-6 py-4 text-slate-700">
                                {{ $r->metode }}
                            </td>

                            <td class="px-6 py-4 text-right font-bold text-rose-600">
                                -{{ rupiah($r->nominal) }}
                            </td>

                            <td class="px-6 py-4">
                                <div class="flex items-center justify-center gap-4">
                                    {{-- Detail --}}
                                    <a href="{{ route('pengeluaran.show', $r) }}"
                                       class="text-slate-500 hover:text-slate-900"
                                       title="Detail">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                                             viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                    </a>

                                    {{-- Edit --}}
                                    <a href="{{ route('pengeluaran.edit', $r) }}"
                                       class="text-slate-500 hover:text-slate-900"
                                       title="Edit">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                                             viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z" />
                                        </svg>
                                    </a>

                                    {{-- Hapus --}}
                                    <form method="POST" action="{{ route('pengeluaran.destroy', $r) }}"
                                          onsubmit="return confirm('Hapus pengeluaran ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-slate-500 hover:text-rose-600" title="Hapus">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                                                 viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                      d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M9 7h6m2 0H7m3-3h4a1 1 0 011 1v1H9V5a1 1 0 011-1z" />
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach

                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-10 text-center text-slate-500">
                            Belum ada data pengeluaran.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
