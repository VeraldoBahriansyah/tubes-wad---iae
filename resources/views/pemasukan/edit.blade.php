@extends('layouts.app')
@section('title', 'Edit Pemasukan')

@section('content')
<div class="mb-6">
    <div class="text-sm text-slate-400 flex items-center gap-2">
        <i class="ph ph-house"></i>
        <i class="ph ph-caret-right"></i>
        <span class="text-slate-500">Pemasukan</span>
        <i class="ph ph-caret-right"></i>
        <span class="text-slate-500">Edit</span>
    </div>
    <h1 class="text-3xl font-bold text-slate-900 mt-2">Edit Pemasukan</h1>
    <p class="text-sm text-slate-500">Perbarui data pemasukan kamu</p>
</div>

<form method="POST" action="{{ route('pemasukan.update', $pemasukan->id) }}" class="max-w-5xl">
    @csrf
    @method('PUT')

    <div class="bg-white border border-slate-200 rounded-[28px] overflow-hidden shadow-sm">
        <div class="px-8 py-6 border-b border-slate-200">
            <div class="text-2xl font-bold text-slate-900">Form Pemasukan</div>
        </div>

        <div class="px-8 py-7 space-y-6">
            {{-- Akun --}}
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Akun Keuangan</label>
                <select name="account_id"
                        class="w-full h-[52px] rounded-2xl border border-slate-300 bg-white px-4 outline-none">
                    @foreach($akunList as $acc)
                        <option value="{{ $acc->id }}"
                            {{ (int)old('account_id', $pemasukan->account_id) === (int)$acc->id ? 'selected' : '' }}>
                            {{ $acc->name }}
                        </option>
                    @endforeach
                </select>
                @error('account_id') <div class="text-sm text-rose-600 mt-2">{{ $message }}</div> @enderror
            </div>

            {{-- Kategori --}}
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Kategori</label>
                <select name="kategori"
                        class="w-full h-[52px] rounded-2xl border border-slate-300 bg-white px-4 outline-none">
                    @foreach($kategoriList as $k)
                        <option value="{{ $k }}" {{ old('kategori', $pemasukan->kategori) === $k ? 'selected' : '' }}>
                            {{ $k }}
                        </option>
                    @endforeach
                </select>
                @error('kategori') <div class="text-sm text-rose-600 mt-2">{{ $message }}</div> @enderror
            </div>

            {{-- Metode --}}
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Metode</label>
                <select name="metode"
                        class="w-full h-[52px] rounded-2xl border border-slate-300 bg-white px-4 outline-none">
                    @foreach($metodeList as $m)
                        <option value="{{ $m }}" {{ old('metode', $pemasukan->metode) === $m ? 'selected' : '' }}>
                            {{ $m }}
                        </option>
                    @endforeach
                </select>
                @error('metode') <div class="text-sm text-rose-600 mt-2">{{ $message }}</div> @enderror
            </div>

            {{-- Tanggal --}}
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Tanggal</label>
                <input type="date" name="tanggal"
                       value="{{ old('tanggal', optional($pemasukan->tanggal)->format('Y-m-d')) }}"
                       class="w-full h-[52px] rounded-2xl border border-slate-300 bg-white px-4 outline-none"/>
                @error('tanggal') <div class="text-sm text-rose-600 mt-2">{{ $message }}</div> @enderror
            </div>

            {{-- Nominal --}}
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Nominal</label>
                <input type="number" name="nominal"
                       value="{{ old('nominal', $pemasukan->nominal) }}"
                       class="w-full h-[52px] rounded-2xl border border-slate-300 bg-white px-4 outline-none"
                       placeholder="Masukkan nominal"/>
                @error('nominal') <div class="text-sm text-rose-600 mt-2">{{ $message }}</div> @enderror
            </div>

            {{-- Catatan --}}
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Catatan (opsional)</label>
                <textarea name="catatan" rows="4"
                          class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 outline-none"
                          placeholder="Tulis catatan...">{{ old('catatan', $pemasukan->catatan) }}</textarea>
                @error('catatan') <div class="text-sm text-rose-600 mt-2">{{ $message }}</div> @enderror
            </div>
        </div>
    </div>

    <div class="mt-6 flex gap-4">
        <button type="submit"
                class="flex-1 h-[58px] rounded-2xl bg-emerald-700 text-white text-lg font-bold hover:bg-emerald-800 transition">
            Simpan
        </button>

        <a href="{{ route('pemasukan.index') }}"
           class="flex-1 h-[58px] rounded-2xl border border-slate-300 bg-white text-slate-800 text-lg font-bold
                  flex items-center justify-center hover:bg-slate-50 transition">
            Batal
        </a>
    </div>
</form>
@endsection
