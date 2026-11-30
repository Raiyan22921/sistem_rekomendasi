<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\SearchHistory;
use App\Services\ContentBasedRecommender;
use Illuminate\Http\Request;

class BukuController extends Controller
{
    public function index(Request $request, ContentBasedRecommender $recommender)
    {
        $sessionId = $request->session()->getId();
        $activeTab = $request->query('tab', 'beranda');
        $search = $request->query('q');
        $selectedGenre = $request->query('genre');

        // Simpan riwayat jika user melakukan pencarian atau filter genre di katalog
        if ($search || $selectedGenre) {
            SearchHistory::create([
                'session_id' => $sessionId,
                'genre' => $selectedGenre,
                'kata_kunci' => $search,
            ]);
            $activeTab = 'katalog';
        }

        // Query Katalog dengan Pencarian (judul / kode buku) dan Filter Genre
        $catalogQuery = Book::query();

        if ($search) {
            $catalogQuery->where(function ($query) use ($search) {
                $query->where('judul', 'like', "%{$search}%")
                      ->orWhere('kode_buku', 'like', "%{$search}%");
            });
        }

        if ($selectedGenre) {
            $catalogQuery->where('genre', $selectedGenre);
        }

        $catalogBooks = $catalogQuery->orderBy('kode_buku')->get();
        $genres = Book::select('genre')->distinct()->pluck('genre');
        $allBooks = Book::all();

        // Bentuk profil otomatis dari 5 riwayat pencarian terakhir user
        $histories = SearchHistory::where('session_id', $sessionId)
            ->latest()
            ->take(5)
            ->get();

        $historyProfile = $histories->map(fn ($item) => trim("{$item->genre} {$item->kata_kunci}"))
            ->implode(' ');

        $autoRecommendations = $historyProfile
            ? $recommender->recommend($allBooks, $historyProfile)
            : [];

        return view('buku.index', [
            'activeTab' => $activeTab,
            'catalogBooks' => $catalogBooks,
            'genres' => $genres,
            'search' => $search,
            'selectedGenre' => $selectedGenre,
            'autoRecommendations' => $autoRecommendations,
            'manualRecommendations' => session('manualRecommendations', []),
            'prefGenre' => session('prefGenre', ''),
            'kataKunci' => session('kataKunci', ''),
        ]);
    }

    public function rekomendasi(Request $request, ContentBasedRecommender $recommender)
    {
        $request->validate([
            'pref_genre' => 'nullable|string',
            'kata_kunci' => 'nullable|string',
        ]);

        $sessionId = $request->session()->getId();
        $prefGenre = $request->input('pref_genre', '');
        $kataKunci = $request->input('kata_kunci', '');

        // Simpan preferensi ke riwayat pencarian
        if ($prefGenre || $kataKunci) {
            SearchHistory::create([
                'session_id' => $sessionId,
                'genre' => $prefGenre,
                'kata_kunci' => $kataKunci,
            ]);
        }

        // Gabungkan pilihan genre + kata kunci tambahan menjadi profil preferensi
        $userProfileText = trim("{$prefGenre} {$kataKunci}");
        $allBooks = Book::all();
        $results = $recommender->recommend($allBooks, $userProfileText);

        return redirect()
            ->route('buku.index', ['tab' => 'rekomendasi'])
            ->with([
                'manualRecommendations' => $results,
                'prefGenre' => $prefGenre,
                'kataKunci' => $kataKunci,
            ]);
    }
}