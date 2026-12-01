<?php

namespace App\Console\Commands;

use App\Models\Book;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

class ImportBooks extends Command
{
    protected $signature = 'books:import {file : Path to CSV file downloaded from Kaggle} {--delimiter=, : CSV delimiter} {--truncate : Delete existing books before import}';
    protected $description = 'Import book data from a Kaggle CSV dataset';

    public function handle(): int
    {
        $path = $this->argument('file');
        $delimiter = $this->option('delimiter');
        if (! is_file($path) || ! is_readable($path)) {
            $this->error("CSV file not found or unreadable: {$path}");
            return self::FAILURE;
        }
        $handle = fopen($path, 'rb');
        $headers = fgetcsv($handle, 0, $delimiter);
        if (! $headers) {
            $this->error('CSV has no header row.');
            fclose($handle);
            return self::FAILURE;
        }
        $headers = array_map(fn ($header) => $this->normalize($header), $headers);
        if ($this->option('truncate')) Book::query()->delete();
        $count = 0;
        while (($row = fgetcsv($handle, 0, $delimiter)) !== false) {
            if (! count(array_filter($row, fn ($value) => trim((string) $value)))) continue;
            $data = array_combine($headers, array_pad($row, count($headers), null));
            $title = $this->value($data, ['judul', 'title', 'book_title', 'name']);
            if (! $title) continue;
            $code = $this->value($data, ['kode_buku', 'isbn', 'isbn13', 'book_id']) ?: 'KGL-' . Str::upper(Str::random(10));
            Book::updateOrCreate(['kode_buku' => Str::limit($code, 255, '')], [
                'judul' => Str::limit($title, 255, ''),
                'penulis' => $this->value($data, ['penulis', 'author', 'authors']) ?: 'Tidak diketahui',
                'genre' => $this->value($data, ['genre', 'genres', 'category', 'categories']) ?: 'Umum',
                'subjek' => $this->value($data, ['subjek', 'subjects', 'tags']) ?: $title,
                'deskripsi' => $this->value($data, ['deskripsi', 'description', 'summary', 'book_description']),
                'cover_url' => $this->value($data, ['cover_url', 'cover', 'cover_image_uri', 'image_url', 'thumbnail', 'image']),
                'penerbit' => $this->value($data, ['penerbit', 'publisher']),
                'tahun_terbit' => $this->year($this->value($data, ['tahun_terbit', 'year', 'published_year', 'publication_info'])),
                'jumlah_halaman' => $this->number($this->value($data, ['jumlah_halaman', 'pages', 'num_pages'])),
                'rating' => $this->decimal($this->value($data, ['rating', 'average_rating', 'book_rating'])),
            ]);
            $count++;
        }
        fclose($handle);
        $this->info("Imported {$count} books.");
        return self::SUCCESS;
    }

    private function normalize(string $value): string { return Str::of($value)->lower()->replace([' ', '-', '.'], '_')->trim()->toString(); }
    private function value(array $row, array $keys): ?string { foreach ($keys as $key) if (isset($row[$key]) && trim((string) $row[$key]) !== '') return trim((string) $row[$key]); return null; }
    private function number(?string $value): ?int
    {
        if ($value === null) return null;
        return preg_match('/\d+/', $value, $matches) ? (int) $matches[0] : null;
    }

    private function year(?string $value): ?int
    {
        return $value !== null && preg_match('/(1\d{3}|20\d{2})/', $value, $matches) ? (int) $matches[1] : null;
    }

    private function decimal(?string $value): ?float { return $value !== null && is_numeric($value) ? (float) $value : null; }
}
