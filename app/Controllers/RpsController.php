<?php

namespace App\Controllers;

use App\Libraries\Access;
use App\Models\CplModel;
use App\Models\CpmkCplModel;
use App\Models\CpmkModel;
use App\Models\DosenModel;
use App\Models\JenisPenilaianModel;
use App\Models\MataKuliahModel;
use App\Models\MatriksPenilaianModel;
use App\Models\RpsModel;
use App\Models\RpsPertemuanModel;
use App\Models\RpsStatusLogModel;
use App\Models\SubCpmkModel;
use App\Models\UserModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class RpsController extends BaseController
{
    private const EDITABLE = ['draft', 'revisi_diperlukan'];

    public function index()
    {
        [$judul, $keterangan] = match (Access::role()) {
            'kaprodi' => ['RPS & Tanda Tangan', 'RPS program studi Anda. Tanda tangani RPS yang sudah lolos verifikasi GKM dan GPM.'],
            'gkm'     => ['Verifikasi RPS', 'Verifikasi tahap 1 untuk RPS seluruh program studi di jurusan Anda.'],
            'gpm'     => ['Verifikasi & Arsip RPS', 'Verifikasi tahap 2 dan pengarsipan RPS seluruh program studi di fakultas Anda.'],
            default   => ['RPS Saya', 'Susun RPS, ajukan untuk diverifikasi, lalu tanda tangani secara digital.'],
        };
        $mkModel   = new MataKuliahModel();
        $dosenAll  = (new DosenModel())->orderBy('nama', 'ASC')->findAll();

        $kaprodiQ = (new UserModel())->where(['role' => 'kaprodi', 'aktif' => 1]);
        if (Access::prodiScope() !== null) $kaprodiQ->whereIn('prodi_id', Access::prodiScope() ?: [0]);
        $kaprodiIds = array_filter(array_column($kaprodiQ->findAll(), 'dosen_id'));
        $koorList   = $kaprodiIds ? array_values(array_filter($dosenAll, fn ($d) => in_array($d['id'], $kaprodiIds))) : $dosenAll;

        $data = [
            'title'      => $judul,
            'judul'      => $judul,
            'keterangan' => $keterangan,
            'rpsAll'     => Access::visibleRps(),
            'mkList'     => Access::scopeQuery(new MataKuliahModel())->orderBy('kode', 'ASC')->findAll(),
            'koorList'   => $koorList,
            'koorFallback' => ! $kaprodiIds,
            'mkById'     => array_column($mkModel->findAll(), null, 'id'),
            'dosenById'  => array_column($dosenAll, null, 'id'),
            'canCreate'  => Access::can('rps_susun'),
            'perluAksi'  => array_column(Access::rpsPerluAksi(Access::visibleRps()), 'id'),
            'myDosen'    => Access::dosenId() ? (new DosenModel())->find(Access::dosenId()) : null,
        ];
        return view('rps/index', $data);
    }

    public function store()
    {
        $mkId  = (int) $this->request->getPost('mk_id');
        $tahun = trim((string) $this->request->getPost('tahun_akademik'));
        $koorId = (int) $this->request->getPost('koor_prodi_id');

        $pengembangId = Access::dosenId();
        if (! $pengembangId) {
            return redirect()->to(site_url('rps'))->with('error', 'Akun Anda belum ditautkan ke data dosen. Hubungi administrator.');
        }
        if (! $mkId || $tahun === '' || ! Access::mkInScope($mkId)) {
            return redirect()->to(site_url('rps'))->with('error', 'Pilih mata kuliah dan isi tahun akademik.');
        }

        $rpsId = (new RpsModel())->insert([
            'mk_id'          => $mkId,
            'tahun_akademik' => $tahun,
            'pengembang_id'  => $pengembangId,
            'koor_prodi_id'  => $koorId ?: null,
            'status'         => 'draft',
            'created_at'     => date('Y-m-d H:i:s'),
        ], true);

        $sks = (int) ((new MataKuliahModel())->find($mkId)['sks'] ?? 3);
        $alokasi = "KBT = {$sks}x50'; KPT = {$sks}x60'; KM = {$sks}x60'";
        $pertemuanModel = new RpsPertemuanModel();
        for ($i = 1; $i <= 16; $i++) {
            $pertemuanModel->insert([
                'rps_id' => $rpsId, 'minggu' => $i, 'bentuk' => 'Luring', 'bobot' => 0,
                'is_uts' => $i === 8 ? 1 : 0, 'is_uas' => $i === 16 ? 1 : 0,
                'alokasi_waktu' => $alokasi,
            ]);
        }
        $jenisModel = new JenisPenilaianModel();
        foreach ([['Tugas', 'tugas', 30], ['UTS', 'uts', 30], ['UAS', 'uas', 40]] as [$nama, $kategori, $bobot]) {
            $jenisModel->insert(['rps_id' => $rpsId, 'nama' => $nama, 'kategori' => $kategori, 'bobot' => $bobot]);
        }
        $this->log($rpsId, 'draft', 'RPS dibuat sebagai draf.');

        return redirect()->to(site_url('rps/' . $rpsId))->with('success', 'Draf RPS dibuat.');
    }

    public function detail(int $id)
    {
        $rps = (new RpsModel())->find($id);
        if (! $rps) return redirect()->to(site_url('rps'))->with('error', 'RPS tidak ditemukan.');
        if (! Access::canViewRps($rps)) {
            return redirect()->to(site_url('rps'))->with('error', 'Anda tidak memiliki akses ke RPS tersebut.');
        }

        $mk = (new MataKuliahModel())->find($rps['mk_id']);
        $status = $rps['status'];
        $isOwner = Access::canEditRps($rps);
        $cpmkList = (new CpmkModel())->where('mk_id', $rps['mk_id'])->orderBy('kode', 'ASC')->findAll();
        [$cplList, $cpmkCpl] = self::cplDibebankan($cpmkList);

        $data = [
            'title'          => 'RPS — ' . ($mk['nama'] ?? ''),
            'rps'            => $rps,
            'mk'             => $mk,
            'pertemuan'      => (new RpsPertemuanModel())->where('rps_id', $id)->orderBy('minggu', 'ASC')->findAll(),
            'jenisPenilaian' => (new JenisPenilaianModel())->where('rps_id', $id)->findAll(),
            'matriks'        => (new MatriksPenilaianModel())->where('rps_id', $id)->findAll(),
            'statusLog'      => (new RpsStatusLogModel())->where('rps_id', $id)->orderBy('id', 'DESC')->findAll(),
            'cpmkList'       => $cpmkList,
            'cplList'        => $cplList,
            'cpmkCpl'        => $cpmkCpl,
            'subByCpmk'      => sub_cpmk_by_cpmk(array_column($cpmkList, 'id')),
            'dosenById'      => array_column((new DosenModel())->findAll(), null, 'id'),
            'editable'       => $isOwner && in_array($status, self::EDITABLE, true),
            'canAjukan'      => $isOwner && in_array($status, self::EDITABLE, true),
            'canReview'      => $status === 'diajukan' && Access::canVerifyGkm($rps),
            'canReviewGpm'   => $status === 'disetujui_gkm' && Access::canVerifyGpm($rps),
            'canTtdDosen'    => $status === 'disetujui_gpm' && ! $rps['ttd_dosen'] && Access::canSignAsDosen($rps),
            'canTtdKaprodi'  => $status === 'disetujui_gpm' && ! $rps['ttd_kaprodi'] && Access::canSignAsKaprodi($rps),
            'canArsip'       => $status === 'ditandatangani' && Access::canArsipRps($rps),
            'punyaTtd'       => self::ttdSaya() !== null,
        ];
        return view('rps/detail', $data);
    }

    private function loadEditable(int $id): array
    {
        $rps = (new RpsModel())->find($id);
        if (! $rps) throw PageNotFoundException::forPageNotFound();
        if (! Access::canEditRps($rps)) {
            return [null, redirect()->to(site_url('rps'))->with('error', 'Anda bukan pengembang RPS ini.')];
        }
        if (! in_array($rps['status'], self::EDITABLE, true)) {
            return [null, redirect()->to(site_url('rps/' . $id))->with('error', 'RPS tidak dapat diubah pada status "' . status_label($rps['status']) . '".')];
        }
        return [$rps, null];
    }

    /** CPL yang dipilih terkait dengan CPMK MK ini (relasi dari Kurikulum, bukan diketik dosen). Bobot 0 = terkait tanpa bobot. */
    public static function cplDibebankan(array $cpmkList): array
    {
        $cpmkCpl = [];
        $cplIds = [];
        if ($cpmkList) {
            foreach ((new CpmkCplModel())->whereIn('cpmk_id', array_column($cpmkList, 'id'))->findAll() as $r) {
                $cpmkCpl[$r['cpmk_id']][$r['cpl_id']] = (float) $r['bobot'];
                $cplIds[$r['cpl_id']] = true;
            }
        }
        $cplList = $cplIds ? (new CplModel())->whereIn('id', array_keys($cplIds))->orderBy('kode', 'ASC')->findAll() : [];
        return [$cplList, $cpmkCpl];
    }

    /** Sub-CPMK milik MK RPS ini, diindeks id. */
    private function subCpmkMk(int $mkId): array
    {
        $cpmkIds = array_column((new CpmkModel())->where('mk_id', $mkId)->findAll(), 'id');
        return $cpmkIds ? array_column((new SubCpmkModel())->whereIn('cpmk_id', $cpmkIds)->findAll(), null, 'id') : [];
    }

    public function updatePertemuan(int $id)
    {
        [$rps, $deny] = $this->loadEditable($id);
        if ($deny) return $deny;

        $model = new RpsPertemuanModel();
        $subValid = $this->subCpmkMk((int) $rps['mk_id']);
        $rows = $this->request->getPost('p');
        if (is_array($rows)) {
            foreach ($rows as $pid => $f) {
                $luring  = trim((string) ($f['luring'] ?? ''));
                $daring  = trim((string) ($f['daring'] ?? ''));
                $blended = trim((string) ($f['blended'] ?? ''));
                // Sub-CPMK dipilih dari kurikulum; teksnya ikut disimpan untuk dokumen cetak.
                $sub = $subValid[(int) ($f['sub_cpmk_id'] ?? 0)] ?? null;
                $model->where('rps_id', $id)->update((int) $pid, [
                    'sub_cpmk_id'   => $sub['id'] ?? null,
                    'sub_cpmk'      => $sub ? sub_cpmk_label($sub) : '',
                    'indikator'     => (string) ($f['indikator'] ?? ''),
                    'materi'        => (string) ($f['materi'] ?? ''),
                    'model'         => (string) ($f['model'] ?? ''),
                    'luring'        => $luring,
                    'daring'        => $daring,
                    'blended'       => $blended,
                    'bentuk'        => $blended !== '' ? 'Blended' : ($daring !== '' && $luring === '' ? 'Daring' : 'Luring'),
                    'penilaian'     => (string) ($f['penilaian'] ?? ''),
                    'alokasi_waktu' => (string) ($f['alokasi_waktu'] ?? ''),
                    'bobot'         => max(0, min(100, (float) ($f['bobot'] ?? 0))),
                ]);
            }
        }
        return redirect()->to(site_url('rps/' . $id) . '#pertemuan')->with('success', 'Rancangan 16 pertemuan disimpan.');
    }

    public function addJenis(int $id)
    {
        [$rps, $deny] = $this->loadEditable($id);
        if ($deny) return $deny;
        (new JenisPenilaianModel())->insert(['rps_id' => $id, 'nama' => 'Baru', 'bobot' => 0]);
        return redirect()->to(site_url('rps/' . $id) . '#penilaian');
    }

    public function deleteJenis(int $id, int $jenisId)
    {
        [$rps, $deny] = $this->loadEditable($id);
        if ($deny) return $deny;
        (new JenisPenilaianModel())->where('rps_id', $id)->delete($jenisId);
        return redirect()->to(site_url('rps/' . $id) . '#penilaian')->with('success', 'Jenis penilaian dihapus.');
    }

    public function updateJenis(int $id)
    {
        [$rps, $deny] = $this->loadEditable($id);
        if ($deny) return $deny;
        $model = new JenisPenilaianModel();
        $rows = $this->request->getPost('j');
        if (is_array($rows)) {
            foreach ($rows as $jid => $f) {
                $nama = trim((string) ($f['nama'] ?? ''));
                if ($nama === '') continue;
                $kategori = array_key_exists($f['kategori'] ?? '', kategori_penilaian()) ? $f['kategori'] : 'tugas';
                $model->where('rps_id', $id)->update((int) $jid, ['nama' => $nama, 'kategori' => $kategori, 'bobot' => max(0, min(100, (float) ($f['bobot'] ?? 0)))]);
            }
        }
        return redirect()->to(site_url('rps/' . $id) . '#penilaian')->with('success', 'Bobot penilaian disimpan.');
    }

    /** Identitas & kelengkapan RPS sesuai format RPS/Silabus OBE UMRAH. */
    public function updateIdentitas(int $id)
    {
        [$rps, $deny] = $this->loadEditable($id);
        if ($deny) return $deny;
        $post = fn (string $k) => trim((string) $this->request->getPost($k));
        $tgl = $post('tgl_penyusunan');
        (new RpsModel())->update($id, [
            'kode_dokumen'          => $post('kode_dokumen'),
            'tgl_penyusunan'        => preg_match('/^\d{4}-\d{2}-\d{2}$/', $tgl) ? $tgl : null,
            'bahan_kajian'          => $post('bahan_kajian'),
            'pustaka'               => $post('pustaka'),
            'media_software'        => $post('media_software'),
            'media_hardware'        => $post('media_hardware'),
            'mk_syarat'             => $post('mk_syarat'),
            'sdgs'                  => $post('sdgs'),
            'analisis_pembelajaran' => $post('analisis_pembelajaran'),
        ]);
        return redirect()->to(site_url('rps/' . $id) . '#identitas')->with('success', 'Identitas & kelengkapan RPS disimpan.');
    }

    /** Rencana Tugas / Quiz / Proyek / UTS / UAS untuk satu jenis penilaian. */
    public function updateRencana(int $id, int $jenisId)
    {
        [$rps, $deny] = $this->loadEditable($id);
        if ($deny) return $deny;
        $model = new JenisPenilaianModel();
        if (! $model->where('rps_id', $id)->find($jenisId)) {
            return redirect()->to(site_url('rps/' . $id) . '#penilaian')->with('error', 'Jenis penilaian tidak ditemukan.');
        }
        $fields = ['judul', 'sub_cpmk', 'deskripsi', 'metode', 'luaran_objek', 'luaran_bentuk', 'indikator', 'kriteria', 'jadwal', 'lain_lain', 'rujukan', 'rubrik'];
        $payload = [];
        foreach ($fields as $f) { $payload[$f] = trim((string) $this->request->getPost($f)); }
        // Sub-CPMK yang diukur dipilih dari kurikulum (centang), bukan diketik.
        $subValid = $this->subCpmkMk((int) $rps['mk_id']);
        if ($subValid) {
            $pilih = array_map('intval', (array) ($this->request->getPost('sub_cpmk_ids') ?? []));
            $payload['sub_cpmk'] = implode("\n", array_map(fn ($sid) => sub_cpmk_label($subValid[$sid]), array_values(array_filter($pilih, fn ($sid) => isset($subValid[$sid])))));
        }
        $model->update($jenisId, $payload);
        return redirect()->to(site_url('rps/' . $id) . '#rencana-' . $jenisId)->with('success', 'Rencana asesmen disimpan.');
    }

    public function updateMatriks(int $id)
    {
        [$rps, $deny] = $this->loadEditable($id);
        if ($deny) return $deny;

        $validJenis = array_column((new JenisPenilaianModel())->where('rps_id', $id)->findAll(), 'id');
        $validCpmk  = array_column((new CpmkModel())->where('mk_id', $rps['mk_id'])->findAll(), 'id');
        $model = new MatriksPenilaianModel();
        $cells = $this->request->getPost('m');
        if (is_array($cells)) {
            foreach ($cells as $jenisId => $cpmkVals) {
                if (! in_array((int) $jenisId, array_map('intval', $validJenis), true) || ! is_array($cpmkVals)) continue;
                foreach ($cpmkVals as $cpmkId => $bobot) {
                    if (! in_array((int) $cpmkId, array_map('intval', $validCpmk), true)) continue;
                    $bobot = max(0, min(100, (float) $bobot));
                    $existing = $model->where(['rps_id' => $id, 'jenis_penilaian_id' => $jenisId, 'cpmk_id' => $cpmkId])->first();
                    if ($bobot > 0) {
                        $existing
                            ? $model->update($existing['id'], ['bobot' => $bobot])
                            : $model->insert(['rps_id' => $id, 'jenis_penilaian_id' => $jenisId, 'cpmk_id' => $cpmkId, 'bobot' => $bobot]);
                    } elseif ($existing) {
                        $model->delete($existing['id']);
                    }
                }
            }
        }
        return redirect()->to(site_url('rps/' . $id) . '#matriks')->with('success', 'Matriks penilaian × CPMK disimpan.');
    }

    private function log(int $rpsId, string $status, ?string $catatan): void
    {
        (new RpsStatusLogModel())->insert([
            'rps_id' => $rpsId, 'status' => $status, 'catatan' => $catatan ?: '',
            'oleh' => Access::actorLabel(), 'tanggal' => date('Y-m-d H:i:s'),
        ]);
    }

    private function setStatus(int $rpsId, string $status, ?string $catatan): void
    {
        (new RpsModel())->update($rpsId, ['status' => $status]);
        $this->log($rpsId, $status, $catatan);
    }

    private function requireStatus(int $id, array $allowed): array
    {
        $rps = (new RpsModel())->find($id);
        if (! $rps) throw PageNotFoundException::forPageNotFound();
        if (! in_array($rps['status'], $allowed, true)) {
            return [null, redirect()->to(site_url('rps/' . $id))->with('error', 'Tindakan tidak dapat dilakukan pada status "' . status_label($rps['status']) . '".')];
        }
        return [$rps, null];
    }

    public function wfAjukan(int $id)
    {
        [$rps, $deny] = $this->requireStatus($id, self::EDITABLE);
        if ($deny) return $deny;
        if (! Access::canEditRps($rps)) {
            return redirect()->to(site_url('rps'))->with('error', 'Hanya pengembang RPS yang dapat mengajukan.');
        }
        $jenis = (new JenisPenilaianModel())->where('rps_id', $id)->findAll();
        $total = array_sum(array_column($jenis, 'bobot'));
        if (abs($total - 100) > 0.01) {
            return redirect()->to(site_url('rps/' . $id) . '#penilaian')->with('error', 'Total bobot jenis penilaian harus 100% sebelum diajukan (saat ini ' . $total . '%).');
        }
        $kategori = array_column($jenis, 'kategori');
        if (! in_array('uts', $kategori, true) || ! in_array('uas', $kategori, true)) {
            return redirect()->to(site_url('rps/' . $id) . '#penilaian')->with('error', 'Format RPS UMRAH mewajibkan jenis penilaian UTS dan UAS.');
        }
        $catatan = trim((string) $this->request->getPost('catatan'));
        // Revisi yang diminta GPM dikembalikan langsung ke GPM (sudah lolos GKM).
        if ($rps['status'] === 'revisi_diperlukan' && $rps['revisi_oleh'] === 'gpm') {
            (new RpsModel())->update($id, ['revisi_oleh' => null]);
            $this->setStatus($id, 'disetujui_gkm', trim('Perbaikan revisi GPM diajukan ulang langsung ke GPM. ' . $catatan));
            return redirect()->to(site_url('rps/' . $id))->with('success', 'Perbaikan diajukan langsung ke GPM.');
        }
        (new RpsModel())->update($id, ['revisi_oleh' => null]);
        $this->setStatus($id, 'diajukan', $catatan);
        return redirect()->to(site_url('rps/' . $id))->with('success', 'RPS diajukan ke GKM untuk verifikasi tahap 1.');
    }

    private function mintaRevisi(int $id, string $statusAsal, string $oleh, callable $boleh)
    {
        [$rps, $deny] = $this->requireStatus($id, [$statusAsal]);
        if ($deny) return $deny;
        if (! $boleh($rps)) {
            return redirect()->to(site_url('rps/' . $id))->with('error', 'RPS ini di luar lingkup verifikasi Anda.');
        }
        $catatan = trim((string) $this->request->getPost('catatan'));
        if ($catatan === '') {
            return redirect()->to(site_url('rps/' . $id))->with('error', 'Catatan revisi wajib diisi agar dosen tahu apa yang perlu diperbaiki.');
        }
        (new RpsModel())->update($id, ['revisi_oleh' => $oleh]);
        $this->setStatus($id, 'revisi_diperlukan', '[Revisi ' . strtoupper($oleh) . '] ' . $catatan);
        return redirect()->to(site_url('rps/' . $id))->with('success', 'RPS dikembalikan langsung ke dosen untuk revisi.');
    }

    /** Verifikasi tahap 1 — GKM (jurusan). */
    public function wfRevisi(int $id)
    {
        return $this->mintaRevisi($id, 'diajukan', 'gkm', [Access::class, 'canVerifyGkm']);
    }

    public function wfSetuju(int $id)
    {
        [$rps, $deny] = $this->requireStatus($id, ['diajukan']);
        if ($deny) return $deny;
        if (! Access::canVerifyGkm($rps)) {
            return redirect()->to(site_url('rps/' . $id))->with('error', 'RPS ini di luar jurusan Anda.');
        }
        (new RpsModel())->update($id, ['verif_gkm_oleh' => Access::userName(), 'verif_gkm_at' => date('Y-m-d H:i:s')]);
        $this->setStatus($id, 'disetujui_gkm', $this->request->getPost('catatan'));
        return redirect()->to(site_url('rps/' . $id))->with('success', 'Terverifikasi GKM. RPS diteruskan ke GPM untuk verifikasi tahap 2.');
    }

    /** Verifikasi tahap 2 — GPM (fakultas). Revisi GPM langsung kembali ke dosen. */
    public function wfGpmRevisi(int $id)
    {
        return $this->mintaRevisi($id, 'disetujui_gkm', 'gpm', [Access::class, 'canVerifyGpm']);
    }

    public function wfGpmSetuju(int $id)
    {
        [$rps, $deny] = $this->requireStatus($id, ['disetujui_gkm']);
        if ($deny) return $deny;
        if (! Access::canVerifyGpm($rps)) {
            return redirect()->to(site_url('rps/' . $id))->with('error', 'RPS ini di luar fakultas Anda.');
        }
        (new RpsModel())->update($id, ['verif_gpm_oleh' => Access::userName(), 'verif_gpm_at' => date('Y-m-d H:i:s')]);
        $this->setStatus($id, 'disetujui_gpm', $this->request->getPost('catatan'));
        $this->finishIfSigned($id);
        return redirect()->to(site_url('rps/' . $id))->with('success', 'Terverifikasi GPM. Menunggu tanda tangan digital Dosen dan Kaprodi.');
    }

    /** Tanda tangan digital milik pengguna yang login (PNG data URI) atau null. */
    private static function ttdSaya(): ?string
    {
        $img = (new UserModel())->find((int) session()->get('user_id'))['ttd_image'] ?? null;
        return $img ?: null;
    }

    /** Simpan tanda tangan digital: salinan gambar, penanda tangan, waktu, dan kode verifikasi dokumen. */
    private function tandaTangan(array $rps, string $sebagai)
    {
        $img = self::ttdSaya();
        if (! $img) {
            return redirect()->to(site_url('tanda-tangan'))->with('error', 'Buat tanda tangan digital Anda terlebih dahulu, lalu kembali ke RPS untuk menandatangani.');
        }
        (new RpsModel())->update($rps['id'], [
            "ttd_{$sebagai}"         => 1,
            "ttd_{$sebagai}_user_id" => (int) session()->get('user_id'),
            "ttd_{$sebagai}_at"      => date('Y-m-d H:i:s'),
            "ttd_{$sebagai}_image"   => $img,
            'kode_verifikasi'        => $rps['kode_verifikasi'] ?: strtoupper(bin2hex(random_bytes(8))),
        ]);
        $this->log((int) $rps['id'], 'disetujui_gpm', 'Tanda tangan digital ' . ($sebagai === 'dosen' ? 'Dosen' : 'Kaprodi') . '.');
        $this->finishIfSigned((int) $rps['id']);
        return redirect()->to(site_url('rps/' . $rps['id']))->with('success', 'Tanda tangan digital ' . ($sebagai === 'dosen' ? 'Dosen' : 'Kaprodi') . ' tersimpan.');
    }

    public function wfTtdDosen(int $id)
    {
        [$rps, $deny] = $this->requireStatus($id, ['disetujui_gpm']);
        if ($deny) return $deny;
        if (! Access::canSignAsDosen($rps)) {
            return redirect()->to(site_url('rps/' . $id))->with('error', 'Hanya dosen pengembang RPS ini yang dapat menandatangani sebagai Dosen.');
        }
        return $this->tandaTangan($rps, 'dosen');
    }

    public function wfTtdKaprodi(int $id)
    {
        [$rps, $deny] = $this->requireStatus($id, ['disetujui_gpm']);
        if ($deny) return $deny;
        if (! Access::canSignAsKaprodi($rps)) {
            return redirect()->to(site_url('rps/' . $id))->with('error', 'Anda bukan Koordinator Prodi yang ditetapkan pada RPS ini.');
        }
        return $this->tandaTangan($rps, 'kaprodi');
    }

    private function finishIfSigned(int $id): void
    {
        $rps = (new RpsModel())->find($id);
        if ($rps['status'] === 'disetujui_gpm' && $rps['ttd_dosen'] && $rps['ttd_kaprodi']) {
            $this->setStatus($id, 'ditandatangani', 'Ditandatangani digital oleh Dosen & Kaprodi.');
        }
    }

    public function wfArsip(int $id)
    {
        [$rps, $deny] = $this->requireStatus($id, ['ditandatangani']);
        if ($deny) return $deny;
        if (! Access::canArsipRps($rps)) {
            return redirect()->to(site_url('rps/' . $id))->with('error', 'RPS ini di luar lingkup Anda.');
        }
        (new RpsModel())->update($id, ['arsip_gpm' => 1, 'arsip_lokasi' => trim((string) $this->request->getPost('lokasi'))]);
        $this->setStatus($id, 'diarsipkan', 'Diarsipkan.');
        return redirect()->to(site_url('rps/' . $id))->with('success', 'RPS diarsipkan.');
    }
}
