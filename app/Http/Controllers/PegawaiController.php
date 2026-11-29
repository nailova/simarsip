<?php

namespace App\Http\Controllers;

use App\Models\Pegawai;
use Illuminate\Http\Request;

class PegawaiController extends Controller
{
    public function index()
    {
        $pegawais = Pegawai::where('status', true)
            ->orderBy('nama')
            ->get();

        return view('pegawai.index', compact('pegawais'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nip' => 'required|string|max:255|unique:pegawais,nip',
            'nama' => 'required|string|max:255',
            'jabatan' => 'required|string|max:255',
            'golongan' => 'nullable|string|max:255',
            'unit_kerja' => 'nullable|string|max:255',
        ]);

        Pegawai::create([
    ...$validated,
    'status' => true,
]);

        return back()->with('success', 'Data pegawai berhasil ditambahkan.');
    }
}