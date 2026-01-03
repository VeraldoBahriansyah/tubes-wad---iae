@extends('layouts.app')

@section('content')
<div class="flex items-center justify-between mb-6">
    <div>
        <div class="text-sm text-slate-400 flex items-center gap-2">
            <span class="opacity-70">⌂</span>
            <span class="opacity-60">›</span>
            <span class="text-slate-500">Pemasukan</span>
        </div>
        <h1 class="text-2xl font-bold text-slate-900 mt-2">Tambah Pemasukan</h1>
        <p class="text-sm text-slate-400">Catat pemasukan baru</p>
    </div>

    <div class="flex items-center gap-3">
        <a href="{{ route('pemasukan.create') }}"
           class="h-10 px-4 rounded-xl bg-emerald-600 text-white text-sm font-medium flex items-center gap-2 shadow-sm hover:bg-emerald-700">
            <span class="text-lg leading-none">+</span> Tambah Pemasukan
            <span class="opacity-80">▾</span>
        </a>
    </div>
</div>

{{-- SUMMARY CARDS --}}
<div class="grid grid-cols-3 gap-4 mb-6">
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5">
        <div class="text-xs text-slate-400 tracking-wide">TOTAL PEMASUKAN</div>
        <div class="text-xl font-bold mt-2">Rp {{ number_format($totalBulanIni,0,',','.') }}</div>
        <div class="text-xs text-slate-400 mt-1">{{ $jumlahTransaksi }} Transaksi bulan ini</div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5">
        <div class="text-xs text-slate-400 tracking-wide">RATA-RATA HARIAN</div>
        <div class="text-xl font-bold mt-2">Rp {{ number_format($rataHarian,0,',','.') }}</div>
        <div class="text-xs text-slate-400 mt-1">Per hari bulan ini</div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5">
        <div class="text-xs text-slate-400 tracking-wide">KATEGORI TERTINGGI</div>
        <div class="text-xl font-bold mt-2">{{ $kategoriTertinggi }}</div>
        <div class="text-xs text-slate-400 mt-1">Per hari bulan ini</div>
    </div>
</div>

{{-- FILTER BAR --}}
<form method="GET" class="bg-white rounded-2xl border border-slate-100 shadow-sm p-4 mb-6">
    <div class="grid grid-cols-12 gap-3 items-center">
        <div class="col-span-6">
            <input name="q" value="{{ request('q') }}"
                   class="w-full h-11 rounded-xl border border-slate-200 bg-[#F6F8FB] px-4 text-sm outline-none focus:ring-2 focus:ring-emerald-200"
                   placeholder="Cari pemasukan..." />
        </div>

        <div class="col-span-2">
            <select name="kategori"
                    class="w-full h-11 rounded-xl border border-slate-200 bg-[#F6F8FB] px-4 text-sm outline-none focus:ring-2 focus:ring-emerald-200">
                <option value="all">Semua Kategori</option>
                @foreach($kategoriList as $k)
                    <option value="{{ $k }}" @selected(request('kategori')===$k)>{{ $k }}</option>
                @endforeach
            </select>
        </div>

        <div class="col-span-2">
            <select name="akun"
                    class="w-full h-11 rounded-xl border border-slate-200 bg-[#F6F8FB] px-4 text-sm outline-none focus:ring-2 focus:ring-emerald-200">
                <option value="all">Semua Akun</option>
                @foreach($akunList as $a)
                    <option value="{{ $a->id }}" @selected((string)request('akun')===(string)$a->id)>{{ $a->nama }}</option>
                @endforeach
            </select>
        </div>

        <div class="col-span-1">
            <button class="w-full h-11 rounded-xl bg-white border border-slate-200 text-sm font-medium hover:bg-slate-50">
                PDF
            </button>
        </div>
        <div class="col-span-1">
            <button class="w-full h-11 rounded-xl bg-white border border-slate-200 text-sm font-medium hover:bg-slate-50">
                Excel
            </button>
        </div>
    </div>
</form>

{{-- TABLE --}}
<div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
    <div class="grid grid-cols-12 bg-[#EEF2F6] px-6 py-4 text-sm font-semibold text-slate-500">
        <div class="col-span-2">Kategori</div>
        <div class="col-span-3">Catatan</div>
        <div class="col-span-2">Akun</div>
        <div class="col-span-2">Metode</div>
        <div class="col-span-2">Nominal</div>
        <div class="col-span-1 text-right">Aksi</div>
    </div>

    @forelse($grouped as $date => $rows)
        <div class="bg-[#F6F8FB] px-6 py-3 text-sm font-semibold text-slate-700">
            {{ \Carbon\Carbon::parse($date)->translatedFormat('d F Y') }}
        </div>

        @foreach($rows as $r)
            <div class="grid grid-cols-12 px-6 py-5 border-t border-slate-100 items-center">
                <div class="col-span-2">
                    <span class="inline-flex px-3 py-1 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-100">
                        {{ $r->kategori }}
                    </span>
                </div>

                <div class="col-span-3 text-sm text-slate-700">
                    {{ $r->catatan ?? '-' }}
                </div>

                <div class="col-span-2 text-sm text-slate-700">
                    {{ $r->account?->name ?? '-' }}
                </div>


                <div class="col-span-2 text-sm text-slate-700">
                    {{ $r->metode }}
                </div>

                <div class="col-span-2 text-sm font-semibold text-emerald-600">
                    +Rp {{ number_format($r->nominal,0,',','.') }}
                </div>

                <div class="col-span-1 flex justify-end gap-4">
                    <a href="{{ route('pemasukan.show', $r) }}" class="text-slate-400 hover:text-slate-700" title="Detail">👁️</a>
                    <a href="{{ route('pemasukan.edit', $r) }}" class="text-slate-400 hover:text-slate-700" title="Edit">✏️</a>
                    <form action="{{ route('pemasukan.destroy',$r) }}" method="POST" onsubmit="return confirm('Hapus pemasukan ini?')">
                        @csrf @method('DELETE')
                        <button class="text-slate-400 hover:text-rose-600" title="Hapus">🗑️</button>
                    </form>
                </div>
            </div>
        @endforeach
    @empty
        <div class="p-10 text-center text-slate-400">Belum ada pemasukan.</div>
    @endforelse
</div>
@endsection
