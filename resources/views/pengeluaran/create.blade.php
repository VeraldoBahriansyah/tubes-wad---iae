@extends('layouts.app')

@section('content')
<div class="flex items-start justify-between mb-6">
    <div>
        <div class="text-sm text-gray-400 flex items-center gap-2">
            <i class="ph ph-house"></i>
            <span class="opacity-60">›</span>
            <span class="text-gray-500">Pengeluaran</span>
            <span class="opacity-60">›</span>
            <span class="text-gray-900 font-semibold">Tambah</span>
        </div>
        <h1 class="text-3xl font-bold text-gray-900 mt-2">Tambah Pengeluaran</h1>
        <p class="text-sm text-gray-500">Catat pengeluaran baru</p>
    </div>
</div>

<div class="flex justify-center">
    <div class="w-full max-w-[680px] bg-white border border-gray-200 rounded-2xl shadow-sm overflow-hidden">
        <div class="px-6 py-6 border-b border-gray-100 text-center">
            <div class="text-xs text-gray-400 tracking-wide">NOMINAL PENGELUARAN</div>
            <div class="mt-2 flex items-center justify-center gap-2">
                <div class="text-2xl text-gray-400 font-semibold">Rp</div>
                <div id="nominalPreview" class="text-2xl font-bold text-gray-900">0</div>
            </div>
        </div>

        <form method="POST" action="{{ route('pengeluaran.store') }}" class="p-6">
            @csrf

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="text-sm font-semibold text-gray-700">Tanggal</label>
                    <input type="date" name="tanggal" value="{{ old('tanggal', now()->toDateString()) }}"
                           class="mt-2 w-full h-11 rounded-xl border border-gray-200 bg-gray-50 px-4 text-sm outline-none focus:ring-2 focus:ring-emerald-200">
                    @error('tanggal')<div class="text-xs text-rose-500 mt-1">{{ $message }}</div>@enderror
                </div>

                <div>
                    <label class="text-sm font-semibold text-gray-700">Kategori</label>
                    <select name="kategori"
                            class="mt-2 w-full h-11 rounded-xl border border-gray-200 bg-gray-50 px-4 text-sm outline-none focus:ring-2 focus:ring-emerald-200">
                        <option value="">Pilih Kategori</option>
                        @foreach($kategoriList as $k)
                            <option value="{{ $k }}" @selected(old('kategori')===$k)>{{ $k }}</option>
                        @endforeach
                    </select>
                    @error('kategori')<div class="text-xs text-rose-500 mt-1">{{ $message }}</div>@enderror
                </div>

                <div>
                    <label class="text-sm font-semibold text-gray-700">Akun Keuangan</label>
                    <select name="account_id"
                            class="mt-2 w-full h-11 rounded-xl border border-gray-200 bg-gray-50 px-4 text-sm outline-none focus:ring-2 focus:ring-emerald-200">
                        <option value="">Pilih Akun</option>
                        @foreach($akunList as $a)
                            <option value="{{ $a->id }}" @selected((string)old('account_id')===(string)$a->id)>
                                {{ $a->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('account_id')<div class="text-xs text-rose-500 mt-1">{{ $message }}</div>@enderror
                </div>

                <div>
                    <label class="text-sm font-semibold text-gray-700">Metode Pembayaran</label>
                    <select name="metode"
                            class="mt-2 w-full h-11 rounded-xl border border-gray-200 bg-gray-50 px-4 text-sm outline-none focus:ring-2 focus:ring-emerald-200">
                        @foreach($metodeList as $m)
                            <option value="{{ $m }}" @selected(old('metode','Tunai')===$m)>{{ $m }}</option>
                        @endforeach
                    </select>
                    @error('metode')<div class="text-xs text-rose-500 mt-1">{{ $message }}</div>@enderror
                </div>

                <div class="col-span-2">
                    <label class="text-sm font-semibold text-gray-700">Nominal</label>
                    <input type="number" min="1" name="nominal" value="{{ old('nominal') }}"
                           id="nominalInput"
                           class="mt-2 w-full h-11 rounded-xl border border-gray-200 bg-gray-50 px-4 text-sm outline-none focus:ring-2 focus:ring-emerald-200"
                           placeholder="0">
                    @error('nominal')<div class="text-xs text-rose-500 mt-1">{{ $message }}</div>@enderror
                </div>

                <div class="col-span-2">
                    <label class="text-sm font-semibold text-gray-700">Catatan (opsional)</label>
                    <textarea name="catatan" rows="3"
                              class="mt-2 w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 text-sm outline-none focus:ring-2 focus:ring-emerald-200"
                              placeholder="Tambahkan catatan...">{{ old('catatan') }}</textarea>
                    <div class="text-xs text-gray-500 mt-2">Catatan membantu melacak detail pengeluaran anda</div>
                    @error('catatan')<div class="text-xs text-rose-500 mt-1">{{ $message }}</div>@enderror
                </div>

                {{-- Placeholder Anggaran (belum dibuat) --}}
                <div class="col-span-2">
                    <div class="text-xs text-gray-400 mt-2">
                        Anggaran: <span class="font-semibold text-gray-600">belum diaktifkan</span> (nanti nyambung ke modul Anggaran)
                    </div>
                </div>
            </div>

            <div class="mt-8 flex gap-3">
                <button class="h-11 px-6 rounded-xl bg-emerald-700 text-white font-semibold hover:bg-emerald-800">
                    Simpan
                </button>
                <a href="{{ route('pengeluaran.index') }}"
                   class="h-11 px-6 rounded-xl bg-white border border-gray-200 text-gray-700 font-semibold hover:bg-gray-50 flex items-center">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const input = document.getElementById('nominalInput');
    const preview = document.getElementById('nominalPreview');

    function fmt(n){
        n = Number(n||0);
        return n.toLocaleString('id-ID');
    }
    function sync(){
        preview.textContent = fmt(input.value);
    }
    input?.addEventListener('input', sync);
    sync();
</script>
@endpush
