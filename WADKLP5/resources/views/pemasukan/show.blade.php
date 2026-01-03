@extends('layouts.app')

@section('content')
<div class="flex items-start justify-between mb-6">
    <div>
        <div class="text-sm text-slate-400 flex items-center gap-2">
            <span class="opacity-70">⌂</span>
            <span class="opacity-60">›</span>
            <span class="text-slate-500">Pemasukan</span>
            <span class="opacity-60">›</span>
            <span class="text-slate-700 font-medium">Detail</span>
        </div>
        <h1 class="text-2xl font-bold text-slate-900 mt-2">Detail Pemasukan</h1>
        <p class="text-sm text-slate-400">Melihat detail pemasukan</p>
    </div>
</div>

<div class="flex justify-center">
    <div class="w-full max-w-[680px] bg-white border border-slate-100 rounded-2xl shadow-sm overflow-hidden">

        <div class="px-6 py-6 border-b border-slate-100 text-center">
            <div class="text-xs text-slate-400 tracking-wide">NOMINAL PEMASUKAN</div>
            <div class="mt-2 text-2xl font-bold text-emerald-600">
                RP {{ number_format($pemasukan->nominal,0,',','.') }}
            </div>

            <div class="mt-4 flex items-center justify-center gap-3">
                <span class="px-3 py-1 rounded-full text-xs font-medium bg-slate-100 text-slate-700 border border-slate-200">
                    {{ $pemasukan->kategori }}
                </span>
                @if($pemasukan->catatan)
                    <span class="px-3 py-1 rounded-full text-xs font-medium bg-slate-100 text-slate-700 border border-slate-200">
                        {{ $pemasukan->catatan }}
                    </span>
                @endif
            </div>
        </div>

        <div class="px-6 py-5 border-b border-slate-100">
            <div class="text-sm font-semibold text-slate-700 mb-3">Detail Transaksi</div>

            <div class="grid grid-cols-3 gap-4">
                <div>
                    <div class="text-xs text-slate-400 tracking-wide">TANGGAL</div>
                    <div class="text-sm font-semibold mt-1">
                        {{ $pemasukan->tanggal->translatedFormat('d F') }}<br>{{ $pemasukan->tanggal->format('Y') }}
                    </div>
                </div>
                <div>
                    <div class="text-xs text-slate-400 tracking-wide">AKUN</div>
                    <div class="text-sm font-semibold mt-1">{{ $pemasukan->akun?->nama ?? '-' }}</div>
                </div>
                <div>
                    <div class="text-xs text-slate-400 tracking-wide">METODE</div>
                    <div class="text-sm font-semibold mt-1">{{ $pemasukan->metode }}</div>
                </div>
            </div>
        </div>

        <div class="px-6 py-5 border-b border-slate-100">
            <div class="text-sm font-semibold text-slate-700 mb-2">Insight</div>

            <div class="bg-[#F6F8FB] border border-slate-200 rounded-xl p-4 text-sm text-slate-700 space-y-2">
                <div>{{ $insight1 }}</div>
                <div>
                    Total Uang {{ $pemasukan->kategori }} bulan ini : Rp {{ number_format($totalKategoriBulanIni,0,',','.') }}
                </div>
            </div>
        </div>

        <div class="px-6 py-5 border-b border-slate-100">
            <div class="text-sm font-semibold text-slate-700 mb-1">Catatan</div>
            <div class="text-sm text-slate-700">{{ $pemasukan->catatan ?? '-' }}</div>

            <div class="text-xs text-slate-400 mt-4">
                Dibuat : {{ $pemasukan->created_at->translatedFormat('d F Y') }} pukul {{ $pemasukan->created_at->format('H.i') }}
            </div>
        </div>

        <div class="px-6 py-5 flex gap-3">
            <a href="{{ route('pemasukan.edit',$pemasukan) }}"
               class="h-11 px-5 rounded-xl bg-slate-100 border border-slate-200 text-slate-700 font-semibold hover:bg-slate-200 flex items-center gap-2">
                ✏️ Edit
            </a>

            <button id="btnOpenDelete"
               class="h-11 px-5 rounded-xl bg-slate-100 border border-slate-200 text-slate-700 font-semibold hover:bg-slate-200 flex items-center gap-2">
                🗑️ Hapus
            </button>
        </div>
    </div>
</div>

{{-- MODAL DELETE (mirip figma) --}}
<div id="deleteModal" class="fixed inset-0 hidden items-center justify-center z-50">
    <div class="absolute inset-0 bg-black/50"></div>

    <div class="relative w-[560px] bg-white rounded-2xl shadow-xl border border-slate-200 p-6">
        <div class="text-xl font-bold text-slate-900">Hapus Pemasukan?</div>
        <div class="text-sm text-slate-500 mt-2">
            Pemasukan {{ $pemasukan->kategori }} sebesar RP {{ number_format($pemasukan->nominal,0,',','.') }} akan di hapus permanen
        </div>

        <div class="mt-6 flex justify-end gap-3">
            <button id="btnCloseDelete"
                class="h-11 px-6 rounded-xl bg-white border border-slate-200 text-slate-700 font-semibold hover:bg-slate-50">
                Batal
            </button>

            <form action="{{ route('pemasukan.destroy',$pemasukan) }}" method="POST">
                @csrf @method('DELETE')
                <button class="h-11 px-6 rounded-xl bg-rose-600 text-white font-semibold hover:bg-rose-700">
                    Hapus
                </button>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const modal = document.getElementById('deleteModal');
    const openBtn = document.getElementById('btnOpenDelete');
    const closeBtn = document.getElementById('btnCloseDelete');

    function openModal(){ modal.classList.remove('hidden'); modal.classList.add('flex'); }
    function closeModal(){ modal.classList.add('hidden'); modal.classList.remove('flex'); }

    openBtn?.addEventListener('click', openModal);
    closeBtn?.addEventListener('click', closeModal);
    modal?.addEventListener('click', (e) => {
        if (e.target === modal) closeModal();
    });
</script>
@endpush
