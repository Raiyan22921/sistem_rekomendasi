<?php

namespace App\Services;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

class ContentBasedRecommender
{
    /**
     * Kata hubung umum Bahasa Indonesia & Inggris (karena dataset gabungan Goodreads)
     * yang diabaikan saat pembobotan.
     */
    private array $stopwords = [
        // Bahasa Indonesia
        'dan', 'yang', 'di', 'ke', 'dari', 'untuk', 'dengan', 'pada',
        'adalah', 'ini', 'itu', 'atau', 'dalam', 'oleh', 'sebagai', 'akan',
        // Bahasa Inggris
        'the', 'of', 'and', 'to', 'in', 'a', 'an', 'for', 'with', 'on',
        'by', 'at', 'from', 'as', 'is', 'are', 'was', 'were', 'be', 'it',
    ];

    /**
     * Menghitung kemiripan profil pengguna dengan seluruh koleksi buku.
     */
    public function recommend(Collection $books, string $userProfileText): array
    {
        $userTokens = $this->preprocess($userProfileText);

        if (empty($userTokens) || $books->isEmpty()) {
            return [];
        }

        // 1. Ambil atau bangun indeks TF-IDF (IDF, sparse vector buku, dan norm) dari cache
        $index = $this->getOrBuildIndex($books);
        $idf = $index['idf'];
        $bookVectors = $index['vectors'];
        $bookNorms = $index['norms'];
        $defaultIdf = $index['default_idf'];

        // 2. Hitung sparse vector & norm untuk profil pengguna (hanya token query)
        $userTotalTerms = count($userTokens);
        $userTermCounts = array_count_values($userTokens);
        $userVector = [];
        $normASq = 0.0;

        foreach ($userTermCounts as $term => $count) {
            $tf = $count / $userTotalTerms;
            $idfVal = $idf[$term] ?? $defaultIdf;
            $weight = $tf * $idfVal;

            $userVector[$term] = $weight;
            $normASq += $weight * $weight;
        }

        if ($normASq == 0.0) {
            return [];
        }

        $normA = sqrt($normASq);

        // 3. Hitung Cosine Similarity hanya pada irisan kata milik user (sangat cepat)
        $booksById = $books->keyBy('id');
        $results = [];

        foreach ($bookVectors as $bookId => $bVec) {
            $normB = $bookNorms[$bookId] ?? 0.0;
            if ($normB == 0.0) {
                continue;
            }

            $dotProduct = 0.0;
            foreach ($userVector as $term => $valA) {
                if (isset($bVec[$term])) {
                    $dotProduct += $valA * $bVec[$term];
                }
            }

            if ($dotProduct > 0.0 && isset($booksById[$bookId])) {
                $similarity = $dotProduct / ($normA * $normB);
                $results[] = [
                    'book' => $booksById[$bookId],
                    'score' => $similarity,
                    'percentage' => round($similarity * 100, 2),
                ];
            }
        }

        // 4. Urutkan dari nilai kemiripan tertinggi ke terendah
        usort($results, fn ($a, $b) => $b['score'] <=> $a['score']);

        return $results;
    }

    /**
     * Membangun dan menyimpan indeks TF-IDF ke cache.
     * Cache otomatis diperbarui jika jumlah buku atau data buku berubah.
     */
    private function getOrBuildIndex(Collection $books): array
    {
        $cacheKey = sprintf(
            'tfidf_index_%d_%s_%s_%s',
            $books->count(),
            $books->first()?->id ?? 0,
            $books->last()?->id ?? 0,
            $books->max('updated_at') ?? '0'
        );

        return Cache::remember($cacheKey, now()->addHours(24), function () use ($books) {
            $totalDocs = $books->count();
            $docFrequencies = [];
            $bookTermCounts = [];
            $bookTotalTerms = [];

            // 1. Tokenisasi sekali jalan + hitung Document Frequency (DF)
            foreach ($books as $book) {
                $combinedText = "{$book->judul} {$book->penulis} {$book->genre} {$book->subjek}";
                $tokens = $this->preprocess($combinedText);

                $totalTerms = count($tokens);
                $bookTotalTerms[$book->id] = $totalTerms;

                if ($totalTerms === 0) {
                    $bookTermCounts[$book->id] = [];
                    continue;
                }

                $counts = array_count_values($tokens);
                $bookTermCounts[$book->id] = $counts;

                foreach ($counts as $term => $_) {
                    $docFrequencies[$term] = ($docFrequencies[$term] ?? 0) + 1;
                }
            }

            // 2. Hitung IDF untuk seluruh kosakata yang muncul di koleksi
            $idf = [];
            foreach ($docFrequencies as $term => $docCount) {
                $idf[$term] = log(($totalDocs + 1) / ($docCount + 1)) + 1;
            }
            $defaultIdf = log(($totalDocs + 1) / 1) + 1;

            // 3. Bangun Sparse TF-IDF Vector & Norm untuk tiap buku
            $vectors = [];
            $norms = [];

            foreach ($bookTermCounts as $bookId => $counts) {
                $totalTerms = $bookTotalTerms[$bookId];
                $vec = [];
                $normSq = 0.0;

                if ($totalTerms > 0) {
                    foreach ($counts as $term => $count) {
                        $weight = ($count / $totalTerms) * $idf[$term];
                        $vec[$term] = $weight;
                        $normSq += $weight * $weight;
                    }
                }

                $vectors[$bookId] = $vec;
                $norms[$bookId] = sqrt($normSq);
            }

            return [
                'idf' => $idf,
                'default_idf' => $defaultIdf,
                'vectors' => $vectors,
                'norms' => $norms,
            ];
        });
    }

    /**
     * Mengubah kalimat menjadi kumpulan kata bersih (token).
     */
    private function preprocess(string $text): array
    {
        $text = mb_strtolower($text, 'UTF-8');
        $text = preg_replace('/[^\p{L}\p{N}\s]/u', ' ', $text);
        $words = preg_split('/\s+/', trim($text), -1, PREG_SPLIT_NO_EMPTY);

        return array_values(array_filter($words, function ($word) {
            return mb_strlen($word, 'UTF-8') > 1 && !in_array($word, $this->stopwords, true);
        }));
    }
}