<?php

namespace App\Controllers;

use App\Models\UserModel;

/**
 * Tanda tangan digital pengguna. Gambar disimpan sebagai PNG/JPEG data URI;
 * saat menandatangani RPS, salinannya dibekukan pada dokumen bersama waktu & kode verifikasi.
 */
class TandaTanganController extends BaseController
{
    private const MAKS_BYTE = 300 * 1024;

    public function index()
    {
        $user = (new UserModel())->find((int) session()->get('user_id'));
        return view('auth/tanda_tangan', [
            'title' => 'Tanda Tangan Digital',
            'ttd'   => $user['ttd_image'] ?? null,
        ]);
    }

    public function simpan()
    {
        $dataUri = (string) $this->request->getPost('ttd_data');

        $file = $this->request->getFile('ttd_file');
        if ($file && $file->isValid() && ! $file->hasMoved()) {
            if (! in_array($file->getMimeType(), ['image/png', 'image/jpeg'], true)) {
                return redirect()->to(site_url('tanda-tangan'))->with('error', 'Unggah gambar tanda tangan berformat PNG atau JPG.');
            }
            if ($file->getSize() > self::MAKS_BYTE) {
                return redirect()->to(site_url('tanda-tangan'))->with('error', 'Ukuran gambar maksimal 300 KB.');
            }
            $dataUri = 'data:' . $file->getMimeType() . ';base64,' . base64_encode(file_get_contents($file->getTempName()));
        }

        if (! preg_match('#^data:image/(png|jpeg);base64,([A-Za-z0-9+/=]+)$#', $dataUri, $m)) {
            return redirect()->to(site_url('tanda-tangan'))->with('error', 'Gambar tanda tangan kosong atau tidak valid.');
        }
        $biner = base64_decode($m[2], true);
        if ($biner === false || strlen($biner) > self::MAKS_BYTE || @getimagesizefromstring($biner) === false) {
            return redirect()->to(site_url('tanda-tangan'))->with('error', 'Gambar tanda tangan tidak valid atau lebih dari 300 KB.');
        }

        (new UserModel())->update((int) session()->get('user_id'), ['ttd_image' => $dataUri]);
        return redirect()->to(site_url('tanda-tangan'))->with('success', 'Tanda tangan digital disimpan. Dokumen yang sudah Anda tandatangani sebelumnya tidak berubah.');
    }

    public function hapus()
    {
        (new UserModel())->update((int) session()->get('user_id'), ['ttd_image' => null]);
        return redirect()->to(site_url('tanda-tangan'))->with('success', 'Tanda tangan digital dihapus.');
    }
}
