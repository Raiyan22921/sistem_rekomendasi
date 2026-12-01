<?php

namespace App\Services;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

class ContentBasedRecommender
{
    private array $stopwords = [
        'dan', 'yang', 'di', 'ke', 'dari', 'untuk', 'dengan', 'pada',
        'adalah', 'ini', 'itu', 'atau', 'dalam', 'oleh', 'sebagai', 'akan',
    ];

    public function recommend(Collection $books, string $userProfileText): array
    {
        $userTokens = $this->preprocess($userProfileText);
        if (empty($userTokens) || $books->isEmpty()) return [];

        $cacheKey = 'book-recommendations:' . sha1($books->max('updated_at') . '|' . $userProfileText . '|' . $books->count());
        return Cache::remember($cacheKey, now()->addMinutes(10), function () use ($books, $userTokens) {
            $documents = [];
            $documentFrequency = [];
            $userTerms = array_fill_keys($userTokens, true);

            foreach ($books as $book) {
                $tokens = $this->preprocess(implode(' ', [$book->judul, $book->penulis, $book->genre, $book->subjek, $book->deskripsi]));
                $documents[$book->id] = [$book, $tokens];
                foreach (array_unique($tokens) as $term) $documentFrequency[$term] = ($documentFrequency[$term] ?? 0) + 1;
            }

            $totalDocs = count($documents);
            $idf = [];
            foreach ($userTerms as $term => $_) {
                $idf[$term] = log(($totalDocs + 1) / (($documentFrequency[$term] ?? 0) + 1)) + 1;
            }

            $userCounts = array_count_values($userTokens);
            $userTotal = count($userTokens);
            $userVector = [];
            $userNorm = 0.0;
            foreach ($userCounts as $term => $count) {
                $weight = ($count / $userTotal) * ($idf[$term] ?? 1.0);
                $userVector[$term] = $weight;
                $userNorm += $weight * $weight;
            }

            $results = [];
            foreach ($documents as [$book, $tokens]) {
                $counts = array_count_values($tokens);
                $totalTerms = count($tokens);
                $dot = 0.0;
                $bookNorm = 0.0;
                foreach ($counts as $term => $count) {
                    $weight = ($count / $totalTerms) * (log(($totalDocs + 1) / (($documentFrequency[$term] ?? 0) + 1)) + 1);
                    $bookNorm += $weight * $weight;
                    if (isset($userVector[$term])) $dot += $userVector[$term] * $weight;
                }
                if ($dot > 0 && $userNorm > 0 && $bookNorm > 0) {
                    $score = $dot / (sqrt($userNorm) * sqrt($bookNorm));
                    $results[] = ['book' => $book, 'score' => $score, 'percentage' => round($score * 100, 2)];
                }
            }

            usort($results, fn ($a, $b) => $b['score'] <=> $a['score']);
            return $results;
        });
    }

    private function preprocess(string $text): array
    {
        $text = preg_replace('/[^a-z0-9\s]/', ' ', mb_strtolower($text));
        $words = preg_split('/\s+/', trim($text), -1, PREG_SPLIT_NO_EMPTY);
        return array_values(array_filter($words, fn ($word) => strlen($word) > 1 && !in_array($word, $this->stopwords, true)));
    }
}