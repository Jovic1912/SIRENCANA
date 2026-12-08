<?php

namespace App\Controllers;

use App\Libraries\Access;
use App\Models\FakultasModel;
use App\Models\JurusanModel;
use App\Models\ProdiModel;

class ProdiController extends BaseController
{
    public function index()
    {
        $fakultasById = array_column((new FakultasModel())->findAll(), null, 'id');
        $jurusan = (new JurusanModel())->orderBy('nama', 'ASC')->findAll();
        $data = [
            'title'        => 'Program Studi',
            'prodi'        => Access::visibleProdi(),
            'jurusanList'  => $jurusan,
            'fakultasById' => $fakultasById,
            'canWrite'     => Access::can('prodi'),
        ];
        return view('master/prodi', $data);
    }

    /** Payload prodi; teks jurusan/fakultas ikut disimpan agar kop dokumen & EPBM tetap terbaca. */
    private function payload(): ?array
    {
        $nama = trim((string) $this->request->getPost('nama'));
        $jurusan = (new JurusanModel())->find((int) $this->request->getPost('jurusan_id'));
        if ($nama === '' || ! $jurusan) return null;
        $fakultas = (new FakultasModel())->find($jurusan['fakultas_id']);
        return [
            'nama'        => $nama,
            'jurusan_id'  => $jurusan['id'],
            'jurusan'     => $jurusan['nama'],
            'fakultas_id' => $jurusan['fakultas_id'],
            'fakultas'    => $fakultas['nama'] ?? null,
        ];
    }

    public function store()
    {
        $payload = $this->payload();
        if (! $payload) {
            return redirect()->to(site_url('prodi'))->with('error', 'Nama program studi dan jurusan wajib diisi.');
        }
        (new ProdiModel())->insert($payload);
        return redirect()->to(site_url('prodi'))->with('success', 'Program studi ditambahkan.');
    }

    public function update(int $id)
    {
        $payload = $this->payload();
        if (! $payload || ! (new ProdiModel())->find($id)) {
            return redirect()->to(site_url('prodi'))->with('error', 'Nama program studi dan jurusan wajib diisi.');
        }
        (new ProdiModel())->update($id, $payload);
        return redirect()->to(site_url('prodi'))->with('success', 'Program studi diperbarui.');
    }

    public function delete(int $id)
    {
        (new ProdiModel())->delete($id);
        return redirect()->to(site_url('prodi'))->with('success', 'Program studi dihapus.');
    }
}
