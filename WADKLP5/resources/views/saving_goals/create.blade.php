@extends('layouts.app')
@section('title', 'Tambah Target Tabungan')

@section('content')
<div class="mb-6">
    <div class="text-sm text-slate-400 flex items-center gap-2">
        <i class="ph ph-house"></i>
        <span class="opacity-60">›</span>
        <span class="text-slate-500">Target Tabungan</span>
    </div>
    <h1 class="text-3xl font-bold text-slate-900 mt-2">Tambah Target Tabungan</h1>
    <p class="text-sm text-slate-500">Tambah target tabungan kamu</p>
</div>

{{-- ✅ FORM + route harus sesuai route:list: saving_goals.store --}}
<form method="POST"
      action="{{ route('saving_goals.store') }}"
      enctype="multipart/form-data"
      class="max-w-5xl">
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

            {{-- Nama Target --}}
            <div class="border-b border-slate-200 pb-3">
                <div class="flex items-center justify-between gap-4">
                    <div class="font-semibold text-slate-900">Nama Target</div>
                    <input
                        type="text"
                        name="nama"
                        value="{{ old('nama') }}"
                        placeholder="Nama Target"
                        class="w-[420px] max-w-full text-right bg-transparent outline-none text-slate-600 placeholder:text-slate-400"
                    />
                </div>
                @error('nama') <div class="text-sm text-rose-600 mt-2">{{ $message }}</div> @enderror
            </div>

            {{-- Target Nominal --}}
            <div class="border-b border-slate-200 pb-3">
                <div class="flex items-center justify-between gap-4">
                    <div class="font-semibold text-slate-900">Target Nominal</div>
                    <input
                        type="number"
                        name="target_nominal"
                        value="{{ old('target_nominal') }}"
                        placeholder="Masukkan Nominal"
                        class="w-[420px] max-w-full text-right bg-transparent outline-none text-slate-600 placeholder:text-slate-400"
                    />
                </div>
                @error('target_nominal') <div class="text-sm text-rose-600 mt-2">{{ $message }}</div> @enderror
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
                            name="tanggal_mulai"
                            value="{{ old('tanggal_mulai') }}"
                            class="text-right bg-transparent outline-none text-slate-600"
                        />
                        <i class="ph ph-calendar text-slate-500"></i>
                    </div>
                </div>
                @error('tanggal_mulai') <div class="text-sm text-rose-600 mt-2">{{ $message }}</div> @enderror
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
                            name="tanggal_selesai"
                            value="{{ old('tanggal_selesai') }}"
                            class="text-right bg-transparent outline-none text-slate-600"
                        />
                        <i class="ph ph-calendar text-slate-500"></i>
                    </div>
                </div>
                @error('tanggal_selesai') <div class="text-sm text-rose-600 mt-2">{{ $message }}</div> @enderror
            </div>

            {{-- Upload Foto --}}
            <div class="pt-2">
                <div class="text-sm text-slate-400 mb-2">Tambah Foto</div>

                {{-- input file hidden --}}
                <input id="sgFotoInput" type="file" name="foto" accept="image/*" class="hidden">

                {{-- clickable area --}}
                <label for="sgFotoInput"
                       class="block w-full h-[56px] rounded-2xl border border-slate-300 bg-slate-50
                              hover:bg-slate-100 transition cursor-pointer relative overflow-hidden">

                    {{-- ✅ ikon + (muncul kalau belum ada preview) --}}
                    <div id="sgFotoPlus" class="absolute inset-0 flex items-center justify-center text-slate-500">
                        <i class="ph ph-plus text-2xl"></i>
                    </div>

                    {{-- preview image (muncul setelah pilih file) --}}
                    <img id="sgFotoPreview" class="hidden w-full h-full object-cover" alt="Preview foto">
                </label>

                @error('foto') <div class="text-sm text-rose-600 mt-2">{{ $message }}</div> @enderror
            </div>

            {{-- Catatan --}}
            <div>
                <div class="text-3xl font-bold text-slate-900 mb-3">Catatan</div>

                <div class="relative">
                    <textarea
                        id="sgCatatan"
                        name="catatan"
                        maxlength="30"
                        rows="5"
                        placeholder="Tambah catatan target"
                        class="w-full rounded-2xl border border-slate-300 bg-slate-50 p-5 outline-none
                               focus:ring-2 focus:ring-emerald-200"
                    >{{ old('catatan') }}</textarea>

                    <div class="absolute right-4 bottom-3 text-sm text-slate-500">
                        <span id="sgCatLen">0</span>/30
                    </div>
                </div>

                @error('catatan') <div class="text-sm text-rose-600 mt-2">{{ $message }}</div> @enderror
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
    const cat = document.getElementById('sgCatatan');
    const catLen = document.getElementById('sgCatLen');

    function updateLen(){
        catLen.textContent = (cat.value || '').trim().length;
    }
    updateLen();
    cat.addEventListener('input', updateLen);

    // preview foto + hide plus icon
    const input = document.getElementById('sgFotoInput');
    const preview = document.getElementById('sgFotoPreview');
    const plus = document.getElementById('sgFotoPlus');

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
