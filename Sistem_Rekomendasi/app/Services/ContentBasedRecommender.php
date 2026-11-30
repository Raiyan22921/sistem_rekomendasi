<?php

namespace App\Services;

use Illuminate\Support\Collection;

class ContentBasedRecommender
{
    /**
     * Kata hubung umum Bahasa Indonesia yang diabaikan saat pembobotan.
     */
    private array $stopwords = [
        'dan', 'yang', 'di', 'ke', 'dari', 'untuk', 'dengan', 'pada',
        'adalah', 'ini', 'itu', 'atau', 'dalam', 'oleh', 'sebagai', 'akan',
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

        // 1. Gabungkan karakteristik tiap buku (judul, penulis, genre, subjek)
        $bookTokensList = [];
        foreach ($books as $book) {
            $combinedText = implode(' ', [
                $book->judul,
                $book->penulis,
                $book->genre,
                $book->subjek,
            ]);
            $bookTokensList[$book->id] = $this->preprocess($combinedText);
        }

        // 2. Kumpulkan seluruh kosakata unik (vocabulary)
        $vocabulary = $this->buildVocabulary($bookTokensList, $userTokens);

        // 3. Hitung IDF (Inverse Document Frequency) dari koleksi buku
        $totalDocs = count($bookTokensList);
        $idf = $this->calculateIdf($vocabulary, $bookTokensList, $totalDocs);

        // 4. Hitung vektor TF-IDF untuk profil pengguna
        $userVector = $this->calculateTfIdfVector($userTokens, $vocabulary, $idf);

        // 5. Hitung vektor TF-IDF tiap buku & Cosine Similarity terhadap profil pengguna
        $results = [];
        foreach ($books as $book) {
            $bookVector = $this->calculateTfIdfVector($bookTokensList[$book->id], $vocabulary, $idf);
            $similarity = $this->cosineSimilarity($userVector, $bookVector);

            if ($similarity > 0) {
                $results[] = [
                    'book' => $book,
                    'score' => $similarity,
                    'percentage' => round($similarity * 100, 2),
                ];
            }
        }

        // 6. Urutkan dari nilai kemiripan tertinggi ke terendah
        usort($results, fn ($a, $b) => $b['score'] <=> $a['score']);

        return $results;
    }

    /**
     * Mengubah kalimat menjadi kumpulan kata bersih (token).
     */
    private function preprocess(string $text): array
    {
        $text = mb_strtolower($text);
        $text = preg_replace('/[^a-z0-9\s]/', ' ', $text);
        $words = preg_split('/\s+/', trim($text), -1, PREG_SPLIT_NO_EMPTY);

        return array_values(array_filter($words, function ($word) {
            return strlen($word) > 1 && !in_array($word, $this->stopwords, true);
        }));
    }

    private function buildVocabulary(array $bookTokensList, array $userTokens): array
    {
        $allTokens = $userTokens;
        foreach ($bookTokensList as $tokens) {
            $allTokens = array_merge($allTokens, $tokens);
        }

        return array_values(array_unique($allTokens));
    }

    private function calculateIdf(array $vocabulary, array $bookTokensList, int $totalDocs): array
    {
        $idf = [];
        foreach ($vocabulary as $term) {
            $docCount = 0;
            foreach ($bookTokensList as $tokens) {
                if (in_array($term, $tokens, true)) {
                    $docCount++;
                }
            }
            // Rumus IDF dengan smoothing agar tidak pembagian nol
            $idf[$term] = log(($totalDocs + 1) / ($docCount + 1)) + 1;
        }

        return $idf;
    }

    private function calculateTfIdfVector(array $tokens, array $vocabulary, array $idf): array
    {
        $totalTerms = count($tokens);
        $termCounts = array_count_values($tokens);
        $vector = [];

        foreach ($vocabulary as $term) {
            $tf = ($totalTerms > 0 && isset($termCounts[$term]))
                ? ($termCounts[$term] / $totalTerms)
                : 0.0;

            $vector[$term] = $tf * $idf[$term];
        }

        return $vector;
    }

    private function cosineSimilarity(array $vecA, array $vecB): float
    {
        $dotProduct = 0.0;
        $normA = 0.0;
        $normB = 0.0;

        foreach ($vecA as $term => $valA) {
            $valB = $vecB[$term] ?? 0.0;
            $dotProduct += $valA * $valB;
            $normA += $valA * $valA;
            $normB += $valB * $valB;
        }

        if ($normA == 0.0 || $normB == 0.0) {
            return 0.0;
        }

        return $dotProduct / (sqrt($normA) * sqrt($normB));
    }
}