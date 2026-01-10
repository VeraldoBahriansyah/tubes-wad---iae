@extends('layouts.app')
@section('title', 'Tambah Target Tabungan')

@section('content')
<div class="mb-6">
    <div class="text-sm text-slate-400 flex items-center gap-2">
        <i class="ph ph-house"></i>
        <span class="opacity-60">›</span>
        <a href="{{ route('saving_goals.index') }}" class="text-slate-500 hover:text-slate-700">Target Tabungan</a>
        <span class="opacity-60">›</span>
        <span class="text-slate-500">Buat Baru</span>
    </div>
    <h1 class="text-3xl font-bold text-slate-900 mt-2">Buat Target Baru</h1>
    <p class="text-sm text-slate-500">Mulai wujudkan impianmu hari ini</p>
</div>

{{-- FIX: Tambahkan mx-auto di sini agar ketengah --}}
<form method="POST"
      action="{{ route('saving_goals.store') }}"
      enctype="multipart/form-data"
      class="max-w-5xl mx-auto">
    @csrf

    <div class="bg-white border border-slate-200 rounded-[28px] overflow-hidden shadow-sm hover:shadow-md transition duration-300">
        {{-- Header card --}}
        <div class="px-8 py-6 border-b border-slate-100 bg-slate-50/50">
            <div class="flex items-baseline gap-3">
                <div class="text-3xl font-bold text-slate-900">Target</div>
                <div class="text-slate-400 font-medium">Tabungan Bebas</div>
            </div>
        </div>

        {{-- Body --}}
        <div class="px-8 py-8 space-y-8">

            {{-- Nama Target --}}
            <div class="border-b border-slate-100 pb-4">
                <div class="flex items-center justify-between gap-4">
                    <div class="font-semibold text-slate-900 text-lg">Nama Target</div>
                    <input
                        type="text"
                        name="nama"
                        value="{{ old('nama') }}"
                        placeholder="Misal: Liburan ke Bali"
                        class="w-[420px] max-w-full text-right bg-transparent outline-none text-slate-700 placeholder:text-slate-300 text-lg font-medium focus:border-b focus:border-emerald-500 transition"
                    />
                </div>
                @error('nama') <div class="text-sm text-rose-600 mt-2 text-right">{{ $message }}</div> @enderror
            </div>

            {{-- Target Nominal --}}
            <div class="border-b border-slate-100 pb-4">
                <div class="flex items-center justify-between gap-4">
                    <div class="font-semibold text-slate-900 text-lg">Target Nominal (Rp)</div>
                    <input
                        type="number"
                        name="target_nominal"
                        value="{{ old('target_nominal') }}"
                        placeholder="0"
                        class="w-[420px] max-w-full text-right bg-transparent outline-none text-slate-700 placeholder:text-slate-300 text-lg font-medium focus:border-b focus:border-emerald-500 transition"
                    />
                </div>
                @error('target_nominal') <div class="text-sm text-rose-600 mt-2 text-right">{{ $message }}</div> @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                {{-- Tanggal Mulai --}}
                <div class="border-b border-slate-100 pb-3">
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <div class="font-semibold text-slate-900">Tanggal Mulai</div>
                        </div>
                        <input
                            type="date"
                            name="tanggal_mulai"
                            value="{{ old('tanggal_mulai', date('Y-m-d')) }}"
                            class="text-right bg-transparent outline-none text-slate-600 cursor-pointer"
                        />
                    </div>
                    @error('tanggal_mulai') <div class="text-sm text-rose-600 mt-2">{{ $message }}</div> @enderror
                </div>

                {{-- Tanggal Selesai --}}
                <div class="border-b border-slate-100 pb-3">
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <div class="font-semibold text-slate-900">Tanggal Selesai</div>
                        </div>
                        <input
                            type="date"
                            name="tanggal_selesai"
                            value="{{ old('tanggal_selesai') }}"
                            class="text-right bg-transparent outline-none text-slate-600 cursor-pointer"
                        />
                    </div>
                    @error('tanggal_selesai') <div class="text-sm text-rose-600 mt-2">{{ $message }}</div> @enderror
                </div>
            </div>

            {{-- Upload Foto --}}
            <div class="pt-2">
                <div class="text-sm text-slate-500 font-medium mb-3">Foto Target (Opsional)</div>
                <input id="sgFotoInput" type="file" name="foto" accept="image/*" class="hidden">
                <label for="sgFotoInput"
                       class="block w-full h-[200px] rounded-3xl border-2 border-dashed border-slate-300 bg-slate-50
                              hover:bg-emerald-50/30 hover:border-emerald-400 transition cursor-pointer relative overflow-hidden group">
                    
                    <div id="sgFotoPlus" class="absolute inset-0 flex flex-col items-center justify-center text-slate-400 group-hover:text-emerald-600 transition">
                        <i class="ph ph-image-square text-4xl mb-2"></i>
                        <span class="text-sm font-medium">Klik untuk upload foto</span>
                    </div>

                    <img id="sgFotoPreview" class="hidden w-full h-full object-cover" alt="Preview foto">
                </label>
                @error('foto') <div class="text-sm text-rose-600 mt-2">{{ $message }}</div> @enderror
            </div>

            {{-- Catatan --}}
            <div>
                <div class="text-xl font-bold text-slate-900 mb-3">Catatan</div>
                <div class="relative">
                    <textarea
                        id="sgCatatan"
                        name="catatan"
                        maxlength="30"
                        rows="3"
                        placeholder="Tulis motivasi atau catatan kecil..."
                        class="w-full rounded-2xl border border-slate-200 bg-slate-50 p-5 outline-none
                               focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition resize-none"
                    >{{ old('catatan') }}</textarea>

                    <div class="absolute right-4 bottom-3 text-xs text-slate-400">
                        <span id="sgCatLen">0</span>/30
                    </div>
                </div>
                @error('catatan') <div class="text-sm text-rose-600 mt-2">{{ $message }}</div> @enderror
            </div>

        </div>
    </div>

    <button type="submit"
            class="mt-6 w-full h-[64px] rounded-2xl bg-emerald-700 text-white text-xl font-bold
                   shadow-lg shadow-emerald-700/20 hover:bg-emerald-800 hover:-translate-y-1 transition transform">
        Simpan Target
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
    if(cat){
        updateLen();
        cat.addEventListener('input', updateLen);
    }

    // preview foto
    const input = document.getElementById('sgFotoInput');
    const preview = document.getElementById('sgFotoPreview');
    const plus = document.getElementById('sgFotoPlus');

    if(input){
        input.addEventListener('change', function(){
            const file = this.files && this.files[0];

            if(!file){
                preview.src = "";
                preview.classList.add('hidden');
                plus.classList.remove('hidden');
                return;
            }

            if(!file.type.startsWith('image/')){
                alert('File harus berupa gambar.');
                this.value = "";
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
    }
</script>
@endpush
@endsection