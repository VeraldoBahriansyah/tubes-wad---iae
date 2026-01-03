@extends('layouts.auth')
@section('title', 'Register - FinanceMhs')

@section('content')
<div class="min-h-screen flex items-center justify-center px-6">
    <div class="w-full max-w-[720px] bg-white border border-slate-100 rounded-[28px] p-8 md:p-10 shadow-sm">
        <div class="flex items-center gap-3 mb-7">
            <div class="w-11 h-11 rounded-2xl bg-emerald-600 flex items-center justify-center text-white font-bold text-lg">F</div>
            <div>
                <div class="text-lg font-semibold text-slate-900 leading-tight">FinanceMhs</div>
                <div class="text-sm text-slate-400">Personal Finance</div>
            </div>
        </div>

        <div class="mb-6">
            <div class="text-2xl font-bold text-slate-900">Buat Akun</div>
            <div class="text-sm text-slate-400 mt-1">Register untuk mulai mencatat keuangan.</div>
        </div>

        <form method="POST" action="{{ route('register.post') }}" class="space-y-4">
            @csrf

            <div>
                <label class="text-sm font-semibold text-slate-700">Nama</label>
                <input type="text" name="name" value="{{ old('name') }}" placeholder="Nama kamu"
                       class="mt-2 w-full h-12 px-4 rounded-2xl border border-slate-200 bg-[#F6F8FB]
                              outline-none focus:ring-2 focus:ring-emerald-200">
                @error('name')<div class="text-xs text-rose-600 mt-2">{{ $message }}</div>@enderror
            </div>

            <div>
                <label class="text-sm font-semibold text-slate-700">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" placeholder="email@contoh.com"
                       class="mt-2 w-full h-12 px-4 rounded-2xl border border-slate-200 bg-[#F6F8FB]
                              outline-none focus:ring-2 focus:ring-emerald-200">
                @error('email')<div class="text-xs text-rose-600 mt-2">{{ $message }}</div>@enderror
            </div>

            <div>
                <label class="text-sm font-semibold text-slate-700">Password</label>
                <input type="password" name="password" placeholder="Minimal 8 karakter"
                       class="mt-2 w-full h-12 px-4 rounded-2xl border border-slate-200 bg-[#F6F8FB]
                              outline-none focus:ring-2 focus:ring-emerald-200">
                @error('password')<div class="text-xs text-rose-600 mt-2">{{ $message }}</div>@enderror
            </div>

            <div>
                <label class="text-sm font-semibold text-slate-700">Konfirmasi Password</label>
                <input type="password" name="password_confirmation" placeholder="Ulangi password"
                       class="mt-2 w-full h-12 px-4 rounded-2xl border border-slate-200 bg-[#F6F8FB]
                              outline-none focus:ring-2 focus:ring-emerald-200">
            </div>

            <button class="w-full h-12 rounded-2xl bg-emerald-600 text-white font-semibold hover:bg-emerald-700 shadow-sm">
                Register
            </button>

            <div class="text-sm text-slate-500 text-center">
                Sudah punya akun?
                <a href="{{ route('login') }}" class="text-emerald-700 font-semibold hover:underline">Login</a>
            </div>
        </form>
    </div>
</div>
@endsection
