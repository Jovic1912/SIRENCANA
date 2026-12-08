<?php

namespace App\Controllers;

use App\Libraries\Access;
use App\Models\MahasiswaModel;
use App\Models\ProdiModel;

class MahasiswaController extends BaseController
{
    public function index()
    {
        $mhs = Access::scopeQuery(new MahasiswaModel())->orderBy('nim', 'ASC')->findAll();
        $prodiById = [];
        foreach ((new ProdiModel())->findAll() as $p) { $prodiById[$p['id']] = $p; }

        $data = [
            'title'     => 'Mahasiswa',
            'mahasiswa' => $mhs,
            'prodiList' => Access::visibleProdi(),
            'prodiById' => $prodiById,
            'canWrite'  => Access::can('mahasiswa'),
        ];
        return view('master/mahasiswa', $data);
    }

    public function store()
    {
        $model = new MahasiswaModel();
        $nim  = trim((string) $this->request->getPost('nim'));
        $nama = trim((string) $this->request->getPost('nama'));
        if ($nim === '' || $nama === '') {
            return redirect()->to(site_url('mahasiswa'))->with('error', 'NIM dan nama wajib diisi.');
        }
        $model->insert([
            'nim'      => $nim,
            'nama'     => $nama,
            'prodi_id' => Access::prodiId(),
        ]);
        return redirect()->to(site_url('mahasiswa'))->with('success', 'Mahasiswa ditambahkan.');
    }

    public function delete(int $id)
    {
        $mhs = (new MahasiswaModel())->find($id);
        if (! $mhs || (int) $mhs['prodi_id'] !== Access::prodiId()) {
            return redirect()->to(site_url('mahasiswa'))->with('error', 'Mahasiswa tersebut bukan dari prodi Anda.');
        }
        (new MahasiswaModel())->delete($id);
        return redirect()->to(site_url('mahasiswa'))->with('success', 'Mahasiswa dihapus.');
    }
}
