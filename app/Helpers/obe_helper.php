<?php

if (! function_exists('status_label')) {
    function status_label(string $status): string
    {
        $map = [
            'draft'              => 'Draf',
            'diajukan'           => 'Verifikasi GKM',
            'diperiksa'          => 'Sedang Diperiksa GKM',
            'revisi_diperlukan'  => 'Revisi Diperlukan',
            'disetujui_gkm'      => 'Verifikasi GPM',
            'disetujui_gpm'      => 'Terverifikasi — Menunggu TTD',
            'ditandatangani'     => 'Ditandatangani',
            'diarsipkan'         => 'Diarsipkan',
        ];
        return $map[$status] ?? $status;
    }
}

if (! function_exists('status_badge')) {
    function status_badge(string $status): string
    {
        return '<span class="badge ' . esc($status) . '">' . esc(status_label($status)) . '</span>';
    }
}

if (! function_exists('tanggal_id')) {
    /** Format tanggal Indonesia, mis. "7 Oktober 2026". */
    function tanggal_id(?string $datetime): string
    {
        if (empty($datetime) || ($ts = strtotime($datetime)) === false) return '—';
        $bulan = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli',
                  'Agustus', 'September', 'Oktober', 'November', 'Desember'];
        return date('j', $ts) . ' ' . $bulan[(int) date('n', $ts)] . ' ' . date('Y', $ts);
    }
}

if (! function_exists('gabung_teks')) {
    /** Gabungkan bagian teks yang tidak kosong dengan pemisah, mis. "Ganjil · 2026/2027". */
    function gabung_teks(array $bagian, string $pemisah = ' · '): string
    {
        $bagian = array_filter(array_map(fn ($b) => trim((string) $b), $bagian), fn ($b) => $b !== '');
        return $bagian ? implode($pemisah, $bagian) : '—';
    }
}

if (! function_exists('nilai_huruf')) {
    function nilai_huruf(float $n): string
    {
        if ($n >= 85) return 'A';
        if ($n >= 80) return 'A-';
        if ($n >= 75) return 'B+';
        if ($n >= 70) return 'B';
        if ($n >= 65) return 'B-';
        if ($n >= 60) return 'C+';
        if ($n >= 55) return 'C';
        if ($n >= 40) return 'D';
        return 'E';
    }
}

if (! function_exists('nilai_mutu')) {
    /** Nilai dalam angka (bobot mutu) sesuai Peraturan Rektor UMRAH No. 03 Tahun 2025. */
    function nilai_mutu(string $huruf): string
    {
        $map = ['A' => '4,00', 'A-' => '3,75', 'B+' => '3,5', 'B' => '3,0', 'B-' => '2,75', 'C+' => '2,5', 'C' => '2', 'D' => '1', 'E' => '0'];
        return $map[$huruf] ?? '-';
    }
}

if (! function_exists('kategori_penilaian')) {
    /** Kategori jenis penilaian → label rencana asesmen pada format RPS UMRAH. */
    function kategori_penilaian(?string $k = null)
    {
        $map = ['tugas' => 'Tugas', 'quiz' => 'Quiz', 'proyek' => 'Proyek / Case', 'uts' => 'UTS', 'uas' => 'UAS', 'lainnya' => 'Lainnya'];
        return $k === null ? $map : ($map[$k] ?? ucfirst($k));
    }
}

if (! function_exists('kelengkapan_portofolio')) {
    /** Butir Daftar Kelengkapan Portofolio Mata Kuliah (format UMRAH). */
    function kelengkapan_portofolio(): array
    {
        return [
            'portofolio'     => 'Portofolio MK',
            'analisis'       => 'Analisis Pembelajaran',
            'rps'            => 'Rencana Pembelajaran Semester (RPS)',
            'basis_evaluasi' => 'Basis Evaluasi Penilaian',
            'lembar_tugas'   => 'Lembar Tugas Mahasiswa',
            'kontrak'        => 'Kontrak Perkuliahan',
            'jurnal_sipa'    => 'Jurnal Perkuliahan (SIPA)',
            'rekap_presensi' => 'Rekapitulasi Presensi',
            'soal_uts'       => 'Soal Asesmen: UTS',
            'soal_uas'       => 'Soal Asesmen: UAS',
            'soal_proyek'    => 'Soal Asesmen: Proyek/Case Method',
            'rekap_nilai'    => 'Rekapitulasi Nilai Akhir',
            'rekap_cpmk'     => 'Rekapitulasi Hasil Pencapaian Tiap CPMK',
            'laporan_obe'    => 'OBE: Laporan Pencapaian Keseluruhan Capaian Pembelajaran Mata Kuliah (CPMK)',
        ];
    }
}

