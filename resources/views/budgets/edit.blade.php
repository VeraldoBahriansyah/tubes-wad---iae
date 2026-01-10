@extends('layouts.app')
@section('title', 'Edit Anggaran')

@section('content')
<div class="flex items-start justify-between mb-6">
  <div>
    <div class="text-sm text-gray-400 flex items-center gap-2">
      <i class="ph ph-house"></i>
      <span class="opacity-60">›</span>
      <span class="text-gray-500">Anggaran</span>
      <span class="opacity-60">›</span>
      <span class="text-gray-500">Edit</span>
    </div>
    <h1 class="text-3xl font-bold text-gray-900 mt-2">Edit Anggaran</h1>
  </div>
</div>

<div class="max-w-5xl">
  <div class="bg-white border border-gray-300 rounded-2xl p-10 shadow-sm">
    <h2 class="text-2xl font-bold text-gray-900 mb-8">Perbarui Data Anggaran</h2>

    {{-- Perhatikan action route update dan method PUT --}}
    <form method="POST" action="{{ route('budgets.update', $budget->id) }}" class="space-y-8">
      @csrf
      @method('PUT')

      <div>
        <div class="text-sm font-semibold text-gray-900 mb-2">Kategori</div>
        <select name="category"
          class="w-full h-12 rounded-xl border border-gray-300 bg-white px-4 outline-none">
          @foreach($categories as $cat)
            <option value="{{ $cat }}" @selected(old('category', $budget->category) === $cat)>{{ $cat }}</option>
          @endforeach
        </select>
        @error('category') <div class="text-sm text-red-600 mt-2">{{ $message }}</div> @enderror
      </div>

      <div>
        <div class="text-sm font-semibold text-gray-900 mb-2">Jumlah Anggaran</div>
        <div class="relative">
          <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-500">Rp</span>
          {{-- Value diambil dari $budget->amount --}}
          <input type="number" name="amount" value="{{ old('amount', $budget->amount) }}"
            class="w-full h-12 rounded-xl border border-gray-300 bg-white pl-12 pr-4 outline-none"
            placeholder="1.500.000" min="1">
        </div>
        @error('amount') <div class="text-sm text-red-600 mt-2">{{ $message }}</div> @enderror
      </div>

      <div>
        <div class="text-sm font-semibold text-gray-900 mb-2">Periode</div>
        <div class="relative">
          {{-- Value diambil dari $ym yang diproses di controller --}}
          <input type="month" name="period" value="{{ old('period', $ym) }}"
            class="w-full h-12 rounded-xl border border-gray-300 bg-white px-4 pr-12 outline-none">
          <i class="ph ph-calendar absolute right-4 top-1/2 -translate-y-1/2 text-gray-600 text-xl"></i>
        </div>
        @error('period') <div class="text-sm text-red-600 mt-2">{{ $message }}</div> @enderror
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
        <button type="submit"
          class="h-14 rounded-2xl bg-emerald-600 text-white text-lg font-bold hover:bg-emerald-700 shadow">
          Perbarui
        </button>

        <a href="{{ route('budgets.index', ['period' => $ym]) }}"
          class="h-14 rounded-2xl bg-white border border-gray-300 text-lg font-bold flex items-center justify-center hover:bg-gray-50">
          Batal
        </a>
      </div>
    </form>
  </div>
</div>
@endsection