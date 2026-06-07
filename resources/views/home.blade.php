@extends('layouts.app')
@section('title', 'Pendaftaran Magang — Kelurahan Inhoftank')
@section('content')
<section class="gradient-hero text-white">
    <div class="container mx-auto px-4 py-20 md:py-28 grid md:grid-cols-2 gap-10 items-center">
        <div>
            <p class="text-accent text-sm uppercase tracking-widest font-semibold mb-3">Pemerintah Kota Bandung</p>
            <h1 class="font-display text-4xl md:text-6xl leading-tight">Daftar Magang di <span class="text-accent">Kelurahan Inhoftank</span></h1>
            <p class="text-white/80 mt-5 max-w-lg">Sistem pendaftaran magang online untuk pelajar & mahasiswa. Cepat, transparan, dan paperless.</p>
            <div class="flex gap-3 mt-8">
                <a href="{{ route('register') }}" class="px-6 py-3 bg-accent text-primary rounded-lg font-semibold hover:bg-accent-light">Daftar Sekarang</a>
                <a href="{{ route('informasi') }}" class="px-6 py-3 border border-white/30 rounded-lg hover:bg-white/10">Lihat Informasi</a>
            </div>
        </div>
        <div class="bg-white/5 border border-white/10 rounded-3xl p-8 backdrop-blur">
            <p class="font-display text-2xl text-accent mb-4">Alur Pendaftaran</p>
            <ol class="space-y-4 text-sm">
                @foreach(['Buat akun & login', 'Isi formulir & unggah dokumen', 'Verifikasi oleh admin', 'Pantau status di dasbor'] as $i => $step)
                <li class="flex gap-3 items-start">
                    <span class="w-7 h-7 rounded-full bg-accent text-primary font-bold flex items-center justify-center shrink-0">{{ $i+1 }}</span>
                    <span class="pt-1">{{ $step }}</span>
                </li>
                @endforeach
            </ol>
        </div>
    </div>
</section>

<section class="container mx-auto px-4 py-16 grid md:grid-cols-3 gap-6">
    @foreach([
        ['Online & Paperless', 'Tidak perlu datang langsung. Upload semua berkas dari rumah.'],
        ['Transparan', 'Pantau status pendaftaran real-time di dasbor pribadi.'],
        ['Cepat', 'Verifikasi 1–3 hari kerja oleh tim Kelurahan Inhoftank.'],
    ] as $f)
    <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-elegant">
        <div class="w-12 h-12 rounded-xl bg-accent/15 text-accent flex items-center justify-center mb-4 font-display text-xl">★</div>
        <p class="font-display text-xl text-primary mb-2">{{ $f[0] }}</p>
        <p class="text-sm text-gray-600">{{ $f[1] }}</p>
    </div>
    @endforeach
</section>
@endsection
