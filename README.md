# DevTask API

REST API Laravel 12 untuk mengelola project dan task. Satu project dapat memiliki banyak task (`hasMany`), dan setiap task memiliki satu project (`belongsTo`). Kedua relasi memakai `tasks.project_id` sebagai foreign key. Saat project dihapus, database ikut menghapus task miliknya.

## Menjalankan di Windows dengan XAMPP

1. Jalankan **MySQL** melalui XAMPP Control Panel. Siapkan PHP 8.2 dengan ekstensi `pdo_mysql` dan Composer. Jalankan perintah berikut dari folder `devtask-api`.

   ```powershell
   php -v
   composer install
   if (-not (Test-Path .env)) { Copy-Item .env.example .env }
   ```

2. Buat database `devtask` di phpMyAdmin atau jalankan perintah berikut jika XAMPP terpasang di `C:\xampp`.

   ```powershell
   & 'C:\xampp\mysql\bin\mysql.exe' --host=127.0.0.1 --port=3306 --user=root --execute='CREATE DATABASE IF NOT EXISTS devtask CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;'
   ```

   Contoh `.env` memakai pengaturan berikut. Sesuaikan `DB_PORT`, `DB_USERNAME`, dan `DB_PASSWORD` dengan instalasi lokal jika berbeda. Jika akun MySQL memakai kata sandi, tambahkan `-p` pada perintah di atas untuk memasukkannya lewat prompt.

   ```dotenv
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=devtask
   DB_USERNAME=root
   DB_PASSWORD=
   ```

3. Jika `APP_KEY` di `.env` masih kosong, jalankan `php artisan key:generate`. Buat tabel, isi data contoh, lalu jalankan server.

   ```powershell
   php artisan migrate --seed
   php artisan serve
   ```

   Seeder menyiapkan 3 project dan 6 task. Perintah `php artisan db:seed` dapat dijalankan lagi untuk menambahkan data contoh yang belum ada. Server memakai `http://127.0.0.1:8000` secara default. Untuk melihat daftar route, jalankan `php artisan route:list --path=api` dari terminal lain.

## Endpoint

Kirim header `Accept: application/json` dan gunakan `Content-Type: application/json` saat mengirim body JSON. Ganti `{project}` atau `{task}` dengan ID dari respons API.

| Metode | Project | Task | Status sukses |
| --- | --- | --- | --- |
| `GET` | `/api/projects` | `/api/tasks` | `200 OK` |
| `POST` | `/api/projects` | `/api/tasks` | `201 Created` |
| `GET` | `/api/projects/{project}` | `/api/tasks/{task}` | `200 OK` |
| `PUT` | `/api/projects/{project}` | `/api/tasks/{task}` | `200 OK` |
| `PATCH` | `/api/projects/{project}` | `/api/tasks/{task}` | `200 OK` |
| `DELETE` | `/api/projects/{project}` | `/api/tasks/{task}` | `204 No Content` |

- `POST` mengembalikan data yang dibuat beserta URL detail di header `Location`. `DELETE` mengembalikan body kosong.
- ID pada URL yang tidak ditemukan menghasilkan `404 Not Found`. Input yang gagal validasi menghasilkan `422 Unprocessable Content` dengan rincian per field di `errors`.
- Kedua endpoint daftar mendukung `?page=2&per_page=2`, diurutkan berdasarkan `id` dari kecil ke besar. Default-nya halaman `1` dengan `10` item per halaman. `page` berupa bilangan bulat positif hingga `2147483647` dan `per_page` berupa bilangan bulat `1`–`100`. Respons daftar berisi `data`, `links`, dan `meta`.
- Respons project memuat array `tasks`, sedangkan respons task memuat objek `project`. Controller memakai `with()` untuk daftar dan `load()` untuk satu record. API Resource menggunakan `whenLoaded()` agar relasi hanya disertakan saat sudah dimuat.

## Validasi dan contoh JSON

| Resource | Field wajib saat `POST` dan `PUT` |
| --- | --- |
| Project | `name` berupa teks maksimal 255 karakter, serta `status` |
| Task | `project_id` berupa ID project yang ada, `title` berupa teks maksimal 255 karakter, serta `status` |

`status` harus bernilai `pending`, `in_progress`, atau `completed`. `description` opsional dan menerima teks hingga 10.000 karakter atau `null`. `PUT` mengosongkan `description` jika field itu dihilangkan. `PATCH` hanya mengubah field yang dikirim dan menerima `"description": null` untuk mengosongkannya.

**`POST /api/projects`**

```json
{
  "name": "Aplikasi Inventaris",
  "description": "Mencatat aset laboratorium.",
  "status": "pending"
}
```

**`POST /api/tasks`**

Ganti `1` dengan `data.id` dari project yang akan digunakan.

```json
{
  "project_id": 1,
  "title": "Buat rancangan tabel aset",
  "status": "pending"
}
```

**`PATCH /api/tasks/{task}`**

```json
{
  "status": "completed"
}
```

## Menguji dengan Postman

1. Buka Postman, pilih **Import**, lalu impor [DevTask_API.postman_collection.json](DevTask_API.postman_collection.json).
2. Buka tab **Variables** pada koleksi **DevTask API**. Pastikan `baseUrl` bernilai `http://127.0.0.1:8000` dan sesuaikan port jika server memakai port lain.
3. Pilih **Run**, lalu **Functional** dan **Local** jika opsi tersebut tersedia. Jalankan semua request sesuai urutan bawaan. Koleksi menyimpan ID dari respons `POST`, lalu menggunakannya untuk melihat, mengubah, dan menghapus project serta task uji. Hasil yang diharapkan adalah semua assertion lulus, termasuk request yang sengaja mengharapkan `404` atau `422`. [Panduan Collection Runner](https://learning.postman.com/latest-v-12/docs/tests-and-scripts/running-collections/intro-to-collection-runs/configure-collection-run).
4. Untuk uji manual, pilih **Daftar project · halaman 2** lalu klik **Send**. Setelah menjalankan **Buat project** dan **Buat task**, coba request detail dan ubah status. Kirim request pembuatan task dengan `project_id` yang tidak ada untuk melihat `errors.project_id` pada respons `422`.

Referensi untuk struktur route dan format respons tersedia di dokumentasi Laravel 12. [Routing](https://laravel.com/docs/12.x/routing), [API Resources](https://laravel.com/docs/12.x/eloquent-resources).
