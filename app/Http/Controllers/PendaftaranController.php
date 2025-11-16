<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pendaftaran;

class PendaftaranController extends Controller
{
    public function welcome()
    {
        return view('welcome');
    }

    public function index()
    {
        $IPK_default = 3.4; // IPK otomatis dari sistem
        return view('pendaftaran', compact('IPK_default'));
    }

    public function daftar(Request $request)
    {
        $IPK = 3.4; // IPK otomatis dari sistem

        $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email',
            'no_hp' => 'required|numeric',
            'semester' => 'required|integer|between:1,8',
        ]);

        if ($IPK >= 3) {
            $request->validate([
                'jenis_beasiswa' => 'required|string',
                'berkas' => 'required|file',
            ]);

            $berkasPath = $request->file('berkas')->store('public/berkas');
        } else {
            $berkasPath = null;
        }

        $pendaftar = Pendaftaran::create([
            'nama' => $request->nama,
            'email' => $request->email,
            'no_hp' => $request->no_hp,
            'semester' => $request->semester,
            'ipk' => $IPK,
            'jenis_beasiswa' => $IPK >= 3 ? $request->jenis_beasiswa : null,
            'berkas' => $berkasPath,
            'status_ajuan' => 'belum di verifikasi'
        ]);

        return redirect()->route('hasil', $pendaftar->id);
    }

    public function hasil($id)
    {
        $data = Pendaftaran::findOrFail($id);
        return view('hasil', compact('data'));
    }
}
