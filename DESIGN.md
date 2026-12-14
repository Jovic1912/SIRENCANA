# DESAIN SIRENCANA — Tema Akademis UMRAH (Biru)

## Identitas
- Nama situs: SIRENCANA — Sistem Perancangan & Penjaminan Mutu Pembelajaran OBE
- Konteks: website akademis untuk lingkungan kampus UMRAH (referensi pola: situs fakultas kampus)
- Nada: akademis, terpercaya, formal, tidak berlebihan. Tidak ada efek "AI-generated" (tidak ada gradien neon, glow, kartu meluncur, ikon hias berlebihan, atau emoji dekorasi).

## Palet warna (biru akademis)
- --navy (primer): #1f3a5f — latar sidebar, teks judul utama, tombol primer
- --navy-deep: #162942 — latar aktif/sidebar dalam, hover tombol primer
- --blue: #2c5f8a — aksen secondary, tombol sekunder, link utama
- --blue-light: #e8eef6 — latar lembut untuk kartu / badge informasi
- --ink: #1c2536 — teks tubuh utama
- --ink-soft: #5b6b80 — teks kedua, label, caption
- --paper: #ffffff — latar konten utama
- --paper-raised: #f4f7fb — latar panel/kartu
- --line: #d7dee7 — garis pemisah, border input
- --teal: #1f6e64 — berhasil / positif (dipertahankan)
- --amber: #a9762b — peringatan (dipertahankan)
- --red: #a3402f — gagal / hapus (dipertahankan)

## Tipografi
- Judul (h1-h4, brand, stat besar): serif — 'Source Serif 4', Georgia, serif. Kesan akademis/formal.
- Teks tubuh, UI, input, navigasi: sans-serif — 'IBM Plex Sans', system-ui, sans-serif.
- Kode/mono: 'IBM Plex Mono', monospace.

## Tata letak (layout)
- Shell: sidebar kiri tetap (sticky) + konten kanan yang dapat discroll.
- Sidebar: lebar 240px, latar --navy, teks putih/abu terang, brand di atas, navigasi grouped dengan label huruf besar kecil.
- Konten: padding 40px, max-width 1200px, rata tengah.
- Halaman login: kartu tengah dengan latar --navy, kartu putih, judul serif besar.
- Responsif: di layar lebar < 900px sidebar menumpuk di atas konten.

## Komponen
- Tombol primer: latar --navy, teks putih, border-radius 3px, hover --navy-deep.
- Tombol ghost: transparan, border --line, teks --navy.
- Kartu (panel): latar --paper-raised, border 1px --line, radius 3px, padding 20px.
- Tabel: border-bottom --line, header teks --ink-soft kecil huruf kapital.
- Badge: padding kecil, radius 20px, teks berat 600, warna sesuai status (biru untuk diajukan/disetujui GKM, teal untuk diarsipkan, amber untuk ditandatangani, red untuk revisi).
- Input/select/textarea: border 1px --line, latar --paper, radius 3px.

## Aturan anti-slop yang berlaku
- Tidak ada gradien biru-unggu generik.
- Tidak ada kartu dengan bayangan berlebih (shadow), glow, atau ilustrasi AI.
- Tidak ada emoji sebagai hiasan.
- Tidak ada teks "Unlock the power of…" atau judul hype kosong.
- Setiap elemen punya tujuan fungsional (navigasi, input, status, data).
