<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class StatusController extends Controller
{
    public function index()
    {
        $pendaftar = Auth::user()->pendaftar()->with('dokumens')->first();
        if (! $pendaftar) {
            return redirect()->route('pendaftaran.create')
                ->with('info', 'Anda belum mendaftar. Silakan lengkapi formulir.');
        }
        return view('status.index', compact('pendaftar'));
    }
}
