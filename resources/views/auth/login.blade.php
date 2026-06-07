@extends('layouts.app')
@section('title', 'Masuk Akun')
@section('content')
<section class="min-h-[calc(100vh-4rem)] flex items-center justify-center px-4 py-16">
    <div class="w-full max-w-md bg-white rounded-2xl shadow-elegant border border-gray-100 p-10">
        <h1 class="font-display text-3xl text-primary text-center mb-2">Masuk Akun</h1>
        <p class="text-center text-gray-500 text-sm mb-8">Pantau status pendaftaran Anda</p>
        <form method="POST" action="{{ route('login') }}" class="space-y-4">@csrf
            <div>
                <label class="text-sm font-medium block mb-1">Email</label>
                <input name="email" type="email" required value="{{ old('email') }}"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-accent">
            </div>
            <div>
                <label class="text-sm font-medium block mb-1">Password</label>
                <input name="password" type="password" required
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-accent">
            </div>
            <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="remember"> Ingat saya</label>
            <button class="w-full py-3 bg-primary text-white rounded-lg font-semibold hover:bg-primary-light">Masuk</button>
        </form>
        <p class="text-center text-sm text-gray-500 mt-6">Belum punya akun?
            <a href="{{ route('register') }}" class="text-accent font-medium hover:underline">Daftar di sini</a>
        </p>
    </div>
</section>
@endsection
