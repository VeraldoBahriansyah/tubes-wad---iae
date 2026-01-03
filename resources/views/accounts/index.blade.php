@extends('layouts.app')
@section('content')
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
    
    <div class="mb-6">
        <div class="flex items-center gap-2 text-sm text-gray-500 mb-2">
            <i class="ph ph-house"></i>
            <span>></span>
            <span>Akun Keuangan</span>
        </div>
        <h2 class="text-2xl font-bold text-gray-800">Akun Keuangan</h2>
        <p class="text-gray-500 text-sm">Manajemen Akun Keuangan</p>
    </div>

    <div class="mb-6">
        <a href="{{ route('accounts.create') }}" class="inline-flex items-center gap-2 bg-gray-100 hover:bg-gray-200 text-gray-800 px-6 py-3 rounded-xl font-medium transition">
            <span class="text-lg">+</span> Tambah Akun
        </a>
    </div>

    <div class="bg-white rounded-xl shadow-sm overflow-hidden min-h-[400px]">
        <div class="bg-emerald-700 px-6 py-4">
            <h3 class="text-white font-semibold text-lg">Daftar Akun</h3>
        </div>

        <div class="p-0">
            <div class="grid grid-cols-12 gap-4 px-6 py-3 bg-gray-100 text-sm font-bold text-gray-600 border-b border-gray-200">
                <div class="col-span-1">Logo</div>
                <div class="col-span-4">Nama Akun</div>
                <div class="col-span-3">Income Terakhir</div>
                <div class="col-span-3">Transaksi Terakhir</div>
                <div class="col-span-1 text-right">Action</div>
            </div>

            @forelse($accounts as $account)
                @php
                    $currentBalance = $account->balance + ($account->total_income ?? 0) - ($account->total_expense ?? 0);
                @endphp

                <div class="grid grid-cols-12 gap-4 px-6 py-4 items-center border-b border-gray-100 bg-white hover:bg-gray-50 transition-colors">
                    
                    <div class="col-span-1">
                        <div class="w-10 h-10 bg-gray-200 rounded-full flex items-center justify-center text-gray-600 font-bold uppercase text-sm">
                            {{ substr($account->name, 0, 1) }}
                        </div>
                    </div>
                    
                    <div class="col-span-4 flex flex-col justify-center">
                        <div class="flex items-center gap-2">
                            <span class="font-bold text-gray-800 text-base">
                                {{ $account->name }}
                            </span>
                            <span class="bg-emerald-50 text-emerald-700 text-[10px] font-bold px-2 py-0.5 rounded border border-emerald-100">
                                Rp {{ number_format($currentBalance, 0, ',', '.') }}
                            </span>
                        </div>
                        <span class="text-xs text-gray-400 font-normal mt-0.5">{{ $account->type }}</span>
                    </div>

                    <div class="col-span-3">
                        @if($account->latestIncome)
                            <span class="inline-block bg-emerald-400 text-white text-xs font-medium px-2 py-1 rounded">
                                + Rp {{ number_format($account->latestIncome->amount, 0, ',', '.') }}
                            </span>
                            <div class="text-[10px] text-gray-400 mt-1">
                                {{ \Carbon\Carbon::parse($account->latestIncome->date)->format('d M Y') }}
                            </div>
                        @else
                            <span class="text-gray-300 text-xs italic">Belum ada data</span>
                        @endif
                    </div>

                    <div class="col-span-3">
                        @if($account->latestExpense)
                            <div class="w-full max-w-[180px] bg-red-700 text-white text-xs px-3 py-2 rounded-lg flex justify-between items-center shadow-sm">
                                <span>- Rp {{ number_format($account->latestExpense->amount, 0, ',', '.') }}</span>
                            </div>
                            <div class="text-[10px] text-gray-400 mt-1">
                                {{ \Carbon\Carbon::parse($account->latestExpense->date)->format('d M Y') }}
                            </div>
                        @else
                            <span class="text-gray-300 text-xs italic">Belum ada data</span>
                        @endif
                    </div>

                    <div class="col-span-1 flex justify-end gap-2 text-gray-500 relative">
                        <button onclick="openDeleteModal('{{ route('accounts.destroy', $account->id) }}', '{{ $account->name }}')" 
                                class="p-2 hover:bg-red-50 hover:text-red-600 rounded-full transition">
                            <i class="ph ph-trash text-xl"></i>
                        </button>

                        <div class="relative group">
                            <button class="p-2 hover:bg-gray-100 hover:text-emerald-700 rounded-full transition">
                                <i class="ph ph-dots-three-vertical text-xl"></i>
                            </button>
                            <div class="absolute right-0 top-8 w-32 bg-white rounded-lg shadow-xl border border-gray-100 hidden group-hover:block z-10">
                                <a href="{{ route('accounts.show', $account->id) }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-emerald-50 hover:text-emerald-700 first:rounded-t-lg">
                                    Detail
                                </a>
                                <a href="{{ route('accounts.edit', $account->id) }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-emerald-50 hover:text-emerald-700 last:rounded-b-lg">
                                    Edit
                                </a>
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

    <div id="deleteModal" class="fixed inset-0 bg-black/50 hidden z-50 flex items-center justify-center backdrop-blur-sm transition-opacity">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md p-6 transform scale-100">
            <h3 class="text-xl font-bold text-gray-800 mb-2">Hapus Akun?</h3>
            <p class="text-gray-500 mb-6 text-sm leading-relaxed">
                Akun <span id="modalAccountName" class="font-bold text-gray-800"></span> anda akan terhapus, sekaligus informasi yang sudah terintegrasi di dalam sistem.
            </p>
            <div class="flex justify-end gap-3">
                <button onclick="closeDeleteModal()" class="px-5 py-2.5 rounded-xl border border-gray-200 text-gray-600 hover:bg-gray-50 font-medium transition">
                    Batal
                </button>
                <form id="deleteForm" method="POST" action="">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-red-600 text-white hover:bg-red-700 font-medium shadow-lg shadow-red-200 transition">
                        Lanjut
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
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