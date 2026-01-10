@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="flex items-center gap-2 text-sm text-gray-500 mb-6">
        <i class="ph ph-house"></i>
        <span>></span>
        <a href="{{ route('accounts.index') }}" class="hover:underline">Akun Keuangan</a>
        <span>></span>
        <span>Edit Akun</span>
    </div>

    <h2 class="text-2xl font-bold text-gray-800 mb-6">Edit Akun Keuangan</h2>

    <div class="bg-white rounded-2xl shadow-sm p-8">
        <form action="{{ route('accounts.update', $account->id) }}" method="POST">
            @csrf
            @method('PUT') <div class="grid grid-cols-2 gap-6 mb-6">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Akun Keuangan</label>
                    <select name="type" class="w-full bg-gray-100 border-none rounded-lg px-4 py-3">
                        <option value="Bank" {{ $account->type == 'Bank' ? 'selected' : '' }}>Bank</option>
                        <option value="E-Wallet" {{ $account->type == 'E-Wallet' ? 'selected' : '' }}>E-Wallet</option>
                        <option value="Tunai" {{ $account->type == 'Tunai' ? 'selected' : '' }}>Tunai</option>
                    </select>
                </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Akun / Bank</label>
                        <select name="name" class="w-full bg-gray-100 border-none rounded-lg px-4 py-3 text-gray-700 focus:ring-2 focus:ring-emerald-500" required>
                            
                            {{-- Umum --}}
                            <optgroup label="Umum">
                                <option value="Tunai" {{ $account->name == 'Tunai' ? 'selected' : '' }}>Tunai / Cash</option>
                                <option value="Lainnya" {{ $account->name == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                            </optgroup>

                            {{-- E-Wallets --}}
                            <optgroup label="E-Wallet">
                                @foreach($ewallets as $wallet)
                                    <option value="{{ $wallet['name'] }}" {{ $account->name == $wallet['name'] ? 'selected' : '' }}>
                                        {{ $wallet['name'] }}
                                    </option>
                                @endforeach
                            </optgroup>

                            {{-- Banks --}}
                            <optgroup label="Bank">
                                @foreach($banks as $bank)
                                    <option value="{{ $bank['name'] }}" {{ $account->name == $bank['name'] ? 'selected' : '' }}>
                                        {{ $bank['name'] }}
                                    </option>
                                @endforeach
                            </optgroup>
                        </select>
                    </div>
            </div>

            <div class="mb-6">
                <label class="block text-sm font-semibold text-gray-700 mb-2">Catatan</label>
                <textarea name="description" rows="4" class="w-full bg-gray-100 border-none rounded-lg px-4 py-3">{{ $account->description }}</textarea>
            </div>

            <div class="flex gap-4">
                <button type="submit" class="bg-emerald-700 text-white px-8 py-3 rounded-lg hover:bg-emerald-800">Simpan</button>
                <a href="{{ route('accounts.index') }}" class="bg-gray-100 text-gray-700 px-8 py-3 rounded-lg hover:bg-gray-200">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection