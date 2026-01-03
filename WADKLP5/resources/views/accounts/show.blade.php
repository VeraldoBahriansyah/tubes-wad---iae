@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="flex items-center gap-2 text-sm text-gray-500 mb-6">
        <i class="ph ph-house"></i>
        <span>></span>
        <a href="{{ route('accounts.index') }}" class="hover:underline">Akun Keuangan</a>
        <span>></span>
        <span>Detail Akun</span>
    </div>

    <h2 class="text-2xl font-bold text-gray-800 mb-6">Detail Akun Keuangan</h2>

    <div class="bg-white rounded-2xl shadow-sm p-8">
        <h3 class="text-center text-gray-500 mb-8 border-b pb-4">Informasi Akun</h3>

        <div class="grid grid-cols-2 gap-6 mb-6">
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Akun Keuangan</label>
                <div class="bg-gray-100 rounded-lg px-4 py-3 text-gray-800">{{ $account->type }}</div>
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Akun</label>
                <div class="bg-gray-100 rounded-lg px-4 py-3 text-gray-800">{{ $account->name }}</div>
            </div>
        </div>

        <div class="mb-6">
            <label class="block text-sm font-semibold text-gray-700 mb-2">Nominal Saat Ini</label>
            <div class="bg-gray-100 rounded-lg px-4 py-3 text-gray-800">Rp {{ number_format($account->balance, 0, ',', '.') }}</div>
        </div>

        <div class="mb-6">
            <label class="block text-sm font-semibold text-gray-700 mb-2">Catatan</label>
            <div class="bg-gray-100 rounded-lg px-4 py-3 text-gray-800 min-h-[100px]">
                {{ $account->description ?? 'Tidak ada catatan' }}
            </div>
        </div>

        <div class="flex justify-end">
            <a href="{{ route('accounts.edit', $account->id) }}" class="bg-emerald-700 hover:bg-emerald-800 text-white px-6 py-2 rounded-lg transition">
                Edit Akun
            </a>
        </div>
    </div>
</div>
@endsection