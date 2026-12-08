<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Revisi hasil bimbingan:
 * - Data induk Fakultas & Jurusan (prodi menginduk ke jurusan → fakultas).
 * - Admin per prodi, GKM per jurusan, GPM per fakultas (kolom lingkup pada users).
 * - Sub-CPMK sebagai turunan CPMK; pertemuan RPS memilih Sub-CPMK dari kurikulum.
 * - Nilai per CPMK (UTS → CPMK 1, CPMK 2, …).
 * - Verifikasi 2 tahap (GKM → GPM) dan tanda tangan digital.
 */
class RevisiNotulensiBimbingan extends Migration
{
    public function up()
    {
        // ---------------- fakultas ----------------
        $this->forge->addField([
            'id'   => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'kode' => ['type' => 'VARCHAR', 'constraint' => 30, 'null' => true],
            'nama' => ['type' => 'VARCHAR', 'constraint' => 150],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('fakultas', true);

        // ---------------- jurusan ----------------
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'fakultas_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'nama'        => ['type' => 'VARCHAR', 'constraint' => 150],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('fakultas_id', 'fakultas', 'id', '', 'CASCADE');
        $this->forge->createTable('jurusan', true);

        // ---------------- sub_cpmk ----------------
        $this->forge->addField([
            'id'        => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'cpmk_id'   => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'kode'      => ['type' => 'VARCHAR', 'constraint' => 30],
            'deskripsi' => ['type' => 'TEXT', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('cpmk_id', 'cpmk', 'id', '', 'CASCADE');
        $this->forge->createTable('sub_cpmk', true);

        $int = ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true];
        $img = ['type' => 'MEDIUMTEXT', 'null' => true]; // PNG data URI tanda tangan

        $this->forge->addColumn('prodi', ['fakultas_id' => $int, 'jurusan_id' => $int]);
        $this->forge->addColumn('dosen', ['prodi_id' => $int]);
        $this->forge->addColumn('users', [
            'prodi_id'    => $int,
            'jurusan_id'  => $int,
            'fakultas_id' => $int,
            'ttd_image'   => $img,
        ]);
        $this->forge->addColumn('rps_pertemuan', ['sub_cpmk_id' => $int]);
        $this->forge->addColumn('nilai', ['cpmk_id' => $int]); // NULL = nilai utuh satu jenis penilaian (data lama)
        $this->forge->addColumn('rps', [
            'revisi_oleh'         => ['type' => 'VARCHAR', 'constraint' => 10, 'null' => true], // gkm | gpm
            'verif_gkm_oleh'      => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true],
            'verif_gkm_at'        => ['type' => 'DATETIME', 'null' => true],
            'verif_gpm_oleh'      => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true],
            'verif_gpm_at'        => ['type' => 'DATETIME', 'null' => true],
            'ttd_dosen_user_id'   => $int,
            'ttd_dosen_at'        => ['type' => 'DATETIME', 'null' => true],
            'ttd_dosen_image'     => $img,
            'ttd_kaprodi_user_id' => $int,
            'ttd_kaprodi_at'      => ['type' => 'DATETIME', 'null' => true],
            'ttd_kaprodi_image'   => $img,
            'kode_verifikasi'     => ['type' => 'VARCHAR', 'constraint' => 40, 'null' => true],
        ]);

        // Data lama: ubah isian teks fakultas/jurusan pada prodi menjadi data induk.
        $fakultasId = [];
        $jurusanId  = [];
        foreach ($this->db->table('prodi')->get()->getResultArray() as $p) {
            $fak = trim((string) $p['fakultas']) ?: 'Belum Ditentukan';
            $jur = trim((string) $p['jurusan']) ?: $p['nama'];
            if (! isset($fakultasId[$fak])) {
                $this->db->table('fakultas')->insert(['nama' => $fak]);
                $fakultasId[$fak] = (int) $this->db->insertID();
            }
            $kunci = $fak . '|' . $jur;
            if (! isset($jurusanId[$kunci])) {
                $this->db->table('jurusan')->insert(['fakultas_id' => $fakultasId[$fak], 'nama' => $jur]);
                $jurusanId[$kunci] = (int) $this->db->insertID();
            }
            $this->db->table('prodi')->where('id', $p['id'])->update([
                'fakultas_id' => $fakultasId[$fak], 'jurusan_id' => $jurusanId[$kunci],
                'fakultas' => $fak, 'jurusan' => $jur,
            ]);
        }
    }

    public function down()
    {
        $this->forge->dropColumn('rps', ['revisi_oleh', 'verif_gkm_oleh', 'verif_gkm_at', 'verif_gpm_oleh', 'verif_gpm_at',
            'ttd_dosen_user_id', 'ttd_dosen_at', 'ttd_dosen_image', 'ttd_kaprodi_user_id', 'ttd_kaprodi_at', 'ttd_kaprodi_image', 'kode_verifikasi']);
        $this->forge->dropColumn('nilai', ['cpmk_id']);
        $this->forge->dropColumn('rps_pertemuan', ['sub_cpmk_id']);
        $this->forge->dropColumn('users', ['prodi_id', 'jurusan_id', 'fakultas_id', 'ttd_image']);
        $this->forge->dropColumn('dosen', ['prodi_id']);
        $this->forge->dropColumn('prodi', ['fakultas_id', 'jurusan_id']);
        $this->forge->dropTable('sub_cpmk', true);
        $this->forge->dropTable('jurusan', true);
        $this->forge->dropTable('fakultas', true);
    }
}
