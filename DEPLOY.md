# Deploy SIRENCANA dari GitHub

SIRENCANA membutuhkan PHP + MySQL, sehingga tidak bisa dibuka lewat GitHub Pages.
Repo ini sudah berisi `Dockerfile`, jadi bisa langsung di-deploy ke hosting yang membaca repo GitHub,
misalnya **Railway** (paling mudah karena menyediakan MySQL sekaligus).

Saat container start, aplikasi otomatis:
1. menunggu database siap,
2. menjalankan `php spark migrate --all` (membuat/memperbarui semua tabel),
3. membuat akun `admin` jika belum ada (password acak tampil di **Deploy Logs**),
4. jika `SEED_DEMO=1`, membuat akun demo (`dosen1`, `kaprodi1`, dst. / `demo12345`).

## Railway

1. Push repo ini ke GitHub.
2. Buka https://railway.app → **New Project** → **Deploy from GitHub repo** → pilih `SIRENCANA`.
3. Di project yang sama: **New** → **Database** → **MySQL**.
4. Buka service SIRENCANA → **Variables**, isi:

   | Variabel | Nilai |
   |---|---|
   | `database_default_hostname` | `${{MySQL.MYSQLHOST}}` |
   | `database_default_port` | `${{MySQL.MYSQLPORT}}` |
   | `database_default_database` | `${{MySQL.MYSQLDATABASE}}` |
   | `database_default_username` | `${{MySQL.MYSQLUSER}}` |
   | `database_default_password` | `${{MySQL.MYSQLPASSWORD}}` |
   | `app_baseURL` | `https://<domain-anda>.up.railway.app/` |
   | `SEED_DEMO` | `1` (opsional, hapus setelah uji coba) |

5. **Settings** → **Networking** → **Generate Domain**, lalu salin domainnya ke `app_baseURL`.
6. Tunggu deploy selesai, buka domain tersebut. Login `admin` dengan password dari **Deploy Logs**
   (Anda akan diminta menggantinya saat login pertama).

Setiap `git push` ke branch `main` akan otomatis men-deploy ulang.

## Memindahkan database lokal ke Railway

1. Jalankan WAMP (MySQL lokal harus hidup).
2. Di Railway, buka service **MySQL** → **Variables**, salin nilai `MYSQL_PUBLIC_URL`.
3. Di folder proyek, jalankan:
   ```powershell
   powershell -ExecutionPolicy Bypass -File database\pindah-ke-railway.ps1 -RailwayUrl "<MYSQL_PUBLIC_URL>"
   ```
4. Hapus variabel `SEED_DEMO` di service SIRENCANA agar akun demo tidak ditambahkan ke data asli,
   lalu login memakai akun yang sama seperti di lokal.

Skrip ini menimpa tabel di Railway dengan isi database lokal.

## Hosting lain (Render, VPS, dll.)

Image ini bisa dipakai di hosting mana pun yang mendukung Docker. Cukup set variabel
`database_default_*` dan `app_baseURL` seperti tabel di atas, mengarah ke server MySQL Anda.
Port mengikuti variabel `PORT` jika disediakan hosting.

## Uji coba lokal dengan Docker

```bash
docker compose up --build
```

Buka http://localhost:8080 — login dengan akun demo `dosen1` / `demo12345`,
atau `admin` dengan password yang tercetak di log container.

## Catatan

- Semua data tersimpan di MySQL, jadi deploy ulang tidak menghapus data.
- Jangan commit file `.env`; semua konfigurasi produksi diisi lewat variabel hosting.
