# Portofolio Ramma Saputra

Aplikasi portofolio pembelajaran dengan Laravel, Tailwind CSS v4, MySQL, REST API, Fetch API, CRUD admin, dan token Laravel Sanctum. Deployment disiapkan untuk InfinityFree sesuai pilihan hosting.

## Status terhadap modul

- **Modul 3:** halaman responsif, navbar mobile, hero, skills, proyek, pengalaman, sertifikat, form kontak, footer, dan interaksi Tailwind tersedia. Mode terang/malam dapat diganti dari tombol tema dan preferensi tersimpan antarhalaman. Isi seed selain skill/foto adalah data latihan dan harus diganti dengan informasi nyata sebelum dikumpulkan.
- **Modul 4a:** konfigurasi Laravel dan file SQL MySQL tersedia. Rubrik meminta Laravel 10/11 dan PHP 8.2–8.4, sedangkan proyek saat ini memakai Laravel 13 dan PHP 8.5.12. InfinityFree menyediakan PHP 8.4 pada free hosting menurut pengumuman resminya; dependency terkunci membutuhkan PHP minimal 8.4.1. Versi Laravel tidak diturunkan karena downgrade dependency berisiko merusak aplikasi.
- **Modul 4b:** migration, model, factory, seeder, relasi pivot, dan SQL impor tersedia.
- **Modul 5a/5b:** endpoint GET/POST, response JSON, validasi FormRequest, sanitasi input, status HTTP, dan rate limit tersedia.
- **Modul 6:** Fetch untuk data dan form kontak, loading skeleton, validasi inline, toast, pencarian debounce, fallback gambar, serta widget GitHub opsional tersedia.
- **Modul 7:** login/logout Sanctum, proteksi endpoint, CRUD proyek/skill, soft delete dan pemulihan proyek, pratinjau gambar, serta dialog konfirmasi hapus tersedia.
- **Modul 8:** asset produksi dan aturan `.htaccess` disiapkan, tetapi deployment cloud, database remote, URL HTTPS, dan uji hardening live belum selesai.

### Informasi pengumpulan yang perlu dilengkapi

- Identitas halaman: Ramma Saputra, NPM 24312112, IF 24 Cx, Universitas Teknokrat Indonesia. Tanggal lahir hanya ditampilkan karena diminta secara eksplisit; hapus bila tidak ingin mempublikasikannya.
- Profil publik memakai email `ramasaputratekno@gmail.com` dan GitHub `https://github.com/ramasaputra-creator`; LinkedIn tidak diberikan.
- Pengalaman, proyek, dan sertifikat masih berisi contoh pembelajaran; ganti dengan data milikmu. Sertifikat contoh tetap diberi label dan bukan bukti sertifikat asli. CV saat ini masih berkas contoh.
- Koleksi Postman untuk endpoint GET/POST ada di `postman/portfolio-api.postman_collection.json`. Screenshot Postman/Thunder Client, halaman welcome, database, dan Tinker masih perlu diambil sendiri sebagai bukti asli; jangan memakai data contoh sebagai bukti pribadi.
- Repository GitHub `ramasaputra-creator/newportoramma` sudah diverifikasi **Public**. Branch tugas yang sudah dikirim: `Lat-3_LandingPage`, `Lat-4a_SetupLaravel`, `Lat-4b_DatabaseModel`, `Lat-5a_RestAPI_GET`, `Lat-5b_RestAPI_POST`, `Lat-6_FetchIntegrasi`, `Lat-7_AdminCRUD`, dan `Lat-8_Deployment`.
- Hosting gratis InfinityFree dipilih sebelumnya, tetapi rubrik Modul 8 meminta Railway/Render dan cloud database. Akun/subdomain hosting belum disiapkan; pilihan hosting perlu dipastikan sebelum deployment. Jangan kirim kata sandi atau rahasia hosting.
- Dump SQL sudah diuji pada MySQL 8.4 di skema validasi sementara, dengan jumlah data: 1 profil, 7 skill, 3 proyek, 8 relasi pivot, 2 pengalaman, dan 2 sertifikat. Skema uji telah dihapus setelah verifikasi.

## Persyaratan dan versi

- PHP `^8.4.1` sesuai `composer.json` dan kebutuhan paket pada lock file (runtime lokal yang terdeteksi: PHP 8.5.12; target InfinityFree perlu PHP minimal 8.4.1).
- Laravel `^13.17` sesuai `composer.json` (versi terkunci saat pemeriksaan: Laravel 13.46.0).
- Composer, Node.js, npm, dan MySQL/MariaDB untuk menjalankan konfigurasi database impor.
- Tailwind CSS 4 memakai `@import "tailwindcss"` serta plugin Vite. Proyek tidak memakai `tailwind.config.js` karena konfigurasi CSS-first adalah pola Tailwind v4; sumber Blade dan JavaScript didaftarkan pada `resources/css/app.css`.

