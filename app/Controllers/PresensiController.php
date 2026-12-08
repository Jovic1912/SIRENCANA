<?php

namespace App\Controllers;

use App\Libraries\Access;
use App\Models\KelasModel;
use App\Models\MataKuliahModel;
use App\Models\PesertaKelasModel;
use App\Models\MahasiswaModel;
use App\Models\PresensiModel;
use App\Models\NilaiModel;
use App\Models\JenisPenilaianModel;
use App\Models\MatriksPenilaianModel;
use App\Models\CpmkModel;

class PresensiController extends BaseController
{
    public function index()
    {
        $kelasModel = new KelasModel();
        $data = [
            'title'    => 'Presensi & Nilai',
            'kelasAll' => Access::kelasDiampu(),
            'mkById'   => array_column((new MataKuliahModel())->findAll(), null, 'id'),
        ];
        return view('presensi/pilih', $data);
    }

    public function show(int $id)
    {
        $kelas = (new KelasModel())->find($id);
        if (! $kelas) return redirect()->to(site_url('presensi'))->with('error', 'Kelas tidak ditemukan.');
        if (! Access::canWriteKelasData($id)) return redirect()->to(site_url('presensi'))->with('error', 'Anda bukan pengampu kelas tersebut.');
        $mk = (new MataKuliahModel())->find($kelas['mk_id']);

        $mode = $this->request->getGet('mode') ?: 'presensi';
        $minggu = (int) ($this->request->getGet('minggu') ?: 1);

        $peserta = (new PesertaKelasModel())->where('kelas_id', $id)->findAll();
        $mhsById = array_column((new MahasiswaModel())->findAll(), null, 'id');
        $jenisPenilaian = (new JenisPenilaianModel())->where('rps_id', $kelas['rps_id'])->findAll();
        $matriksRows = (new MatriksPenilaianModel())->where('rps_id', $kelas['rps_id'])->findAll();

        $presensiModel = new PresensiModel();
        $nilaiModel = new NilaiModel();

        $presensiMinggu = [];
        $nilaiPeserta = [];
        foreach ($peserta as $p) {
            $row = $presensiModel->where(['peserta_id' => $p['id'], 'pertemuan' => $minggu])->first();
            $presensiMinggu[$p['id']] = $row['status'] ?? '';

            $nilaiPeserta[$p['id']] = nilai_peserta($nilaiModel->where('peserta_id', $p['id'])->findAll(), $matriksRows);
        }

        $data = [
            'title'          => 'Presensi & Nilai — ' . ($kelas['label'] ?? ''),
            'kelas'          => $kelas,
            'mk'             => $mk,
            'mode'           => $mode,
            'minggu'         => $minggu,
            'peserta'        => $peserta,
            'mhsById'        => $mhsById,
            'jenisPenilaian' => $jenisPenilaian,
            'sel'            => matriks_sel($matriksRows),
            'cpmkById'       => array_column((new CpmkModel())->where('mk_id', $kelas['mk_id'])->findAll(), null, 'id'),
            'presensiMinggu' => $presensiMinggu,
            'nilaiPeserta'   => $nilaiPeserta,
            'canWrite'       => Access::canWriteKelasData($id),
        ];
        return view('presensi/show', $data);
    }

    public function simpanPresensi(int $id)
    {
        if (! Access::canWriteKelasData($id)) return redirect()->to(site_url('presensi'))->with('error', 'Hanya dosen pengampu yang dapat mengisi presensi kelas ini.');
        $minggu = (int) $this->request->getPost('minggu');
        $status = $this->request->getPost('status'); // [peserta_id => 'H'|'I'|'S'|'A'|'']
        $model = new PresensiModel();

        if (is_array($status)) {
            $pesertaValid = array_map('intval', array_column((new PesertaKelasModel())->where('kelas_id', $id)->findAll(), 'id'));
            foreach ($status as $pesertaId => $st) {
                if (! in_array((int) $pesertaId, $pesertaValid, true) || ! in_array($st, ['', 'H', 'I', 'S', 'A'], true)) continue;
                $existing = $model->where(['peserta_id' => $pesertaId, 'pertemuan' => $minggu])->first();
                if ($st === '') {
                    if ($existing) $model->delete($existing['id']);
                    continue;
                }
                if ($existing) {
                    $model->update($existing['id'], ['status' => $st]);
                } else {
                    $model->insert(['peserta_id' => $pesertaId, 'pertemuan' => $minggu, 'status' => $st]);
                }
            }
        }
        return redirect()->to(site_url('presensi/' . $id) . '?mode=presensi&minggu=' . $minggu)->with('success', 'Presensi pertemuan ' . $minggu . ' disimpan.');
    }

    /**
     * Nilai disimpan per sel jenis penilaian × CPMK (mis. UTS-CPMK1, UTS-CPMK2) sesuai matriks penilaian RPS.
     * Jenis penilaian yang belum dipetakan ke CPMK tetap diisi satu nilai utuh (cpmk_id NULL).
     */
    public function simpanNilai(int $id)
    {
        if (! Access::canWriteKelasData($id)) return redirect()->to(site_url('presensi'))->with('error', 'Hanya dosen pengampu yang dapat mengisi nilai kelas ini.');
        $kelas = (new KelasModel())->find($id);
        $nilai = $this->request->getPost('nilai'); // [peserta_id][jenis_id][cpmk_id|0] = value
        $model = new NilaiModel();
        if (is_array($nilai)) {
            $pesertaValid = array_map('intval', array_column((new PesertaKelasModel())->where('kelas_id', $id)->findAll(), 'id'));
            $jenisValid = array_map('intval', array_column((new JenisPenilaianModel())->where('rps_id', $kelas['rps_id'])->findAll(), 'id'));
            $sel = matriks_sel((new MatriksPenilaianModel())->where('rps_id', $kelas['rps_id'])->findAll());
            foreach ($nilai as $pesertaId => $jenisVals) {
                if (! in_array((int) $pesertaId, $pesertaValid, true) || ! is_array($jenisVals)) continue;
                foreach ($jenisVals as $jenisId => $cpmkVals) {
                    if (! in_array((int) $jenisId, $jenisValid, true) || ! is_array($cpmkVals)) continue;
                    foreach ($cpmkVals as $cpmkId => $val) {
                        $cpmkId = (int) $cpmkId;
                        $valid = $cpmkId === 0 ? empty($sel[$jenisId]) : isset($sel[$jenisId][$cpmkId]);
                        if (! $valid) continue;
                        if ($val !== '' && (! is_numeric($val) || $val < 0 || $val > 100)) continue;
                        $kunci = ['peserta_id' => $pesertaId, 'jenis_penilaian_id' => $jenisId, 'cpmk_id' => $cpmkId ?: null];
                        $existing = $model->where($kunci)->first();
                        if ($val === '') {
                            if ($existing) $model->delete($existing['id']);
                            continue;
                        }
                        $existing
                            ? $model->update($existing['id'], ['nilai' => (float) $val])
                            : $model->insert($kunci + ['nilai' => (float) $val]);
                    }
                    // Setelah diisi per CPMK, nilai utuh lama untuk jenis ini tidak dipakai lagi.
                    if (! empty($sel[$jenisId])) {
                        $model->where(['peserta_id' => $pesertaId, 'jenis_penilaian_id' => $jenisId, 'cpmk_id' => null])->delete();
                    }
                }
            }
        }
        return redirect()->to(site_url('presensi/' . $id) . '?mode=nilai')->with('success', 'Nilai disimpan.');
    }
}
