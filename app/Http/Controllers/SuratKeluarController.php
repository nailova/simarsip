<?php

namespace App\Http\Controllers;

use App\Models\SuratKeluar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Arsip;

class SuratKeluarController extends Controller
{
    /**
     * Daftar surat keluar
     */
    public function index()
    {
        $query = SuratKeluar::latest();

        // Operator hanya melihat surat dari bidangnya
        if (auth()->user()->role_id == 4) {
            $query->where('bidang', auth()->user()->bidang);
        }

        $suratKeluars = $query->paginate(10);

        return view('surat-keluar.index', compact('suratKeluars'));
    }

    /**
     * Form tambah surat
     * Hanya Operator Bidang
     */
    public function create()
    {
        if (auth()->user()->role_id != 4) {
            abort(403, 'Hanya Operator Bidang yang dapat membuat surat keluar.');
        }

        return view('surat-keluar.create');
    }

    /**
     * Simpan surat baru
     * Status SELALU draft
     */
public function store(Request $request)
{
    $validated = $request->validate([
        'nomor_surat'            => 'required|string|max:255',
        'tanggal_surat'          => 'required|date',
        'tujuan'                 => 'required|string|max:255',
        'alamat_tujuan'          => 'nullable|string|max:255',
        'perihal'                => 'required|string|max:255',
        'sifat_surat'            => 'required|in:biasa,penting,segera,rahasia',
        'klasifikasi'            => 'nullable|string|max:255',

        // Isi/template surat
        'isi_surat'              => 'required|string',
        'lampiran'               => 'nullable|string|max:255',
        'tembusan'               => 'nullable|string',
        'penandatangan'          => 'nullable|string|max:255',
        'jabatan_penandatangan'  => 'nullable|string|max:255',

        'keterangan'             => 'nullable|string',
    ]);

    // Operator bidang otomatis menggunakan bidangnya sendiri
    if (auth()->check() && auth()->user()->role_id == 4) {
        $validated['bidang'] = auth()->user()->bidang;
        $validated['created_by'] = auth()->user()->id;
    }

    // Nomor agenda dibuat otomatis
    $validated['nomor_agenda'] = 'AG-' . now()->format('YmdHis');

    // Setiap surat baru SELALU dimulai sebagai draft
    $validated['status'] = 'draft';

    // Tidak ada upload file pada tahap pembuatan surat
    $validated['file_surat'] = null;

    SuratKeluar::create($validated);

    return redirect()
        ->route('surat-keluar.index')
        ->with('success', 'Surat keluar berhasil dibuat sebagai draft.');
}

    /**
     * Detail surat
     */
public function show(SuratKeluar $suratKeluar)
{
    $this->cekAksesBidang($suratKeluar);

    $suratKeluars = SuratKeluar::latest();

    if (auth()->user()->role_id == 4) {
        $suratKeluars->where('bidang', auth()->user()->bidang);
    }

    $suratKeluars = $suratKeluars->paginate(10);

    return view('surat-keluar.index', compact(
        'suratKeluars',
        'suratKeluar'
    ));
}
    /**
     * Form edit
     * Hanya Operator dan hanya surat draft
     */
    public function edit(SuratKeluar $suratKeluar)
    {
        $this->cekAksesBidang($suratKeluar);

        if (auth()->user()->role_id != 4) {
            abort(403, 'Surat hanya dapat diedit oleh Operator Bidang.');
        }

        if ($suratKeluar->status != 'draft') {
            abort(403, 'Surat yang sudah diproses tidak dapat diedit.');
        }

        return view('surat-keluar.edit', compact('suratKeluar'));
    }

    /**
     * Update surat
     */
public function update(Request $request, SuratKeluar $suratKeluar)
{
    $role = auth()->user()->role_id;

    // Operator Bidang: hanya edit surat yang masih draft
    if ($role == 4) {

        if ($suratKeluar->bidang != auth()->user()->bidang) {
            abort(403);
        }

        if ($suratKeluar->status != 'draft') {
            abort(403, 'Surat yang sudah diproses tidak dapat diedit.');
        }

        $validated = $request->validate([
            'nomor_surat' => 'required|string|max:255',
            'tanggal_surat' => 'required|date',
            'tujuan' => 'required|string|max:255',
            'alamat_tujuan' => 'nullable|string|max:255',
            'perihal' => 'required|string|max:255',
            'sifat_surat' => 'required|in:biasa,penting,segera,rahasia',
            'klasifikasi' => 'nullable|string|max:255',
            'isi_surat' => 'required|string',
            'lampiran' => 'nullable|string|max:255',
            'tembusan' => 'nullable|string',
            'penandatangan' => 'nullable|string|max:255',
            'jabatan_penandatangan' => 'nullable|string|max:255',
            'keterangan' => 'nullable|string',
        ]);

        $validated['status'] = 'draft';
        $suratKeluar->update($validated);

    // Admin: draft → diperiksa, disetujui → dikirim
   } elseif ($role == 3) {

    if ($suratKeluar->status == 'draft') {

        $suratKeluar->update([
            'status' => 'diperiksa'
        ]);

    } elseif ($suratKeluar->status == 'disetujui') {

        $suratKeluar->update([
            'status' => 'dikirim'
        ]);

    } elseif ($suratKeluar->status == 'dikirim') {

        $suratKeluar->update([
            'status' => 'diarsipkan'
        ]);

    } else {

        abort(403, 'Status surat tidak dapat diubah pada tahap ini.');

    }

    // Kepala Dinas: diperiksa → disetujui
    } elseif ($role == 5) {

        if ($suratKeluar->status != 'diperiksa') {
            abort(403, 'Surat belum siap untuk disetujui.');
        }

        $suratKeluar->update([
            'status' => 'disetujui'
        ]);

    } else {
        abort(403);
    }

    return redirect()
        ->route('surat-keluar.index')
        ->with('success', 'Status surat berhasil diperbarui.');
}

