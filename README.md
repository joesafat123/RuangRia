# RUANGRIA — Sistem Peminjaman & Sewa Properti Dekorasi Ulang Tahun

## 1. Nama Kelompok
`<< isi nama kelompok Anda di sini >>`

## 2. Nama Team
`<< isi nama anggota tim Anda di sini, contoh: >>`
- Nama 1 (Ketua)
- Nama 2
- Nama 3

## 3. Nama Project
**RUANGRIA** — Sistem Peminjaman & Sewa Properti Dekorasi Ulang Tahun

Aplikasi web berbasis Laravel untuk mengelola penyewaan properti dekorasi ulang tahun (balon, backdrop, photobooth, lighting, furniture, karpet, dekorasi tema karakter, dll) antara Admin dan Anggota (User).

## 4. List Fitur

**Autentikasi & Role**
- Login & Register (role otomatis `user` saat daftar)
- Middleware pembeda akses Admin vs User

**Profil Anggota**
- Satu user hanya memiliki satu profile (relasi one-to-one)
- User dapat mengubah profilnya sendiri
- Melengkapi profil = syarat terdaftar sebagai anggota untuk bisa meminjam unit

**Master Data (khusus Admin)**
- CRUD Kategori jenis barang dekorasi (Balon, Backdrop, Photobooth, Lighting, Furniture, dll — 11 kategori)
- CRUD Tema Acara — dikelompokkan per usia (Balita, Anak-Anak, Remaja, Dewasa), total 32 tema sesuai riset pasar dekorasi ulang tahun
- CRUD Unit dekorasi — kode unit unik, satu unit bisa memiliki banyak kategori **dan** banyak tema sekaligus (62 unit contoh di seeder)
- CRUD User / Anggota

**Pencarian**
- Pencarian unit dekorasi berdasarkan nama unit + filter kategori

**Peminjaman / Sewa**
- Anggota dapat menyewa unit (maksimal 2 unit aktif per anggota)
- Masa sewa maksimal 5 hari, lewat dari itu otomatis dikenakan denda saat dikembalikan
- Hanya Admin yang bisa memproses pengembalian unit
- Admin dapat melihat semua unit yang sedang/pernah dipinjam
- Anggota hanya dapat melihat daftar peminjaman miliknya sendiri
- Admin dapat melihat & mencetak (print) riwayat peminjaman

**Validasi**
- Validasi `required` dan aturan lain (unique, numeric, date, dsb) di setiap form: login, register, profile, kategori, unit, user, dan peminjaman

**✨ Fitur Unggulan (Nilai Tambah)**
- **Taksonomi Tema Acara per Usia** — 32 tema pesta (Balita/Anak/Remaja/Dewasa) terpisah dari kategori jenis barang, meniru cara vendor dekorasi sungguhan mengelompokkan produk (Safari, Cocomelon, Superhero, Sweet 17 Royal Gala, Y2K, Great Gatsby, Casino Night, BBQ Backyard, dll).
- **Smart Recommender** — anggota masukkan jumlah tamu, budget, dan (opsional) tema acara, sistem otomatis menyusun paket kombinasi unit dekorasi terbaik (algoritma greedy: prioritaskan unit bertema dulu, lalu lengkapi lintas kategori) tanpa perlu cari satu-satu.
- **Pencarian Bahasa Natural** — kolom pencarian unit memahami kalimat sehari-hari, mis. *"safari budget 200 ribu"* atau *"lampu murah 50 ribu"*, otomatis diterjemahkan jadi filter tema + kategori + rentang harga.
- **Validasi Kondisi Barang saat Pengembalian** — admin wajib menilai kondisi unit (Baik/Rusak/Hilang) saat memproses pengembalian. Kondisi Rusak/Hilang otomatis menambah denda kerusakan/kehilangan dan mengubah status unit jadi tidak tersedia lagi (stok berkurang) sampai admin memulihkannya secara manual.
- **Audit Log Berantai (Hash Chain)** — setiap transaksi peminjaman/pengembalian dicatat dengan hash yang berantai ke transaksi sebelumnya (`/admin/audit`), mirip prinsip blockchain sederhana. Kalau ada data riwayat yang diubah langsung lewat database, sistem otomatis mendeteksinya sebagai "Tidak Valid".
- **Auto-Scheduler Keterlambatan** — status peminjaman yang lewat batas waktu otomatis berubah jadi "Terlambat" tiap hari lewat Laravel Task Scheduling, tanpa perlu admin klik apa pun.
- **Notifikasi WhatsApp + Fallback Internal** — reminder H-1 jatuh tempo ke anggota & alert keterlambatan ke admin; terkirim via WhatsApp Gateway jika `.env` dikonfigurasi, otomatis jatuh ke notifikasi internal (lonceng 🔔 di navbar) kalau tidak ada koneksi/API key — tetap bisa didemokan 100% offline.
- **Nota/Invoice Sewa** — rincian biaya otomatis (harga/hari × jumlah hari + denda) di `/admin/loans/{id}/invoice` (juga bisa dilihat anggota untuk peminjamannya sendiri), siap dicetak. Status pembayaran ditandai manual oleh Admin (Lunas/Belum) karena pembayaran sewa terjadi offline (tunai/transfer), bukan lewat payment gateway online.

