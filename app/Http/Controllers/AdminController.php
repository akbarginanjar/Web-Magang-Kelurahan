<?php

namespace App\Http\Controllers;

use App\Models\Dokumen;
use App\Models\Pendaftar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->get('q');
        $pendaftars = Pendaftar::query()
            ->when($q, fn($qq) => $qq->where(function ($w) use ($q) {
                $w->where('nama_lengkap', 'like', "%{$q}%")
                  ->orWhere('kode_pendaftaran', 'like', "%{$q}%")
                  ->orWhere('institusi', 'like', "%{$q}%");
            }))
            ->latest()->paginate(15)->withQueryString();

        $stats = [
            'total' => Pendaftar::count(),
            'menunggu' => Pendaftar::where('status', 'menunggu')->count(),
            'diterima' => Pendaftar::where('status', 'diterima')->count(),
            'ditolak' => Pendaftar::where('status', 'ditolak')->count(),
        ];

        return view('admin.index', compact('pendaftars', 'stats', 'q'));
    }

    public function show(Pendaftar $pendaftar)
    {
        $pendaftar->load('dokumens', 'user');
        return view('admin.show', compact('pendaftar'));
    }

    public function updateStatus(Request $request, Pendaftar $pendaftar)
    {
        $data = $request->validate([
            'status' => ['required', 'in:menunggu,diterima,ditolak'],
            'catatan_admin' => ['nullable', 'string', 'max:500'],
        ]);

        $pendaftar->update([
            'status' => $data['status'],
            'catatan_admin' => $data['catatan_admin'] ?? null,
            'diverifikasi_at' => now(),
        ]);

        // Tandai semua dokumen sebagai terverifikasi kalau diterima
        if ($data['status'] === 'diterima') {
            $pendaftar->dokumens()->update(['status' => 'terverifikasi']);
        }

        return back()->with('success', "Status {$pendaftar->kode_pendaftaran} diperbarui.");
    }

    public function unduhDokumen(Dokumen $dokumen)
    {
        return Storage::disk('public')->download($dokumen->path, $dokumen->nama_file);
    }
}
