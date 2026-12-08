<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table         = 'users';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = ['nama', 'username', 'password', 'role', 'dosen_id', 'prodi_id', 'jurusan_id', 'fakultas_id', 'ttd_image', 'aktif', 'wajib_ganti_password', 'last_login', 'created_at'];

    public const ROLES = [
        'admin'       => 'Administrator Universitas',
        'admin_prodi' => 'Admin Prodi',
        'dosen'       => 'Dosen',
        'kaprodi'     => 'Koordinator Prodi (Kaprodi)',
        'gkm'         => 'GKM (Gugus Kendali Mutu) — Jurusan',
        'gpm'         => 'GPM (Gugus Penjamin Mutu) — Fakultas',
    ];

    /** Lingkup data yang wajib diisi per peran: prodi_id | jurusan_id | fakultas_id. */
    public const LINGKUP = [
        'admin_prodi' => 'prodi_id',
        'kaprodi'     => 'prodi_id',
        'dosen'       => 'prodi_id',
        'gkm'         => 'jurusan_id',
        'gpm'         => 'fakultas_id',
    ];
}
