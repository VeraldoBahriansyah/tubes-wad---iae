@extends('layouts.app')
@section('title', 'Tambah Target Tabungan')

@section('content')
<div class="mb-6">
    <div class="text-sm text-slate-400 flex items-center gap-2">
        <i class="ph ph-house"></i>
        <span class="opacity-60">›</span>
        <a href="{{ route('saving_goals.index') }}" class="text-slate-500 hover:text-slate-700">Target Tabungan</a>
        <span class="opacity-60">›</span>
        <span class="text-slate-500">Tambah Target Tabungan</span>
    </div>

    <div class="flex items-center gap-3 mt-2">
        <a href="{{ route('saving_goals.index') }}" class="text-slate-700 hover:text-slate-900 flex items-center">
            <i class="ph ph-arrow-left text-xl"></i>
        </a>
        <h1 class="text-3xl font-bold text-slate-900">Tambah Target Tabungan</h1>
    </div>
</div>

{{-- ✅ FORM + route harus sesuai route:list: saving_goals.store --}}
<form method="POST"
      action="{{ route('saving_goals.store') }}"
      enctype="multipart/form-data"
      class="w-full max-w-none">
    @csrf

    <div class="bg-white border border-slate-200 rounded-[28px] overflow-hidden shadow-sm">
        {{-- Header card --}}
        <div class="px-8 py-6 border-b border-slate-200">
            <div class="flex items-baseline gap-3">
                <div class="text-4xl font-bold text-slate-900">Target</div>
                <div class="text-slate-400 font-medium">Tabungan Bebas</div>
            </div>
        </div>

        {{-- Body --}}
        <div class="px-8 py-7 space-y-6">

            {{-- Informasi --}}
            <div class="text-xs text-slate-400">Informasi</div>

            {{-- Nama Target --}}
            <div class="border-b border-slate-200 pb-3">
                <div class="flex items-center justify-between gap-4">
                    <div class="font-semibold text-slate-900">Nama Target</div>
                    <input
                        type="text"
                        name="name"
                        value="{{ old('name') }}"
                        placeholder="Nama Target"
                        class="w-[420px] max-w-full text-right bg-transparent outline-none text-slate-600 placeholder:text-slate-400"
                    />
                </div>
                @error('name') <div class="text-sm text-rose-600 mt-2">{{ $message }}</div> @enderror
            </div>

            {{-- Target Nominal --}}
            <div class="border-b border-slate-200 pb-3">
                <div class="flex items-center justify-between gap-4">
                    <div class="font-semibold text-slate-900">Target Nominal</div>
                    <input
                        type="number"
                        name="target_amount"
                        value="{{ old('target_amount') }}"
                        placeholder="Masukkan Nominal"
                        class="w-[420px] max-w-full text-right bg-transparent outline-none text-slate-600 placeholder:text-slate-400"
                    />
                </div>
                @error('target_amount') <div class="text-sm text-rose-600 mt-2">{{ $message }}</div> @enderror
            </div>

            {{-- Tanggal --}}
            <div class="text-xs text-slate-400">Tanggal</div>

            {{-- Tanggal Mulai --}}
            <div class="border-b border-slate-200 pb-3">
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <div class="font-semibold text-slate-900">Tanggal Mulai</div>
                        <div class="text-xs text-slate-400">dd/mm/yyyy</div>
                    </div>

                    <div class="flex items-center gap-3">
                        <input
                            type="date"
                            name="start_date"
                            value="{{ old('start_date') }}"
                            class="text-right bg-transparent outline-none text-slate-600"
                        />
                        <i class="ph ph-calendar text-slate-500"></i>
                    </div>
                </div>
                @error('start_date') <div class="text-sm text-rose-600 mt-2">{{ $message }}</div> @enderror
            </div>

            {{-- Tanggal Selesai --}}
            <div class="border-b border-slate-200 pb-3">
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <div class="font-semibold text-slate-900">Tanggal Selesai</div>
                        <div class="text-xs text-slate-400">dd/mm/yyyy</div>
                    </div>

                    <div class="flex items-center gap-3">
                        <input
                            type="date"
                            name="end_date"
                            value="{{ old('end_date') }}"
                            class="text-right bg-transparent outline-none text-slate-600"
                        />
                        <i class="ph ph-calendar text-slate-500"></i>
                    </div>
                </div>
                @error('end_date') <div class="text-sm text-rose-600 mt-2">{{ $message }}</div> @enderror
            </div>

            {{-- Foto --}}
            <div>
                <div class="text-sm text-slate-500 mb-2">Tambah Foto (Opsional)</div>
                <label class="block border border-slate-300 rounded-2xl h-[56px] bg-transparent cursor-pointer overflow-hidden relative hover:bg-slate-200 transition">
                    <input type="file" name="image" class="hidden" accept="image/*" id="createFotoInput">
                    
                    <div class="h-full flex items-center justify-center text-slate-500 gap-2">
                        <i class="ph ph-camera text-xl"></i>
                        <span id="createFotoLabel" class="text-sm">Klik untuk upload foto</span>
                    </div>
                </label>
            @error('foto') <div class="text-sm text-rose-600 mt-1">{{ $message }}</div> @enderror
        </div>

            {{-- Catatan --}}
            <div>
                <div class="text-3xl font-bold text-slate-900 mb-3">Catatan</div>

                <div class="relative">
                    <textarea
                        id="sgNote"
                        name="note"
                        maxlength="30"
                        rows="5"
                        placeholder="Tambah catatan target"
                        class="w-full rounded-2xl border border-slate-300 bg-slate-50 p-5 outline-none
                               focus:ring-2 focus:ring-emerald-200"
                    >{{ old('note') }}</textarea>

                    <div class="absolute right-4 bottom-3 text-sm text-slate-500">
                        <span id="sgCatLen">0</span>/30
                    </div>
                </div>

                @error('note') <div class="text-sm text-rose-600 mt-2">{{ $message }}</div> @enderror
            </div>

        </div>
    </div>

    {{-- ✅ tombol submit harus di dalam form --}}
    <button type="submit"
            class="mt-6 w-full h-[64px] rounded-2xl bg-emerald-700 text-white text-xl font-bold
                   shadow hover:bg-emerald-800 transition">
        Submit
    </button>
