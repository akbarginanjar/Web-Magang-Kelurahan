@extends('layouts.app')
@section('title', 'Dasbor Admin')
@section('content')
<section class="gradient-hero text-white py-10">
    <div class="container mx-auto px-4">
        <p class="text-accent text-sm uppercase tracking-widest font-semibold mb-2">Dasbor Admin</p>
        <h1 class="font-display text-4xl">Manajemen Pendaftar Magang</h1>
    </div>
</section>

<section class="container mx-auto px-4 -mt-6 grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
    @foreach([
        ['Total', $stats['total'], 'primary'],
        ['Menunggu', $stats['menunggu'], 'warning'],
        ['Diterima', $stats['diterima'], 'success'],
        ['Ditolak', $stats['ditolak'], 'danger'],
    ] as [$label, $val, $color])
    <div class="bg-white rounded-2xl border border-gray-100 shadow-elegant p-5">
        <p class="text-xs uppercase tracking-wider text-gray-500">{{ $label }}</p>
        <p class="font-display text-3xl text-{{ $color }} font-bold mt-1">{{ $val }}</p>
    </div>
    @endforeach
</section>

<section class="container mx-auto px-4 mb-16">
    <div class="bg-white rounded-2xl border border-gray-100 shadow-elegant overflow-hidden">
        <div class="flex flex-wrap gap-3 justify-between items-center p-6 border-b">
            <div>
                <h2 class="font-display text-2xl text-primary">Daftar Pendaftar</h2>
                <p class="text-sm text-gray-500">{{ $pendaftars->total() }} permohonan</p>
            </div>
            <form method="GET" class="w-full sm:w-72">
                <input name="q" value="{{ $q }}" placeholder="Cari nama / kode / institusi"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-accent">
            </form>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 text-left text-gray-500 uppercase text-xs tracking-wider">
                    <tr>
                        <th class="px-6 py-3">Kode</th>
                        <th class="px-6 py-3">Pendaftar</th>
                        <th class="px-6 py-3 hidden md:table-cell">Tanggal</th>
                        <th class="px-6 py-3">Status</th>
                        <th class="px-6 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($pendaftars as $p)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 font-mono text-xs text-gray-500">{{ $p->kode_pendaftaran }}</td>
                        <td class="px-6 py-4">
                            <p class="font-semibold text-primary">{{ $p->nama_lengkap }}</p>
                            <p class="text-xs text-gray-500">{{ $p->institusi }}</p>
                        </td>
                        <td class="px-6 py-4 hidden md:table-cell text-gray-500">{{ $p->created_at->format('d M Y') }}</td>
                        <td class="px-6 py-4">
                            @php $c = ['menunggu' => 'warning', 'diterima' => 'success', 'ditolak' => 'danger'][$p->status]; @endphp
                            <span class="bg-{{ $c }}/15 text-{{ $c }} px-2 py-1 rounded-full text-xs font-semibold uppercase">{{ $p->status }}</span>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <a href="{{ route('admin.show', $p) }}" class="text-accent hover:underline">Lihat detail →</a>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="px-6 py-16 text-center text-gray-400">Belum ada pendaftar.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4">{{ $pendaftars->links() }}</div>
    </div>
</section>
@endsection
