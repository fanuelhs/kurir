# API Master Data Kurir (Laravel)

REST API sederhana untuk pengelolaan master data kurir menggunakan Laravel.

## Struktur Tabel `kurir`
- `id_kurir` (Primary Key, Auto Increment)
- `nama` (String)
- `telepon` (String)
- `tipe_kendaraan` (Enum: `Sepeda Motor`, `Mobil`)
- `level` (Integer: `1` - `5`)
- `created_at` & `updated_at` (Timestamps)

## Cara Instalasi
1. Clone repository ini:
   ```bash
   git clone <url-repository-anda>
   cd kurir

2. Install dependency:
composer install

3. Salin file .env.example menjadi .env dan sesuaikan konfigurasi database:
cp .env.example .env
php artisan key:generate

4. Jalankan migrasi database:
php artisan migrate

5. Jalankan server lokal:
php artisan serve 

Daftar Endpoint API
Method	        Endpoint	            Keterangan
GET	            /api/kurir	            Menampilkan daftar kurir (pagination, search, filter, sort)
POST	        /api/kurir	            Menambahkan data kurir baru
GET	            /api/kurir/{id_kurir}	Menampilkan detail data kurir
PUT/PATCH	    /api/kurir/{id_kurir}	Memperbarui data kurir
DELETE	        /api/kurir/{id_kurir}	Menghapus data kurir

Query Parameter pada GET /api/kurir
- Pagination: ?page=1&per_page=10
- Urutan Default: Otomatis diurutkan berdasarkan nama (ASC).
- Override Urutan Tanggal Daftar: ?sort_by=tanggal_daftar&order=asc (atau desc)
- Pencarian Nama: ?search=budi+agung (mencocokkan tiap kata kunci, misal Budiono Hadi Agung)
- Filter Level: ?level=2,3 (menampilkan kurir dengan level 2 atau 3)

- Menjalankan Pengujian (Feature Test)
php artisan test
Setelah selesai, push ke GitHub (pastikan repository bersifat **Public**):

```bash
git init
git add .
git commit -m "Implementasi CRUD API Master Data Kurir dan Feature Test"
git branch -M main
git remote add origin https://github.com/username-anda/api-kurir.git
git push -u origin main