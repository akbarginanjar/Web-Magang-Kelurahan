@extends('layouts.app')
@section('title', 'Form Pendaftaran Magang')
@section('content')
<section class="bg-gray-50 py-10">
    <div class="container mx-auto px-4">
        <p class="text-accent text-sm uppercase tracking-widest font-semibold mb-2">Form Pendaftaran</p>
        <h1 class="font-display text-4xl text-primary">Lengkapi Data & Unggah Berkas</h1>
        <p class="text-gray-600 mt-2">Semua dokumen dalam format PDF, maksimal 2 MB per file.</p>
    </div>
</section>

<form method="POST" action="{{ route('pendaftaran.store') }}" enctype="multipart/form-data"
      class="container mx-auto px-4 py-10 max-w-4xl space-y-8">
    @csrf

    <fieldset class="bg-white border border-gray-100 rounded-2xl p-8 shadow-elegant">
        <legend class="font-display text-2xl text-primary px-3">Identitas Diri</legend>
        <div class="grid md:grid-cols-2 gap-5 mt-4">
            @php $i = fn($label, $name, $type='text', $extra='') => "<div><label class='text-sm font-medium block mb-1'>$label</label><input name='$name' type='$type' required $extra class='w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-accent'></div>"; @endphp
            {!! $i('Nama Lengkap', 'nama_lengkap', 'text', "value='".old('nama_lengkap')."'") !!}
            {!! $i('NIM / NIS', 'nim_nis', 'text', "value='".old('nim_nis')."'") !!}
            {!! $i('Email', 'email', 'email', "value='".old('email')."'") !!}
            {!! $i('No. WhatsApp', 'no_whatsapp', 'text', "value='".old('no_whatsapp')."' placeholder='08xx-xxxx-xxxx'") !!}
            <div class="md:col-span-2">
                <label class="text-sm font-medium block mb-1">Asal Institusi</label>
                <input name="institusi" required value="{{ old('institusi') }}"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-accent">
            </div>
            <div class="md:col-span-2">
                <label class="text-sm font-medium block mb-1">Alamat Lengkap</label>
                <textarea name="alamat" required rows="3"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-accent">{{ old('alamat') }}</textarea>
            </div>
        </div>
    </fieldset>

    <fieldset class="bg-white border border-gray-100 rounded-2xl p-8 shadow-elegant">
        <legend class="font-display text-2xl text-primary px-3">Periode Magang</legend>
        <div class="grid md:grid-cols-2 gap-5 mt-4">
            <div><label class="text-sm font-medium block mb-1">Tanggal Mulai</label>
                <input name="tanggal_mulai" type="date" required value="{{ old('tanggal_mulai') }}"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2"></div>
            <div><label class="text-sm font-medium block mb-1">Tanggal Selesai</label>
                <input name="tanggal_selesai" type="date" required value="{{ old('tanggal_selesai') }}"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2"></div>
            <div class="md:col-span-2"><label class="text-sm font-medium block mb-1">Bidang Minat</label>
                <input name="bidang_minat" required value="{{ old('bidang_minat') }}" placeholder="Contoh: Pelayanan Administrasi, IT"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2"></div>
        </div>
    </fieldset>

    <fieldset class="bg-white border border-gray-100 rounded-2xl p-8 shadow-elegant">
        <legend class="font-display text-2xl text-primary px-3">Unggah Dokumen</legend>
        <p class="text-sm text-gray-500 mt-2 mb-5">PDF, maksimal 2 MB per file.</p>
        <div class="grid md:grid-cols-2 gap-4">
            @foreach([
                'cv' => 'Curriculum Vitae (CV)',
                'pengantar' => 'Surat Pengantar Kampus/Sekolah',
                'ktp' => 'Scan KTP / Kartu Pelajar',
                'transkrip' => 'Transkrip Nilai / Rapor',
            ] as $name => $label)
            <div>
                <label class="text-sm font-medium block mb-1">{{ $label }}</label>
                <input name="{{ $name }}" type="file" accept="application/pdf" required
                    class="w-full text-sm border border-gray-300 rounded-lg px-3 py-2 file:mr-3 file:py-1 file:px-3 file:rounded file:border-0 file:bg-primary file:text-white">
            </div>
            @endforeach
        </div>
    </fieldset>

    <div class="flex justify-end gap-3">
        <a href="{{ route('home') }}" class="px-6 py-3 border border-gray-300 rounded-lg">Batal</a>
        <button class="px-8 py-3 bg-accent text-primary rounded-lg font-semibold hover:bg-accent-light">Kirim Pendaftaran</button>
    </div>
</form>
@endsection
