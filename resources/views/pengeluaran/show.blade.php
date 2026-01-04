@extends('layouts.app')

@section('content')
@php
    function rupiah($n){ return 'Rp ' . number_format((float)$n, 0, ',', '.'); }
@endphp

<div class="flex items-start justify-between mb-6">
    <div>
        <div class="text-sm text-gray-400 flex items-center gap-2">
            <i class="ph ph-house"></i>
            <span class="opacity-60">›</span>
            <span class="text-gray-500">Pengeluaran</span>
            <span class="opacity-60">›</span>
            <span class="text-gray-900 font-semibold">Detail</span>
        </div>
        <h1 class="text-3xl font-bold text-gray-900 mt-2">Detail Pengeluaran</h1>
        <p class="text-sm text-gray-500">Melihat detail pengeluaran</p>
    </div>
</div>

<div class="flex justify-center">
    <div class="w-full max-w-[720px] bg-white border border-gray-200 rounded-2xl shadow-sm overflow-hidden">
        <div class="px-6 py-6 border-b border-gray-100 text-center">
            <div class="text-xs text-gray-400 tracking-wide">NOMINAL PENGELUARAN</div>
            <div class="mt-2 text-3xl font-bold text-rose-600">
                {{ rupiah($pengeluaran->nominal) }}
            </div>

            <div class="mt-3 flex items-center justify-center gap-2">
                <span class="px-3 py-1 rounded-full bg-gray-100 text-gray-700 font-semibold text-sm">
                    {{ $pengeluaran->kategori }}
                </span>
                <span class="px-3 py-1 rounded-full {{ $pengeluaranWajar ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700' }} font-semibold text-sm">
                    {{ $pengeluaranWajar ? 'Pengeluaran Wajar' : 'Di atas pola normal' }}
                </span>
            </div>
        </div>

        <div class="p-6 space-y-5">
            <div>
                <div class="text-sm font-semibold text-gray-700 mb-2">Detail Transaksi</div>
                <div class="grid grid-cols-3 gap-4">
                    <div>
                        <div class="text-xs text-gray-400 uppercase">Tanggal</div>
                        <div class="font-semibold text-gray-900">
                            {{ $pengeluaran->tanggal->translatedFormat('d F Y') }}
                        </div>
                    </div>
                    <div>
                        <div class="text-xs text-gray-400 uppercase">Akun</div>
                        <div class="font-semibold text-gray-900">
                            {{ $pengeluaran->account?->name ?? '-' }}
                        </div>
                    </div>
                    <div>
                        <div class="text-xs text-gray-400 uppercase">Metode</div>
                        <div class="font-semibold text-gray-900">
                            {{ $pengeluaran->metode }}
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-gray-50 border border-gray-200 rounded-xl p-4">
                <div class="text-sm font-semibold text-gray-700 mb-2">Insight</div>
                <div class="text-gray-700">
                    {{ $pengeluaranWajar ? 'Sesuai dengan pola pengeluaran normal' : 'Pengeluaran di atas pola normal' }}
                </div>
                <div class="text-gray-700 mt-2">
                    Total {{ $pengeluaran->kategori }} bulan ini : <span class="font-bold">{{ rupiah($totalKategoriBulanIni) }}</span>
                </div>
                {{-- Placeholder Anggaran --}}
                <div class="text-xs text-gray-400 mt-3">
                    Anggaran (placeholder): nanti di sini muncul “Sisa Anggaran” dari modul Anggaran
                </div>
            </div>

            <div>
                <div class="text-sm font-semibold text-gray-700 mb-1">Catatan</div>
                <div class="text-gray-800">
                    {{ $pengeluaran->catatan ?: '-' }}
                </div>
            </div>

            <div class="text-sm text-gray-500">
                Dibuat : {{ $pengeluaran->created_at->translatedFormat('d F Y') }} pukul {{ $pengeluaran->created_at->format('H:i') }}
            </div>

            <div class="flex gap-3">
                <a href="{{ route('pengeluaran.edit', $pengeluaran) }}"
                   class="h-11 px-6 rounded-xl bg-gray-100 border border-gray-200 text-gray-800 font-semibold hover:bg-gray-50 inline-flex items-center gap-2">
                    <i class="ph ph-pencil-simple"></i> Edit
                </a>

                <form method="POST" action="{{ route('pengeluaran.destroy', $pengeluaran) }}"
                      onsubmit="return confirm('Hapus pengeluaran ini?')">
                    @csrf
                    @method('DELETE')
                    <button class="h-11 px-6 rounded-xl bg-white border border-gray-200 text-gray-800 font-semibold hover:bg-gray-50 inline-flex items-center gap-2">
                        <i class="ph ph-trash"></i> Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