## Menjalankan aplikasi

```powershell
composer install
npm install
Copy-Item .env.example .env
php artisan key:generate
```

Atur koneksi database di `.env`, lalu:

```powershell
php artisan migrate --seed
npm run build
php artisan serve
```

Buka `http://127.0.0.1:8000`.

### Impor MySQL

1. Buat/pilih database MySQL di panel hosting, lalu pilih database tersebut sebelum mengimpor `database/portofolio_web.sql` lewat phpMyAdmin. Dump membuat tabel dan data contoh, tetapi tidak membuat database karena shared hosting membatasi hak `CREATE DATABASE`.
2. Atur kredensial lokal pada `.env`:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=portofolio_web
DB_USERNAME=root
DB_PASSWORD=
```

3. Jalankan `php artisan config:clear`, lalu `npm run build` dan `php artisan serve`. Dump SQL sudah mengisi tabel migration; jangan jalankan `migrate:fresh` pada database hasil impor karena akan menghapus seluruh data.
4. Foto profil berada di `public/images/profile.jpeg`; CV contoh berada di `public/CV_Ramma_Saputra.pdf`.

### Persiapan deployment InfinityFree

InfinityFree tidak menyediakan akses shell/Artisan atau Node.js pada free hosting. Aset Vite dan dependency PHP harus disiapkan lokal, sedangkan database diimpor lewat phpMyAdmin. Free hosting menggunakan PHP 8.4; pastikan versi patch aktual minimal 8.4.1 sebelum upload karena lock file saat ini memakai komponen Symfony yang mensyaratkan versi tersebut, sedangkan lingkungan lokal adalah PHP 8.5.

1. Buat akun InfinityFree, pilih free subdomain, lalu buat database MySQL dari panel. Simpan host, nama database, username, dan password hanya di tempat aman milikmu.
2. Siapkan aset dengan `npm ci` lalu `npm run build`. Siapkan dependency produksi dengan `composer install --no-dev`, kemudian jalankan `composer dump-autoload --no-dev --optimize=false` untuk menghindari file autoloader besar yang dapat ditolak shared hosting.
3. Impor SQL di atas pada database yang dipilih. Jalankan migrasi baru di database lokal dahulu dan perbarui dump SQL sebelum mengunggah setiap perubahan skema karena Artisan tidak tersedia di hosting.
4. Buat `.env` produksi lokal dari template, isi kredensial database hosting, `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL` HTTPS domain, `SESSION_DRIVER=file`, `CACHE_STORE=file`, dan `QUEUE_CONNECTION=sync`. Buat `APP_KEY` sendiri; jangan kirim atau commit `.env`.
5. Upload proyek Laravel termasuk `vendor/` dan aset `public/build/` ke `htdocs`; jangan upload `.git/` atau `node_modules/`. Root [.htaccess](.htaccess) mengarahkan request ke `public/` dan menolak akses langsung ke `.env`, `.git/`, serta file/folder internal. InfinityFree memakai `htdocs` sebagai document root tetap, sehingga konfigurasi rewrite ini perlu dipertahankan.
6. Setelah upload, uji halaman, API, login admin, form kontak, gambar/aset, dan pastikan `/.env`, `/composer.json`, serta `/vendor/` merespons 403/404. Jangan aktifkan akses publik sebelum kata sandi demo admin pada database diganti.

Batasan resmi free hosting mencakup tidak ada cron job, proses background/queue worker, WebSocket, atau Artisan di server; ada pula batas CPU, memori, jumlah file, dan ukuran file PHP. Panduan: [How to install a Laravel site on InfinityFree](https://forum.infinityfree.com/docs?topic=118578). Folder htdocs dan rewrite rules harus diuji pada akun aktual sebelum dianggap aman untuk produksi.

## Struktur folder penting

| Folder | Kegunaan |
|---|---|
| `app/` | Model, controller, FormRequest, resource JSON, dan aturan aplikasi |
| `bootstrap/` | Bootstrap aplikasi dan pendaftaran route |
| `config/` | Konfigurasi aplikasi, database, layanan, dan integrasi |
| `database/` | Migration, factory, seeder, serta file SQL impor |
| `public/` | Entry point web dan aset yang dapat diakses publik |
| `resources/` | View Blade, CSS Tailwind, dan JavaScript Fetch |
| `routes/` | Route web dan REST API |
| `tests/` | Feature test untuk endpoint, autentikasi, validasi, dan halaman |

## Perintah Artisan yang digunakan

| Perintah | Fungsi |
|---|---|
| `php artisan serve` | Menjalankan server pengembangan lokal |
| `php artisan migrate --seed` | Membuat skema dan menjalankan data seeder |
| `php artisan db:seed` | Menambahkan atau memperbarui data contoh |
| `php artisan route:list --path=api` | Memeriksa route API yang terdaftar |
| `php artisan test --compact` | Menjalankan feature test |
| `php artisan config:clear` | Membersihkan cache konfigurasi setelah perubahan `.env` |
| `php artisan portfolio:create-admin` (`php artisan admin:create`) | Membuat akun administrator dan meminta password secara tersembunyi |

## Database dan relasi

Entitas portofolio terdiri dari tujuh tabel:

```text
profiles                         (profil)
skills                           (keahlian)
projects                         (proyek)
project_skill                    (pivot proyek-keahlian)
experiences                      (pengalaman/pendidikan)
certificates                     (sertifikat)
messages                         (pesan kontak)

