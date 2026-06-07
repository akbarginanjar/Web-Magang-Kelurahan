<?php

namespace App\Http\Controllers;

use App\Models\Dokumen;
use App\Models\Pendaftar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PendaftaranController extends Controller
{
    public function create()
    {
        // Kalau sudah pernah daftar, redirect ke status
        if (Auth::user()->pendaftar) {
            return redirect()->route('status.index');
        }
        return view('pendaftaran.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_lengkap' => ['required', 'string', 'max:120'],
            'nim_nis' => ['required', 'string', 'max:30'],
            'email' => ['required', 'email'],
            'no_whatsapp' => ['required', 'string', 'max:20'],
            'institusi' => ['required', 'string', 'max:150'],
            'alamat' => ['required', 'string', 'max:500'],
            'tanggal_mulai' => ['required', 'date'],
            'tanggal_selesai' => ['required', 'date', 'after:tanggal_mulai'],
            'bidang_minat' => ['required', 'string', 'max:120'],
            'cv' => ['required', 'file', 'mimes:pdf', 'max:2048'],
            'pengantar' => ['required', 'file', 'mimes:pdf', 'max:2048'],
            'ktp' => ['required', 'file', 'mimes:pdf', 'max:2048'],
            'transkrip' => ['required', 'file', 'mimes:pdf', 'max:2048'],
        ]);

        DB::transaction(function () use ($request, $data) {
            $pendaftar = Pendaftar::create([
                'kode_pendaftaran' => Pendaftar::generateKode(),
                'user_id' => Auth::id(),
                'nama_lengkap' => $data['nama_lengkap'],
                'nim_nis' => $data['nim_nis'],
                'email' => $data['email'],
                'no_whatsapp' => $data['no_whatsapp'],
                'institusi' => $data['institusi'],
                'alamat' => $data['alamat'],
                'tanggal_mulai' => $data['tanggal_mulai'],
                'tanggal_selesai' => $data['tanggal_selesai'],
                'bidang_minat' => $data['bidang_minat'],
                'status' => 'menunggu',
            ]);

            foreach (['cv', 'pengantar', 'ktp', 'transkrip'] as $jenis) {
                $file = $request->file($jenis);
                $path = $file->store("dokumen/{$pendaftar->id}", 'public');
                Dokumen::create([
                    'pendaftar_id' => $pendaftar->id,
                    'jenis' => $jenis,
                    'nama_file' => $file->getClientOriginalName(),
                    'path' => $path,
                    'ukuran' => $file->getSize(),
                    'status' => 'ditinjau',
                ]);
            }
        });

        return redirect()->route('status.index')
            ->with('success', 'Pendaftaran berhasil dikirim. Tunggu verifikasi 1–3 hari kerja.');
    }
}