## 5. Screen Capture Skema Database
`<< tempel screenshot skema/ERD database (mis. dari phpMyAdmin > Designer, atau dbdiagram.io) di sini >>`

Tabel utama:
- `users` (role: admin/user)
- `profiles` (1‑1 dengan users)
- `categories` (jenis barang dekorasi)
- `themes` (tema acara per usia: balita/anak/remaja/dewasa)
- `units`
- `category_unit` (pivot many-to-many antara units & categories)
- `theme_unit` (pivot many-to-many antara units & themes)
- `loans` (peminjaman: 1 baris = 1 unit dipinjam oleh 1 user)
- `audit_logs` (buku besar hash-chain transaksi)
- `internal_notifications` (fallback notifikasi WA)

## 6. Screen Recording Demo
`<< tempel link video demo penjelasan website (YouTube/Drive, dsb) di sini >>`

---

## Instalasi & Menjalankan Project

```bash
composer install
cp .env.example .env
php artisan key:generate
```

Sesuaikan koneksi database di `.env`:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=birthdaydeco_db
DB_USERNAME=root
DB_PASSWORD=
```

Buat database (contoh via MySQL CLI XAMPP):
```bash
mysql -u root -e "CREATE DATABASE birthdaydeco_db;"
```

Migrasi & seed data awal:
```bash
php artisan migrate --seed
```

Jalankan server:
```bash
php artisan serve
```
> Kalau port 8000 sudah dipakai project lain di komputer Anda, jalankan di port lain: `php artisan serve --port=8001`

Aktifkan scheduler (opsional, untuk auto status "Terlambat" & reminder harian — bisa juga dijalankan manual saat demo):
```bash
php artisan loans:mark-overdue
php artisan loans:send-reminders
```

**WhatsApp Gateway (opsional):** isi `WA_API_URL` dan `WA_API_KEY` di `.env` untuk mengaktifkan pengiriman WhatsApp sungguhan (compatible dengan gateway model Fonnte/Wablas). Kosongkan untuk pakai mode notifikasi internal (default, tidak butuh internet).

## Akun Default (dari Seeder)

| Role  | Email                     | Password  |
|-------|---------------------------|-----------|
| Admin | admin@birthdaydeco.test   | password  |
| User  | member@birthdaydeco.test  | password  |

## Aturan Bisnis Penting
- Maks. 2 unit aktif dipinjam per anggota
- Maks. 5 hari masa pinjam, lebih dari itu → denda Rp 20.000/hari keterlambatan
- Pengembalian unit hanya dapat diproses oleh Admin
