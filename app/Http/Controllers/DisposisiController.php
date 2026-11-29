<?php

namespace App\Http\Controllers;

use App\Models\Disposisi;
use Illuminate\Http\Request;
use App\Models\SuratMasuk;
use App\Models\User;
use App\Models\Arsip;
use App\Notifications\DisposisiDikirimNotification;

class DisposisiController extends Controller
{
    
    public function index()
{
    if (auth()->user()->role_id == 5) {
        // Pimpinan hanya melihat disposisi yang ditujukan kepadanya
        $disposisis = Disposisi::with('suratMasuk')
            ->where('bidang_tujuan', 'Kepala Dinas')
            ->latest()
            ->get();
    } else {
        // Admin melihat semua disposisi
        $disposisis = Disposisi::with('suratMasuk')
            ->latest()
            ->get();
    }

    return view('disposisi.index', compact('disposisis'));
}
    public function show(Disposisi $disposisi)
{
    $disposisi->load('suratMasuk');

    return view('disposisi.show', compact('disposisi'));
}
public function store(Request $request, SuratMasuk $suratMasuk)
{
    $validated = $request->validate([
        'bidang_tujuan' => 'required|string|max:255',
        'arahan' => 'nullable|string',
    ]);

    $disposisi = Disposisi::create([
    'surat_masuk_id' => $suratMasuk->id,
    'bidang_tujuan' => $validated['bidang_tujuan'],
    'arahan' => $validated['arahan'] ?? $suratMasuk->arahan_pimpinan,
    'status' => 'menunggu',
    'status_pengiriman' => 'dikirim',
    'tanggal_dikirim' => now(),
]);

    return redirect()
        ->route('disposisi.show', $disposisi->id)
        ->with('success', 'Disposisi berhasil dibuat.');
}
public function kirimKeBidang(Disposisi $disposisi)
{
    $disposisi->update([
        'status_pengiriman' => 'dikirim',
        'tanggal_dikirim' => now(),
    ]);

    $userBidang = User::where('role_id', 4)
    ->where('bidang', $disposisi->bidang_tujuan)
    ->first();

    if ($userBidang) {
        $userBidang->notify(
            new DisposisiDikirimNotification($disposisi)
        );
    }

    return redirect()
        ->route('disposisi.show', $disposisi->id)
        ->with('success', 'Disposisi dan surat berhasil dikirim ke bidang.');
}
    
    public function update(Request $request, Disposisi $disposisi)
{
    $validated = $request->validate([
        'status' => 'required|in:diproses,selesai',
    ]);

    $disposisi->update([
        'status' => $validated['status'],
    ]);

    // Jika disposisi selesai, otomatis masukkan surat ke Arsip
    if ($validated['status'] === 'selesai') {

    $surat = $disposisi->suratMasuk;

    if ($validated['status'] === 'selesai') {

    $surat = $disposisi->suratMasuk;

    $arsip = new Arsip();
    $arsip->nomor_dokumen = $surat->nomor_surat;
    $arsip->nama_arsip = $surat->perihal;
    $arsip->perihal = $surat->perihal;
    $arsip->jenis = 'surat_masuk';
    $arsip->jenis_dokumen = 'Surat Masuk';
    $arsip->tanggal_dokumen = $surat->tanggal_surat;
    $arsip->keterangan = 'Surat masuk telah selesai diproses melalui disposisi.';
    $arsip->save();
}
}

    return redirect()
        ->route('disposisi.show', $disposisi->id)
        ->with('success', 'Disposisi selesai dan surat berhasil masuk ke Arsip.');
}
public function create(SuratMasuk $suratMasuk)
{
    return view('disposisi.create', compact('suratMasuk'));
}

}