# Digital Repository FST — Panduan Instalasi

Aplikasi web full-stack untuk Digital Repository Fakultas Sains dan Teknologi (FST).
Mengimplementasikan **FR-01 … FR-13** sesuai PRD `prd_aplikasi_web_digital_repository_fst.md`.

## 1. Persyaratan

- PHP **8.2+** (digunakan 8.5)
- Ekstensi PHP: `pdo_mysql`, `mysqli`, `mbstring`, `openssl`, `fileinfo`, `tokenizer`, `xml`, `ctype`, `json`, `zip`
- MySQL/MariaDB **5.7+** (digunakan MySQL 5.5.8 / MariaDB-compatible pada XAMPP; untuk production gunakan MySQL 8 / MariaDB 10.4+)
- Composer 2
- Node.js 18+ **hanya** jika menjalankan `npm run build` (tidak dipakai di runtime)

## 2. Konfigurasi environment

```bash
cp .env.example .env
php artisan key:generate
```

Atur di `.env`:

```
APP_NAME="Digital Repository FST"
APP_LOCALE=id            # id / en
APP_FALLBACK_LOCALE=id
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=repository_fst
DB_USERNAME=root
DB_PASSWORD=
SESSION_DRIVER=file
CACHE_STORE=file
QUEUE_CONNECTION=sync
FILESYSTEM_DISK=local    # file PDF disimpan di storage/app/private/pdfs
```

> **Catatan Windows/XAMPP:** PHP 8.5 tidak membaca `C:\xampp\php\php.ini`.
> Pastikan `C:\PHP\php.ini` (atau ini aktif) memuat `extension=pdo_mysql`, `extension=mysqli`,
> `extension=openssl`, `extension=fileinfo`. Untuk **testing** butuh `extension=pdo_sqlite` + `extension=sqlite3`.

## 3. Database

```bash
# MySQL
mysql -u root -e "CREATE DATABASE IF NOT EXISTS repository_fst CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

php artisan migrate            # atau migrate:fresh
php artisan db:seed            # 5 kategori, 8 prodi FST, admin
```

- **Skema:** `database/migrations/*` + `database/schema.sql` (hasil mysqldump)
- **Seeder:** `database/seeders/DatabaseSeeder.php`
  - 5 kategori: Jurnal, Skripsi, Penelitian, Artikel, Laporan
  - 8 program studi FST: Teknik Informatika, Sistem Informasi, Matematika, Fisika, Kimia, Biologi, Teknik Lingkungan, Statistika
  - Admin default: `admin@fst.ac.id` / `password` (**ganti segera!**)

## 4. Dependencies

```bash
composer install
```

## 5. Menjalankan

```bash
php artisan storage:link        # opsional
php artisan serve               # http://127.0.0.1:8000
```

atau pada XAMPP Apache, arahkan DocumentRoot ke `public/`.

## 6. Upload PDF

File disimpan di `storage/app/private/pdfs/` dengan nama acak `Ymd_uuid_slug.pdf`,
**di luar** direktori `public/`, hanya diakses lewat endpoint `/documents/{id}/preview`
(inline) dan `/documents/{id}/download` (attachment).

**Validasi (klien + server):** hanya `.pdf`, MIME `application/pdf`, **magic bytes `%PDF-`**,
maks **10 MB** (`DocumentController::MAX_KB`, PRD FR-02). Pastikan `upload_max_filesize=10M`
dan `post_max_size=16M` di php.ini. Kalau simpan DB gagal, file yang terlanjur terunggah **dihapus** (rollback).
Mengganti file PDF menghapus file lama; menghapus dokumen menghapus file fisik.

**Keamanan storage:** upload dipisah dari eksekusi script; `storage/` tidak perlu `chmod +x`.
Hindari menaruh `storage/app/private` di docroot publik.

## 7. Keamanan

- Password **bcrypt** (`Hash::make`), tidak pernah plain text.
- SQL injection: **Eloquent / prepared statements** seluruhnya.
- XSS: output **Blade escaping `{{ }}`**; komentar ditampilkan ter-escape.
- CSRF: `@csrf` di semua form + middleware `VerifyCsrfToken`.
- RBAC: middleware `auth` + `admin` (`AdminMiddleware`); admin → 403 untuk pengguna biasa.
- `.env` berisi secret — **jangan commit** (sudah di `.gitignore`).

## 8. Testing (QA Checklist PRD §8)

```bash
php artisan test
```

14 feature test mencakup: auth register/login/logout, duplikat email, password hashed,
upload PDF valid + non-PDF ditolak + magic bytes ditolak, search/filter kombinasi + case-insensitive + partial,
owner/admin vs pengguna lain, hapus dokumen menghapus file fisik, proteksi admin 403,
download count, bookmark toggle unik, rating upsert + XSS, access history upsert.

## 9. Struktur

```
app/Http/Controllers   Auth, Document, Bookmark, Review, History, Admin, Locale
app/Models             User, StudyProgram, Category, Document, Bookmark, Review, AccessHistory
app/Http/Middleware    AdminMiddleware, SetLocale
routes/web.php         sitemap PRD §6.1
resources/views        Liquid Glass UI (tanpa paket baru; CSS/JS murni)
lang/id, lang/en       i18n ID/EN (FR-07)
database/migrations    skema PRD §5
database/seeders       seeder
storage/app/private/pdfs  upload PDF
```

## 10. Language Switcher (FR-07)

Tombol **ID/EN** di navbar → `GET /locale/{id|en}`; disimpan di **session** dan `users.preferred_lang`.
Seluruh label UI diterjemahkan; metadata dokumen tetap bahasa aslinya.

## 11. Liquid Glass

Menerapkan analog **Liquid Glass** (iOS 26) untuk web tanpa dependensi baru:
`.glass` (background translucent + `backdrop-filter: blur() saturate()` + border + shadow),
`.glass.interactive` (reaksi hover/active), container `.grid`, KPI `.kpi`, `.pdf-frame`,
dark mode `@media (prefers-color-scheme: dark)`, `@media (prefers-reduced-motion: reduce)`,
responsif `@media (max-width: 640px)`, kontras AA. (Bukan SwiftUI; framework web.)

---

Modul tutorial lengkap (DOCX + PDF, daftar isi) tersedia di `docs/MODUL_TUTORIAL.docx` & `docs/MODUL_TUTORIAL.pdf`.
