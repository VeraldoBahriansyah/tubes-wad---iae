@extends('layouts.app')

@section('content')
@php
    $rupiah = fn($n) => 'Rp' . number_format((float)$n, 0, ',', '.');
@endphp

{{-- HEADER: Judul di Kiri, Tombol di Kanan --}}
<div class="flex flex-col md:flex-row md:items-start md:justify-between mb-8 gap-4">
    <div>
        <div class="text-sm text-slate-400 flex items-center gap-2">
            <i class="ph ph-house"></i>
            <span class="opacity-60">›</span>
            <span class="text-slate-500">Target Tabungan</span>
        </div>
        <h1 class="text-3xl font-bold text-slate-900 mt-2">Target Tabungan</h1>
        <p class="text-sm text-slate-500">Pantau progres impian finansialmu</p>
    </div>

    {{-- Tombol Aksi (Export & Tambah) --}}
    <div class="flex items-center gap-3">
        <a href="{{ route('saving_goals.export.csv') }}"
           class="h-11 px-5 flex items-center justify-center gap-2 bg-white border border-slate-300 text-slate-700 rounded-xl font-semibold hover:bg-slate-50 transition shadow-sm">
            <i class="ph ph-download-simple text-lg"></i>
            <span>Export CSV</span>
        </a>
        
        {{-- Tombol Tambah di Header (Opsional, agar mudah diakses) --}}
        <a href="{{ route('saving_goals.create') }}"
           class="h-11 px-5 flex items-center justify-center gap-2 bg-emerald-700 text-white rounded-xl font-semibold hover:bg-emerald-800 transition shadow-sm">
            <i class="ph ph-plus text-lg"></i>
            <span>Tambah</span>
        </a>
    </div>
</div>

<div class="space-y-6">
    @forelse($goals as $g)
        <a href="{{ route('saving_goals.show', $g) }}"
           class="block bg-[#ffffff] border border-slate-300 rounded-3xl shadow-sm hover:shadow-md transition overflow-hidden group">
            <div class="p-6 flex flex-col sm:flex-row gap-6 items-start">
                
                {{-- Image Thumbnail --}}
                <div class="w-full sm:w-[220px] h-[140px] sm:h-[120px] rounded-2xl overflow-hidden bg-slate-200 shrink-0 relative">
                    @if($g->image_path)
                        <img src="{{ asset('storage/'.$g->image_path) }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500" alt="{{ $g->title }}">
                    @else
                        <div class="w-full h-full flex items-center justify-center text-slate-400 bg-slate-200">
                            <i class="ph ph-image text-3xl"></i>
                        </div>
                    @endif
                </div>

                {{-- Content --}}
                <div class="flex-1 min-w-0 w-full"> 
                    
                    {{-- ✅ HEADER BARIS: Nama | Tipe | Catatan --}}
                    <div class="flex flex-wrap items-center gap-2 mb-1">
                        {{-- 1. Nama Target --}}
                        <div class="text-xl font-bold text-slate-900 truncate">
                            {{ $g->title }}
                        </div>

                        {{-- 2. Badge Tipe --}}
                        <div class="text-xs px-2 py-0.5 rounded-full bg-slate-200 text-slate-600 font-medium">
                            {{ $g->type }}
                        </div>

                        {{-- 3. ✅ CATATAN (Disebelah kanan nama) --}}
                        @if($g->note)
                            <span class="text-slate-400 hidden sm:inline">•</span>
                            <span class="text-sm text-slate-500 truncate max-w-[200px]" title="{{ $g->note }}">
                                {{ $g->note }}
                            </span>
                        @endif
                    </div>

                    {{-- Nominal Besar --}}
                    <div class="mt-1 flex items-baseline gap-2">
                        <div class="text-4xl font-extrabold text-emerald-600">
                            {{ $rupiah($g->target_amount) }}
                        </div>
                        <div class="text-xs sm:text-sm text-slate-500 font-semibold">IDR</div>
                    </div>

                    {{-- Periode Tanggal --}}
                    <div class="mt-3 text-sm text-slate-500 flex items-center gap-2">
                        <i class="ph ph-calendar-blank text-lg text-slate-400"></i>
                            <div class="flex items-center gap-1.5">
                                <span class="font-medium text-slate-700">{{ $g->start_date ? $g->start_date->format('d M Y') : '?' }}</span>
                                <i class="ph ph-arrow-right text-xs text-slate-400"></i>
                            <span class="font-medium text-slate-700">{{ $g->end_date ? $g->end_date->format('d M Y') : '?' }}</span>
                        </div>
                    </div>

                    {{-- Progress Info --}}
                    <div class="mt-5 flex items-center justify-between text-sm text-slate-600 border-t border-slate-200/60 pt-4">
                        <div class="flex flex-col">
                            <span class="text-xs text-slate-400 mb-0.5">Terkumpul</span>
                            <span class="font-bold text-emerald-700">{{ $rupiah($g->saved_amount ?? 0) }}</span>
                        </div>

                        {{-- Persentase Badge --}}
                        <div class="px-3 py-1 rounded-lg bg-emerald-100 text-emerald-700 font-bold text-sm">
                            {{ (int)($g->progress_percent ?? 0) }}%
                        </div>
                    </div>
                </div>
            </div>
            
            {{-- Progress Bar Visual --}}
            <div class="h-1.5 w-full bg-slate-200 mt-0">
                <div class="h-full bg-emerald-500" style="width: {{ $g->progress_percent }}%"></div>
            </div>
        </a>
    @empty
        {{-- State Kosong --}}
        <div class="text-center py-12 text-slate-500 bg-slate-50 rounded-3xl border border-dashed border-slate-300">
            <i class="ph ph-piggy-bank text-4xl mb-3 text-slate-400"></i>
            <p>Belum ada target tabungan.</p>
        </div>
    @endforelse

    {{-- ✅ TOMBOL TAMBAH BAWAH (DIPERBAIKI AGAR TENGAH) --}}
    <a href="{{ route('saving_goals.create') }}"
       class="block bg-white border-2 border-dashed border-slate-300 rounded-3xl hover:border-emerald-500 hover:bg-emerald-50/50 transition group p-4">
        
        {{-- Flex container untuk menengahkan konten secara vertikal & horizontal --}}
        <div class="h-[60px] flex items-center justify-center gap-3 text-slate-400 group-hover:text-emerald-600">
            <div class="w-10 h-10 rounded-full bg-slate-100 group-hover:bg-emerald-100 flex items-center justify-center transition">
                <i class="ph ph-plus text-xl"></i>
            </div>
            <span class="font-semibold text-lg">Tambah Target Baru</span>
        </div>
    </a>
</div>
@endsection