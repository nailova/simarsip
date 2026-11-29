<?php

namespace App\Http\Controllers;

use App\Models\Arsip;
use Illuminate\Http\Request;


class ArsipController extends Controller
{
    public function index(Request $request)
{
    $query = Arsip::query();
    
    if (auth()->check() && auth()->user()->role_id == 4) {
        $query->where('bidang', auth()->user()->bidang);
    }

    if ($request->filled('search')) {
        $search = $request->search;

        $query->where(function ($q) use ($search) {
            $q->where('nama_arsip', 'ilike', "%{$search}%")
            ->orWhere('nomor_dokumen', 'ilike', "%{$search}%")
            ->orWhere('keterangan', 'ilike', "%{$search}%");
        });
    }

    if ($request->filled('jenis')) {
        $query->where('jenis', $request->jenis);
    }

    $arsips = $query->latest()
        ->paginate(10)
        ->withQueryString();

    return view('arsip.index', compact('arsips'));
}

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_arsip'     => 'required|string|max:255',
            'nomor_dokumen'  => 'nullable|string|max:255',
            'jenis'          => 'required|string|max:100',
            'tanggal_dokumen' => 'nullable|date',
            'file'           => 'nullable|file|max:10240',
            'keterangan'     => 'nullable|string',
        ]);
        $validated['perihal'] = $validated['nama_arsip'];
        if (auth()->check() && auth()->user()->role_id == 4) {
    $validated['bidang'] = auth()->user()->bidang;
}

        if ($request->hasFile('file')) {
            $validated['file'] = $request->file('file')
                ->store('arsip', 'public');
        }

        Arsip::create($validated);

        return redirect()
            ->route('arsip.index')
            ->with('success', 'Arsip berhasil ditambahkan.');
    }

    public function destroy(Arsip $arsip)
    {
        $arsip->delete();

        return redirect()
            ->route('arsip.index')
            ->with('success', 'Arsip berhasil dihapus.');
    }
}