<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Pengaturan;
use App\Models\Pegawai;

class PengaturanController extends Controller
{
public function index()
{
    $pengaturan = Pengaturan::first();

    if (!$pengaturan) {
        $pengaturan = Pengaturan::create();
    }

    $pegawai = Pegawai::orderBy('nama')->get();

    return view('pengaturan.index', compact(
        'pengaturan',
        'pegawai'
    ));
}

    public function updateNotifikasi(Request $request)
    {
        $pengaturan = Pengaturan::first();

        if (!$pengaturan) {
            $pengaturan = Pengaturan::create();
        }

        $pengaturan->update([
            'notif_surat_masuk' => $request->boolean('notif_surat_masuk'),
            'notif_disposisi'   => $request->boolean('notif_disposisi'),
            'notif_spt'         => $request->boolean('notif_spt'),
            'notif_laporan'     => $request->boolean('notif_laporan'),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Pengaturan notifikasi berhasil disimpan.'
        ]);
    }
}