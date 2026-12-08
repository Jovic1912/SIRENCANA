<?php

namespace App\Controllers;

use App\Models\FakultasModel;
use App\Models\JurusanModel;
use App\Models\ProdiModel;

/** Data induk Fakultas & Jurusan (Administrator Universitas). */
class FakultasController extends BaseController
{
    public function index()
    {
        $jurusan = (new JurusanModel())->orderBy('nama', 'ASC')->findAll();
        $prodiCount = [];
        foreach ((new ProdiModel())->findAll() as $p) {
            $prodiCount[$p['jurusan_id']] = ($prodiCount[$p['jurusan_id']] ?? 0) + 1;
        }
        $jurusanByFakultas = [];
        foreach ($jurusan as $j) { $jurusanByFakultas[$j['fakultas_id']][] = $j; }

        return view('master/fakultas', [
            'title'             => 'Fakultas & Jurusan',
            'fakultas'          => (new FakultasModel())->orderBy('nama', 'ASC')->findAll(),
            'jurusanByFakultas' => $jurusanByFakultas,
            'prodiCount'        => $prodiCount,
        ]);
    }

    public function store()
    {
        $nama = trim((string) $this->request->getPost('nama'));
        if ($nama === '') return redirect()->to(site_url('fakultas'))->with('error', 'Nama fakultas wajib diisi.');
        (new FakultasModel())->insert(['nama' => $nama, 'kode' => trim((string) $this->request->getPost('kode'))]);
        return redirect()->to(site_url('fakultas'))->with('success', 'Fakultas ditambahkan.');
    }

    public function update(int $id)
    {
        $nama = trim((string) $this->request->getPost('nama'));
        if ($nama === '' || ! (new FakultasModel())->find($id)) {
            return redirect()->to(site_url('fakultas'))->with('error', 'Nama fakultas wajib diisi.');
        }
        (new FakultasModel())->update($id, ['nama' => $nama, 'kode' => trim((string) $this->request->getPost('kode'))]);
        (new ProdiModel())->where('fakultas_id', $id)->set(['fakultas' => $nama])->update();
        return redirect()->to(site_url('fakultas'))->with('success', 'Fakultas diperbarui.');
    }

    public function delete(int $id)
    {
        if ((new JurusanModel())->where('fakultas_id', $id)->countAllResults()) {
            return redirect()->to(site_url('fakultas'))->with('error', 'Hapus atau pindahkan dulu jurusan di fakultas ini.');
        }
        (new FakultasModel())->delete($id);
        return redirect()->to(site_url('fakultas'))->with('success', 'Fakultas dihapus.');
    }

    public function storeJurusan()
    {
        $nama = trim((string) $this->request->getPost('nama'));
        $fakultasId = (int) $this->request->getPost('fakultas_id');
        if ($nama === '' || ! (new FakultasModel())->find($fakultasId)) {
            return redirect()->to(site_url('fakultas'))->with('error', 'Pilih fakultas dan isi nama jurusan.');
        }
        (new JurusanModel())->insert(['fakultas_id' => $fakultasId, 'nama' => $nama]);
        return redirect()->to(site_url('fakultas'))->with('success', 'Jurusan ditambahkan.');
    }

    public function updateJurusan(int $id)
    {
        $nama = trim((string) $this->request->getPost('nama'));
        $fakultas = (new FakultasModel())->find((int) $this->request->getPost('fakultas_id'));
        if ($nama === '' || ! $fakultas || ! (new JurusanModel())->find($id)) {
            return redirect()->to(site_url('fakultas'))->with('error', 'Pilih fakultas dan isi nama jurusan.');
        }
        (new JurusanModel())->update($id, ['fakultas_id' => $fakultas['id'], 'nama' => $nama]);
        (new ProdiModel())->where('jurusan_id', $id)->set([
            'jurusan' => $nama, 'fakultas_id' => $fakultas['id'], 'fakultas' => $fakultas['nama'],
        ])->update();
        return redirect()->to(site_url('fakultas'))->with('success', 'Jurusan diperbarui.');
    }

    public function deleteJurusan(int $id)
    {
        if ((new ProdiModel())->where('jurusan_id', $id)->countAllResults()) {
            return redirect()->to(site_url('fakultas'))->with('error', 'Hapus atau pindahkan dulu program studi di jurusan ini.');
        }
        (new JurusanModel())->delete($id);
        return redirect()->to(site_url('fakultas'))->with('success', 'Jurusan dihapus.');
    }
}
