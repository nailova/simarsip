<?php

namespace App\Http\Controllers;

use App\Models\SuratMasuk;
use App\Models\Disposisi;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SuratMasukController extends Controller
{
    /**
     * Menampilkan daftar surat masuk.
     */
public function index(Request $request)
{
    $query = SuratMasuk::query();

    // Operator hanya melihat surat yang ditujukan ke bidangnya
    if (auth()->check() && auth()->user()->role_id == 4) {
    $query->whereHas('disposisis', function ($q) {
        $q->where('bidang_tujuan', auth()->user()->bidang);
    });
}

    if ($request->filled('search')) {
        $search = $request->search;

        $query->where(function ($q) use ($search) {
            $q->where('nomor_surat', 'like', "%{$search}%")
              ->orWhere('pengirim', 'like', "%{$search}%")
              ->orWhere('perihal', 'like', "%{$search}%");
        });
    }

    if ($request->filled('status')) {
        $query->where('status', $request->status);
    }

    $suratMasuk = $query->orderByDesc('id')->get();

    return view('surat-masuk.index', compact('suratMasuk'));
}

    /**
     * Menampilkan form tambah surat masuk.
     */
    public function create()
    {
        return view('surat-masuk.create');
    }

    /**
     * Menyimpan surat masuk baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nomor_agenda'     => 'nullable|string|max:255',
            'nomor_surat'      => 'required|string|max:255',
            'tanggal_surat'    => 'required|date',
            'tanggal_diterima' => 'required|date',
            'pengirim'         => 'required|string|max:255',
            'alamat_pengirim'  => 'nullable|string|max:255',
            'perihal'          => 'required|string|max:255',

            // Harus sesuai CHECK constraint database
            'sifat_surat'      => 'required|in:biasa,penting,segera,rahasia',

            'klasifikasi'      => 'nullable|string|max:255',
            'file_surat'       => 'nullable|file|mimes:pdf,doc,docx|max:5120',

            // Harus sesuai CHECK constraint database
            'status'           => 'required|in:diterima,diproses,didisposisi,diarsipkan',

            'keterangan'       => 'nullable|string',
        ]);
        do {
    $nomorAgenda = 'AG-' . now()->format('YmdHis') . rand(10, 99);
} while (SuratMasuk::where('nomor_agenda', $nomorAgenda)->exists());

$validated['nomor_agenda'] = $nomorAgenda;

        // Upload file surat
        if ($request->hasFile('file_surat')) {
            $validated['file_surat'] = $request
                ->file('file_surat')
                ->store('surat-masuk', 'public');
        }

        SuratMasuk::create($validated);

        return redirect()
            ->route('surat-masuk.index')
            ->with('success', 'Surat masuk berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail surat masuk.
     */
    public function show(SuratMasuk $suratMasuk)
    {
        return view('surat-masuk.show', compact('suratMasuk'));
    }

    /**
     * Menampilkan form edit surat masuk.
     */
    public function edit(SuratMasuk $suratMasuk)
    {
        return view('surat-masuk.edit', compact('suratMasuk'));
    }

    /**
     * Memperbarui surat masuk.
     */
    public function update(Request $request, SuratMasuk $suratMasuk)
    {
        $validated = $request->validate([
            'nomor_agenda'     => 'nullable|string|max:255',
            'nomor_surat'      => 'required|string|max:255',
            'tanggal_surat'    => 'required|date',
            'tanggal_diterima' => 'required|date',
            'pengirim'         => 'required|string|max:255',
            'alamat_pengirim'  => 'nullable|string|max:255',
            'perihal'          => 'required|string|max:255',

            // Harus sesuai CHECK constraint database
            'sifat_surat'      => 'required|in:biasa,penting,segera,rahasia',

            'klasifikasi'      => 'nullable|string|max:255',
            'file_surat'       => 'nullable|file|mimes:pdf,doc,docx|max:5120',

            // Harus sesuai CHECK constraint database
            'status'           => 'required|in:diterima,diproses,didisposisi,diarsipkan',

            'keterangan'       => 'nullable|string',
        ]);

        // Jika upload file baru, hapus file lama
        if ($request->hasFile('file_surat')) {

            if ($suratMasuk->file_surat) {
                Storage::disk('public')->delete($suratMasuk->file_surat);
            }

            $validated['file_surat'] = $request
                ->file('file_surat')
                ->store('surat-masuk', 'public');
        }

        $suratMasuk->update($validated);

        return redirect()
            ->route('surat-masuk.index')
            ->with('success', 'Surat masuk berhasil diperbarui.');
    }

    /**
     * Menghapus surat masuk.
     */
    public function destroy(SuratMasuk $suratMasuk)
    {
        // Hapus file surat dari storage
        if ($suratMasuk->file_surat) {
            Storage::disk('public')->delete($suratMasuk->file_surat);
        }

        // Hapus data dari database
        $suratMasuk->delete();

        return redirect()
            ->route('surat-masuk.index')
            ->with('success', 'Surat masuk berhasil dihapus.');
    }
public function disposisi(Request $request, SuratMasuk $suratMasuk)
{
    if (!$suratMasuk->arahan_pimpinan || !$suratMasuk->bidang_tujuan) {
        return back()->with('error', 'Arahan pimpinan belum tersedia.');
    }

    $sudahAda = $suratMasuk->disposisis()
        ->where('status', '!=', 'selesai')
        ->exists();

    if ($sudahAda) {
        return back()->with('error', 'Surat sudah diteruskan ke bidang.');
    }

    $suratMasuk->disposisis()->create([
        'bidang_tujuan' => $suratMasuk->bidang_tujuan,
        'arahan' => $suratMasuk->arahan_pimpinan,
        'status' => 'menunggu',
    ]);

    $suratMasuk->update([
        'status' => 'didisposisi',
    ]);

    return back()->with(
        'success',
        'Surat berhasil diteruskan ke bidang tujuan.'
    );
}
public function kirimKePimpinan(SuratMasuk $suratMasuk)
{
    $suratMasuk->update([
        'status_pimpinan' => 'menunggu',
    ]);

    return back()->with(
        'success',
        'Surat berhasil dikirim ke pimpinan.'
    );
}
public function arahan(SuratMasuk $suratMasuk)
{
    return view('surat-masuk.arahan', compact('suratMasuk'));
}
public function simpanArahan(Request $request, SuratMasuk $suratMasuk)
{
    $request->validate([
        'arahan_pimpinan' => 'required',
        'bidang_tujuan' => 'required',
    ]);

    $suratMasuk->update([
        'arahan_pimpinan' => $request->arahan_pimpinan,
        'bidang_tujuan' => $request->bidang_tujuan,
        'status_pimpinan' => 'selesai',
    ]);

    return redirect()
        ->route('dashboard')
        ->with('success', 'Arahan pimpinan berhasil disimpan.');
}


public function selesaiDisposisi(Disposisi $disposisi)
{
    $disposisi->update([
        'status' => 'selesai',
    ]);

    return back()->with('success', 'Disposisi berhasil diselesaikan.');
}
public function prosesDisposisi(Disposisi $disposisi)
{
    if (auth()->user()->role_id == 4 &&
        $disposisi->bidang_tujuan !== auth()->user()->bidang) {
        abort(403);
    }

    DB::table('disposisis')
        ->where('id', $disposisi->id)
        ->update([
            'status' => 'diproses',
        ]);

    return back()->with('success', 'Disposisi sedang diproses.');
}
// public function arsip(SuratMasuk $suratMasuk)
// {
//     \App\Models\Arsip::create([
//         'jenis' => 'surat_masuk',
//         'nomor_dokumen' => $suratMasuk->nomor_surat,
//         'tanggal_dokumen' => $suratMasuk->tanggal_surat,
//         'nama_arsip' => $suratMasuk->perihal,
//         'perihal' => $suratMasuk->perihal,
//         'file' => $suratMasuk->file_surat,
//         'bidang' => $suratMasuk->bidang_tujuan,
//     ]);

//     $suratMasuk->update([
//         'status' => 'diarsipkan'
//     ]);

//     return back()->with('success', 'Surat berhasil diarsipkan.');
// }
public function arsip(SuratMasuk $suratMasuk)
{
    $disposisi = $suratMasuk->disposisis()->latest()->first();

    $keteranganDisposisi = $disposisi
        ? 'Disposisi: ' . $disposisi->bidang_tujuan .
          ' | Arahan: ' . ($disposisi->arahan ?? '-')
        : 'Tidak ada disposisi.';

    \App\Models\Arsip::create([
        'jenis' => 'surat_masuk',
        'nomor_dokumen' => $suratMasuk->nomor_surat,
        'tanggal_dokumen' => $suratMasuk->tanggal_surat,
        'nama_arsip' => $suratMasuk->perihal,
        'perihal' => $suratMasuk->perihal,
        'file' => $suratMasuk->file_surat,
        'keterangan' => $keteranganDisposisi,
        'bidang' => $suratMasuk->bidang_tujuan,
    ]);

    $suratMasuk->update([
        'status' => 'diarsipkan'
    ]);

    return back()->with(
        'success',
        'Surat masuk beserta file dan disposisinya berhasil diarsipkan.'
    );
}
}