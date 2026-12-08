<?php

namespace App\Controllers;

use App\Models\DosenModel;
use App\Models\MataKuliahModel;
use App\Models\ProdiModel;
use App\Models\RpsModel;
use App\Models\UserModel;

/** Halaman publik untuk mengecek keaslian RPS bertanda tangan digital dari kode verifikasinya. */
class VerifikasiController extends BaseController
{
    public function show(string $kode)
    {
        $rps = (new RpsModel())->where('kode_verifikasi', strtoupper($kode))->first();
        $data = ['title' => 'Verifikasi Dokumen', 'rps' => $rps, 'kode' => strtoupper($kode)];
        if ($rps) {
            $mk = (new MataKuliahModel())->find($rps['mk_id']);
            $users = new UserModel();
            $dosen = new DosenModel();
            $data += [
                'mk'         => $mk,
                'prodi'      => ! empty($mk['prodi_id']) ? (new ProdiModel())->find($mk['prodi_id']) : null,
                'pengembang' => $dosen->find((int) $rps['pengembang_id'])['nama'] ?? '—',
                'ttdDosen'   => $rps['ttd_dosen_user_id'] ? ($users->find($rps['ttd_dosen_user_id'])['nama'] ?? '—') : null,
                'ttdKaprodi' => $rps['ttd_kaprodi_user_id'] ? ($users->find($rps['ttd_kaprodi_user_id'])['nama'] ?? '—') : null,
            ];
        }
        return view('auth/verifikasi', $data);
    }
}
