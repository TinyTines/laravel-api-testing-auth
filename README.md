# Proyek API Testing - Manajemen Data Produk

## Deskripsi Singkat
Proyek ini adalah sistem backend berbasis Laravel yang menyediakan layanan RESTful API untuk mengelola data (seperti data produk/logistik). Proyek ini juga dilengkapi dengan skenario **API Testing** terstruktur menggunakan Postman untuk memastikan fungsionalitas, keamanan (Autentikasi Token), dan validasi data berjalan dengan baik sebelum digunakan oleh aplikasi frontend.

## Prasyarat & Cara Instalasi
Untuk menjalankan proyek ini secara lokal, pastikan komputermu sudah terinstal **PHP**, **Composer**, dan **MySQL** (atau menggunakan Laragon/XAMPP).

Langkah-langkah instalasi:
1. **Clone/Download** repositori proyek ini.
2. Buka terminal di dalam folder proyek, lalu jalankan perintah instalasi dependensi:
   ```bash
   composer install
   ```
3. Salin konfigurasi environment dan sesuaikan kredensial database kamu:
   ```bash
   cp .env.example .env
   ```
   *(Buka file `.env` dan pastikan konfigurasi `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD` sudah sesuai dengan database lokal kamu).*
4. Buat *application key* baru:
   ```bash
   php artisan key:generate
   ```
5. Jalankan migrasi dan seeder untuk membangun struktur tabel dan data awal:
   ```bash
   php artisan migrate --seed
   ```
6. Nyalakan server lokal Laravel:
   ```bash
   php artisan serve
   ```
   *(Server akan berjalan di `http://localhost:8000`)*

## Kredensial Login (Testing)
Berikut adalah data akun *testing* yang telah disiapkan secara otomatis (melalui *seeder*) untuk keperluan pengujian fitur Login dan Endpoint yang membutuhkan autentikasi:

| Peran (Role) | Email | Password | Keterangan |
| :--- | :--- | :--- | :--- |
| **Admin** | `admin@gmail.com` | `password` | Akun utama untuk akses penuh / pengujian |
| **User Biasa** | `tester@example.com` | `password123` | Akun *user* yang dibuat saat simulasi *register* |

*Catatan: Reviewer dapat langsung menggunakan akun Admin di atas pada endpoint `/api/login` untuk mendapatkan Bearer Token.*

## Skenario Pengujian (API Testing)
Pengujian API pada proyek ini difokuskan pada skenario berikut menggunakan Postman:
1. **Menguji Validasi Input Kosong**: Memastikan sistem menolak *request* (seperti Register/Login atau penambahan data) jika ada *field* wajib yang tidak diisi, dan mengembalikan pesan *error* JSON yang sesuai.
2. **Login dengan Kredensial Salah**: Mensimulasikan upaya login dengan email atau password yang salah untuk memastikan sistem mengembalikan status *Unauthorized (401)*.
3. **Pembuatan User Berbasis Array (Bulk/Loop)**: Menguji pembuatan user secara massal menggunakan script *Pre-request* Postman dengan data array.
4. **Otomatisasi Token**: Menguji script *Tests* di Postman agar setelah sukses Login, Bearer Token otomatis tersimpan ke dalam *Environment Variables*.
5. **Akses Endpoint dengan/tanpa Token**: Memastikan *endpoint* yang diproteksi (seperti manipulasi produk atau akses data user) akan mengembalikan pesan gagal jika diakses tanpa token, dan sukses jika menyertakan token yang valid.

## Contoh Demonstrasi Pengujian di Postman
Berikut adalah beberapa contoh *request* tambahan yang bisa kamu demokan kepada *reviewer* atau penguji:

### 1. Demonstrasi GET Request (Menampilkan Data Publik)
Skenario ini menunjukkan pengambilan data produk tanpa perlu autentikasi.
- **Method:** `GET`
- **Endpoint:** `http://localhost:8000/api/produk`
- **Headers:** 
  - `Accept: application/json`
- **Ekspektasi Hasil:** Akan mengembalikan status `200 OK` beserta list produk dalam bentuk array JSON.

### 2. Demonstrasi Pembuatan Produk (Protected POST Request)
Skenario ini menunjukkan bahwa hanya *user* yang sudah *Login* (memiliki Bearer Token) yang bisa menambah data produk baru.
- **Method:** `POST`
- **Endpoint:** `http://localhost:8000/produk` (atau endpoint tambah produk API jika sudah disesuaikan)
- **Headers:** 
  - `Accept: application/json`
- **Authorization:** `Bearer Token` -> isi dengan `{{auth_token}}`
- **Body (JSON):**
  ```json
  {
    "nama_produk": "Produk Testing",
    "harga": 50000,
    "stok": 10
  }
  ```
- **Ekspektasi Hasil:** Jika token valid, data berhasil tersimpan (`201 Created`). Jika token tidak ada/salah, sistem akan menolak dengan pesan *Unauthenticated* (`401 Unauthorized`).
