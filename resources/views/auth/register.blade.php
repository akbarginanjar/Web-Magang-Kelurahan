@extends('layouts.app')
@section('title', 'Daftar Akun')
@section('content')
<section class="min-h-[calc(100vh-4rem)] flex items-center justify-center px-4 py-16">
    <div class="w-full max-w-md bg-white rounded-2xl shadow-elegant border border-gray-100 p-10">
        <h1 class="font-display text-3xl text-primary text-center mb-2">Buat Akun</h1>
        <p class="text-center text-gray-500 text-sm mb-8">Langkah pertama untuk mendaftar magang</p>
        <form method="POST" action="{{ route('register') }}" class="space-y-4">@csrf
            <div>
                <label class="text-sm font-medium block mb-1">Nama Lengkap</label>
                <input name="name" required value="{{ old('name') }}"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-accent">
            </div>
            <div>
                <label class="text-sm font-medium block mb-1">Email</label>
                <input name="email" type="email" required value="{{ old('email') }}"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-accent">
            </div>
            <div>
                <label class="text-sm font-medium block mb-1">Password (min. 8 karakter)</label>
                <input name="password" type="password" required
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-accent">
            </div>
            <div>
                <label class="text-sm font-medium block mb-1">Konfirmasi Password</label>
                <input name="password_confirmation" type="password" required
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-accent">
            </div>
            <button class="w-full py-3 bg-primary text-white rounded-lg font-semibold hover:bg-primary-light">Daftar</button>
        </form>
        <p class="text-center text-sm text-gray-500 mt-6">Sudah punya akun?
            <a href="{{ route('login') }}" class="text-accent font-medium hover:underline">Masuk</a>
        </p>
    </div>
</section>
@endsection
