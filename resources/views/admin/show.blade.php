@extends('layouts.app')
@section('title', 'Detail Pendaftar')
@section('content')
<section class="container mx-auto px-4 py-10 max-w-5xl">
    <a href="{{ route('admin.index') }}" class="text-sm text-gray-500 hover:text-accent">← Kembali ke daftar</a>

    <div class="bg-white rounded-2xl border border-gray-100 shadow-elegant p-8 mt-4">
        <div class="flex flex-wrap justify-between gap-4 items-start mb-6">
            <div>
                <p class="font-mono text-xs text-gray-500">{{ $pendaftar->kode_pendaftaran }}</p>
                <h1 class="font-display text-3xl text-primary">{{ $pendaftar->nama_lengkap }}</h1>
                <p class="text-gray-600">{{ $pendaftar->institusi }}</p>
            </div>
            @php $c = ['menunggu' => 'warning', 'diterima' => 'success', 'ditolak' => 'danger'][$pendaftar->status]; @endphp
            <span class="bg-{{ $c }}/15 text-{{ $c }} px-3 py-1 rounded-full text-sm font-semibold uppercase">{{ $pendaftar->status }}</span>
        </div>

        <div class="grid md:grid-cols-2 gap-6 text-sm">
            <div><strong>Email:</strong> {{ $pendaftar->email }}</div>
            <div><strong>WhatsApp:</strong> {{ $pendaftar->no_whatsapp }}</div>
            <div><strong>NIM/NIS:</strong> {{ $pendaftar->nim_nis }}</div>
            <div><strong>Bidang:</strong> {{ $pendaftar->bidang_minat }}</div>
            <div><strong>Periode:</strong> {{ $pendaftar->tanggal_mulai->format('d M Y') }} – {{ $pendaftar->tanggal_selesai->format('d M Y') }}</div>
            <div><strong>Diajukan:</strong> {{ $pendaftar->created_at->format('d M Y H:i') }}</div>
            <div class="md:col-span-2"><strong>Alamat:</strong> {{ $pendaftar->alamat }}</div>
        </div>

        <hr class="my-8">
        <h2 class="font-display text-xl text-primary mb-4">Berkas Pendaftar</h2>
        <div class="grid md:grid-cols-2 gap-3 mb-8">
            @foreach($pendaftar->dokumens as $d)
            <a href="{{ route('admin.dokumen.unduh', $d) }}" class="flex items-center gap-3 p-4 rounded-xl bg-gray-50 border hover:border-accent">
                <div class="w-10 h-10 rounded-lg bg-white border flex items-center justify-center">📄</div>
                <div class="flex-1">
                    <p class="font-medium">{{ \App\Models\Dokumen::labelJenis($d->jenis) }}</p>
                    <p class="text-xs text-gray-500">{{ $d->nama_file }} · {{ number_format($d->ukuran / 1024, 0) }} KB</p>
                </div>
                <span class="text-accent text-sm">Unduh ↓</span>
            </a>
            @endforeach
        </div>

        <hr class="my-8">
        <h2 class="font-display text-xl text-primary mb-4">Perbarui Status</h2>
        <form method="POST" action="{{ route('admin.updateStatus', $pendaftar) }}" class="space-y-4">
            @csrf @method('PATCH')
            <div>
                <label class="text-sm font-medium block mb-1">Status</label>
                <select name="status" class="w-full border border-gray-300 rounded-lg px-3 py-2">
                    @foreach(['menunggu', 'diterima', 'ditolak'] as $s)
                        <option value="{{ $s }}" @selected($pendaftar->status === $s)>{{ ucfirst($s) }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="text-sm font-medium block mb-1">Catatan (opsional)</label>
                <textarea name="catatan_admin" rows="3"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2">{{ $pendaftar->catatan_admin }}</textarea>
            </div>
            <button class="px-6 py-3 bg-primary text-white rounded-lg font-semibold hover:bg-primary-light">Simpan Perubahan</button>
        </form>
    </div>
</section>
@endsection
