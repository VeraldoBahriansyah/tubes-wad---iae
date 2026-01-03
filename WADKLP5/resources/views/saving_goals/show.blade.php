@extends('layouts.app')

@section('content')
@php
    $rupiah = fn($n) => 'Rp' . number_format((float)$n, 0, ',', '.');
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
        <a href="{{ route('saving_goals.index') }}" class="text-slate-700 hover:text-slate-900">
            <i class="ph ph-arrow-left text-xl"></i>
        </a>
        <h1 class="text-3xl font-bold text-slate-900">Detail Target Tabungan</h1>
    </div>
</div>

<div class="max-w-5xl space-y-6">
    <div class="bg-[#F3F4F6] border border-slate-300 rounded-3xl shadow-sm overflow-hidden relative">
        <a href="{{ route('saving_goals.edit', $goal) }}"
           class="absolute right-6 top-6 text-slate-800 hover:text-slate-950">
            <i class="ph ph-pencil-simple text-2xl"></i>
        </a>

        <div class="p-6 flex gap-6 items-start">
            <div class="w-[220px] h-[120px] rounded-2xl overflow-hidden bg-slate-200 shrink-0">
                @if($goal->image_path)
                    <img src="{{ asset('storage/'.$goal->image_path) }}" class="w-full h-full object-cover" alt="">
                @else
                    <div class="w-full h-full flex items-center justify-center text-slate-400">
                        <i class="ph ph-image text-3xl"></i>
                    </div>
                @endif
            </div>

            <div class="flex-1">
                <div class="flex items-baseline gap-2">
                    <div class="text-xl font-bold text-slate-900">{{ $goal->title }}</div>
                    <div class="text-slate-400 font-medium">{{ $goal->type }}</div>
                </div>

                <div class="mt-2 flex items-baseline gap-2">
                    <div class="text-4xl font-extrabold text-emerald-600">{{ $rupiah($goal->target_amount) }}</div>
                    <div class="text-sm text-slate-500 font-semibold">IDR</div>
                </div>

                <div class="mt-2 text-sm text-slate-500">
                    Tanggal Mulai: <span class="font-medium">{{ $goal->start_date ? $goal->start_date->format('d/m/Y') : '-' }}</span>
                </div>

                <div class="mt-6 flex items-center justify-between text-sm text-slate-600">
                    <div>{{ $rupiah($saved) }}</div>
                    <div class="font-semibold">{{ $progress }}%</div>
                    <div>{{ $rupiah($goal->target_amount) }}</div>
                </div>
            </div>
        </div>

        <div class="border-t border-slate-300 p-6 flex justify-center">
            <a href="{{ route('saving_goals.deposits.create', $goal) }}"
               class="h-11 px-8 rounded-full bg-emerald-700 text-white font-bold shadow hover:bg-emerald-800">
                Tambah Tabungan
            </a>
        </div>
    </div>

    {{-- List tabungan --}}
    <div class="space-y-4">
        @forelse($goal->deposits as $d)
            <div class="bg-emerald-700 rounded-2xl shadow text-white px-6 py-5 flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-xl bg-white/15 flex items-center justify-center">
                        <i class="ph ph-wallet text-2xl"></i>
                    </div>
                    <div class="font-semibold">{{ $d->date->format('d/m/Y') }}</div>
                </div>
                <div class="text-2xl font-extrabold">{{ $rupiah($d->amount) }}</div>
            </div>
        @empty
            <div class="text-slate-500">Belum ada tabungan masuk.</div>
        @endforelse
    </div>
</div>
@endsection
