<?php

use App\Libraries\Access;
use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 *
 * Peran: admin (universitas), admin_prodi, dosen, kaprodi, gkm (jurusan), gpm (fakultas)
 * Filter 'auth'  = wajib login
 * Access::filter('x') = hanya peran pemilik fitur x (daftar pembagian: App\Libraries\Access::FITUR;
 * aturan kepemilikan data juga ada di kelas tersebut)
 */

$routes->get('login', 'AuthController::login');
$routes->post('login', 'AuthController::attempt');

// Verifikasi keaslian dokumen bertanda tangan digital (publik, dibuka dari kode/QR pada dokumen cetak)
$routes->get('verifikasi/(:alphanum)', 'VerifikasiController::show/$1');

$routes->group('', ['filter' => 'auth'], static function (RouteCollection $routes) {
    $routes->post('logout', 'AuthController::logout');
    $routes->get('ganti-password', 'AuthController::password');
    $routes->post('ganti-password', 'AuthController::updatePassword');

    $routes->get('/', 'Dashboard::index');

    $routes->get('tanda-tangan', 'TandaTanganController::index', ['filter' => Access::filter('rps_ttd')]);
    $routes->post('tanda-tangan', 'TandaTanganController::simpan', ['filter' => Access::filter('rps_ttd')]);
    $routes->post('tanda-tangan/hapus', 'TandaTanganController::hapus', ['filter' => Access::filter('rps_ttd')]);

    $routes->group('users', ['filter' => Access::filter('pengguna')], static function (RouteCollection $routes) {
        $routes->get('/', 'UserController::index');
        $routes->post('store', 'UserController::store');
        $routes->get('edit/(:num)', 'UserController::edit/$1');
        $routes->post('update/(:num)', 'UserController::update/$1');
        $routes->post('reset/(:num)', 'UserController::resetPassword/$1');
        $routes->post('delete/(:num)', 'UserController::delete/$1');
    });

    // Fakultas & Jurusan: dikelola Administrator Universitas
    $routes->group('fakultas', ['filter' => Access::filter('fakultas')], static function (RouteCollection $routes) {
        $routes->get('/', 'FakultasController::index');
        $routes->post('store', 'FakultasController::store');
        $routes->post('update/(:num)', 'FakultasController::update/$1');
        $routes->post('delete/(:num)', 'FakultasController::delete/$1');
        $routes->post('jurusan/store', 'FakultasController::storeJurusan');
        $routes->post('jurusan/update/(:num)', 'FakultasController::updateJurusan/$1');
        $routes->post('jurusan/delete/(:num)', 'FakultasController::deleteJurusan/$1');
    });

    $routes->get('prodi', 'ProdiController::index', ['filter' => Access::filter('prodi')]);
    $routes->get('dosen', 'DosenController::index', ['filter' => Access::filter('dosen')]);
    $routes->get('mahasiswa', 'MahasiswaController::index', ['filter' => Access::filter('mahasiswa')]);
    $routes->get('mata-kuliah', 'MataKuliahController::index', ['filter' => Access::filter('mata_kuliah')]);

    $routes->post('prodi/store', 'ProdiController::store', ['filter' => Access::filter('prodi')]);
    $routes->post('prodi/update/(:num)', 'ProdiController::update/$1', ['filter' => Access::filter('prodi')]);
    $routes->post('prodi/delete/(:num)', 'ProdiController::delete/$1', ['filter' => Access::filter('prodi')]);
    $routes->post('dosen/store', 'DosenController::store', ['filter' => Access::filter('dosen')]);
    $routes->post('dosen/delete/(:num)', 'DosenController::delete/$1', ['filter' => Access::filter('dosen')]);
    $routes->post('mahasiswa/store', 'MahasiswaController::store', ['filter' => Access::filter('mahasiswa')]);
    $routes->post('mahasiswa/delete/(:num)', 'MahasiswaController::delete/$1', ['filter' => Access::filter('mahasiswa')]);
    $routes->post('mata-kuliah/store', 'MataKuliahController::store', ['filter' => Access::filter('mata_kuliah')]);
    $routes->post('mata-kuliah/delete/(:num)', 'MataKuliahController::delete/$1', ['filter' => Access::filter('mata_kuliah')]);

    $routes->group('kurikulum', ['filter' => Access::filter('kurikulum')], static function (RouteCollection $routes) {
        $routes->get('/', 'KurikulumController::index');
        $routes->post('cpl/store', 'KurikulumController::storeCpl');
        $routes->post('cpl/delete/(:num)', 'KurikulumController::deleteCpl/$1');
        $routes->post('cpmk/store', 'KurikulumController::storeCpmk');
        $routes->post('cpmk/delete/(:num)', 'KurikulumController::deleteCpmk/$1');
        $routes->post('relasi', 'KurikulumController::simpanRelasi');
        $routes->post('sub-cpmk/store', 'KurikulumController::storeSubCpmk');
        $routes->post('sub-cpmk/delete/(:num)', 'KurikulumController::deleteSubCpmk/$1');
    });

    $routes->get('rps', 'RpsController::index', ['filter' => Access::filter('rps')]);
    $routes->get('rps/(:num)', 'RpsController::detail/$1', ['filter' => Access::filter('rps')]);
    $routes->post('rps/store', 'RpsController::store', ['filter' => Access::filter('rps_susun')]);
    $routes->post('rps/(:num)/pertemuan', 'RpsController::updatePertemuan/$1', ['filter' => Access::filter('rps_susun')]);
    $routes->post('rps/(:num)/jenis/add', 'RpsController::addJenis/$1', ['filter' => Access::filter('rps_susun')]);
    $routes->post('rps/(:num)/jenis/delete/(:num)', 'RpsController::deleteJenis/$1/$2', ['filter' => Access::filter('rps_susun')]);
    $routes->post('rps/(:num)/jenis/update', 'RpsController::updateJenis/$1', ['filter' => Access::filter('rps_susun')]);
    $routes->post('rps/(:num)/matriks', 'RpsController::updateMatriks/$1', ['filter' => Access::filter('rps_susun')]);
    $routes->post('rps/(:num)/identitas', 'RpsController::updateIdentitas/$1', ['filter' => Access::filter('rps_susun')]);
    $routes->post('rps/(:num)/jenis/(:num)/rencana', 'RpsController::updateRencana/$1/$2', ['filter' => Access::filter('rps_susun')]);
    $routes->post('rps/(:num)/workflow/ajukan', 'RpsController::wfAjukan/$1', ['filter' => Access::filter('rps_susun')]);
    // Verifikasi 2 tahap: Dosen → GKM (jurusan) → GPM (fakultas). Revisi dari GKM maupun GPM langsung kembali ke dosen.
    $routes->post('rps/(:num)/workflow/revisi', 'RpsController::wfRevisi/$1', ['filter' => Access::filter('rps_gkm')]);
    $routes->post('rps/(:num)/workflow/setuju', 'RpsController::wfSetuju/$1', ['filter' => Access::filter('rps_gkm')]);
    $routes->post('rps/(:num)/workflow/gpm-revisi', 'RpsController::wfGpmRevisi/$1', ['filter' => Access::filter('rps_gpm')]);
    $routes->post('rps/(:num)/workflow/gpm-setuju', 'RpsController::wfGpmSetuju/$1', ['filter' => Access::filter('rps_gpm')]);
    $routes->post('rps/(:num)/workflow/ttd-dosen', 'RpsController::wfTtdDosen/$1', ['filter' => Access::filter('rps_ttd')]);
    $routes->post('rps/(:num)/workflow/ttd-kaprodi', 'RpsController::wfTtdKaprodi/$1', ['filter' => Access::filter('ttd_kaprodi')]);
    $routes->post('rps/(:num)/workflow/arsip', 'RpsController::wfArsip/$1', ['filter' => Access::filter('rps_gpm')]);

    $routes->group('kelas', ['filter' => Access::filter('kelas')], static function (RouteCollection $routes) {
        $routes->get('/', 'KelasController::index');
        $routes->get('(:num)', 'KelasController::detail/$1');
        $routes->post('(:num)/kontrak', 'KelasController::updateKontrak/$1', ['filter' => Access::filter('kelas_ampu')]);
        $routes->post('(:num)/peserta/add', 'KelasController::addPeserta/$1');
        $routes->post('(:num)/peserta/delete/(:num)', 'KelasController::deletePeserta/$1/$2');
    });
    $routes->post('kelas/store', 'KelasController::store', ['filter' => Access::filter('kelas_buka')]);

    $routes->group('presensi', ['filter' => Access::filter('kelas_ampu')], static function (RouteCollection $routes) {
        $routes->get('/', 'PresensiController::index');
        $routes->get('(:num)', 'PresensiController::show/$1');
        $routes->post('(:num)/simpan', 'PresensiController::simpanPresensi/$1');
        $routes->post('(:num)/nilai', 'PresensiController::simpanNilai/$1');
    });

    $routes->get('capaian', 'CapaianController::index', ['filter' => Access::filter('pemantauan')]);
    $routes->get('capaian/(:num)', 'CapaianController::show/$1', ['filter' => Access::filter('pemantauan')]);
    $routes->get('portofolio', 'PortofolioController::index', ['filter' => Access::filter('pemantauan')]);
    $routes->get('portofolio/(:num)', 'PortofolioController::show/$1', ['filter' => Access::filter('pemantauan')]);
    $routes->post('portofolio/(:num)/narasi', 'PortofolioController::updateNarasi/$1', ['filter' => Access::filter('kelas_ampu')]);

    // Laporan sesuai format dokumen OBE UMRAH 2026 (halaman siap cetak / simpan PDF)
    $routes->get('laporan', 'LaporanController::index', ['filter' => Access::filter('laporan')]);
    $routes->get('laporan/silabus/(:num)', 'LaporanController::silabus/$1', ['filter' => Access::filter('laporan')]);
    $routes->get('laporan/rps/(:num)', 'LaporanController::rps/$1', ['filter' => Access::filter('laporan')]);
    $routes->get('laporan/kontrak/(:num)', 'LaporanController::kontrak/$1', ['filter' => Access::filter('laporan')]);
    $routes->get('laporan/portofolio/(:num)', 'LaporanController::portofolio/$1', ['filter' => Access::filter('laporan')]);
    $routes->get('laporan/epbm/(:num)', 'LaporanController::epbm/$1', ['filter' => Access::filter('epbm')]);

    $routes->group('epbm', ['filter' => Access::filter('epbm')], static function (RouteCollection $routes) {
        $routes->get('/', 'EpbmController::index');
        $routes->get('(:num)', 'EpbmController::edit/$1');
        $routes->post('store', 'EpbmController::store', ['filter' => Access::filter('epbm_susun')]);
        $routes->post('(:num)/update', 'EpbmController::update/$1', ['filter' => Access::filter('epbm_susun')]);
        $routes->post('(:num)/delete', 'EpbmController::delete/$1', ['filter' => Access::filter('epbm_susun')]);
    });
});
