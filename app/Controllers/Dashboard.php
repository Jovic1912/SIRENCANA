<?php

namespace App\Controllers;

use App\Libraries\Access;
use App\Models\MataKuliahModel;
use App\Models\DosenModel;
use App\Models\FakultasModel;
use App\Models\JurusanModel;
use App\Models\MahasiswaModel;
use App\Models\ProdiModel;
use App\Models\UserModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $rpsAll = Access::can('rps') ? Access::visibleRps() : [];

        $statusOrder = ['draft', 'diajukan', 'revisi_diperlukan', 'disetujui_gkm', 'disetujui_gpm', 'ditandatangani', 'diarsipkan'];
        if (has_role('gkm', 'gpm')) array_shift($statusOrder); // draf tidak terlihat oleh verifikator
        $statusCount = array_fill_keys($statusOrder, 0);
        foreach ($rpsAll as $r) {
            $statusCount[$r['status']] = ($statusCount[$r['status']] ?? 0) + 1;
        }

        $data = [
            'title'       => 'Dasbor',
            'stats'       => $this->stats($rpsAll, $statusCount),
            'lihatRps'    => Access::can('rps'),
            'jumlahRps'   => count($rpsAll),
            'statusCount' => $statusCount,
            'statusOrder' => $statusOrder,
            'perluAksi'   => Access::rpsPerluAksi($rpsAll),
            'mkById'      => array_column((new MataKuliahModel())->findAll(), null, 'id'),
        ];

        return view('dashboard', $data);
    }

    /** Angka ringkas sesuai tugas peran: [label, jumlah, tautan menu]. */
    private function stats(array $rpsAll, array $statusCount): array
    {
        $prodi = fn ($model) => $model->where('prodi_id', Access::prodiId())->countAllResults();
        $aksi  = count(Access::rpsPerluAksi($rpsAll));
        $kelas = fn () => count(Access::visibleKelas());

        return match (Access::role()) {
            'admin' => [
                ['Fakultas', (new FakultasModel())->countAllResults(), 'fakultas'],
                ['Jurusan', (new JurusanModel())->countAllResults(), 'fakultas'],
                ['Program studi', (new ProdiModel())->countAllResults(), 'prodi'],
                ['MK Universitas & Fakultas', (new MataKuliahModel())->where('tingkat_mk !=', 'Prodi')->countAllResults(), 'mata-kuliah'],
                ['Akun pengguna', (new UserModel())->countAllResults(), 'users'],
            ],
            'admin_prodi' => [
                ['Dosen prodi', $prodi(new DosenModel()), 'dosen'],
                ['Mahasiswa', $prodi(new MahasiswaModel()), 'mahasiswa'],
                ['Mata kuliah', $prodi(new MataKuliahModel()), 'mata-kuliah'],
                ['Kelas dibuka', $kelas(), 'kelas'],
            ],
            'kaprodi' => [
                ['RPS menunggu Anda', $aksi, 'rps'],
                ['RPS diarsipkan (sah)', $statusCount['diarsipkan'], 'rps'],
                ['Kelas dibuka', $kelas(), 'kelas'],
            ],
            'dosen' => [
                ['RPS saya', count($rpsAll), 'rps'],
                ['RPS perlu revisi', $statusCount['revisi_diperlukan'], 'rps'],
                ['Kelas diampu', $kelas(), 'kelas'],
            ],
            'gkm' => [
                ['Menunggu verifikasi Anda', $aksi, 'rps'],
                ['Sedang direvisi dosen', $statusCount['revisi_diperlukan'], 'rps'],
                ['RPS diarsipkan (sah)', $statusCount['diarsipkan'], 'rps'],
            ],
            'gpm' => [
                ['Menunggu verifikasi', $statusCount['disetujui_gkm'], 'rps'],
                ['Siap diarsipkan', $statusCount['ditandatangani'], 'rps'],
                ['RPS diarsipkan (sah)', $statusCount['diarsipkan'], 'rps'],
            ],
            default => [],
        };
    }
}