if (! function_exists('skala_rubrik')) {
    function skala_rubrik(float $n): string
    {
        // Mengikuti format Portofolio OBE UMRAH 2026
        if ($n >= 75) return 'Sangat Baik';
        if ($n >= 65) return 'Baik';
        if ($n >= 55) return 'Cukup';
        return 'Kurang';
    }
}

if (! function_exists('skala_class')) {
    function skala_class(string $s): string
    {
        $map = ['Sangat Baik' => 'sangatbaik', 'Baik' => 'baik', 'Cukup' => 'cukup', 'Kurang' => 'kurang'];
        return $map[$s] ?? '';
    }
}

if (! function_exists('rekap_presensi')) {
    /**
     * @param array $presensiRows rows: ['pertemuan'=>int, 'status'=>'H'|'I'|'S'|'A']
     */
    function rekap_presensi(array $presensiRows, int $jumlahPertemuan = 16): array
    {
        $h = $i = $s = $a = 0;
        foreach ($presensiRows as $row) {
            switch ($row['status']) {
                case 'H': $h++; break;
                case 'I': $i++; break;
                case 'S': $s++; break;
                case 'A': $a++; break;
            }
        }
        // Format UMRAH: skor kehadiran = (hadir + izin + sakit) / jumlah pertemuan;
        // tidak boleh ikut UAS bila tanpa keterangan lebih dari 3 pertemuan (Kontrak Kuliah poin 13).
        $skor = $jumlahPertemuan > 0 ? round((($h + $i + $s) / $jumlahPertemuan) * 10000) / 100 : 0;
        return ['h' => $h, 'i' => $i, 's' => $s, 'a' => $a, 'skor' => $skor, 'eligible' => $a <= 3];
    }
}

if (! function_exists('sub_cpmk_by_cpmk')) {
    /** Sub-CPMK (turunan CPMK) dikelompokkan per CPMK: [cpmk_id => rows]. */
    function sub_cpmk_by_cpmk(array $cpmkIds): array
    {
        if (! $cpmkIds) return [];
        $out = [];
        foreach ((new \App\Models\SubCpmkModel())->whereIn('cpmk_id', $cpmkIds)->orderBy('kode', 'ASC')->findAll() as $s) {
            $out[$s['cpmk_id']][] = $s;
        }
        return $out;
    }
}

if (! function_exists('sub_cpmk_label')) {
    function sub_cpmk_label(array $sub): string
    {
        return trim($sub['kode'] . ' ' . ($sub['deskripsi'] ?? ''));
    }
}

