@extends('layouts.app')

@section('content')
@php
    $rupiah = fn($n) => 'Rp' . number_format((float)$n, 0, ',', '.');
@endphp

<div class="mb-6">
    <div class="text-sm text-slate-400 flex items-center gap-2">
        <i class="ph ph-house"></i>
        <span class="opacity-60">›</span>
        <span class="text-slate-500">Target Tabungan</span>
    </div>
    <h1 class="text-3xl font-bold text-slate-900 mt-2">Tambah Target Tabungan</h1>
    <p class="text-sm text-slate-500">Tambah target tabungan kamu</p>

    <a href="{{ route('saving_goals.export.csv') }}"
    class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">
    Export CSV
    </a>

</div>

<div class="space-y-6">
    @foreach($goals as $g)
        <a href="{{ route('saving_goals.show', $g) }}"
           class="block bg-[#F3F4F6] border border-slate-300 rounded-3xl shadow-sm hover:shadow transition overflow-hidden">
            <div class="p-6 flex gap-6 items-start">
                {{-- Image --}}
                <div class="w-[220px] h-[120px] rounded-2xl overflow-hidden bg-slate-200 shrink-0">
                    @if($g->image_path)
                        <img src="{{ asset('storage/'.$g->image_path) }}" class="w-full h-full object-cover" alt="">
                    @else
                        <div class="w-full h-full flex items-center justify-center text-slate-400">
                            <i class="ph ph-image text-3xl"></i>
                        </div>
                    @endif
                </div>

                {{-- Content --}}
                <div class="flex-1">
                    <div class="flex items-baseline gap-2">
                        <div class="text-xl font-bold text-slate-900">{{ $g->title }}</div>
                        <div class="text-slate-400 font-medium">{{ $g->type }}</div>
                    </div>

                    <div class="mt-2 flex items-baseline gap-2">
                        <div class="text-4xl font-extrabold text-emerald-600">
                            {{ $rupiah($g->target_amount) }}
                        </div>
                        <div class="text-sm text-slate-500 font-semibold">IDR</div>
                    </div>

                    <div class="mt-2 text-sm text-slate-500">
                        Tanggal Mulai:
                        <span class="font-medium">
                            {{ $g->start_date ? $g->start_date->format('d/m/Y') : '-' }}
                        </span>
                    </div>

                    <div class="mt-6 flex items-center justify-between text-sm text-slate-600">
                        <div>{{ $rupiah($g->saved_amount ?? 0) }}</div>
                        <div class="font-semibold">{{ (int)($g->progress_percent ?? 0) }}%</div>
                        <div>{{ $rupiah($g->target_amount) }}</div>
                    </div>
                </div>
            </div>
        </a>
    @endforeach

    {{-- tombol plus (selalu ada) --}}
    <a href="{{ route('saving_goals.create') }}"
       class="block bg-[#F3F4F6] border border-slate-300 rounded-3xl shadow-sm hover:shadow transition">
        <div class="h-[72px] flex items-center justify-center text-slate-500">
            <i class="ph ph-plus text-2xl"></i>
        </div>
    </a>
</div>
@endsection
