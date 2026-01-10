@extends('layouts.app')

@section('content')
@php
    $rupiah = fn($n) => 'Rp' . number_format((float)$n, 0, ',', '.');
    $safeProgress = min(100, $progress);
@endphp

<div class="mb-6">
    <div class="text-sm text-slate-400 flex items-center gap-2">
        <i class="ph ph-house"></i>
        <span class="opacity-60">›</span>
        <a href="{{ route('saving_goals.index') }}" class="text-slate-500 hover:text-slate-700">Target Tabungan</a>
        <span class="opacity-60">›</span>
        <span class="text-slate-500">Detail Target Tabungan</span>
    </div>

    <div class="flex items-center gap-3 mt-2">
        <a href="{{ route('saving_goals.index') }}" class="text-slate-700 hover:text-slate-900 flex items-center">
            <i class="ph ph-arrow-left text-xl"></i>
        </a>
        <h1 class="text-3xl font-bold text-slate-900">Detail Target Tabungan</h1>
    </div>
</div>

<div class="w-full space-y-6">
    {{-- Main Card --}}
    <div class="bg-[#ffffff] border border-slate-300 rounded-3xl shadow-sm overflow-hidden relative transition-all duration-300 ease-out hover:shadow-lg hover:border-emerald-300">

        {{-- Tombol Edit (Pojok Kanan Atas) --}}
        <a href="{{ route('saving_goals.edit', $goal) }}"
           class="absolute right-6 top-6 text-slate-500 hover:text-slate-800 transition p-2 rounded-full hover:bg-slate-200">
            <i class="ph ph-pencil-simple text-2xl"></i>
        </a>

        <div class="p-6 flex flex-col sm:flex-row gap-6 items-start">
            {{-- Image --}}
            <div class="w-full sm:w-[220px] h-[140px] sm:h-[120px] rounded-2xl overflow-hidden bg-slate-200 shrink-0 relative">
                @if($goal->image_path)
                    <img src="{{ asset('storage/'.$goal->image_path) }}" class="w-full h-full object-cover" alt="">
                @else
                    <div class="w-full h-full flex items-center justify-center text-slate-400">
                        <i class="ph ph-image text-3xl"></i>
                    </div>
                @endif
            </div>

            {{-- Content --}}
            <div class="flex-1 w-full">
                
                {{-- ✅ HEADER BARIS: Nama | Tipe | Catatan --}}
                <div class="flex flex-wrap items-center gap-2 mb-2 pr-10"> {{-- pr-10 agar tidak nabrak tombol edit --}}
                    {{-- 1. Nama --}}
                    <div class="text-xl font-bold text-slate-900">
                        {{ $goal->title }}
                    </div>
                    
                    {{-- 2. Tipe --}}
                    <div class="text-xs px-2 py-0.5 rounded-full bg-slate-200 text-slate-600 font-medium">
                        {{ $goal->type }}
                    </div>

                    {{-- 3. ✅ Catatan (Muncul di sebelah kanan) --}}
                    @if($goal->note)
                        <span class="text-slate-400 hidden sm:inline">•</span>
                        <span class="text-sm text-slate-500">{{ $goal->note }}</span>
                    @endif
                </div>

                <div class="mt-2 flex items-baseline gap-2">
                    <div class="text-4xl font-extrabold text-emerald-600">{{ $rupiah($goal->target_amount) }}</div>
                    <div class="text-sm text-slate-500 font-semibold">IDR</div>
                </div>

                <div class="mt-3 flex items-center gap-6 text-sm text-slate-500 border-t border-dashed border-slate-300 pt-3 w-full">
                
                {{-- Mulai --}}
                <div>
                    <span class="block text-xs text-slate-400 mb-0.5">Tanggal Mulai</span>
                        <div class="flex items-center gap-2 font-medium text-slate-700">
                        <i class="ph ph-calendar-blank"></i>
                        {{ $goal->start_date ? $goal->start_date->format('d M Y') : '-' }}
                    </div>
                </div>

                {{-- Pemisah --}}
                <div class="h-8 w-px bg-slate-300"></div>

                {{-- Selesai --}}
                <div>
                    <span class="block text-xs text-slate-400 mb-0.5">Target Selesai</span>
                        <div class="flex items-center gap-2 font-medium text-slate-700">
                            <i class="ph ph-flag-checkered"></i>
                            {{ $goal->end_date ? $goal->end_date->format('d M Y') : '-' }}
                        </div>
                    </div>
                </div>

                {{-- Progress Bar Info --}}
                <div class="mt-6 grid grid-cols-3 gap-4 text-sm text-slate-600 border-t border-slate-300 pt-4">
                    <div class="flex flex-col">
                        <span class="text-xs text-slate-400">Terkumpul</span>
                        <span class="font-bold text-emerald-700 text-lg">{{ $rupiah($saved) }}</span>
                    </div>

                    <div class="flex flex-col items-center">
                        <span class="text-xs text-slate-400">Progress</span>
                        <span class="font-bold text-slate-800 text-lg">{{ $progress }}%</span>
                    </div>

                    <div class="flex flex-col items-end">
                        <span class="text-xs text-slate-400">Target</span>
                        <span class="font-bold text-slate-700 text-lg">{{ $rupiah($goal->target_amount) }}</span>
                </div>
            </div>
                {{-- Visual Progress Bar --}}
                <div class="h-2 w-full bg-slate-200 rounded-full mt-2 overflow-hidden">
                    <div class="h-full bg-emerald-500 rounded-full transition-all duration-700 ease-out"
                     style="width: {{ $safeProgress }}%"></div>
                </div>
            </div>
        </div>

        {{-- Footer Card: Tombol Tambah Tabungan --}}
        <div class="bg-slate-100 border-t border-slate-300 p-6 flex justify-center">
            {{-- ✅ CLASS DITAMBAHKAN: flex items-center justify-center --}}
            <a href="{{ route('saving_goals.deposits.create', $goal) }}"
               class="h-12 px-8 rounded-full bg-emerald-700 text-white font-bold shadow hover:bg-emerald-800 active:scale-95 transition flex items-center justify-center gap-2">
                <i class="ph ph-plus-circle text-xl"></i>
                <span>Tambah Tabungan</span>
            </a>
        </div>
    </div>

    {{-- History Tabungan (List) --}}
    <div>
        <h3 class="text-lg font-bold text-slate-900 mb-4">Riwayat Tabungan</h3>
        <div class="space-y-4">
            @forelse($goal->deposits as $d)
                <div class="bg-white border border-slate-200 rounded-2xl shadow-sm p-5 flex items-center justify-between transition-all duration-300 hover:shadow-md hover:border-emerald-200 hover:bg-emerald-50/40">

                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-xl bg-emerald-100 text-emerald-600 flex items-center justify-center shrink-0">
                            <i class="ph ph-wallet text-2xl"></i>
                        </div>
                        <div>
                            <div class="font-bold text-slate-900">{{ $d->date->format('d M Y') }}</div>
                            <div class="text-sm text-slate-500">
                                {{ $d->method }} 
                                @if($d->note) <span class="text-slate-300 mx-1">|</span> {{ $d->note }} @endif
                            </div>
                        </div>
                    </div>
                    <div class="text-xl font-bold text-emerald-600">
                        + {{ $rupiah($d->amount) }}
                    </div>
                </div>
            @empty
                <div class="text-center py-12 bg-slate-50 rounded-2xl border border-dashed border-slate-300">
                    <i class="ph ph-piggy-bank text-4xl text-emerald-300 mb-3"></i>
                    <p class="text-slate-600 font-semibold">Belum ada tabungan masuk</p>
                    <p class="text-sm text-slate-400 mt-1">Yuk mulai menabung untuk mencapai targetmu 🎯</p>

                    <a href="{{ route('saving_goals.deposits.create', $goal) }}"
                        class="inline-flex items-center gap-2 mt-4 px-5 py-2.5 rounded-full bg-emerald-600 text-white font-semibold hover:bg-emerald-700 transition">
                        <i class="ph ph-plus-circle"></i>
                         Mulai Menabung
                    </a>
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection