<?php

namespace App\Controllers;

use App\Libraries\Access;
use App\Models\DosenModel;
use App\Models\ProdiModel;

class DosenController extends BaseController
{
    public function index()
    {
        $data = [
            'title'     => 'Dosen',
            'dosen'     => Access::scopeQuery(new DosenModel())->orderBy('nama', 'ASC')->findAll(),
            'prodiList' => Access::visibleProdi(),
            'prodiById' => array_column((new ProdiModel())->findAll(), null, 'id'),
            'canWrite'  => Access::can('dosen'),
        ];
        return view('master/dosen', $data);
    }

    public function store()
    {
        $nama = trim((string) $this->request->getPost('nama'));
        if ($nama === '') {
            return redirect()->to(site_url('dosen'))->with('error', 'Nama dosen wajib diisi.');
        }
        // Admin prodi hanya menambah dosen homebase prodinya sendiri.
        $prodiId = Access::prodiId();
        (new DosenModel())->insert(['nama' => $nama, 'nidn' => $this->request->getPost('nidn'), 'prodi_id' => $prodiId]);
        return redirect()->to(site_url('dosen'))->with('success', 'Dosen ditambahkan.');
    }

    public function delete(int $id)
    {
        $dosen = (new DosenModel())->find($id);
        if (! $dosen || (int) $dosen['prodi_id'] !== Access::prodiId()) {
            return redirect()->to(site_url('dosen'))->with('error', 'Dosen tersebut bukan homebase prodi Anda.');
        }
        (new DosenModel())->delete($id);
        return redirect()->to(site_url('dosen'))->with('success', 'Dosen dihapus.');
    }
}
