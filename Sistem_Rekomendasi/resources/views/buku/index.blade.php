<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BukuRuang - Sistem Rekomendasi Buku Gramedia</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen">

    <!-- Header & Pencarian Spesifik -->
    <header class="bg-blue-700 text-white shadow">
        <div class="max-w-6xl mx-auto px-4 py-4 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold tracking-tight">BukuRuang</h1>
                <p class="text-blue-100 text-sm">Sistem Rekomendasi Buku Gramedia</p>
            </div>

            <!-- Text box pencarian judul / kode buku -->
            <form action="{{ route('buku.index') }}" method="GET" class="flex w-full md:w-96">
                <input type="hidden" name="tab" value="katalog">
                <input
                    type="text"
                    name="q"
                    value="{{ $search }}"
                    placeholder="Cari judul atau kode buku (misal: GRM-001)..."
                    class="w-full px-3 py-2 rounded-l-lg text-slate-900 bg-white text-sm focus:outline-none"
                >
                <button type="submit" class="bg-amber-400 hover:bg-amber-500 text-slate-900 font-semibold px-4 py-2 rounded-r-lg text-sm">
                    Cari
                </button>
            </form>
        </div>

        <!-- Navigasi Tabs -->
        <nav class="bg-blue-800">
            <div class="max-w-6xl mx-auto px-4 flex space-x-6 text-sm font-medium">
                <a href="{{ route('buku.index', ['tab' => 'beranda']) }}"
                   class="py-3 border-b-2 {{ $activeTab === 'beranda' ? 'border-amber-400 text-white' : 'border-transparent text-blue-200 hover:text-white' }}">
                    Beranda
                </a>
                <a href="{{ route('buku.index', ['tab' => 'katalog']) }}"
                   class="py-3 border-b-2 {{ $activeTab === 'katalog' ? 'border-amber-400 text-white' : 'border-transparent text-blue-200 hover:text-white' }}">
                    Katalog Buku
                </a>
                <a href="{{ route('buku.index', ['tab' => 'rekomendasi']) }}"
                   class="py-3 border-b-2 {{ $activeTab === 'rekomendasi' ? 'border-amber-400 text-white' : 'border-transparent text-blue-200 hover:text-white' }}">
                    Rekomendasi Buku
                </a>
            </div>
        </nav>
    </header>

    <main class="max-w-6xl mx-auto px-4 py-8">

        <!-- TAB 1: BERANDA / DASHBOARD -->
        @if ($activeTab === 'beranda')
            <section class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 mb-8">
                <h2 class="text-xl font-bold text-slate-900 mb-2">Selamat Datang di BukuRuang</h2>
                <p class="text-slate-600 leading-relaxed mb-4">
                    BukuRuang adalah sistem rekomendasi buku berbasis web untuk membantu kamu menemukan koleksi buku Gramedia yang paling sesuai dengan minat, genre, dan kata kunci pilihanmu menggunakan metode <strong>Content-Based Filtering</strong> (pembobotan <strong>TF-IDF</strong> dan perhitungan <strong>Cosine Similarity</strong>).
                </p>
                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('buku.index', ['tab' => 'rekomendasi']) }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-medium">
                        Mulai Cari Rekomendasi
                    </a>
                    <a href="{{ route('buku.index', ['tab' => 'katalog']) }}" class="bg-slate-100 hover:bg-slate-200 text-slate-800 px-4 py-2 rounded-lg text-sm font-medium">
                        Lihat Semua Katalog
                    </a>
                </div>
            </section>

            <!-- Potongan Rekomendasi Otomatis dari Riwayat Pencarian -->
            <section>
                <h3 class="text-lg font-bold text-slate-900 mb-1">Rekomendasi Berdasarkan Riwayat Pencarianmu</h3>
                <p class="text-sm text-slate-500 mb-4">Diurutkan otomatis dari skor kemiripan tertinggi berdasarkan genre dan kata kunci yang pernah kamu cari.</p>

                @if (count($autoRecommendations) > 0)
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        @foreach (array_slice($autoRecommendations, 0, 3) as $item)
                            <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
                                <div class="flex justify-between items-start mb-2">
                                    <span class="text-xs font-semibold bg-blue-100 text-blue-700 px-2.5 py-0.5 rounded">{{ data_get($item, 'book.genre') }}</span>
                                    <span class="text-xs font-bold bg-emerald-100 text-emerald-700 px-2.5 py-0.5 rounded">Kemiripan {{ $item['percentage'] }}%</span>
                                </div>
                                <h4 class="font-bold text-slate-900">{{ data_get($item, 'book.judul') }}</h4>
                                <p class="text-xs text-slate-500 mb-2">{{ data_get($item, 'book.penulis') }} • {{ data_get($item, 'book.kode_buku') }}</p>
                                <p class="text-xs text-slate-600">{{ data_get($item, 'book.subjek') }}</p>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="bg-white p-6 rounded-xl border border-dashed border-slate-300 text-center text-sm text-slate-500">
                        Belum ada riwayat pencarian. Coba cari buku di tab <strong>Katalog</strong> atau isi preferensi di tab <strong>Rekomendasi Buku</strong>.
                    </div>
                @endif
            </section>
        @endif

        <!-- TAB 2: KATALOG & FILTER GENRE -->
        @if ($activeTab === 'katalog')
            <section>
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
                    <div>
                        <h2 class="text-xl font-bold text-slate-900">Katalog Buku Gramedia</h2>
                        <p class="text-sm text-slate-500">Menampilkan {{ $catalogBooks->count() }} buku tersedia</p>
                    </div>

                    <!-- Filter Genre -->
                    <form action="{{ route('buku.index') }}" method="GET" class="flex items-center gap-2">
                        <input type="hidden" name="tab" value="katalog">
                        @if ($search)
                            <input type="hidden" name="q" value="{{ $search }}">
                        @endif
                        <label for="genre" class="text-sm font-medium text-slate-700">Filter Genre:</label>
                        <select name="genre" id="genre" onchange="this.form.submit()" class="bg-white border border-slate-300 rounded-lg px-3 py-2 text-sm">
                            <option value="">Semua Genre</option>
                            @foreach ($genres as $genre)
                                <option value="{{ $genre }}" {{ $selectedGenre === $genre ? 'selected' : '' }}>
                                    {{ $genre }}
                                </option>
                            @endforeach
                        </select>
                        @if ($search || $selectedGenre)
                            <a href="{{ route('buku.index', ['tab' => 'katalog']) }}" class="text-xs text-red-600 hover:underline ml-2">Reset</a>
                        @endif
                    </form>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                    @forelse ($catalogBooks as $book)
                        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm flex flex-col justify-between">
                            <div>
                                <div class="flex justify-between items-center mb-2">
                                    <span class="text-xs font-mono text-slate-500">{{ $book->kode_buku }}</span>
                                    <span class="text-xs font-semibold bg-blue-50 text-blue-700 px-2.5 py-0.5 rounded-full">{{ $book->genre }}</span>
                                </div>
                                <h3 class="font-bold text-lg text-slate-900">{{ $book->judul }}</h3>
                                <p class="text-sm text-slate-600 mb-3">Penulis: {{ $book->penulis }}</p>
                                <p class="text-xs text-slate-500 mb-3">{{ $book->deskripsi }}</p>
                            </div>
                            <div class="pt-3 border-t border-slate-100">
                                <span class="text-xs text-slate-400 block">Subjek:</span>
                                <span class="text-xs text-slate-700">{{ $book->subjek }}</span>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-full bg-white p-8 rounded-xl border border-slate-200 text-center text-slate-500">
                            Buku tidak ditemukan untuk kata kunci atau filter tersebut.
                        </div>
                    @endforelse
                </div>
            </section>
        @endif

        <!-- TAB 3: REKOMENDASI CONTENT-BASED FILTERING -->
        @if ($activeTab === 'rekomendasi')
            <section class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Form Input Preferensi -->
                <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm h-fit">
                    <h2 class="text-lg font-bold text-slate-900 mb-1">Profil Preferensi Kamu</h2>
                    <p class="text-xs text-slate-500 mb-4">Pilih genre dan masukkan kata kunci untuk menghitung kemiripan buku.</p>

                    <form action="{{ route('buku.rekomendasi') }}" method="POST" class="space-y-4">
                        @csrf
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">1. Pilih Genre Diminati</label>
                            <select name="pref_genre" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
                                <option value="">-- Pilih Genre (Opsional) --</option>
                                @foreach ($genres as $genre)
                                    <option value="{{ $genre }}" {{ $prefGenre === $genre ? 'selected' : '' }}>
                                        {{ $genre }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">2. Kata Kunci Tambahan</label>
                            <textarea
                                name="kata_kunci"
                                rows="3"
                                placeholder="Contoh: Dunia sihir, persahabatan, petualangan"
                                class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm"
                            >{{ $kataKunci }}</textarea>
                        </div>

                        <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2.5 rounded-lg text-sm">
                            Hitung Rekomendasi
                        </button>
                    </form>
                </div>

                <!-- Hasil Perhitungan TF-IDF & Cosine Similarity -->
                <div class="lg:col-span-2">
                    <h2 class="text-lg font-bold text-slate-900 mb-1">Hasil Rekomendasi Buku</h2>
                    <p class="text-xs text-slate-500 mb-4">Diurutkan berdasarkan skor Cosine Similarity tertinggi terhadap preferensi kamu.</p>

                    @if (count($manualRecommendations) > 0)
                        <div class="space-y-4">
                            @foreach ($manualRecommendations as $index => $item)
                                <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                                    <div>
                                        <div class="flex items-center gap-2 mb-1">
                                            <span class="text-xs font-bold bg-slate-800 text-white px-2 py-0.5 rounded">#{{ $index + 1 }}</span>
                                            <span class="text-xs font-semibold bg-blue-50 text-blue-700 px-2.5 py-0.5 rounded">{{ data_get($item, 'book.genre') }}</span>
                                            <span class="text-xs text-slate-400">{{ data_get($item, 'book.kode_buku') }}</span>
                                        </div>
                                        <h3 class="font-bold text-slate-900 text-base">{{ data_get($item, 'book.judul') }}</h3>
                                        <p class="text-xs text-slate-600 mb-1">Penulis: {{ data_get($item, 'book.penulis') }}</p>
                                        <p class="text-xs text-slate-500">Subjek: {{ data_get($item, 'book.subjek') }}</p>
                                    </div>

                                    <div class="text-left sm:text-right shrink-0 bg-emerald-50 border border-emerald-200 px-4 py-2 rounded-lg">
                                        <span class="block text-xs text-emerald-700">Cosine Similarity</span>
                                        <span class="text-lg font-bold text-emerald-800">{{ $item['percentage'] }}%</span>
                                        <span class="block text-[11px] text-emerald-600">({{ number_format($item['score'], 4) }})</span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="bg-white p-8 rounded-xl border border-dashed border-slate-300 text-center text-sm text-slate-500">
                            Pilih genre atau masukkan kata kunci di sebelah kiri, lalu klik <strong>Hitung Rekomendasi</strong> untuk melihat hasil urutan kemiripannya.
                        </div>
                    @endif
                </div>
            </section>
        @endif

    </main>
</body>
</html>