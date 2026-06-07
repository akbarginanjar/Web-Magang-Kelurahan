@extends('layouts.app')
@section('title', 'Informasi Magang')
@section('content')
<section class="container mx-auto px-4 py-12 max-w-4xl">
    <p class="text-accent text-sm uppercase tracking-widest font-semibold mb-3">Informasi</p>
    <h1 class="font-display text-4xl text-primary mb-3">Persyaratan & Berkas Magang</h1>
    <p class="text-gray-600 mb-10">Pastikan Anda memenuhi seluruh persyaratan berikut sebelum mengajukan pendaftaran.</p>

    <div class="bg-white rounded-2xl p-8 shadow-elegant border border-gray-100 mb-6">
        <h2 class="font-display text-2xl text-primary mb-4">Persyaratan Umum</h2>
        <ul class="space-y-3 text-sm">
            <li>✓ Mahasiswa aktif atau siswa SMK/SMA</li>
            <li>✓ Periode magang minimal 1 bulan, maksimal 4 bulan</li>
            <li>✓ Berkelakuan baik dan bersedia mengikuti tata tertib kantor</li>
            <li>✓ Memiliki surat pengantar dari kampus/sekolah</li>
        </ul>
    </div>

    <div class="bg-white rounded-2xl p-8 shadow-elegant border border-gray-100">
        <h2 class="font-display text-2xl text-primary mb-4">Berkas yang Harus Diunggah</h2>
        <p class="text-sm text-gray-600 mb-4">Semua berkas dalam format <strong>PDF</strong> dengan ukuran maksimal <strong>2 MB</strong> per file.</p>
        <ol class="space-y-3 text-sm list-decimal list-inside">
            <li>Curriculum Vitae (CV)</li>
            <li>Surat Pengantar dari Kampus/Sekolah</li>
            <li>Scan KTP atau Kartu Pelajar</li>
            <li>Transkrip Nilai atau Rapor</li>
        </ol>
    </div>

    <div class="text-center mt-10">
        <a href="{{ route('register') }}" class="inline-block px-8 py-3 bg-primary text-white rounded-lg font-semibold hover:bg-primary-light">Mulai Pendaftaran</a>
    </div>
</section>
@endsection
