@extends('layouts.app')
@section('title', 'Anggaran')

@section('content')
@php
  $fmt = $rupiah; // closure dari controller
@endphp

<div class="flex items-start justify-between mb-6">
  <div>
    <div class="text-sm text-gray-400 flex items-center gap-2">
      <i class="ph ph-house"></i>
      <span class="opacity-60">›</span>
      <span class="text-gray-500">Anggaran</span>
    </div>
    <h1 class="text-3xl font-bold text-gray-900 mt-2">Manajemen Anggaran</h1>
    <p class="text-sm text-gray-500">Pantau dan kelola anggaran keuangan Anda</p>
  </div>

  <div class="flex items-center gap-4">
    <button type="button"
      class="inline-flex items-center gap-2 h-11 px-6 rounded-xl bg-white border border-gray-300 font-semibold hover:bg-gray-50">
      <i class="ph ph-download-simple"></i> Export Laporan
    </button>

    <a href="{{ route('budgets.create', ['period' => $ym]) }}"
      class="inline-flex items-center gap-2 h-11 px-6 rounded-xl bg-emerald-700 text-white font-semibold hover:bg-emerald-800 shadow">
      <i class="ph ph-plus-circle"></i> Tambah Anggaran
    </a>
  </div>
</div>

{{-- Filter Periode --}}
<form method="GET" class="mb-6">
  <div class="text-sm font-semibold text-gray-800 mb-2">Filter Periode</div>
  <div class="inline-flex items-center gap-2">
    <select name="period"
      class="h-11 rounded-xl border border-gray-300 bg-white px-4 text-sm outline-none">
      @foreach($periodOptions as $opt)
        @php $label = \Illuminate\Support\Carbon::createFromFormat('Y-m', $opt)->translatedFormat('F Y'); @endphp
        <option value="{{ $opt }}" @selected($opt === $ym)>{{ $label }}</option>
      @endforeach
    </select>
    <button class="h-11 px-5 rounded-xl bg-emerald-600 border border-emerald-800 font-semibold hover:bg-emerald-200 text-white">
      Terapkan
    </button>
  </div>
</form>

{{-- Summary Cards --}}
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8 max-w-5xl">
  <div class="bg-white border border-gray-300 rounded-2xl p-6 shadow-sm">
    <div class="text-xs text-gray-400 tracking-wide uppercase">TOTAL ANGGARAN</div>
    <div class="mt-3 text-xl font-semibold text-gray-900">{{ $fmt($totalBudget) }}</div>
  </div>

  <div class="bg-white border border-gray-300 rounded-2xl p-6 shadow-sm">
    <div class="text-xs text-gray-400 tracking-wide uppercase">TOTAL REALISASI</div>
    <div class="mt-3 text-xl font-semibold text-gray-900">{{ $fmt($totalSpent) }}</div>
  </div>

  <div class="bg-white border border-gray-300 rounded-2xl p-6 shadow-sm">
    <div class="text-xs text-gray-400 tracking-wide uppercase">Persentase Terpakai</div>
    <div class="mt-3 text-xl font-semibold text-gray-900">{{ $totalPct }}%</div>
  </div>
</div>

{{-- Budget Cards --}}
<div class="max-w-5xl space-y-6">
  @forelse($cards as $c)
    <div class="bg-white border border-gray-300 rounded-2xl p-6 shadow-sm relative">
      {{-- ACTION BUTTONS (Edit & Delete) --}}
<div class="absolute right-5 top-5 flex items-center gap-2">
  {{-- Tombol Edit --}}
  <a href="{{ route('budgets.edit', $c->id) }}"
     class="text-blue-500 hover:text-blue-600 transition"
     title="Edit">
    <i class="ph ph-pencil-simple text-xl"></i>
  </a>

  {{-- Tombol Hapus (Yang sudah ada sebelumnya) --}}
  <button type="button"
    class="text-red-500 hover:text-red-600 transition"
    onclick="openDeleteModal({{ $c->id }}, @js($c->category))"
    title="Hapus">
    <i class="ph ph-trash text-xl"></i>
  </button>
</div>

      <div class="font-semibold text-gray-900">{{ $c->category }}</div>
      <div class="text-xs text-gray-400 mt-1">Periode : {{ $periodLabel }}</div>

      <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 mt-5">
        <div>
          <div class="text-xs text-gray-400">Anggaran</div>
          <div class="font-semibold text-gray-900 mt-1">{{ $fmt($c->amount) }}</div>
        </div>

        <div class="sm:text-right">
          <div class="text-xs text-gray-400">Realisasi</div>
          <div class="font-semibold text-gray-900 mt-1">{{ $fmt($c->spent) }}</div>
        </div>
      </div>

      <div class="mt-6 text-xs text-gray-500 flex items-center justify-between">
        <span>Terpakai</span>
        <span class="font-semibold text-gray-700">{{ $c->percent }}%</span>
      </div>

      {{-- progress --}}
      <div class="mt-2 h-3 rounded-full bg-gray-200 overflow-hidden">
        @php $w = min(100, max(0, $c->percent)); @endphp
        <div class="h-full {{ $c->barClass }}" style="width: {{ $w }}%"></div>
      </div>

      {{-- chips --}}
      <div class="mt-4 flex items-center gap-3">
        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold {{ $c->chipClass }}">
          {{ $c->statusText }}
        </span>

        @php
          $sisaText = $c->remaining >= 0
            ? 'Sisa: '.$fmt($c->remaining)
            : 'Sisa: -'.$fmt(abs($c->remaining));
        @endphp

        <span class="text-sm text-gray-500">{{ $sisaText }}</span>
      </div>
    </div>
  @empty
    <div class="text-gray-500">Belum ada anggaran untuk periode ini.</div>
  @endforelse
</div>

{{-- MODAL HAPUS --}}
<div id="deleteModal" class="fixed inset-0 hidden items-center justify-center z-50">
  <div class="absolute inset-0 bg-black/60" onclick="closeDeleteModal()"></div>

  <div class="relative bg-white w-[520px] max-w-[92vw] rounded-2xl shadow-xl p-6">
    <div class="text-xl font-bold text-gray-900">Hapus Anggaran ?</div>
    <div class="text-sm text-gray-500 mt-2">
      Anggaran <span id="modalCat" class="font-semibold text-gray-700">-</span> sebesar akan di hapus permanen
    </div>

    <div class="mt-6 flex items-center justify-end gap-3">
      <button class="h-10 px-5 rounded-xl bg-white border border-gray-300 font-semibold"
        onclick="closeDeleteModal()">
        Batal
      </button>

      <form id="deleteForm" method="POST" action="">
        @csrf
        @method('DELETE')
        <button class="h-10 px-5 rounded-xl bg-red-600 text-white font-semibold hover:bg-red-700">
          Hapus
        </button>
      </form>
    </div>
  </div>
</div>

@push('scripts')
<script>
  function openDeleteModal(id, category){
    document.getElementById('modalCat').textContent = category;
    const form = document.getElementById('deleteForm');
    form.action = `{{ url('/anggaran') }}/${id}`;
    const modal = document.getElementById('deleteModal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
  }

  function closeDeleteModal(){
    const modal = document.getElementById('deleteModal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
  }
</script>
@endpush
@endsection