if (! function_exists('nilai_peserta')) {
    /**
     * Nilai satu peserta. Setiap jenis penilaian (mis. UTS) diisi per CPMK sesuai matriks penilaian:
     * UTS → CPMK-1, CPMK-2, … Nilai utuh per jenis (data lama, cpmk_id NULL) dipakai sebagai cadangan.
     *
     * @param array $nilaiRows   rows: ['jenis_penilaian_id'=>, 'cpmk_id'=>?, 'nilai'=>]
     * @param array $matriksRows rows: ['jenis_penilaian_id'=>, 'cpmk_id'=>, 'bobot'=>]
     * @return array{byCell: array, legacy: array, byJenis: array}
     */
    function nilai_peserta(array $nilaiRows, array $matriksRows): array
    {
        $byCell = $legacy = [];
        foreach ($nilaiRows as $n) {
            if (empty($n['cpmk_id'])) {
                $legacy[$n['jenis_penilaian_id']] = (float) $n['nilai'];
            } else {
                $byCell[$n['jenis_penilaian_id']][$n['cpmk_id']] = (float) $n['nilai'];
            }
        }

        $sel = matriks_sel($matriksRows);
        $byJenis = $legacy;
        foreach ($sel as $jid => $cpmkBobot) {
            $sum = 0; $bobot = 0; $lengkap = true;
            foreach ($cpmkBobot as $cid => $b) {
                $v = $byCell[$jid][$cid] ?? $legacy[$jid] ?? null;
                if ($v === null) { $lengkap = false; break; }
                $sum += $v * $b;
                $bobot += $b;
            }
            if ($lengkap && $bobot > 0) {
                $byJenis[$jid] = round($sum / $bobot * 100) / 100;
            } else {
                unset($byJenis[$jid]);
            }
        }
        return ['byCell' => $byCell, 'legacy' => $legacy, 'byJenis' => $byJenis];
    }
}

if (! function_exists('matriks_sel')) {
    /** Sel matriks penilaian berbobot: [jenis_penilaian_id => [cpmk_id => bobot]]. */
    function matriks_sel(array $matriksRows): array
    {
        $sel = [];
        foreach ($matriksRows as $m) {
            if ((float) $m['bobot'] > 0) $sel[$m['jenis_penilaian_id']][$m['cpmk_id']] = (float) $m['bobot'];
        }
        return $sel;
    }
}

if (! function_exists('nilai_akhir')) {
    /**
     * @param array $nilaiByJenisId  [jenis_penilaian_id => nilai]
     * @param array $jenisList       rows: ['id'=>, 'nama'=>, 'bobot'=>]
     */
    function nilai_akhir(array $nilaiByJenisId, array $jenisList): array
    {
        $sum = 0; $bobotTotal = 0;
        foreach ($jenisList as $j) {
            if (isset($nilaiByJenisId[$j['id']])) {
                $sum += ((float) $nilaiByJenisId[$j['id']]) * ((float) $j['bobot'] / 100);
                $bobotTotal += (float) $j['bobot'];
            }
        }
        $angka = round($sum * 100) / 100;
        return ['angka' => $angka, 'huruf' => nilai_huruf($angka), 'lengkap' => $bobotTotal >= 99.99];
    }
}

if (! function_exists('capaian_cpmk')) {
    /**
     * Capaian tiap CPMK = rerata berbobot nilai sel (jenis penilaian × CPMK) pada matriks penilaian.
     *
     * @param array $nilai       hasil nilai_peserta()
     * @param array $cpmkList    rows: ['id'=>,'kode'=>,'deskripsi'=>]
     * @param array $matriksRows rows: ['jenis_penilaian_id'=>,'cpmk_id'=>,'bobot'=>]
     */
    function capaian_cpmk(array $nilai, array $cpmkList, array $matriksRows): array
    {
        $out = [];
        foreach ($cpmkList as $cp) {
            $rows = array_filter($matriksRows, fn ($m) => (int) $m['cpmk_id'] === (int) $cp['id'] && (float) $m['bobot'] > 0);
            $sum = 0; $bobotTotal = 0;
            foreach ($rows as $r) {
                $v = $nilai['byCell'][$r['jenis_penilaian_id']][$cp['id']] ?? $nilai['legacy'][$r['jenis_penilaian_id']] ?? null;
                if ($v === null) continue;
                $sum += $v * (float) $r['bobot'];
                $bobotTotal += (float) $r['bobot'];
            }
            $nilaiCpmk = $bobotTotal > 0 ? round(($sum / $bobotTotal) * 100) / 100 : null;
            $out[] = [
                'cpmk'     => $cp,
                'nilai'    => $nilaiCpmk,
                'skala'    => $nilaiCpmk !== null ? skala_rubrik($nilaiCpmk) : null,
                'lulus'    => $nilaiCpmk !== null ? $nilaiCpmk >= 55 : null,
                'ada_data' => $bobotTotal > 0,
            ];
        }
        return $out;
    }
}
