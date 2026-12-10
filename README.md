# Documantation E-Learning Web

Aplikasi E-Learning sederhana. **Admin** mengelola course dan lesson berupa video. **Student** melihat course, membuka detail course, memilih lesson, dan memutar video.

## Fitur

| Fitur | Keterangan |
|---|---|
| Authentication | Login Admin dan Student (Laravel Breeze). Akses halaman dibedakan lewat role. |
| Course management | Admin: lihat, tambah, ubah, hapus course (judul, deskripsi, status draft/published). Hapus memakai modal konfirmasi. |
| Lesson management | Admin: tambah, ubah, hapus, dan reorder. |
| Video upload | Upload via XHR dengan progress bar. Status video: `uploading`, `ready`, `failed`. |
| Student course view | Student melihat daftar course published, detail course, daftar lesson, dan memutar video. |
| Video Lesson | Video disimpan di private storage dan hanya bisa diakses lewat route yang mengecek login, role, dan status course. |


## Teknologi

Laravel, PHP, MySQL, Blade, Tailwind CSS, Alpine.js (bawaan Laravel Breeze).

## Requirement

- PHP 8.2 atau lebih baru (ekstensi: `pdo_mysql`, `mbstring`, `fileinfo`)
- Composer
- Node.js 18 atau lebih baru dan npm
- MySQL 8 atau MariaDB setara (bisa lewat XAMPP atau Laragon)

## Instalasi

```bash
git clone <URL-REPOSITORY> elearning
cd elearning

composer install
npm install

# Windows (PowerShell/CMD): copy .env.example .env
cp .env.example .env
php artisan key:generate
```

## Konfigurasi

1. Pastikan MySQL menyala (XAMPP/Laragon).
2. Buat database kosong bernama `elearning`, lewat phpMyAdmin (`http://localhost/phpmyadmin`)
3. Sesuaikan bagian database di `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=elearning
DB_USERNAME=root
DB_PASSWORD=
```

4. Atur batas upload di `php.ini` (cek lokasinya dengan `php --ini`), lalu restart server:

```ini
upload_max_filesize = 200M
post_max_size = 210M
max_execution_time = 300
memory_limit = 512M
```

## Menjalankan

```bash
php artisan migrate:fresh --seed --seeder=DemoSeeder
npm run build
php artisan serve
```

Buka `http://127.0.0.1:8000`.

Untuk development dengan hot reload, jalankan `npm run dev` di terminal terpisah.


## Akun demo

| Role | Email | Password |
|---|---|---|
| Admin | `admin@example.com` | `password` |
| Student | `student@example.com` | `password` |

## Data demo

Seeder membuat **5 course** (4 published, 1 draft) dengan total **16 lesson**:

| Course | Status | Lesson |
|---|---|---|
| Dasar Pemrograman Web dengan Laravel | published | 4 |
| Pengantar Basis Data MySQL | published | 3 |
| HTML dan CSS untuk Pemula | published | 4 |
| Git dan GitHub Dasar | draft | 2 |
| Quality Assurance Engineer Dasar | published | 3 |




## Diagram Sistem 
![Diagram Sistem](docs/design_sistem.drawio.png)


## ERD
![ERD Sistem](docs/erd.drawio.png)

Terdapat 3 tabel yaitu d_user, m_course, dan t_lesson. masing-masing id menggunakan uuid, relasi antara m_course dan t_lesson menggunakan one-to-many. relasi antara d_user dan m_course menggunakan one-to-many

## Desain Figma 

Untuk Design Figma bisa diakses melalui link berikut: 
https://www.figma.com/design/wxdfGVa7aZuR8X1zupydRn/E-Learning?node-id=1-67&t=B7NPUvR4TvvxP6Vh-1

## Asumsi
 
- Seluruh course gratis. Tidak ada pembelian, pendaftaran, atau pembayaran. Semua student dapat mengakses semua course yang published.
- Akun dibuat lewat seeder. Registrasi mandiri dinonaktifkan.
- Satu lesson memiliki satu video. Format yang diterima: MP4 dan WebM, maksimal 200 MB (disesuaikan dengan `php.ini`).
- Video disimpan di private storage lokal untuk kebutuhan demo, bukan object storage.
- Penghapusan Course, Lesson, dan Video Lesson memakai soft delete. 
- Status video ditetapkan di sisi server saat penyimpanan file: `uploading` selama diproses, `ready` jika berhasil, `failed` jika gagal.
- Penggantian video pada lesson yang sudah `ready`: jika upload baru gagal, video lama tetap dipakai.

 
## Keterbatasan dan bagian yang belum selesai
 
- Belum ada fitur enrollment, progress belajar, atau penanda lesson selesai.
- Halaman Dashboard masih berupa pengalihan ke halaman Course sesuai role, belum berisi ringkasan.
- Belum ada Halaman data user yang bisa melakukan CRUD user semua role.
- Video disimpan di disk lokal, belum siap untuk skala besar atau banyak server.