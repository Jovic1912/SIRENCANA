<?php

namespace App\Database\Seeds;

use CodeIgniter\CLI\CLI;
use CodeIgniter\Database\Seeder;

class UserDemoSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');
        [$fakultasId, $jurusanId, $prodiId] = $this->ensureStruktur();
        $dosenDosen   = $this->ensureDosen('Dosen Demo', '0000000001', $prodiId);
        $dosenKaprodi = $this->ensureDosen('Kaprodi Demo', '0000000002', $prodiId);

        // [nama, username, peran, dosen_id, prodi_id, jurusan_id, fakultas_id]
        $akun = [
            ['Admin Prodi Demo', 'adminprodi1', 'admin_prodi', null,          $prodiId, null,       null],
            ['Dosen Demo',       'dosen1',      'dosen',       $dosenDosen,   $prodiId, null,       null],
            ['Kaprodi Demo',     'kaprodi1',    'kaprodi',     $dosenKaprodi, $prodiId, null,       null],
            ['GKM Demo',         'gkm1',        'gkm',         null,          null,     $jurusanId, null],
            ['GPM Demo',         'gpm1',        'gpm',         null,          null,     null,       $fakultasId],
        ];
        foreach ($akun as [$nama, $username, $role, $dosenId, $pId, $jId, $fId]) {
            $lingkup = ['prodi_id' => $pId, 'jurusan_id' => $jId, 'fakultas_id' => $fId];
            if ($this->db->table('users')->where('username', $username)->countAllResults()) {
                // Akun demo lama: lengkapi lingkupnya agar tetap bisa dipakai setelah revisi peran.
                $this->db->table('users')->where('username', $username)->update($lingkup);
                CLI::write("Lewati $username (sudah ada; lingkup diperbarui).", 'yellow');
                continue;
            }
            $this->db->table('users')->insert($lingkup + [
                'nama' => $nama, 'username' => $username,
                'password' => password_hash('demo12345', PASSWORD_DEFAULT),
                'role' => $role, 'dosen_id' => $dosenId, 'aktif' => 1,
                'wajib_ganti_password' => 0, 'created_at' => $now,
            ]);
            CLI::write("Dibuat: $username ($role) / demo12345", 'green');
        }
        CLI::write('PERINGATAN: akun demo hanya untuk uji lokal. Hapus/ganti password sebelum dipakai bersama.', 'red');
    }

    /** Fakultas → Jurusan → Prodi demo; memakai prodi pertama yang sudah ada bila tersedia. */
    private function ensureStruktur(): array
    {
        $prodi = $this->db->table('prodi')->where('jurusan_id IS NOT NULL')->orderBy('id', 'ASC')->get()->getRowArray();
        if ($prodi) return [(int) $prodi['fakultas_id'], (int) $prodi['jurusan_id'], (int) $prodi['id']];

        $this->db->table('fakultas')->insert(['nama' => 'Fakultas Demo', 'kode' => 'FD']);
        $fakultasId = (int) $this->db->insertID();
        $this->db->table('jurusan')->insert(['fakultas_id' => $fakultasId, 'nama' => 'Jurusan Demo']);
        $jurusanId = (int) $this->db->insertID();
        $this->db->table('prodi')->insert([
            'nama' => 'Prodi Demo', 'jurusan' => 'Jurusan Demo', 'fakultas' => 'Fakultas Demo',
            'jurusan_id' => $jurusanId, 'fakultas_id' => $fakultasId,
        ]);
        return [$fakultasId, $jurusanId, (int) $this->db->insertID()];
    }

    private function ensureDosen(string $nama, string $nidn, int $prodiId): int
    {
        $row = $this->db->table('dosen')->where('nidn', $nidn)->get()->getRowArray();
        if ($row) {
            if (! $row['prodi_id']) $this->db->table('dosen')->where('id', $row['id'])->update(['prodi_id' => $prodiId]);
            return (int) $row['id'];
        }
        $this->db->table('dosen')->insert(['nama' => $nama, 'nidn' => $nidn, 'prodi_id' => $prodiId]);
        return (int) $this->db->insertID();
    }
}
