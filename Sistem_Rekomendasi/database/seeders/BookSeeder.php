<?php

namespace Database\Seeders;

use App\Models\Book;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        $books = [
            [
                'kode_buku' => 'GRM-001',
                'judul' => 'Bumi',
                'penulis' => 'Tere Liye',
                'genre' => 'Fantasi',
                'subjek' => 'Dunia sihir, dunia paralel, persahabatan, petualangan remaja, kekuatan klan bulan',
                'deskripsi' => 'Petualangan Raib, Seli, dan Ali menjelajahi dunia paralel penuh kekuatan rahasia.',
            ],
            [
                'kode_buku' => 'GRM-002',
                'judul' => 'Harry Potter dan Batu Bertuah',
                'penulis' => 'J.K. Rowling',
                'genre' => 'Fantasi',
                'subjek' => 'Dunia sihir, sekolah sihir hogwarts, persahabatan, petualangan, penyihir',
                'deskripsi' => 'Kisah anak laki-laki yang mengetahui dirinya penyihir dan masuk ke sekolah sihir.',
            ],
            [
                'kode_buku' => 'GRM-003',
                'judul' => 'Laskar Pelangi',
                'penulis' => 'Andrea Hirata',
                'genre' => 'Fiksi',
                'subjek' => 'Persahabatan, pendidikan, perjuangan mimpi, petualangan masa kecil di Belitung',
                'deskripsi' => 'Perjuangan sepuluh anak Belitung menempuh pendidikan dengan penuh semangat.',
            ],
            [
                'kode_buku' => 'GRM-004',
                'judul' => 'Filosofi Teras',
                'penulis' => 'Henry Manampiring',
                'genre' => 'Pengembangan Diri',
                'subjek' => 'Filsafat stoisisme, ketenangan pikiran, pengendalian emosi, kesehatan mental',
                'deskripsi' => 'Penerapan filsafat Yunani-Romawi kuno untuk menghadapi kecemasan modern.',
            ],
            [
                'kode_buku' => 'GRM-005',
                'judul' => 'Atomic Habits',
                'penulis' => 'James Clear',
                'genre' => 'Pengembangan Diri',
                'subjek' => 'Kebiasaan kecil, produktivitas, pengembangan diri, disiplin waktu, perubahan perilaku',
                'deskripsi' => 'Cara membangun kebiasaan baik dan menghilangkan kebiasaan buruk lewat perubahan kecil.',
            ],
            [
                'kode_buku' => 'GRM-006',
                'judul' => 'Laut Bercerita',
                'penulis' => 'Leila S. Chudori',
                'genre' => 'Fiksi Sejarah',
                'subjek' => 'Sejarah Indonesia, persahabatan, aktivis mahasiswa, keluarga, perjuangan demokrasi',
                'deskripsi' => 'Kisah persahabatan dan pengkhianatan di tengah gejolak sejarah tahun 1998.',
            ],
            [
                'kode_buku' => 'GRM-007',
                'judul' => 'Bulan',
                'penulis' => 'Tere Liye',
                'genre' => 'Fantasi',
                'subjek' => 'Dunia sihir, klan matahari, petualangan, persahabatan, turnamen bunga matahari',
                'deskripsi' => 'Kelanjutan petualangan Raib, Seli, dan Ali di klan matahari yang penuh tantangan.',
            ],
            [
                'kode_buku' => 'GRM-008',
                'judul' => 'Algoritma dan Pemrograman Dasar',
                'penulis' => 'Rinaldi Munir',
                'genre' => 'Teknologi',
                'subjek' => 'Pemrograman, struktur data, logika komputer, rekayasa perangkat lunak, coding',
                'deskripsi' => 'Panduan dasar logika algoritma dan struktur pemrograman untuk mahasiswa informatika.',
            ],
        ];

        foreach ($books as $book) {
            Book::updateOrCreate(['kode_buku' => $book['kode_buku']], $book);
        }

        // Hapus sisa import sebelumnya (GRM-009 ke atas) yang kolomnya sempat tertukar
        $kodeUtama = array_column($books, 'kode_buku');
        Book::whereNotIn('kode_buku', $kodeUtama)->delete();

        $csvPath = database_path('data/books.csv');
        if (!file_exists($csvPath)) {
            return;
        }

        $file = fopen($csvPath, 'r');
        fgetcsv($file); // Lewati baris header CSV

        $nomor = count($books) + 1;
        $batch = [];
        $now = now();

        $mapBahasaGenre = [
            'eng'   => 'Literatur Inggris',
            'en-US' => 'Literatur Inggris',
            'en-GB' => 'Literatur Inggris',
            'spa'   => 'Literatur Spanyol',
            'fre'   => 'Literatur Prancis',
            'ger'   => 'Literatur Jerman',
            'jpn'   => 'Literatur Jepang',
            'ind'   => 'Literatur Indonesia',
        ];

        while (($row = fgetcsv($file)) !== false) {
            // Lewati baris rusak atau yang tidak memiliki kolom judul ($row[1])
            if (count($row) < 12 || empty(trim($row[1] ?? ''))) {
                continue;
            }

            $judul     = Str::limit(trim($row[1]), 250, '');
            $penulis   = Str::limit(str_replace('/', ', ', trim($row[2] ?? 'Anonim')), 250, '');
            $rating    = trim($row[3] ?? '-');
            $kodeLang  = trim($row[6] ?? 'eng');
            $halaman   = trim($row[7] ?? '-');
            $penerbit  = trim($row[11] ?? 'Penerbit Internasional');

            $genre     = $mapBahasaGenre[$kodeLang] ?? 'Literatur Internasional';
            $subjek    = Str::limit("{$judul}, karya {$penulis}, penerbit {$penerbit}, {$genre}", 250, '');
            $deskripsi = "Buku berjudul {$judul} karya {$penulis}, diterbitkan oleh {$penerbit} ({$halaman} halaman, rating Goodreads {$rating}/5).";

            $batch[] = [
                'kode_buku'  => 'GRM-' . str_pad($nomor, 3, '0', STR_PAD_LEFT),
                'judul'      => $judul,
                'penulis'    => $penulis,
                'genre'      => $genre,
                'subjek'     => $subjek,
                'deskripsi'  => $deskripsi,
                'created_at' => $now,
                'updated_at' => $now,
            ];

            $nomor++;

            if (count($batch) === 500) {
                Book::insert($batch);
                $batch = [];
            }
        }

        if (!empty($batch)) {
            Book::insert($batch);
        }

        fclose($file);
    }
}
