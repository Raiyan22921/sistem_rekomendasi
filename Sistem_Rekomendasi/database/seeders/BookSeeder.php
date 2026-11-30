<?php

namespace Database\Seeders;

use App\Models\Book;
use Illuminate\Database\Seeder;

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
    }
}