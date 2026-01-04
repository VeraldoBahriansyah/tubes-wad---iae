@extends('layouts.auth')
@section('title', 'Login - FinanceMhs')

@section('content')
<div class="min-h-screen flex items-center justify-center px-6">
    <div class="w-full max-w-[980px] grid grid-cols-1 md:grid-cols-2 gap-6">
        {{-- Left: Branding --}}
        <div class="hidden md:flex flex-col justify-between bg-white border border-slate-100 rounded-[28px] p-10 shadow-sm">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 rounded-2xl bg-emerald-600 flex items-center justify-center text-white font-bold text-xl">F</div>
                <div>
                    <div class="text-lg font-semibold text-slate-900 leading-tight">FinanceMhs</div>
                    <div class="text-sm text-slate-400">Personal Finance</div>
                </div>
            </div>

            <div class="mt-12">
                <div class="text-3xl font-bold text-slate-900 leading-tight">Kelola keuanganmu<br>lebih rapi & tenang.</div>
                <div class="text-slate-400 mt-3">Pemasukan, pengeluaran, target tabungan, dan anggaran dalam satu tempat.</div>
            </div>

            <div class="text-xs text-slate-400">© {{ date('Y') }} FinanceMhs</div>
        </div>

        {{-- Right: Form --}}
        <div class="bg-white border border-slate-100 rounded-[28px] p-8 md:p-10 shadow-sm">
            <div class="mb-7">
                <div class="text-2xl font-bold text-slate-900">Login</div>
                <div class="text-sm text-slate-400 mt-1">Masuk untuk melanjutkan.</div>
            </div>

            @if(session('success'))
                <div class="mb-5 rounded-2xl bg-emerald-50 border border-emerald-100 px-4 py-3 text-sm text-emerald-700">
                    {{ session('success') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.post') }}" class="space-y-4">
                @csrf

                <div>
                    <label class="text-sm font-semibold text-slate-700">Email</label>
                    <div class="mt-2 relative">
                        <i class="ph ph-envelope-simple absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
                        <input type="email" name="email" value="{{ old('email') }}" placeholder="email@contoh.com"
                               class="w-full h-12 pl-11 pr-4 rounded-2xl border border-slate-200 bg-[#F6F8FB]
                                      outline-none focus:ring-2 focus:ring-emerald-200">
                    </div>
                    @error('email')<div class="text-xs text-rose-600 mt-2">{{ $message }}</div>@enderror
                </div>

                <div>
                    <label class="text-sm font-semibold text-slate-700">Password</label>
                    <div class="mt-2 relative">
                        <i class="ph ph-lock-key absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
                        <input type="password" name="password" placeholder="••••••••"
                               class="w-full h-12 pl-11 pr-4 rounded-2xl border border-slate-200 bg-[#F6F8FB]
                                      outline-none focus:ring-2 focus:ring-emerald-200">
                    </div>
                    @error('password')<div class="text-xs text-rose-600 mt-2">{{ $message }}</div>@enderror
                </div>

                <div class="flex items-center justify-between pt-1">
                    <label class="flex items-center gap-2 text-sm text-slate-500">
                        <input type="checkbox" name="remember"
                               class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-200">
                        Remember me
                    </label>
                    <a href="#" class="text-sm text-emerald-700 hover:underline">Lupa password?</a>
                </div>

                <button class="w-full h-12 rounded-2xl bg-emerald-600 text-white font-semibold hover:bg-emerald-700 shadow-sm">
                    Login
                </button>

                <div class="text-sm text-slate-500 text-center">
                    Belum punya akun?
                    <a href="{{ route('register') }}" class="text-emerald-700 font-semibold hover:underline">Register</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