projects 1 --- * project_skill * --- 1 skills
```

`projects.slug` unik. Kedua foreign key pada `project_skill` memakai cascade delete. Kategori skill dibatasi ke `Frontend`, `Backend`, `Database`, atau `Tools`; pesan memiliki flag `is_read`.

Pada endpoint daftar proyek, relasi `skills` diambil melalui eager loading (`with('skills')`). Tanpanya, serialisasi setiap proyek dapat membuat query terpisah untuk skills—satu query daftar ditambah query per proyek (N+1). Eager loading mengambil relasi untuk seluruh proyek secara berkelompok.

## Routing API pada Laravel 10, 11, dan proyek ini

- Laravel 10 umumnya sudah memiliki `routes/api.php` yang didaftarkan oleh konfigurasi routing aplikasi.
- Instalasi Laravel 11 baru dapat menambahkan API routing dengan `php artisan install:api`; `bootstrap/app.php` kemudian mendaftarkan file route API.
- Proyek ini menggunakan Laravel 13 dan mendaftarkan `routes/api.php` pada `bootstrap/app.php`.

## Endpoint

| Method | Endpoint | Keterangan |
|---|---|---|
| GET | `/api/portfolio/profile` | Profil |
| GET | `/api/portfolio/skills` | Daftar keahlian |
| GET | `/api/portfolio/projects` | Proyek terbit; mendukung `search` dan `category` |
| GET | `/api/portfolio/projects/{slug}` | Detail proyek; slug tak ditemukan memberi 404 |
| GET | `/api/portfolio/experiences` | Pengalaman dan pendidikan |
| GET | `/api/portfolio/certificates` | Sertifikat |
| POST | `/api/portfolio/messages` | Validasi dan simpan pesan kontak |
| POST | `/api/login` | Login admin dan penerbitan token |
| POST | `/api/logout` | Cabut token saat ini |
| GET | `/admin/login` | Halaman login admin |
| CRUD | `/api/v1/admin/projects` | CRUD proyek terproteksi; hapus memakai soft delete |
| POST | `/api/v1/admin/projects/{id}/restore` | Pulihkan proyek yang dihapus |
| CRUD | `/api/admin/skills` | CRUD keahlian terproteksi |

POST pesan menerima `sender_name`, `sender_email`, `subject`, dan `body`. Berhasil: `201 Created`; validasi gagal: `422 Unprocessable Entity`. Endpoint GET memakai resource JSON agar field respons terkontrol dan timestamp internal tidak ikut terekspos.

### Pengujian manual dan bukti pengumpulan

Impor `postman/portfolio-api.postman_collection.json` ke Postman, jalankan `php artisan serve` dan `php artisan migrate --seed`, lalu uji endpoint GET, slug tidak ada (404), POST valid (201), dan POST invalid (422). Sertakan screenshot hasil uji dan record pesan yang tersimpan di README/laporan pengumpulan; bukti tersebut tetap perlu diambil dari aplikasi dan database lokalmu.

## Admin dan keamanan

- Halaman admin/login: `/admin` atau `/admin/login`.
- Akun latihan lokal: `admin@demo.com` / `password123`. Ganti atau hapus sebelum dipublikasikan.
- Token dikirim sebagai `Authorization: Bearer <token>`; mutasi admin mensyaratkan token Sanctum dan izin admin.
- Jangan unggah `.env` atau memakai kredensial demo pada layanan publik.

## Pengujian

```powershell
php artisan test --compact
npm run build
```

## Data yang harus dipersonalisasi

Seeder menyediakan data latihan agar halaman dapat langsung diuji. Perbarui profil, email, tautan sosial, universitas, pengalaman, sertifikat, deskripsi proyek, URL repository/demo, dan isi CV sebelum presentasi atau pengumpulan. Isi `GITHUB_USERNAME`/tautan GitHub profil untuk mengaktifkan widget statistik. Jangan mengklaim data contoh sebagai pengalaman atau sertifikat asli.
