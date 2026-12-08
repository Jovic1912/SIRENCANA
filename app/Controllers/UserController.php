<?php

namespace App\Controllers;

use App\Libraries\Access;
use App\Models\DosenModel;
use App\Models\FakultasModel;
use App\Models\JurusanModel;
use App\Models\ProdiModel;
use App\Models\UserModel;

/**
 * Administrator Universitas mengelola semua akun.
 * Admin Prodi hanya mengelola akun Dosen & Kaprodi pada prodinya sendiri.
 */
class UserController extends BaseController
{
    private function rolesNeedingDosen(): array
    {
        return ['dosen', 'kaprodi'];
    }

    /** Peran yang boleh diberikan oleh pengguna yang sedang login. */
    private function assignableRoles(): array
    {
        if (has_role('admin_prodi')) {
            return array_intersect_key(UserModel::ROLES, array_flip(['dosen', 'kaprodi']));
        }
        return UserModel::ROLES;
    }

    private function canManage(array $user): bool
    {
        if (has_role('admin')) return true;
        return isset($this->assignableRoles()[$user['role']]) && (int) $user['prodi_id'] === Access::prodiId();
    }

    /** Ambil isian peran + lingkup (prodi/jurusan/fakultas) dari form. */
    private function input(): array
    {
        $role = (string) $this->request->getPost('role');
        $in = [
            'nama'        => trim((string) $this->request->getPost('nama')),
            'role'        => $role,
            'dosen_id'    => (int) $this->request->getPost('dosen_id') ?: null,
            'prodi_id'    => null,
            'jurusan_id'  => null,
            'fakultas_id' => null,
        ];
        $kolom = UserModel::LINGKUP[$role] ?? null;
        if ($kolom) $in[$kolom] = (int) $this->request->getPost($kolom) ?: null;

        if (has_role('admin_prodi')) {
            $in['prodi_id'] = Access::prodiId();
        } elseif ($role === 'dosen' && ! $in['prodi_id'] && $in['dosen_id']) {
            $in['prodi_id'] = ((new DosenModel())->find($in['dosen_id'])['prodi_id'] ?? null) ?: null;
        }
        return $in;
    }

    private function validateInput(array $in, ?int $exceptId = null): ?string
    {
        $model = new UserModel();
        if ($in['nama'] === '') return 'Nama wajib diisi.';
        if (! isset($this->assignableRoles()[$in['role']])) return 'Peran tidak valid.';
        if ($exceptId === null) {
            if (! preg_match('/^[a-z0-9._-]{3,30}$/', $in['username'])) {
                return 'Username 3-30 karakter: huruf kecil, angka, titik, garis bawah, atau strip.';
            }
            if ($model->where('username', $in['username'])->first()) return 'Username sudah dipakai.';
        }
        if (in_array($in['role'], $this->rolesNeedingDosen(), true)) {
            if (! $in['dosen_id']) return 'Peran Dosen/Kaprodi wajib ditautkan ke data dosen.';
        }
        if (in_array($in['role'], ['admin_prodi', 'kaprodi'], true) && ! $in['prodi_id']) return 'Pilih program studi untuk peran ini.';
        if ($in['role'] === 'gkm' && ! $in['jurusan_id']) return 'GKM adalah perwakilan jurusan — pilih jurusannya.';
        if ($in['role'] === 'gpm' && ! $in['fakultas_id']) return 'GPM adalah perwakilan fakultas — pilih fakultasnya.';
        if ($in['dosen_id']) {
            $dup = $model->where('dosen_id', $in['dosen_id']);
            if ($exceptId) $dup = $dup->where('id !=', $exceptId);
            if ($dup->first()) return 'Data dosen tersebut sudah ditautkan ke akun lain.';
        }
        return null;
    }

    private function formData(): array
    {
        return [
            'roles'        => $this->assignableRoles(),
            'dosenList'    => Access::scopeQuery(new DosenModel())->orderBy('nama', 'ASC')->findAll(),
            'prodiList'    => Access::visibleProdi(),
            'jurusanList'  => has_role('admin') ? (new JurusanModel())->orderBy('nama', 'ASC')->findAll() : [],
            'fakultasList' => has_role('admin') ? (new FakultasModel())->orderBy('nama', 'ASC')->findAll() : [],
        ];
    }

