@extends('layouts.app')

@section('content')
    <div class="mb-6">
        <div class="flex items-center gap-2 text-sm text-gray-500 mb-2">
            <i class="ph ph-house"></i>
            <span>></span>
            <a href="{{ route('accounts.index') }}" class="hover:underline">Akun Keuangan</a>
            <span>></span>
            <span>Tambah Akun</span>
        </div>
        <h2 class="text-2xl font-bold text-gray-800">Tambah Akun Keuangan</h2>
        <p class="text-gray-500 text-sm">Manajemen Akun Keuangan</p>
    </div>

    <div class="flex justify-center">
        <div class="w-full max-w-3xl bg-white rounded-2xl shadow-sm p-8">
            <h3 class="text-center text-gray-500 mb-8">Akun Keuangan</h3>

            <form action="{{ route('accounts.store') }}" method="POST">
                @csrf
                <div class="grid grid-cols-2 gap-6 mb-6">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Akun Keuangan</label>
                        <select name="type" class="w-full bg-gray-100 border-none rounded-lg px-4 py-3 text-gray-700 focus:ring-2 focus:ring-emerald-500">
                            <option value="">Pilih Akun</option>
                            <option value="Bank">Bank</option>
                            <option value="E-Wallet">E-Wallet</option>
                            <option value="Tunai">Tunai</option>
                        </select>
                        
                    </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Akun / Bank</label>
                            <select name="name" class="w-full bg-gray-100 border-none rounded-lg px-4 py-3 text-gray-700 focus:ring-2 focus:ring-emerald-500" required>
                                <option value="" disabled selected>-- Pilih Nama Bank / E-Wallet --</option>
                                
                                {{-- Option 1: Cash / Tunai --}}
                                <optgroup label="Umum">
                                    <option value="Tunai">Tunai / Cash</option>
                                    <option value="Lainnya">Lainnya</option>
                                </optgroup>

                                {{-- Option 2: E-Wallets (From your Controller Manual List) --}}
                                <optgroup label="E-Wallet">
                                    @foreach($ewallets as $wallet)
                                        <option value="{{ $wallet['name'] }}">{{ $wallet['name'] }}</option>
                                    @endforeach
                                </optgroup>

                                {{-- Option 3: Banks (From your Controller API) --}}
                                <optgroup label="Bank">
                                    @foreach($banks as $bank)
                                        <option value="{{ $bank['name'] }}">{{ $bank['name'] }}</option>
                                    @endforeach
                                </optgroup>
                            </select>
                        </div>
                </div>

                <div class="mb-6">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Nominal Awal</label>
                    <div class="w-1/2">
                        <input type="number" name="balance" placeholder="Isi Nominal Akun Anda" class="w-full bg-gray-100 border-none rounded-lg px-4 py-3 text-gray-700 focus:ring-2 focus:ring-emerald-500">
                    </div>
                </div>

                <div class="mb-8">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Catatan (opsional)</label>
                    <textarea name="description" rows="4" placeholder="Tambahkan catatan..." class="w-full bg-gray-100 border-none rounded-lg px-4 py-3 text-gray-700 focus:ring-2 focus:ring-emerald-500"></textarea>
                    <p class="text-xs text-gray-400 mt-2">Catatan membantu mengenai informasi detail anda</p>
                </div>

                <div class="flex gap-4">
                    <button type="submit" class="bg-emerald-700 hover:bg-emerald-800 text-white font-semibold px-8 py-3 rounded-lg transition">
                        Simpan
                    </button>
                    <a href="{{ route('accounts.index') }}" class="bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold px-8 py-3 rounded-lg transition">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection