<?php

namespace App\Libraries;

use App\Models\KelasDosenModel;
use App\Models\KelasModel;
use App\Models\MataKuliahModel;
use App\Models\ProdiModel;
use App\Models\RpsModel;

/**
 * Aturan akses per peran. FITUR adalah satu-satunya daftar pembagian fitur: dipakai filter route
 * (Config\Routes) dan menu samping, sehingga setiap peran hanya melihat fitur tugasnya sendiri.
 *
 * - admin       : struktur universitas (fakultas, jurusan, prodi), MK Universitas/Fakultas, dan akun.
 * - admin_prodi : data induk, kurikulum, kelas, dan akun Dosen/Kaprodi pada prodinya sendiri.
 * - kaprodi     : kurikulum, tanda tangan RPS, buka kelas, dan pemantauan prodinya.
 * - dosen       : RPS miliknya serta kelas yang diampunya.
 * - gkm         : verifikasi tahap 1 untuk jurusannya dan Laporan EPBM.
 * - gpm         : verifikasi tahap 2, arsip RPS, dan pemantauan fakultasnya.
 *
 * Kaprodi yang juga mengajar dapat menyusun RPS miliknya dan mengisi kelas yang diampunya.
 */
class Access
{
    public const FITUR = [
        'fakultas'      => ['admin'],
        'prodi'         => ['admin'],
        'mata_kuliah'   => ['admin', 'admin_prodi'],
        'dosen'         => ['admin_prodi'],
        'mahasiswa'     => ['admin_prodi'],
        'pengguna'      => ['admin', 'admin_prodi'],
        'kurikulum'     => ['admin_prodi', 'kaprodi'],
        'rps'           => ['dosen', 'kaprodi', 'gkm', 'gpm'],
        'rps_susun'     => ['dosen', 'kaprodi'],
        'rps_gkm'       => ['gkm'],
        'rps_gpm'       => ['gpm'],
        'rps_ttd'       => ['dosen', 'kaprodi'],
        'ttd_kaprodi'   => ['kaprodi'],
        'kelas'         => ['admin_prodi', 'kaprodi', 'dosen'],
        'kelas_buka'    => ['admin_prodi', 'kaprodi'],
        'kelas_ampu'    => ['dosen', 'kaprodi'],
        'pemantauan'    => ['dosen', 'kaprodi', 'gpm'],
        'laporan'       => ['dosen', 'kaprodi', 'gkm', 'gpm'],
        'epbm'          => ['kaprodi', 'gkm', 'gpm'],
        'epbm_susun'    => ['gkm'],
    ];

    /** Nama filter route untuk sebuah fitur, mis. "role:dosen,kaprodi". */
    public static function filter(string $fitur): string
    {
        return 'role:' . implode(',', self::FITUR[$fitur]);
    }

    public static function can(string $fitur): bool
    {
        return in_array(self::role(), self::FITUR[$fitur], true);
    }

    /** Menu samping sesuai peran: [judul kelompok => [url => label]]. */
    public static function menu(): array
    {
        $menu = match (self::role()) {
            'admin' => [
                'Data Universitas' => ['fakultas' => 'Fakultas & Jurusan', 'prodi' => 'Program Studi', 'mata-kuliah' => 'MK Universitas & Fakultas'],
                'Administrasi'     => ['users' => 'Pengguna'],
            ],
            'admin_prodi' => [
                'Data Induk Prodi' => ['dosen' => 'Dosen', 'mahasiswa' => 'Mahasiswa', 'mata-kuliah' => 'Mata Kuliah'],
                'Akademik'         => ['kurikulum' => 'Kurikulum & CPMK', 'kelas' => 'Kelas & Peserta'],
                'Administrasi'     => ['users' => 'Akun Dosen & Kaprodi'],
            ],
            'kaprodi' => [
                'Program Studi' => ['kurikulum' => 'Kurikulum & CPMK', 'rps' => 'RPS & Tanda Tangan', 'kelas' => 'Kelas'],
                'Mengajar'      => self::kelasDiampu() ? ['presensi' => 'Presensi & Nilai'] : [],
                'Pemantauan'    => ['capaian' => 'Capaian CPMK', 'portofolio' => 'Portofolio MK'],
                'Laporan'       => ['laporan' => 'Dokumen & Cetak', 'epbm' => 'Laporan EPBM'],
            ],
            'dosen' => [
                'Perencanaan' => ['rps' => 'RPS Saya', 'kelas' => 'Kelas & Kontrak'],
                'Pelaksanaan' => ['presensi' => 'Presensi & Nilai', 'capaian' => 'Capaian CPMK', 'portofolio' => 'Portofolio MK'],
                'Laporan'     => ['laporan' => 'Dokumen & Cetak'],
            ],
            'gkm' => [
                'Penjaminan Mutu' => ['rps' => 'Verifikasi RPS', 'epbm' => 'Laporan EPBM'],
                'Laporan'         => ['laporan' => 'Dokumen & Cetak'],
            ],
            'gpm' => [
                'Penjaminan Mutu' => ['rps' => 'Verifikasi & Arsip RPS'],
                'Pemantauan'      => ['capaian' => 'Capaian CPMK', 'portofolio' => 'Portofolio MK'],
                'Laporan'         => ['laporan' => 'Dokumen & Cetak', 'epbm' => 'Laporan EPBM'],
            ],
            default => [],
        };
        return array_filter($menu);
    }

    private static ?array $prodiScopeCache = null;

    public static function role(): ?string
    {
        return session()->get('role');
    }

    public static function dosenId(): ?int
    {
        $id = session()->get('dosen_id');
        return $id !== null ? (int) $id : null;
    }

    public static function prodiId(): ?int
    {
        $id = session()->get('prodi_id');
        return $id !== null ? (int) $id : null;
    }

    public static function is(string ...$roles): bool
    {
        return in_array(self::role(), $roles, true);
    }

    public static function userName(): string
    {
        return (string) session()->get('nama');
    }

    public static function actorLabel(): string
    {
        return self::userName() . ' (' . strtoupper((string) self::role()) . ')';
    }

    /**
     * ID prodi yang boleh diakses peran berlingkup (admin_prodi/kaprodi/gkm/gpm).
     * null = tanpa batasan prodi (admin, dosen — dosen dibatasi kepemilikan data).
     */
    public static function prodiScope(): ?array
    {
        if (! self::is('admin_prodi', 'kaprodi', 'gkm', 'gpm')) return null;
        if (self::$prodiScopeCache !== null) return self::$prodiScopeCache;

        $model = new ProdiModel();
        if (self::is('gkm')) {
            $jid = session()->get('jurusan_id');
            $ids = $jid ? array_column($model->where('jurusan_id', $jid)->findAll(), 'id') : [];
        } elseif (self::is('gpm')) {
            $fid = session()->get('fakultas_id');
            $ids = $fid ? array_column($model->where('fakultas_id', $fid)->findAll(), 'id') : [];
        } else {
            $ids = self::prodiId() ? [self::prodiId()] : [];
        }
        return self::$prodiScopeCache = array_map('intval', $ids);
    }

    /** MK tanpa prodi (MK Universitas/Fakultas) dapat diakses semua lingkup. */
    public static function inScope($prodiId): bool
    {
        $scope = self::prodiScope();
        if ($scope === null || $prodiId === null || $prodiId === '') return true;
        return in_array((int) $prodiId, $scope, true);
    }

    public static function mkInScope(int $mkId): bool
    {
        $mk = (new MataKuliahModel())->find($mkId);
        return $mk !== null && self::inScope($mk['prodi_id']);
    }

    /** Daftar prodi yang tampil di pilihan form sesuai lingkup. */
    public static function visibleProdi(): array
    {
        $model = (new ProdiModel())->orderBy('nama', 'ASC');
        $scope = self::prodiScope();
        if ($scope === null) return $model->findAll();
        return $scope ? $model->whereIn('id', $scope)->findAll() : [];
    }

    /** Batasi query mata_kuliah/tabel ber-prodi_id ke lingkup pengguna. */
    public static function scopeQuery($builder, string $kolom = 'prodi_id')
    {
        $scope = self::prodiScope();
        if ($scope === null) return $builder;
        $builder->groupStart()->where($kolom, null);
        if ($scope) $builder->orWhereIn($kolom, $scope);
        return $builder->groupEnd();
    }

    private static function isPengembang(array $rps): bool
    {
        return self::is('dosen', 'kaprodi') && self::dosenId() !== null
            && (int) $rps['pengembang_id'] === self::dosenId();
    }

    public static function canViewRps(array $rps): bool
    {
        if (self::isPengembang($rps)) return true;
        if (self::is('kaprodi')) return self::mkInScope((int) $rps['mk_id']);
        if (self::is('gkm', 'gpm')) return $rps['status'] !== 'draft' && self::mkInScope((int) $rps['mk_id']);
        return false;
    }

    public static function canEditRps(array $rps): bool
    {
        return self::isPengembang($rps);
    }

    public static function canVerifyGkm(array $rps): bool
    {
        return self::is('gkm') && self::mkInScope((int) $rps['mk_id']);
    }

    public static function canVerifyGpm(array $rps): bool
    {
        return self::is('gpm') && self::mkInScope((int) $rps['mk_id']);
    }

    public static function canSignAsDosen(array $rps): bool
    {
        return self::isPengembang($rps);
    }

    public static function canSignAsKaprodi(array $rps): bool
    {
        if (! self::is('kaprodi') || ! self::mkInScope((int) $rps['mk_id'])) return false;
        if (empty($rps['koor_prodi_id']) || self::dosenId() === null) return true;
        return (int) $rps['koor_prodi_id'] === self::dosenId();
    }

    public static function canArsipRps(array $rps): bool
    {
        return self::is('gpm') && self::mkInScope((int) $rps['mk_id']);
    }

    /** ID MK dalam lingkup; null = semua. */
    private static function mkIdsInScope(): ?array
    {
        if (self::prodiScope() === null) return null;
        return array_map('intval', array_column(self::scopeQuery(new MataKuliahModel())->findAll(), 'id'));
    }

    public static function visibleRps(): array
    {
        $model = new RpsModel();
        if (self::is('dosen')) {
            return self::dosenId() === null ? [] : $model->where('pengembang_id', self::dosenId())->orderBy('id', 'DESC')->findAll();
        }
        $mkIds = self::mkIdsInScope();
        if ($mkIds !== null) {
            $milikSendiri = self::is('kaprodi') && self::dosenId() !== null;
            if (! $mkIds && ! $milikSendiri) return [];
            $model->groupStart()->whereIn('mk_id', $mkIds ?: [0]);
            if ($milikSendiri) $model->orWhere('pengembang_id', self::dosenId());
            $model->groupEnd();
        }
        if (self::is('gkm', 'gpm')) {
            $model->where('status !=', 'draft');
        }
        return $model->orderBy('id', 'DESC')->findAll();
    }

    /** RPS yang sedang menunggu tindakan pengguna yang login. */
    public static function rpsPerluAksi(array $rpsAll): array
    {
        return array_values(array_filter($rpsAll, static fn (array $r) => match ($r['status']) {
            'draft', 'revisi_diperlukan' => self::canEditRps($r),
            'diajukan'                   => self::canVerifyGkm($r),
            'disetujui_gkm'              => self::canVerifyGpm($r),
            'disetujui_gpm'              => (! $r['ttd_dosen'] && self::canSignAsDosen($r)) || (! $r['ttd_kaprodi'] && self::canSignAsKaprodi($r)),
            'ditandatangani'             => self::canArsipRps($r),
            default                      => false,
        }));
    }

    public static function isPengampu(int $kelasId): bool
    {
        $did = self::dosenId();
        if ($did === null) return false;
        return (bool) (new KelasDosenModel())->where(['kelas_id' => $kelasId, 'dosen_id' => $did])->first();
    }

    private static function kelasInScope(int $kelasId): bool
    {
        $kelas = (new KelasModel())->find($kelasId);
        return $kelas !== null && self::mkInScope((int) $kelas['mk_id']);
    }

    public static function canViewKelas(int $kelasId): bool
    {
        if (self::is('admin_prodi', 'kaprodi', 'gkm', 'gpm') && self::kelasInScope($kelasId)) return true;
        return self::canWriteKelasData($kelasId);
    }

    /** Kontrak, presensi, nilai, dan portofolio hanya diisi dosen pengampu. */
    public static function canWriteKelasData(int $kelasId): bool
    {
        return self::is('dosen', 'kaprodi') && self::isPengampu($kelasId);
    }

    /** Peserta kelas dikelola pembuka kelas (Admin Prodi/Kaprodi) dan dosen pengampu. */
    public static function canManagePeserta(int $kelasId): bool
    {
        if (self::is('admin_prodi', 'kaprodi') && self::kelasInScope($kelasId)) return true;
        return self::canWriteKelasData($kelasId);
    }

    /** Kelas yang diampu pengguna sendiri. */
    public static function kelasDiampu(): array
    {
        $ids = self::kelasIdsDiampu();
        return $ids ? (new KelasModel())->whereIn('id', $ids)->orderBy('id', 'DESC')->findAll() : [];
    }

    private static function kelasIdsDiampu(): array
    {
        $did = self::dosenId();
        if ($did === null || ! self::is('dosen', 'kaprodi')) return [];
        return array_column((new KelasDosenModel())->where('dosen_id', $did)->findAll(), 'kelas_id');
    }

    public static function visibleKelas(): array
    {
        if (self::is('dosen')) return self::kelasDiampu();

        $model = new KelasModel();
        $mkIds = self::mkIdsInScope();
        if ($mkIds !== null) {
            $diampu = self::kelasIdsDiampu();
            if (! $mkIds && ! $diampu) return [];
            $model->groupStart()->whereIn('mk_id', $mkIds ?: [0]);
            if ($diampu) $model->orWhereIn('id', $diampu);
            $model->groupEnd();
        }
        return $model->orderBy('id', 'DESC')->findAll();
    }
}