    public function index()
    {
        $model = new UserModel();
        if (has_role('admin_prodi')) {
            $model->where('prodi_id', Access::prodiId())->whereIn('role', array_keys($this->assignableRoles()));
        }
        $data = array_merge($this->formData(), [
            'title'        => 'Pengguna',
            'users'        => $model->orderBy('role', 'ASC')->orderBy('nama', 'ASC')->findAll(),
            'dosenById'    => array_column((new DosenModel())->findAll(), null, 'id'),
            'prodiById'    => array_column((new ProdiModel())->findAll(), null, 'id'),
            'jurusanById'  => array_column((new JurusanModel())->findAll(), null, 'id'),
            'fakultasById' => array_column((new FakultasModel())->findAll(), null, 'id'),
        ]);
        return view('users/index', $data);
    }

    public function store()
    {
        $in = $this->input();
        $in['username'] = strtolower(trim((string) $this->request->getPost('username')));
        $password = (string) $this->request->getPost('password');

        $err = $this->validateInput($in);
        if (! $err && strlen($password) < 8) $err = 'Password awal minimal 8 karakter.';
        if ($err) return redirect()->to(site_url('users'))->with('error', $err);

        (new UserModel())->insert($in + [
            'password'             => password_hash($password, PASSWORD_DEFAULT),
            'aktif'                => 1,
            'wajib_ganti_password' => 1,
            'created_at'           => date('Y-m-d H:i:s'),
        ]);
        return redirect()->to(site_url('users'))->with('success', 'Pengguna dibuat. Mereka wajib mengganti password saat login pertama.');
    }

    public function edit(int $id)
    {
        $user = (new UserModel())->find($id);
        if (! $user || ! $this->canManage($user)) return redirect()->to(site_url('users'))->with('error', 'Pengguna tidak ditemukan.');
        return view('users/edit', array_merge($this->formData(), [
            'title' => 'Ubah Pengguna',
            'user'  => $user,
        ]));
    }

    private function activeAdminCount(?int $exceptId = null): int
    {
        $q = (new UserModel())->where(['role' => 'admin', 'aktif' => 1]);
        if ($exceptId) $q = $q->where('id !=', $exceptId);
        return $q->countAllResults();
    }

    public function update(int $id)
    {
        $model = new UserModel();
        $user  = $model->find($id);
        if (! $user || ! $this->canManage($user)) return redirect()->to(site_url('users'))->with('error', 'Pengguna tidak ditemukan.');

        $in = $this->input();
        $in['username'] = $user['username'];
        $aktif = $this->request->getPost('aktif') ? 1 : 0;

        $err = $this->validateInput($in, $id);
        if (! $err && $id === (int) session()->get('user_id') && ($in['role'] !== $user['role'] || ! $aktif)) {
            $err = 'Anda tidak dapat mengubah peran atau menonaktifkan akun Anda sendiri.';
        }
        if (! $err && $user['role'] === 'admin' && ($in['role'] !== 'admin' || ! $aktif) && $this->activeAdminCount($id) < 1) {
            $err = 'Harus ada minimal satu administrator aktif.';
        }
        if ($err) return redirect()->to(site_url('users/edit/' . $id))->with('error', $err);

        unset($in['username']);
        $model->update($id, $in + ['aktif' => $aktif]);
        return redirect()->to(site_url('users'))->with('success', 'Data pengguna diperbarui.');
    }

    public function resetPassword(int $id)
    {
        $model = new UserModel();
        $user  = $model->find($id);
        if (! $user || ! $this->canManage($user)) return redirect()->to(site_url('users'))->with('error', 'Pengguna tidak ditemukan.');

        $temp = substr(bin2hex(random_bytes(8)), 0, 12);
        $model->update($id, ['password' => password_hash($temp, PASSWORD_DEFAULT), 'wajib_ganti_password' => 1]);
        return redirect()->to(site_url('users'))->with('success',
            'Password sementara untuk "' . $user['username'] . '": ' . $temp . ' (tampil sekali; pengguna wajib menggantinya saat login).');
    }

    public function delete(int $id)
    {
        $model = new UserModel();
        $user  = $model->find($id);
        if (! $user || ! $this->canManage($user)) return redirect()->to(site_url('users'))->with('error', 'Pengguna tidak ditemukan.');
        if ($id === (int) session()->get('user_id')) {
            return redirect()->to(site_url('users'))->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }
        if ($user['role'] === 'admin' && (int) $user['aktif'] === 1 && $this->activeAdminCount($id) < 1) {
            return redirect()->to(site_url('users'))->with('error', 'Harus ada minimal satu administrator aktif.');
        }
        $model->delete($id);
        return redirect()->to(site_url('users'))->with('success', 'Pengguna dihapus.');
    }
}
