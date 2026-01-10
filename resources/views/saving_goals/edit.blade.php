@extends('layouts.app')

@section('content')
@php
    // Ganti 'note' jadi 'catatan' agar sesuai Controller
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
        <span class="text-slate-500">Edit</span>
    </div>

    <div class="flex items-center gap-3 mt-2">
        <a href="{{ route('saving_goals.show', $goal) }}" class="text-slate-700 hover:text-slate-900 transition">
            <i class="ph ph-arrow-left text-xl"></i>
        </a>
        <h1 class="text-3xl font-bold text-slate-900">Edit Target</h1>
    </div>
</div>

{{-- Tambahkan mx-auto agar form berada di tengah layar --}}
<div class="max-w-4xl mx-auto">
    <div class="bg-[#F3F4F6] border border-slate-300 rounded-[28px] shadow-sm overflow-hidden">
        
        {{-- Header Card --}}
        <div class="p-6 flex items-start justify-between bg-white/50">
            <div class="flex items-baseline gap-2">
                <div class="text-3xl font-extrabold text-slate-900">Target</div>
                <div class="text-lg text-slate-400 font-medium">Tabungan Bebas</div>
            </div>

            <div class="flex items-center gap-4">
                {{-- Tombol Hapus --}}
                <form method="POST" action="{{ route('saving_goals.destroy', $goal) }}"
                      onsubmit="return confirm('Yakin ingin menghapus target ini? Data tidak bisa dikembalikan.')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-rose-400 hover:text-rose-600 transition p-2 rounded-full hover:bg-rose-50" title="Hapus Target">
                        <i class="ph ph-trash text-2xl"></i>
                    </button>
                </form>
            </div>
        </div>

        <form method="POST" action="{{ route('saving_goals.update', $goal) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="border-t border-slate-300 p-8 space-y-6 bg-white">
                
                {{-- 1. Nama Target (FIX: name="nama") --}}
                <div class="flex items-center justify-between border-b border-slate-200 pb-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center">
                            <i class="ph ph-target text-xl"></i>
                        </div>
                        <div class="font-semibold text-slate-900">Nama Target</div>
                    </div>
                    {{-- PENTING: name harus 'nama' sesuai controller --}}
                    <input type="text" 
                           name="nama" 
                           value="{{ old('nama', $goal->title) }}"
                           placeholder="Contoh: Beli Laptop Baru"
                           class="bg-transparent text-right outline-none placeholder:text-slate-400 w-1/2 text-slate-800 font-medium focus:border-b-2 focus:border-emerald-500 transition-all">
                </div>
                @error('nama') <p class="text-rose-600 text-sm text-right">{{ $message }}</p> @enderror

                {{-- 2. Foto (FIX: name="foto") --}}
                <div>
                    <div class="text-sm text-slate-500 mb-2">Update Foto (Opsional)</div>
                    <label class="block border-2 border-dashed border-slate-300 rounded-2xl h-[80px] hover:bg-slate-50 hover:border-emerald-400 transition cursor-pointer overflow-hidden relative group">
                        {{-- PENTING: name harus 'foto' sesuai controller --}}
                        <input type="file" name="foto" class="hidden" accept="image/*" id="fotoInput">
                        
                        <div class="h-full flex items-center justify-center text-slate-400 gap-2">
                            <i class="ph ph-image text-2xl group-hover:text-emerald-600"></i>
                            <span class="text-sm group-hover:text-emerald-600">Klik untuk ganti foto</span>
                        </div>
                    </label>
                    <div id="fotoName" class="text-xs text-emerald-600 mt-2 hidden text-center"></div>
                </div>
                @error('foto') <p class="text-rose-600 text-sm">{{ $message }}</p> @enderror

                {{-- 3. Catatan (FIX: name="catatan") --}}
                <div class="mt-4">
                    <div class="text-xl font-bold text-slate-900 mb-3">Catatan</div>
                    <div class="relative">
                        {{-- PENTING: name harus 'catatan' sesuai controller --}}
                        <textarea name="catatan" id="note"
                                  maxlength="30"
                                  placeholder="Tambah catatan target..."
                                  class="w-full h-[120px] rounded-2xl border border-slate-200 bg-slate-50 p-4 outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition resize-none">{{ $oldNote }}</textarea>
                        <div class="absolute bottom-3 right-4 text-xs text-slate-400">
                            <span id="noteCount">{{ strlen($oldNote) }}</span>/30
                        </div>
                    </div>
                </div>
                @error('catatan') <p class="text-rose-600 text-sm">{{ $message }}</p> @enderror

                {{-- Tombol Simpan --}}
                <button type="submit" class="w-full h-[56px] rounded-xl bg-emerald-700 text-white font-bold text-lg shadow-lg shadow-emerald-700/20 hover:bg-emerald-800 hover:shadow-xl hover:-translate-y-0.5 transition-all flex items-center justify-center gap-2">
                    <i class="ph ph-floppy-disk text-xl"></i>
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
  // Counter Catatan
  const note = document.getElementById('note');
  const noteCount = document.getElementById('noteCount');
  if (note && noteCount) {
    const sync = () => noteCount.textContent = note.value.length;
    note.addEventListener('input', sync);
    sync(); // init saat load
  }

  // Preview nama file foto
  const fotoInput = document.getElementById('fotoInput');
  const fotoName = document.getElementById('fotoName');
  if(fotoInput){
      fotoInput.addEventListener('change', function(){
          if(this.files && this.files[0]){
              fotoName.textContent = "File dipilih: " + this.files[0].name;
              fotoName.classList.remove('hidden');
          }
      });
  }
</script>
@endpush
@endsection