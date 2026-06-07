@extends('layouts.app')
@section('title', 'Status Pendaftaran')
@section('content')
@php
    $statusColor = ['menunggu' => 'warning', 'diterima' => 'success', 'ditolak' => 'danger'][$pendaftar->status];
    $statusLabel = ucfirst($pendaftar->status);
    $tahapan = [
        ['Pendaftaran Diterima', 'Berkas Anda telah masuk ke sistem.', true, $pendaftar->created_at->format('d M Y')],
        ['Verifikasi Berkas', 'Admin sedang meninjau dokumen.', $pendaftar->status !== 'menunggu' || $pendaftar->dokumens->where('status', '!=', 'ditinjau')->count() > 0, $pendaftar->diverifikasi_at?->format('d M Y') ?? '—'],
        ['Pengumuman Hasil', 'Status final ditampilkan di sini.', in_array($pendaftar->status, ['diterima','ditolak']), $pendaftar->diverifikasi_at?->format('d M Y') ?? '—'],
    ];
@endphp

<section class="gradient-hero text-white py-12">
    <div class="container mx-auto px-4">
        <p class="text-accent text-sm uppercase tracking-widest font-semibold mb-2">Dasbor Pendaftar</p>
        <h1 class="font-display text-4xl">Halo, {{ $pendaftar->nama_lengkap }} 👋</h1>
        <p class="text-white/70 mt-2">Ringkasan permohonan magang Anda</p>
    </div>
</section>

<section class="container mx-auto px-4 -mt-8 mb-10">
    <div class="bg-white rounded-2xl shadow-elegant border border-gray-100 p-8 grid md:grid-cols-3 gap-6 items-center">
        <div class="md:col-span-2">
            <span class="inline-block bg-{{ $statusColor }}/15 text-{{ $statusColor }} px-3 py-1 rounded-full text-xs font-semibold uppercase tracking-wider mb-2">{{ $statusLabel }}</span>
            <h2 class="font-display text-2xl text-primary">
                @if($pendaftar->status === 'menunggu') Permohonan sedang diproses
                @elseif($pendaftar->status === 'diterima') Selamat! Permohonan Anda diterima
                @else Mohon maaf, permohonan Anda ditolak
                @endif
            </h2>
            @if($pendaftar->catatan_admin)
                <p class="text-sm text-gray-600 mt-2"><strong>Catatan admin:</strong> {{ $pendaftar->catatan_admin }}</p>
            @endif
        </div>
        <div class="bg-gray-50 rounded-xl p-5">
            <p class="text-xs uppercase tracking-wider text-gray-500 mb-1">No. Pendaftaran</p>
            <p class="font-display text-2xl text-primary font-bold">{{ $pendaftar->kode_pendaftaran }}</p>
            <p class="text-xs text-gray-500 mt-2">Diajukan {{ $pendaftar->created_at->format('d M Y') }}</p>
        </div>
    </div>
</section>

<section class="container mx-auto px-4 grid lg:grid-cols-3 gap-6 mb-16">
    <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-elegant">
        <h3 class="font-display text-xl text-primary mb-4">Data Pemohon</h3>
        <ul class="text-sm space-y-3">
            <li><strong>Institusi:</strong> {{ $pendaftar->institusi }}</li>
            <li><strong>NIM/NIS:</strong> {{ $pendaftar->nim_nis }}</li>
            <li><strong>WhatsApp:</strong> {{ $pendaftar->no_whatsapp }}</li>
            <li><strong>Bidang:</strong> {{ $pendaftar->bidang_minat }}</li>
            <li><strong>Periode:</strong> {{ $pendaftar->tanggal_mulai->format('d M Y') }} – {{ $pendaftar->tanggal_selesai->format('d M Y') }}</li>
        </ul>
    </div>

    <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-elegant lg:col-span-2">
        <h3 class="font-display text-xl text-primary mb-5">Tahapan Seleksi</h3>
        <ol class="space-y-5">
            @foreach($tahapan as [$title, $desc, $done, $date])
            <li class="flex gap-4">
                <div class="w-9 h-9 rounded-full flex items-center justify-center shrink-0 {{ $done ? 'gradient-hero text-accent' : 'bg-gray-100 text-gray-400' }} font-bold">
                    {{ $done ? '✓' : '○' }}
                </div>
                <div>
                    <p class="text-xs uppercase tracking-wider text-gray-500">{{ $date }}</p>
                    <p class="font-display text-lg text-primary">{{ $title }}</p>
                    <p class="text-sm text-gray-600">{{ $desc }}</p>
                </div>
            </li>
            @endforeach
        </ol>
    </div>

    <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-elegant lg:col-span-3">
        <h3 class="font-display text-xl text-primary mb-5">Berkas yang Diunggah</h3>
        <div class="grid md:grid-cols-2 gap-3">
            @foreach($pendaftar->dokumens as $d)
            <div class="flex items-center gap-4 p-4 rounded-xl bg-gray-50 border border-gray-100">
                <div class="w-10 h-10 rounded-lg bg-white border flex items-center justify-center">📄</div>
                <div class="flex-1 min-w-0">
                    <p class="font-medium truncate">{{ \App\Models\Dokumen::labelJenis($d->jenis) }}</p>
                    <p class="text-xs text-gray-500 truncate">{{ $d->nama_file }} · {{ number_format($d->ukuran / 1024, 0) }} KB</p>
                    <p class="text-xs mt-1 text-{{ $d->status === 'terverifikasi' ? 'success' : ($d->status === 'ditolak' ? 'danger' : 'warning') }}">
                        {{ ucfirst($d->status) }}
                    </p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
