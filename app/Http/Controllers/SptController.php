<?php

namespace App\Http\Controllers;

use App\Models\Spt;
use App\Models\Pegawai;
use App\Models\Arsip;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class SptController extends Controller
{
    /**
     * Menampilkan daftar SPT.
     */
public function index()
{
    $query = Spt::latest();

    if (auth()->check() && auth()->user()->role_id == 4) {
        $query->where('bidang', auth()->user()->bidang);
    }

    $spts = $query->paginate(10);

    $pegawais = Pegawai::orderBy('nama')->get();

    return view('spt.index', compact('spts', 'pegawais'));
}
    /**
     * Menampilkan form tambah SPT.
     */
    public function create()
{
    $pegawais = Pegawai::where('status', true)
        ->orderBy('nama')
        ->get();

    return view('spt.create', compact('pegawais'));
}

    /**
     * Menyimpan SPT baru.
     */

public function store(Request $request)
{
    $validated = $request->validate([
        'nomor_spt' => [
            'required',
            'string',
            'max:255',
            Rule::unique('spt', 'nomor_spt'),
        ],
        'tanggal_spt' => 'required|date',
        'dasar_spt' => 'nullable|string',
        'pegawai_ids' => 'required|array|min:1',
        'pegawai_ids.*' => 'exists:pegawais,id',
        'tujuan_tugas' => 'required|string|max:255',
        'melapor_kepada' => 'nullable|string|max:255',
        'maksud_tugas' => 'required|string',
        'tempat_tugas' => 'nullable|string|max:255',
        'tanggal_mulai' => 'required|date',
        'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
        'file_spt' => 'nullable|file|mimes:pdf,doc,docx|max:5120',
        'keterangan' => 'nullable|string',
    ]);

    $pegawaiIds = $validated['pegawai_ids'];
    unset($validated['pegawai_ids']);

    $validated['status'] = 'draft';
    if (auth()->check() && auth()->user()->role_id == 4) {
    $validated['bidang'] = auth()->user()->bidang;
}

    if ($request->hasFile('file_spt')) {
        $validated['file_spt'] = $request
            ->file('file_spt')
            ->store('spt', 'public');
    }

    if (auth()->check()) {
        $validated['dibuat_oleh'] = auth()->id();
    }

    $spt = Spt::create($validated);

    $spt->pegawais()->attach($pegawaiIds);

    return redirect()
        ->route('spt.index')
        ->with('success', 'SPT berhasil ditambahkan.');
}
    /**
     * Menampilkan detail SPT.
     */
    public function show(Spt $spt)
    {
        return view('spt.show', compact('spt'));
    }

    /**
     * Menampilkan form edit SPT.
     */
    public function edit(Spt $spt)
    {
        return view('spt.edit', compact('spt'));
    }

    /**
     * Memperbarui SPT.
     */
    public function update(Request $request, Spt $spt)
    {
        $validated = $request->validate([
            'nomor_spt'       => 'required|string|max:255',
            'tanggal_spt'     => 'required|date',
            'dasar_spt'       => 'nullable|string',
            'maksud_tugas'    => 'required|string',
            'tempat_tugas'    => 'required|string|max:255',
            'tanggal_mulai'   => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'file_spt'        => 'nullable|file|mimes:pdf,doc,docx|max:5120',
            'status'          => 'required|in:draft,diperiksa,disetujui,dikirim,diarsipkan',
            'keterangan'      => 'nullable|string',
        ]);

        // Jika upload file baru
        if ($request->hasFile('file_spt')) {

            if ($spt->file_spt) {
                Storage::disk('public')->delete($spt->file_spt);
            }

            $validated['file_spt'] = $request
                ->file('file_spt')
                ->store('spt', 'public');
        }

        $spt->update($validated);

        return redirect()
            ->route('spt.index')
            ->with('success', 'SPT berhasil diperbarui.');
    }

    /**
     * Menghapus SPT.
     */
    public function destroy(Spt $spt)
    {
        if ($spt->file_spt) {
            Storage::disk('public')->delete($spt->file_spt);
        }

        $spt->delete();

        return redirect()
            ->route('spt.index')
            ->with('success', 'SPT berhasil dihapus.');
    }
  public function archive(Spt $spt)
{
   $fileArsip = $spt->file_spt;

    if ($spt->file_spt) {
        $source = storage_path('app/public/' . $spt->file_spt);

        if (file_exists($source)) {
            $fileArsip = $spt->file_spt;
        }
    }

    Arsip::create([
        'jenis' => 'spt',
        'nomor_dokumen' => $spt->nomor_spt,
        'tanggal_dokumen' => $spt->tanggal_spt,
        'nama_arsip' => $spt->maksud_tugas,
        'perihal' => $spt->maksud_tugas,
        'file' => $fileArsip,
        'keterangan' => $spt->keterangan,
    ]);

    $spt->update([
        'status' => 'diarsipkan',
    ]);

    return redirect()
        ->route('spt.index')
        ->with('success', 'SPT berhasil diarsipkan.');
}
    /**
     * Download file SPT.
     */
    public function download(Spt $spt)
    {
        if (!$spt->file_spt) {
            return back()->with('error', 'File SPT tidak tersedia.');
        }

        if (!Storage::disk('public')->exists($spt->file_spt)) {
            return back()->with('error', 'File SPT tidak ditemukan.');
        }

        return Storage::disk('public')->download($spt->file_spt);
    }
}