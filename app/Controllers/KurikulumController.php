<?php

namespace App\Controllers;

use App\Libraries\Access;
use App\Models\MataKuliahModel;
use App\Models\CplModel;
use App\Models\CpmkModel;
use App\Models\CpmkCplModel;
use App\Models\SubCpmkModel;

/**
 * CPL ditetapkan prodi; CPMK & Sub-CPMK ditetapkan prodi per mata kuliah.
 * RPS dosen mengambil data ini langsung (tidak diketik ulang).
 */
class KurikulumController extends BaseController
{
    public function index()
    {
        $prodiList = Access::visibleProdi();
        $prodiId = (int) ($this->request->getGet('prodi') ?? 0);
        // Admin prodi/kaprodi langsung diarahkan ke prodinya sendiri.
        if (! $prodiId && count($prodiList) === 1) $prodiId = (int) $prodiList[0]['id'];
        $mkId = (int) ($this->request->getGet('mk') ?? 0);

        $mkModel   = new MataKuliahModel();
        $cpmkModel = new CpmkModel();

        $prodi = null;
        foreach ($prodiList as $p) { if ((int) $p['id'] === $prodiId) $prodi = $p; }
        $mkList = $prodi ? $mkModel->where('prodi_id', $prodiId)->orderBy('kode', 'ASC')->findAll() : [];
        $mk = $mkId ? $mkModel->find($mkId) : null;
        if ($mk && (int) $mk['prodi_id'] !== $prodiId) $mk = null;
        $cplList = $prodi ? (new CplModel())->where('prodi_id', $prodi['id'])->findAll() : [];

        $cpmkList = [];
        $bobotCplByCpmk = [];
        $subByCpmk = [];
        if ($mk) {
            $cpmkList = $cpmkModel->where('mk_id', $mk['id'])->orderBy('kode', 'ASC')->findAll();
            $cplBobotModel = new CpmkCplModel();
            foreach ($cpmkList as $c) {
                $rows = $cplBobotModel->where('cpmk_id', $c['id'])->findAll();
                $bobotCplByCpmk[$c['id']] = [];
                foreach ($rows as $r) { $bobotCplByCpmk[$c['id']][$r['cpl_id']] = $r['bobot']; }
            }
            $subByCpmk = sub_cpmk_by_cpmk(array_column($cpmkList, 'id'));
        }

        $data = [
            'title'           => 'Kurikulum & CPMK',
            'prodiList'       => $prodiList,
            'prodi'           => $prodi,
            'mkList'          => $mkList,
            'mk'              => $mk,
            'cpmkList'        => $cpmkList,
            'cplList'         => $cplList,
            'bobotCplByCpmk'  => $bobotCplByCpmk,
            'subByCpmk'       => $subByCpmk,
            'cpmkCountByMk'   => $this->cpmkCountFor($mkList, $cpmkModel),
            'canWrite'        => Access::can('kurikulum') && $prodi !== null,
        ];
        return view('kurikulum/index', $data);
    }

    private function cpmkCountFor(array $mkList, CpmkModel $model): array
    {
        $out = [];
        foreach ($mkList as $m) { $out[$m['id']] = $model->where('mk_id', $m['id'])->countAllResults(); }
        return $out;
    }

    private function back(?int $prodiId = null, ?int $mkId = null, string $anchor = '')
    {
        $qs = $prodiId ? '?prodi=' . $prodiId . ($mkId ? '&mk=' . $mkId : '') : '';
        return redirect()->to(site_url('kurikulum') . $qs . $anchor);
    }

    /** CPMK + MK induknya bila berada dalam lingkup prodi pengguna. */
    private function cpmkInScope(int $cpmkId): ?array
    {
        $cpmk = (new CpmkModel())->find($cpmkId);
        $mk = $cpmk ? (new MataKuliahModel())->find($cpmk['mk_id']) : null;
        if (! $mk || ! $mk['prodi_id'] || ! Access::inScope($mk['prodi_id'])) return null;
        return [$cpmk, $mk];
    }

    public function storeCpl()
    {
        $prodiId = (int) $this->request->getPost('prodi_id');
        $kode = trim((string) $this->request->getPost('kode'));
        if ($kode === '' || ! $prodiId || ! Access::inScope($prodiId)) {
            return redirect()->back()->with('error', 'Kode CPL wajib diisi.');
        }
        (new CplModel())->insert([
            'prodi_id'  => $prodiId,
            'kode'      => $kode,
            'deskripsi' => $this->request->getPost('deskripsi'),
        ]);
        return $this->back($prodiId)->with('success', 'CPL ditambahkan.');
    }