</form>

@push('scripts')
<script>
    // counter catatan
    const cat = document.getElementById('sgNote');
    const catLen = document.getElementById('sgCatLen');

    function updateLen(){
        catLen.textContent = (cat.value || '').trim().length;
    }
    updateLen();
    cat.addEventListener('input', updateLen);

    // preview foto + hide plus icon
    const createFileInput = document.getElementById('createFotoInput');
    const createFileLabel = document.getElementById('createFotoLabel');

    if (createFileInput && createFileLabel) {
        createFileInput.addEventListener('change', function () {
            if (this.files && this.files.length > 0) {
              createFileLabel.textContent = "File terpilih: " + this.files[0].name;
              createFileLabel.classList.add('font-semibold', 'text-emerald-700');
            }
        });
    }

    input.addEventListener('change', function(){
        const file = this.files && this.files[0];

        if(!file){
            preview.src = "";
            preview.classList.add('hidden');
            plus.classList.remove('hidden');
            return;
        }

        // validasi ringan (opsional)
        if(!file.type.startsWith('image/')){
            alert('File harus berupa gambar.');
            this.value = "";
            preview.src = "";
            preview.classList.add('hidden');
            plus.classList.remove('hidden');
            return;
        }

        const reader = new FileReader();
        reader.onload = (e) => {
            preview.src = e.target.result;
            preview.classList.remove('hidden');
            plus.classList.add('hidden');
        };
        reader.readAsDataURL(file);
    });
</script>
@endpush
@endsection
