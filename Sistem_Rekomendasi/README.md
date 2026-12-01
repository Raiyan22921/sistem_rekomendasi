# BukuRuang — Sistem Rekomendasi Buku Gramedia

**BukuRuang** adalah aplikasi sistem rekomendasi buku berbasis web yang dirancang untuk membantu pengguna menemukan koleksi buku Gramedia yang paling relevan berdasarkan minat, genre, dan kata kunci tertentu.

Aplikasi ini dibangun menggunakan **Laravel** dan **MySQL**, serta menerapkan metode **Content-Based Filtering** dengan pembobotan **TF-IDF** dan perhitungan **Cosine Similarity**.

---

## Fitur Utama

- **Beranda (Dashboard):** Pengenalan sistem dan rekomendasi buku otomatis yang dihitung berdasarkan riwayat pencarian terakhir pengguna.
- **Katalog Buku:** Menampilkan seluruh daftar buku Gramedia yang tersedia di database.
- **Pencarian Spesifik:** Kotak pencarian pada bagian header untuk mencari buku berdasarkan **judul** maupun **kode buku** (contoh: `GRM-001`).
- **Filter Genre:** Menyaring daftar buku pada katalog berdasarkan kategori/genre tertentu.
- **Rekomendasi Buku:** Pengguna memilih genre yang diminati dan memasukkan kata kunci tambahan, lalu sistem mengurutkan buku berdasarkan skor kemiripan tertinggi.

---

## Metode Sistem Rekomendasi

1. **Ekstraksi Karakteristik Buku:** Sistem menggabungkan atribut `judul`, `penulis`, `genre`, dan `subjek` dari setiap buku menjadi dokumen teks.
2. **Preprocessing Teks:** Mengubah teks menjadi huruf kecil (*case folding*), menghapus tanda baca, memecah kalimat menjadi token kata, dan menghapus kata umum (*stopwords*).
3. **Pembobotan TF-IDF:** Menghitung bobot kepentingan setiap kata menggunakan rumus:
   $$\text{TF-IDF} = \text{TF} \times \text{IDF}$$
4. **Cosine Similarity:** Mengukur tingkat kemiripan antara vektor profil preferensi pengguna ($A$) dan vektor setiap buku ($B$):
   $$\text{Cosine Similarity}(A, B) = \frac{A \cdot B}{\Vert{}A\Vert{} \times \Vert{}B\Vert{}}$$

---

## Teknologi yang Digunakan

- **Backend:** PHP 8.2+, Laravel 13
- **Frontend:** Blade Template, Tailwind CSS, Vite
- **Database:** MySQL

---

## Prasyarat Sistem

Pastikan perangkat Anda sudah terpasang:
- **PHP** >= 8.2 & **Composer**
- **Node.js** & **NPM**
- **MySQL** (Laragon / XAMPP)
- **Git**

---

## Cara Instalasi & Menjalankan Proyek

1. **Clone repository ini**
   ```bash
   git clone [https://github.com/username-kamu/nama-repository.git](https://github.com/username-kamu/nama-repository.git)
   ```

2. **Masuk ke folder utama proyek Laravel**
   *(Pastikan posisi terminal berada di folder yang memiliki file `composer.json` dan `package.json`)*
   ```bash
   cd nama-repository/Sistem_Rekomendasi
   ```

3. **Install dependency PHP dan JavaScript**
   ```bash
   composer install
   npm install
   ```

4. **Siapkan file konfigurasi environment**
   Salin file `.env.example` menjadi `.env`, lalu buat *application key*:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

5. **Konfigurasi Database MySQL**
   - Jalankan layanan **Apache** dan **MySQL** (via Laragon atau XAMPP).
   - Buat database baru di MySQL (misalnya `db_bukuruang`).
   - Buka file `.env` dan sesuaikan pengaturan database berikut:
     ```env
     DB_CONNECTION=mysql
     DB_HOST=127.0.0.1
     DB_PORT=3306
     DB_DATABASE=db_bukuruang
     DB_USERNAME=root
     DB_PASSWORD=
     ```

6. **Jalankan Migrasi Tabel dan Seeder Data Buku**
   ```bash
   php artisan migrate
   php artisan db:seed --class=BookSeeder
   ```

7. **Jalankan Server Aplikasi**
   Buka **dua terminal** di dalam folder proyek secara bersamaan:
   - **Terminal 1 (Vite Asset Server):**
     ```bash
     npm run dev
     ```
   - **Terminal 2 (Laravel Server):**
     ```bash
     php artisan serve
     ```

8. **Akses Aplikasi**
   Buka browser dan kunjungi alamat:
   ```text
   [http://127.0.0.1:8000](http://127.0.0.1:8000)
   ```

---

## Contoh Uji Coba Rekomendasi

1. Buka tab **Rekomendasi Buku**.
2. Pilih genre **Fantasi**.
3. Masukkan kata kunci tambahan: `Dunia sihir, persahabatan, petualangan`.
4. Klik tombol **Hitung Rekomendasi** untuk melihat daftar buku yang diurutkan berdasarkan persentase **Cosine Similarity** tertinggi.

---

## Struktur Folder Utama

```text
Sistem_Rekomendasi/
├── app/
│   ├── Http/Controllers/BukuController.php   # Logika katalog, pencarian, filter & rekomendasi
│   ├── Models/Book.php                       # Model data buku
│   ├── Models/SearchHistory.php              # Model riwayat pencarian pengguna
│   └── Services/ContentBasedRecommender.php  # Algoritma Preprocessing, TF-IDF & Cosine Similarity
├── database/
│   ├── migrations/                           # Struktur tabel books & search_histories
│   └── seeders/BookSeeder.php                # Data awal koleksi buku Gramedia
├── resources/views/buku/index.blade.php      # Antarmuka Beranda, Katalog & Rekomendasi
└── routes/web.php                            # Definisi rute URL aplikasi
```
