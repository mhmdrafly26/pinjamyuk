@extends('layouts.app')

@section('content')
<div class="max-w-md mx-auto py-12 px-4 sm:px-6">
    <div class="bg-white p-8 sm:p-10 rounded-3xl shadow-sm border border-gray-100 space-y-6">
        
        <!-- Header -->
        <div class="text-center space-y-2">
            <div class="w-12 h-12 bg-amber-50 text-amber-600 rounded-2xl mx-auto flex items-center justify-center text-lg font-bold shadow-sm">
                <i class="fa-solid fa-lock-open"></i>
            </div>
            <h1 class="text-2xl font-black text-slate-900 tracking-tight">Selamat Datang</h1>
            <p class="text-xs sm:text-sm text-gray-500">Masuk ke akun PINJAMYUK untuk mengelola penyewaan alat.</p>
        </div>

        @if($errors->any())
            <div class="bg-rose-50 border border-rose-200 text-rose-700 p-4 rounded-2xl text-xs sm:text-sm flex items-center space-x-3">
                <i class="fa-solid fa-circle-exclamation text-base"></i>
                <span>{{ $errors->first() }}</span>
            </div>
        @endif

        <!-- Form Login -->
        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf
            <div class="space-y-1">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Alamat Email</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                        <i class="fa-solid fa-envelope text-xs"></i>
                    </span>
                    <input type="email" name="email" value="{{ old('email') }}" required placeholder="nama@email.com" class="w-full bg-gray-50 border border-gray-200 rounded-xl pl-10 pr-4 py-3 text-sm focus:bg-white focus:ring-2 focus:ring-amber-500 focus:outline-none transition">
                </div>
            </div>

            <div class="space-y-1">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Password</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                        <i class="fa-solid fa-key text-xs"></i>
                    </span>
                    <input type="password" name="password" required placeholder="••••••••" class="w-full bg-gray-50 border border-gray-200 rounded-xl pl-10 pr-4 py-3 text-sm focus:bg-white focus:ring-2 focus:ring-amber-500 focus:outline-none transition">
                </div>
            </div>

            <button type="submit" class="w-full bg-amber-500 hover:bg-amber-600 text-slate-950 font-bold py-3.5 rounded-xl text-sm transition shadow-lg shadow-amber-500/20 flex items-center justify-center space-x-2">
                <span>Masuk ke Akun</span>
                <i class="fa-solid fa-arrow-right text-xs"></i>
            </button>
        </form>

        <!-- Pindah ke Register -->
        <div class="text-center text-xs text-gray-500 pt-4 border-t border-gray-100">
            Belum punya akun? <a href="{{ route('register') }}" class="text-amber-600 font-bold hover:underline">Daftar sekarang</a>
        </div> 
</div>
@endsection