    public function deleteCpl(int $id)
    {
        $cpl = (new CplModel())->find($id);
        if (! $cpl || ! Access::inScope($cpl['prodi_id'])) return $this->back()->with('error', 'CPL tidak ditemukan.');
        (new CplModel())->delete($id);
        return $this->back((int) $cpl['prodi_id'])->with('success', 'CPL dihapus.');
    }

    public function storeCpmk()
    {
        $mkId = (int) $this->request->getPost('mk_id');
        $kode = trim((string) $this->request->getPost('kode'));
        $mk = (new MataKuliahModel())->find($mkId);
        if ($kode === '' || ! $mk || ! $mk['prodi_id'] || ! Access::inScope($mk['prodi_id'])) {
            return redirect()->back()->with('error', 'Kode CPMK wajib diisi.');
        }
        (new CpmkModel())->insert([
            'mk_id'     => $mkId,
            'kode'      => $kode,
            'deskripsi' => $this->request->getPost('deskripsi'),
        ]);
        return $this->back((int) $mk['prodi_id'], $mkId)->with('success', 'CPMK ditambahkan.');
    }

    public function deleteCpmk(int $id)
    {
        $found = $this->cpmkInScope($id);
        if (! $found) return $this->back()->with('error', 'CPMK tidak ditemukan.');
        [, $mk] = $found;
        (new CpmkModel())->delete($id);
        return $this->back((int) $mk['prodi_id'], (int) $mk['id'])->with('success', 'CPMK dihapus.');
    }

    public function storeSubCpmk()
    {
        $found = $this->cpmkInScope((int) $this->request->getPost('cpmk_id'));
        $kode = trim((string) $this->request->getPost('kode'));
        if (! $found || $kode === '') return redirect()->back()->with('error', 'Kode Sub-CPMK wajib diisi.');
        [$cpmk, $mk] = $found;
        (new SubCpmkModel())->insert([
            'cpmk_id'   => $cpmk['id'],
            'kode'      => $kode,
            'deskripsi' => trim((string) $this->request->getPost('deskripsi')),
        ]);
        return $this->back((int) $mk['prodi_id'], (int) $mk['id'], '#cpmk-' . $cpmk['id'])->with('success', 'Sub-CPMK ditambahkan.');
    }

    public function deleteSubCpmk(int $id)
    {
        $sub = (new SubCpmkModel())->find($id);
        $found = $sub ? $this->cpmkInScope((int) $sub['cpmk_id']) : null;
        if (! $found) return $this->back()->with('error', 'Sub-CPMK tidak ditemukan.');
        [$cpmk, $mk] = $found;
        (new SubCpmkModel())->delete($id);
        return $this->back((int) $mk['prodi_id'], (int) $mk['id'], '#cpmk-' . $cpmk['id'])->with('success', 'Sub-CPMK dihapus.');
    }

    /**
     * Relasi CPMK ↔ CPL satu mata kuliah. CPMK dan CPL berdiri sendiri (CPMK-1 tidak otomatis terkait CPL-1);
     * pasangan yang terkait dipilih Admin Prodi/Kaprodi. Adanya baris = terkait; bobot boleh 0 (belum ditentukan).
     */
    public function simpanRelasi()
    {
        $mk = (new MataKuliahModel())->find((int) $this->request->getPost('mk_id'));
        if (! $mk || ! $mk['prodi_id'] || ! Access::inScope($mk['prodi_id'])) {
            return $this->back()->with('error', 'Mata kuliah tidak ditemukan.');
        }
        $relasi  = (array) ($this->request->getPost('relasi') ?? []);
        $cplList = (new CplModel())->where('prodi_id', $mk['prodi_id'])->findAll();
        $model   = new CpmkCplModel();

        $model->db->transStart();
        foreach ((new CpmkModel())->where('mk_id', $mk['id'])->findAll() as $cpmk) {
            foreach ($cplList as $cpl) {
                $sel   = $relasi[$cpmk['id']][$cpl['id']] ?? [];
                $kunci = ['cpmk_id' => $cpmk['id'], 'cpl_id' => $cpl['id']];
                $ada   = $model->where($kunci)->first();
                if (empty($sel['terkait'])) {
                    if ($ada) $model->delete($ada['id']);
                    continue;
                }
                $bobot = max(0, min(100, (float) ($sel['bobot'] ?? 0)));
                $ada ? $model->update($ada['id'], ['bobot' => $bobot]) : $model->insert($kunci + ['bobot' => $bobot]);
            }
        }
        $model->db->transComplete();
        return $this->back((int) $mk['prodi_id'], (int) $mk['id'], '#relasi')->with('success', 'Relasi CPMK–CPL disimpan.');
    }
}
