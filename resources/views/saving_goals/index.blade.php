@extends('layouts.app')

@section('content')
@php
    $rupiah = fn($n) => 'Rp' . number_format((float)$n, 0, ',', '.');
@endphp

{{-- Header dengan Flexbox agar Export ada di kanan --}}
<div class="mb-6 flex flex-col md:flex-row md:items-end justify-between gap-4">
    <div>
        <div class="text-sm text-slate-400 flex items-center gap-2">
            <i class="ph ph-house"></i>
            <span class="opacity-60">›</span>
            <span class="text-slate-500">Target Tabungan</span>
        </div>
        <h1 class="text-3xl font-bold text-slate-900 mt-2">Target Tabungan</h1>
        <p class="text-sm text-slate-500">Pantau progress tabungan impianmu</p>
    </div>

    {{-- Tombol Export di Kanan --}}
    <div>
        <a href="{{ route('saving_goals.export.csv') }}"
           class="inline-flex items-center gap-2 px-5 py-2.5 bg-emerald-700 text-white font-medium rounded-xl hover:bg-emerald-800 transition shadow-sm">
            <i class="ph ph-download-simple text-lg"></i>
            Export CSV
        </a>
    </div>
</div>

<div class="space-y-6">
    @foreach($goals as $g)
        <a href="{{ route('saving_goals.show', $g) }}"
           class="block bg-[#F3F4F6] border border-slate-300 rounded-3xl shadow-sm hover:shadow-md transition overflow-hidden group">
            <div class="p-6 flex flex-col sm:flex-row gap-6 items-start">
                {{-- Image --}}
                <div class="w-full sm:w-[220px] h-[120px] rounded-2xl overflow-hidden bg-slate-200 shrink-0 relative">
                    @if($g->image_path)
                        <img src="{{ asset('storage/'.$g->image_path) }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500" alt="">
                    @else
                        <div class="w-full h-full flex items-center justify-center text-slate-400">
                            <i class="ph ph-image text-3xl"></i>
                        </div>
                    @endif
                </div>

                {{-- Content --}}
                <div class="flex-1 w-full">
                    <div class="flex items-baseline gap-2">
                        <div class="text-xl font-bold text-slate-900">{{ $g->title }}</div>
                        <div class="text-slate-400 font-medium text-sm">{{ $g->type }}</div>
                    </div>

                    <div class="mt-2 flex items-baseline gap-2">
                        <div class="text-3xl sm:text-4xl font-extrabold text-emerald-600">
                            {{ $rupiah($g->target_amount) }}
                        </div>
                        <div class="text-xs sm:text-sm text-slate-500 font-semibold">IDR</div>
                    </div>

                    <div class="mt-2 text-sm text-slate-500 flex gap-4">
                        <span>
                            Mulai: <span class="font-medium text-slate-700">{{ $g->start_date ? $g->start_date->format('d M Y') : '-' }}</span>
                        </span>
                    </div>

                    {{-- Progress Bar Simple --}}
                    <div class="mt-5 w-full bg-slate-200 h-2.5 rounded-full overflow-hidden">
                        <div class="bg-emerald-500 h-full rounded-full" style="width: {{ $g->progress_percent }}%"></div>
                    </div>

                    <div class="mt-2 flex items-center justify-between text-sm text-slate-600">
                        <div class="font-medium text-emerald-700">{{ $rupiah($g->saved_amount ?? 0) }}</div>
                        <div class="font-bold text-slate-800">{{ (int)($g->progress_percent ?? 0) }}%</div>
                    </div>
                </div>
            </div>
        </a>
    @endforeach

    {{-- Tombol Tambah Baru --}}
    <a href="{{ route('saving_goals.create') }}"
       class="block border-2 border-dashed border-slate-300 rounded-3xl hover:border-emerald-500 hover:bg-emerald-50/50 transition group">
        <div class="h-[72px] flex items-center justify-center text-slate-400 group-hover:text-emerald-600 gap-2">
            <i class="ph ph-plus-circle text-2xl"></i>
            <span class="font-medium">Buat Target Baru</span>
        </div>
    </a>
</div>
@endsection