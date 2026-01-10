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
        <a href="{{ route('saving_goals.show', $goal) }}" class="text-slate-500 hover:text-slate-700">Detail Target Tabungan</a>
        <span class="opacity-60">›</span>
        <span class="text-slate-500">Edit Target</span>
    </div>

    <div class="flex items-center gap-3 mt-2">
        <a href="{{ route('saving_goals.show', $goal) }}" class="text-slate-700 hover:text-slate-900 transition">
            <i class="ph ph-arrow-left text-xl"></i>
        </a>
        <h1 class="text-3xl font-bold text-slate-900">Edit Target</h1>
    </div>
</div>

<div class="w-full">
    <div class="bg-[#FFFFFF] border border-slate-300 rounded-[28px] shadow-sm overflow-hidden">
        
        {{-- Header dengan Tombol Hapus --}}
        <div class="px-6 py-4 flex items-center justify-between border-b border-slate-300">

    {{-- Kiri: Judul --}}
    <div class="flex items-baseline gap-2">
        <div class="text-4xl font-extrabold text-slate-900">Target</div>
        <div class="text-lg text-slate-400 font-medium">Tabungan Bebas</div>
    </div>

    {{-- Kanan: Tombol Hapus --}}
    <form method="POST" action="{{ route('saving_goals.destroy', $goal->id) }}" id="deleteForm">
        @csrf
        @method('DELETE')
        <button type="button" onclick="openDeleteModal()"
                class="text-rose-500 hover:text-rose-700 transition p-2 rounded-full hover:bg-rose-50">
            <i class="ph ph-trash text-2xl"></i>
        </button>

<form id="deleteForm" method="POST" action="{{ route('saving_goals.destroy', $goal->id) }}">
    @csrf
    @method('DELETE')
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
                @error('nama') <p class="text-rose-600 text-sm text-right">{{ $message }}</p> @enderror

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

                {{-- 3. Catatan (FIX: name="catatan") --}}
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
                @error('catatan') <p class="text-rose-600 text-sm">{{ $message }}</p> @enderror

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
    function openDeleteModal() {
        const modal = document.getElementById('deleteModal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeDeleteModal() {
        const modal = document.getElementById('deleteModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    function submitDelete() {
        document.getElementById('deleteForm').submit();
    }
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
{{-- Modal Hapus Target --}}
<div id="deleteModal"
     class="fixed inset-0 z-50 hidden items-center justify-center bg-black/40 backdrop-blur-sm">

    <div class="bg-white w-full max-w-md rounded-2xl p-6 shadow-xl animate-scaleIn">
        
        <div class="flex items-start gap-4">
            <div class="w-12 h-12 rounded-full bg-rose-100 flex items-center justify-center shrink-0">
                <i class="ph ph-warning text-2xl text-rose-600"></i>
            </div>
            <div>
                <div class="text-lg font-bold text-slate-900">Hapus Target Tabungan?</div>
                <div class="text-sm text-slate-500 mt-1 leading-relaxed">
                    Target ini <span class="font-semibold text-slate-700">beserta seluruh riwayat tabungannya</span>
                    akan dihapus secara permanen dan tidak dapat dikembalikan.
                </div>
            </div>
        </div>

        <div class="mt-6 flex justify-end gap-3">
            <button onclick="closeDeleteModal()"
                    class="px-5 py-2 rounded-xl border border-slate-300 text-slate-700 hover:bg-slate-100 transition">
                Batal
            </button>

            <button onclick="submitDelete()"
                    class="px-5 py-2 rounded-xl bg-rose-600 text-white font-semibold hover:bg-rose-700 transition">
                Ya, Hapus
            </button>
        </div>
    </div>
</div>

@endsection