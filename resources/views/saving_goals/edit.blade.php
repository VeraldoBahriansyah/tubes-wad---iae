@extends('layouts.app')

@section('content')
{{-- Ambil data lama atau default --}}
@php
    $oldNote = old('catatan', $goal->note ?? '');
@endphp

<div class="mb-6">
    <div class="text-sm text-slate-400 flex items-center gap-2">
        <i class="ph ph-house"></i>
        <span class="opacity-60">›</span>
        <a href="{{ route('saving_goals.index') }}" class="text-slate-500 hover:text-slate-700">Target Tabungan</a>
        <span class="opacity-60">›</span>
        <a href="{{ route('saving_goals.show', $goal) }}" class="text-slate-500 hover:text-slate-700">Detail</a>
        <span class="opacity-60">›</span>
        <span class="text-slate-500">Edit Target</span>
    </div>

    <div class="flex items-center gap-3 mt-2">
        <a href="{{ route('saving_goals.show', $goal) }}" class="text-slate-700 hover:text-slate-900">
            <i class="ph ph-arrow-left text-xl"></i>
        </a>
        <h1 class="text-3xl font-bold text-slate-900">Edit Target</h1>
    </div>
</div>

<div class="max-w-4xl">
    <div class="bg-[#F3F4F6] border border-slate-300 rounded-[28px] shadow-sm overflow-hidden">
        
        {{-- Header dengan Tombol Hapus --}}
        <div class="p-6 flex items-start justify-between border-b border-slate-300">
            <div class="flex items-baseline gap-2">
                <div class="text-4xl font-extrabold text-slate-900">Target</div>
                <div class="text-lg text-slate-400 font-medium">Tabungan Bebas</div>
            </div>

            {{-- Form Hapus --}}
            <form method="POST" action="{{ route('saving_goals.destroy', $goal->id) }}"
                  onsubmit="return confirm('Yakin ingin menghapus target ini beserta riwayat tabungannya?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="text-rose-600 hover:text-rose-700 p-2" title="Hapus Target">
                    <i class="ph ph-trash text-2xl"></i>
                </button>
            </form>
        </div>

        {{-- Form Edit --}}
        <form method="POST" action="{{ route('saving_goals.update', $goal->id) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="p-6 space-y-6">
                
                {{-- Nama Target --}}
                <div class="flex items-center justify-between border-b border-slate-300 pb-3">
                    <div class="flex items-center gap-3">
                        <i class="ph ph-target text-2xl text-slate-600"></i>
                        <div class="font-semibold text-slate-900">Nama Target</div>
                    </div>
                    {{-- name="nama" sesuai controller --}}
                    <input type="text" name="nama" 
                           value="{{ old('nama', $goal->title) }}"
                           placeholder="Nama Target"
                           class="bg-transparent text-right outline-none placeholder:text-slate-400 w-1/2 text-slate-900 font-medium">
                </div>
                @error('nama') <div class="text-sm text-rose-600 text-right">{{ $message }}</div> @enderror

                {{-- Target Nominal --}}
                <div class="flex items-center justify-between border-b border-slate-300 pb-3">
                    <div class="flex items-center gap-3">
                        <i class="ph ph-currency-dollar text-2xl text-slate-600"></i>
                        <div class="font-semibold text-slate-900">Target Nominal</div>
                    </div>
                    {{-- name="target_nominal" sesuai controller --}}
                    <input type="number" name="target_nominal" 
                           value="{{ old('target_nominal', $goal->target_amount) }}"
                           placeholder="0"
                           class="bg-transparent text-right outline-none placeholder:text-slate-400 w-1/2 text-slate-900 font-medium">
                </div>
                @error('target_nominal') <div class="text-sm text-rose-600 text-right">{{ $message }}</div> @enderror

                {{-- Tanggal Mulai --}}
                <div class="flex items-center justify-between border-b border-slate-300 pb-3">
                    <div class="flex items-center gap-3">
                        <i class="ph ph-calendar text-2xl text-slate-600"></i>
                        <div class="font-semibold text-slate-900">Tanggal Mulai</div>
                    </div>
                    <input type="date" name="tanggal_mulai" 
                           value="{{ old('tanggal_mulai', $goal->start_date?->format('Y-m-d')) }}"
                           class="bg-transparent text-right outline-none text-slate-900">
                </div>

                {{-- Tanggal Selesai --}}
                <div class="flex items-center justify-between border-b border-slate-300 pb-3">
                    <div class="flex items-center gap-3">
                        <i class="ph ph-calendar-check text-2xl text-slate-600"></i>
                        <div class="font-semibold text-slate-900">Tanggal Selesai</div>
                    </div>
                    <input type="date" name="tanggal_selesai" 
                           value="{{ old('tanggal_selesai', $goal->end_date?->format('Y-m-d')) }}"
                           class="bg-transparent text-right outline-none text-slate-900">
                </div>
                @error('tanggal_selesai') <div class="text-sm text-rose-600 text-right">{{ $message }}</div> @enderror

                {{-- Foto --}}
                <div>
                    <div class="text-sm text-slate-500 mb-2">Ganti Foto (Opsional)</div>
                    <label class="block border border-slate-300 rounded-2xl h-[56px] bg-transparent cursor-pointer overflow-hidden relative hover:bg-slate-200 transition">
                        {{-- name="foto" sesuai controller --}}
                        <input type="file" name="foto" class="hidden" accept="image/*" id="editFotoInput">
                        
                        <div class="h-full flex items-center justify-center text-slate-500 gap-2">
                            <i class="ph ph-camera text-xl"></i>
                            <span id="editFotoLabel" class="text-sm">Klik untuk upload foto baru</span>
                        </div>
                    </label>
                    @error('foto') <div class="text-sm text-rose-600 mt-1">{{ $message }}</div> @enderror
                </div>

                {{-- Catatan --}}
                <div class="mt-4">
                    <div class="text-3xl font-extrabold text-slate-900">Catatan</div>
                    <div class="mt-3 relative">
                        {{-- name="catatan" sesuai controller --}}
                        <textarea name="catatan" id="note"
                                  maxlength="30"
                                  placeholder="Tambah catatan target"
                                  class="w-full min-h-[120px] rounded-2xl border border-slate-300 bg-transparent p-4 outline-none focus:ring-1 focus:ring-emerald-500">{{ $oldNote }}</textarea>
                        <div class="text-right text-sm text-slate-700 mt-1 absolute right-4 bottom-4">
                            <span id="noteCount">{{ strlen($oldNote) }}</span>/30
                        </div>
                    </div>
                    @error('catatan') <div class="text-sm text-rose-600 mt-1">{{ $message }}</div> @enderror
                </div>

                {{-- Tombol Simpan --}}
                <button type="submit" class="mt-6 w-full h-[64px] rounded-2xl bg-emerald-700 text-white font-extrabold text-xl shadow hover:bg-emerald-800 flex items-center justify-center gap-2 transition">
                    <i class="ph ph-check text-2xl"></i>
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
  // Script Counter Catatan
  const note = document.getElementById('note');
  const noteCount = document.getElementById('noteCount');
  if (note && noteCount) {
    const sync = () => noteCount.textContent = note.value.length;
    note.addEventListener('input', sync);
  }

  // Script Feedback Upload Foto
  const fileInput = document.getElementById('editFotoInput');
  const fileLabel = document.getElementById('editFotoLabel');
  fileInput.addEventListener('change', function() {
      if(this.files && this.files.length > 0) {
          fileLabel.textContent = "File terpilih: " + this.files[0].name;
          fileLabel.classList.add('font-semibold', 'text-emerald-700');
      }
  });
</script>
@endpush
@endsection