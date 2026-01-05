@extends('layouts.app')
@section('content')
    {{-- Notification --}}
    @if(session('success'))
        <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl flex items-center gap-3 shadow-sm" role="alert">
            <div class="w-8 h-8 bg-emerald-100 rounded-full flex items-center justify-center flex-shrink-0">
                <i class="ph ph-check-circle text-emerald-600 text-xl"></i>
            </div>
            <div>
                <strong class="font-bold text-sm block">Success!</strong>
                <span class="block text-sm">{{ session('success') }}</span>
            </div>
            <button onclick="this.parentElement.remove()" class="ml-auto text-emerald-500 hover:text-emerald-700">
                <i class="ph ph-x text-lg"></i>
            </button>
        </div>
    @endif
    
    {{-- Header --}}
    <div class="mb-6">
        <div class="flex items-center gap-2 text-sm text-gray-500 mb-2">
            <i class="ph ph-house"></i>
            <span>></span>
            <span>Akun Keuangan</span>
        </div>
        <h2 class="text-2xl font-bold text-gray-800">Akun Keuangan</h2>
        <p class="text-gray-500 text-sm">Manajemen Akun Keuangan</p>
    </div>

    {{-- Add Button --}}
    <div class="mb-6">
        <a href="{{ route('accounts.create') }}" class="inline-flex items-center gap-2 bg-emerald-700 hover:bg-emerald-500 text-white px-6 py-3 rounded-xl font-medium transition">
            <span class="text-lg">+</span> Tambah Akun
        </a>
    </div>

    {{-- Main List --}}
    <div class="bg-white rounded-xl shadow-sm overflow-hidden min-h-[400px]">
        <div class="bg-emerald-700 px-6 py-4">
            <h3 class="text-white font-semibold text-lg">Daftar Akun</h3>
        </div>

        <div class="p-0">
            {{-- Table Header (Updated Columns) --}}
            <div class="grid grid-cols-12 gap-2 px-6 py-3 bg-gray-100 text-sm font-bold text-gray-600 border-b border-gray-200">
                <div class="col-span-1 flex justify-center">Logo</div>
                <div class="col-span-3">Nama Akun & Saldo</div>
                <div class="col-span-2">Deskripsi</div> {{-- KOLOM BARU --}}
                <div class="col-span-2">Income Terakhir</div>
                <div class="col-span-2">Expense Terakhir</div>
                <div class="col-span-2 text-right">Action</div>
            </div>

            {{-- LOOP START --}}
            @forelse($accounts as $account)
                @php
                    $currentBalance = $account->balance + ($account->total_income ?? 0) - ($account->total_expense ?? 0);
                @endphp

                <div class="group border-b border-gray-100 bg-white hover:bg-gray-50 transition-colors">
                    
                    {{-- Main Row --}}
                    <div class="grid grid-cols-12 gap-2 px-6 py-4 items-center">
                        
                        {{-- 1. Logo --}}
                        <div class="col-span-1 flex justify-center">
                            <div class="w-10 h-10 bg-gray-200 rounded-full flex items-center justify-center text-gray-600 font-bold uppercase text-sm">
                                {{ substr($account->name, 0, 1) }}
                            </div>
                        </div>
                        
                        {{-- 2. Nama Akun & Saldo --}}
                        <div class="col-span-3 flex flex-col justify-center">
                            <div class="flex items-center gap-2 mb-1">
                                <span class="font-bold text-gray-800 text-sm truncate">{{ $account->name }}</span>
                                <span class="inline-flex items-center justify-center h-6 px-2 rounded-md bg-emerald-50 border border-emerald-100 text-emerald-700 font-bold text-[10px] shadow-sm">
                                    Rp {{ number_format($currentBalance, 0, ',', '.') }}
                                </span>
                            </div>
                            <div class="text-xs text-gray-400">{{ $account->type }}</div>
                        </div>

                        {{-- 3. Deskripsi Akun (KOLOM BARU) --}}
                        <div class="col-span-2">
                            <div class="text-xs text-gray-600 leading-relaxed line-clamp-2" title="{{ $account->description }}">
                                {{ $account->description ?? '-' }}
                            </div>
                        </div>

                        {{-- 4. Income Terakhir --}}
                        <div class="col-span-2">
                            @if($account->latestIncome)
                                <div class="flex flex-col gap-1">
                                    <div class="inline-flex items-center justify-center h-7 px-2 rounded-lg bg-emerald-500 text-white font-bold text-[10px] w-fit shadow-sm">
                                        + {{ number_format($account->latestIncome->amount, 0, ',', '.') }}
                                    </div>
                                    <div class="text-[10px] text-gray-500 truncate max-w-[120px]" title="{{ $account->latestIncome->description }}">
                                        {{ $account->latestIncome->description ?? 'Pemasukan' }}
                                    </div>
                                    <div class="text-[9px] text-gray-400">
                                        {{ \Carbon\Carbon::parse($account->latestIncome->date)->translatedFormat('d M') }}
                                    </div>
                                </div>
                            @else
                                <span class="text-gray-300 text-xs italic">Belum ada data</span>
                            @endif
                        </div>

                        {{-- 5. Expense Terakhir --}}
                        <div class="col-span-2">
                            @if($account->latestExpense)
                                <div class="flex flex-col gap-1">
                                    <div class="inline-flex items-center justify-center h-7 px-2 rounded-lg bg-rose-600 text-white font-bold text-[10px] w-fit shadow-sm">
                                        - {{ number_format($account->latestExpense->amount, 0, ',', '.') }}
                                    </div>
                                    <div class="text-[10px] text-gray-500 truncate max-w-[120px]" title="{{ $account->latestExpense->description }}">
                                        {{ $account->latestExpense->description ?? 'Pengeluaran' }}
                                    </div>
                                    <div class="text-[9px] text-gray-400">
                                        {{ \Carbon\Carbon::parse($account->latestExpense->date)->translatedFormat('d M') }}
                                    </div>
                                </div>
                            @else
                                <span class="text-gray-300 text-xs italic">Belum ada data</span>
                            @endif
                        </div>

                        {{-- 6. Action Buttons --}}
                        <div class="col-span-2 flex justify-end gap-1 text-gray-500 relative">
                            <button onclick="toggleHistory({{ $account->id }})" 
                                    id="btn-{{ $account->id }}"
                                    class="p-1.5 hover:bg-gray-100 hover:text-gray-800 rounded-lg transition transform duration-200" 
                                    title="Lihat Riwayat">
                                <i class="ph ph-caret-down text-lg"></i>
                            </button>

                            <button onclick="openDeleteModal('{{ route('accounts.destroy', $account->id) }}', '{{ $account->name }}')" 
                                    class="p-1.5 hover:bg-rose-50 hover:text-rose-600 rounded-lg transition" title="Hapus">
                                <i class="ph ph-trash text-lg"></i>
                            </button>

                            <a href="{{ route('accounts.edit', $account->id) }}" 
                               class="p-1.5 hover:bg-emerald-50 hover:text-emerald-700 rounded-lg transition" title="Edit">
                                <i class="ph ph-pencil-simple text-lg"></i>
                            </a>
                        </div>
                    </div>

                    {{-- HIDDEN HISTORY SECTION (Sama seperti sebelumnya) --}}
                    <div id="history-{{ $account->id }}" class="hidden bg-gray-50 border-t border-gray-100 shadow-inner">
                        <div class="px-6 py-4">
                            <div class="flex justify-between items-center mb-3">
                                <h4 class="text-xs font-bold text-gray-500 uppercase tracking-wide">Riwayat Transaksi</h4>
                                <span class="text-[10px] text-gray-400">50 Transaksi Terakhir</span>
                            </div>

                            <div class="max-h-60 overflow-y-auto pr-2 scrollbar-thin scrollbar-thumb-gray-300 scrollbar-track-transparent">
                                @if($account->transactions->isNotEmpty())
                                    <div class="space-y-2">
                                        @foreach($account->transactions as $trx)
                                            <div class="flex items-center justify-between bg-white p-3 rounded-lg border border-gray-100 shadow-sm hover:shadow-md transition">
                                                <div class="flex items-center gap-3">
                                                    <div class="w-8 h-8 rounded-full flex items-center justify-center {{ $trx->type == 'income' ? 'bg-emerald-100 text-emerald-600' : 'bg-rose-100 text-rose-600' }}">
                                                        <i class="ph {{ $trx->type == 'income' ? 'ph-arrow-down-left' : 'ph-arrow-up-right' }}"></i>
                                                    </div>
                                                    <div>
                                                        {{-- Fix: Pastikan fallback jika null --}}
                                                        <div class="text-sm font-semibold text-gray-800">{{ $trx->description ?? 'Tanpa Keterangan' }}</div>
                                                        <div class="text-[10px] text-gray-400">
                                                            {{ \Carbon\Carbon::parse($trx->date)->translatedFormat('d F Y') }} • {{ $trx->kategori ?? 'Umum' }}
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="text-sm font-bold {{ $trx->type == 'income' ? 'text-emerald-600' : 'text-rose-600' }}">
                                                    {{ $trx->type == 'income' ? '+' : '-' }} Rp {{ number_format($trx->amount, 0, ',', '.') }}
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <div class="text-center py-4 text-gray-400 text-xs italic">
                                        Belum ada riwayat transaksi untuk akun ini.
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="flex flex-col items-center justify-center py-16 text-center">
                    <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mb-4">
                        <i class="ph ph-wallet text-3xl text-gray-300"></i>
                    </div>
                    <h3 class="text-gray-800 font-medium">Belum ada akun</h3>
                    <p class="text-gray-400 text-sm mt-1">Silakan tambahkan akun keuangan baru.</p>
                </div>
            @endforelse
        </div>
    </div>

    {{-- Delete Modal & Script (Tidak Berubah) --}}
    <div id="deleteModal" class="fixed inset-0 bg-black/50 hidden z-50 flex items-center justify-center backdrop-blur-sm transition-opacity">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md p-6">
            <h3 class="text-xl font-bold text-gray-800 mb-2">Hapus Akun?</h3>
            <p class="text-gray-500 mb-6 text-sm">
                Akun <span id="modalAccountName" class="font-bold text-gray-800"></span> akan dihapus beserta datanya.
            </p>
            <div class="flex justify-end gap-3">
                <button onclick="closeDeleteModal()" class="px-5 py-2.5 rounded-xl border border-gray-200 text-gray-600 hover:bg-gray-50 font-medium">Batal</button>
                <form id="deleteForm" method="POST" action="">
                    @csrf @method('DELETE')
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-red-600 text-white hover:bg-red-700 font-medium shadow-lg shadow-red-200">Lanjut</button>
                </form>
            </div>
        </div>
    </div>

    <script>
        function toggleHistory(id) {
            const el = document.getElementById('history-' + id);
            const btn = document.getElementById('btn-' + id);
            if (el.classList.contains('hidden')) {
                el.classList.remove('hidden');
                btn.style.transform = 'rotate(180deg)';
                btn.classList.add('bg-gray-100');
            } else {
                el.classList.add('hidden');
                btn.style.transform = 'rotate(0deg)';
                btn.classList.remove('bg-gray-100');
            }
        }
        function openDeleteModal(actionUrl, accountName) {
            document.getElementById('deleteForm').action = actionUrl;
            document.getElementById('modalAccountName').innerText = accountName;
            document.getElementById('deleteModal').classList.remove('hidden');
        }
        function closeDeleteModal() {
            document.getElementById('deleteModal').classList.add('hidden');
        }
    </script>
@endsection