    /**
     * Hapus surat
     * Hanya Operator dan hanya draft
     */
    public function destroy(SuratKeluar $suratKeluar)
    {
        $this->cekAksesBidang($suratKeluar);

        if (!in_array(auth()->user()->role_id, [3, 4])) {
    abort(403, 'Anda tidak memiliki akses untuk menghapus surat.');
}

        if ($suratKeluar->status != 'draft') {
            abort(403, 'Surat yang sudah diproses tidak dapat dihapus.');
        }

        if ($suratKeluar->file_surat) {
            Storage::disk('public')->delete(
                $suratKeluar->file_surat
            );
        }

        $suratKeluar->delete();

        return redirect()
            ->route('surat-keluar.index')
            ->with('success', 'Surat keluar berhasil dihapus.');
    }
/**
 * Arsipkan surat keluar
 * Hanya Admin dan surat yang sudah dikirim
 */
// public function archive(SuratKeluar $suratKeluar)
// {
//     $this->cekAksesBidang($suratKeluar);

//     if (auth()->user()->role_id != 3) {
//         abort(403, 'Hanya Admin yang dapat mengarsipkan surat.');
//     }

//     if ($suratKeluar->status == 'diarsipkan') {
//         abort(403, 'Surat sudah diarsipkan.');
//     }

//     \App\Models\Arsip::create([
//         'nama_arsip'      => 'Surat Keluar - ' . $suratKeluar->tujuan,
//         'jenis'           => 'surat_keluar',
//         'nomor_dokumen'   => $suratKeluar->nomor_surat,
//         'perihal'         => $suratKeluar->perihal,
//         'tanggal_dokumen' => $suratKeluar->tanggal_surat,
//         'file'            => null,
//         'keterangan'      => $suratKeluar->keterangan,
//         'bidang'          => $suratKeluar->bidang,
//     ]);

//     $suratKeluar->update([
//         'status' => 'diarsipkan'
//     ]);

//     return redirect()
//         ->route('surat-keluar.index')
//         ->with('success', 'Surat keluar berhasil diarsipkan.');
// }
public function archive(SuratKeluar $suratKeluar)
{
    $this->cekAksesBidang($suratKeluar);

    if (auth()->user()->role_id != 3) {
        abort(403, 'Hanya Admin yang dapat mengarsipkan surat.');
    }

    if ($suratKeluar->status == 'diarsipkan') {
        abort(403, 'Surat sudah diarsipkan.');
    }

    // Buat PDF dari template surat
    $pdf = Pdf::loadView('surat-keluar.template', [
        'suratKeluar' => $suratKeluar
    ]);

    // Nama file PDF
    $namaFile = 'surat-keluar/' .
        $suratKeluar->nomor_surat . '-' .
        time() . '.pdf';

    // Simpan PDF ke storage
    Storage::disk('public')->put(
        $namaFile,
        $pdf->output()
    );

    // Simpan data ke Arsip
    Arsip::create([
        'nama_arsip' => 'Surat Keluar - ' . $suratKeluar->tujuan,
        'jenis' => 'surat_keluar',
        'nomor_dokumen' => $suratKeluar->nomor_surat,
        'perihal' => $suratKeluar->perihal,
        'tanggal_dokumen' => $suratKeluar->tanggal_surat,
        'file' => $namaFile,
        'keterangan' => $suratKeluar->keterangan,
        'bidang' => $suratKeluar->bidang,
    ]);

    $suratKeluar->update([
        'status' => 'diarsipkan'
    ]);

    return redirect()
        ->route('surat-keluar.index')
        ->with('success', 'Surat keluar berhasil diarsipkan beserta file PDF.');
}
public function template(SuratKeluar $suratKeluar)
{
    $this->cekAksesBidang($suratKeluar);

    return view('surat-keluar.template', compact('suratKeluar'));
}    
/**
     * Download file surat
     */
    public function download(SuratKeluar $suratKeluar)
    {
        $this->cekAksesBidang($suratKeluar);

        if (!$suratKeluar->file_surat) {
            return back()->with(
                'error',
                'File surat tidak tersedia.'
            );
        }

        if (!Storage::disk('public')->exists($suratKeluar->file_surat)) {
            return back()->with(
                'error',
                'File surat tidak ditemukan di penyimpanan.'
            );
        }

        return Storage::disk('public')->download(
            $suratKeluar->file_surat
        );
    }

    /**
     * Cek akses Operator berdasarkan bidang
     */
    private function cekAksesBidang(SuratKeluar $suratKeluar)
    {
        if (
            auth()->user()->role_id == 4 &&
            $suratKeluar->bidang != auth()->user()->bidang
        ) {
            abort(403, 'Anda tidak memiliki akses ke surat bidang lain.');
        }
    }
   
}