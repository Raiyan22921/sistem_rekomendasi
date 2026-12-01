<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BukuRuang - Sistem Rekomendasi Buku Gramedia</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="dashboard-shell text-[#d9f2f4] min-h-screen">
<div class="mx-auto max-w-[1600px] lg:p-6"><div class="flex min-h-screen overflow-hidden rounded-[2rem] bg-[#19383f] shadow-2xl">

    <aside class="hidden w-20 shrink-0 flex-col items-center justify-between bg-[#152d33] py-7 lg:flex"><div class="grid h-11 w-11 place-items-center rounded-2xl bg-[#f5cf59] text-xl font-black text-[#19383f]">B</div><div class="flex flex-col gap-8 text-xl text-[#8eb5b8]"><a href="{{ route('buku.index', ['tab' => 'beranda']) }}">⌂</a><a href="{{ route('buku.index', ['tab' => 'katalog']) }}">▦</a><a href="{{ route('buku.index', ['tab' => 'rekomendasi']) }}">♡</a></div><span class="text-xl text-[#8eb5b8]">⚙</span></aside><div class="min-w-0 flex-1">
    <!-- Header & Pencarian Spesifik -->
    <header class="glass-panel border-b border-[#416a70] text-white">
        <div class="max-w-7xl mx-auto px-5 py-5 flex flex-col md:flex-row md:items-center md:justify-between gap-5">
            <div class="flex items-center gap-3">
                <div class="w-11 h-11 rounded-2xl bg-[#f5cf59] text-[#19383f] grid place-items-center text-xl font-black">B</div>
                <div>
                    <h1 class="text-2xl font-black tracking-tight">BukuRuang</h1>
                    <p class="text-[#a5c7ca] text-xs">Sistem Rekomendasi Buku Gramedia</p>
                </div>
            </div>

            <!-- Text box pencarian judul / kode buku -->
            <form action="{{ route('buku.index') }}" method="GET" class="flex w-full md:w-96">
                <input type="hidden" name="tab" value="katalog">
                <input
                    type="text"
                    name="q"
                    value="{{ $search }}"
                    placeholder="Cari judul atau kode buku (misal: GRM-001)..."
                    class="w-full px-4 py-3 rounded-l-xl text-white bg-[#244951] text-sm focus:outline-none ring-1 ring-[#416a70]"
                >
                <button type="submit" class="bg-[#f5cf59] hover:bg-[#ffe27c] text-[#19383f] font-bold px-5 py-3 rounded-r-xl text-sm">
                    Cari
                </button>
            </form>
        </div>

        <!-- Navigasi Tabs -->
        <nav class="mt-5 bg-transparent">
            <div class="mx-auto flex max-w-7xl flex-wrap gap-x-7 px-5 text-sm font-semibold">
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

    <main class="mx-auto max-w-7xl px-5 py-8 sm:px-8">

        <!-- TAB 1: BERANDA / DASHBOARD -->
        @if ($activeTab === 'beranda')
            <section class="glass-panel rounded-3xl border border-[#416a70] p-7 mb-8">
                <h2 class="text-xl font-bold text-[#e8fbfc] mb-2">Selamat Datang di BukuRuang</h2>
                <p class="text-[#b5d1d3] leading-relaxed mb-4">
                    BukuRuang adalah sistem rekomendasi buku berbasis web untuk membantu kamu menemukan koleksi buku Gramedia yang paling sesuai dengan minat, genre, dan kata kunci pilihanmu menggunakan metode <strong>Content-Based Filtering</strong> (pembobotan <strong>TF-IDF</strong> dan perhitungan <strong>Cosine Similarity</strong>).
                </p>
                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('buku.index', ['tab' => 'rekomendasi']) }}" class="bg-[#f5cf59] hover:bg-[#ffe27c] text-[#19383f] px-5 py-3 rounded-xl text-sm font-bold">
                        Mulai Cari Rekomendasi
                    </a>
                    <a href="{{ route('buku.index', ['tab' => 'katalog']) }}" class="bg-[#244951] hover:bg-[#416a70] text-[#d9f2f4] px-5 py-3 rounded-xl text-sm font-bold">
                        Lihat Semua Katalog
                    </a>
                </div>
            </section>

            <!-- Potongan Rekomendasi Otomatis dari Riwayat Pencarian -->
            <section>
                <h3 class="text-lg font-bold text-[#19383f] mb-1">Rekomendasi Berdasarkan Riwayat Pencarianmu</h3>
                <p class="text-sm text-slate-500 mb-4">Diurutkan otomatis dari skor kemiripan tertinggi berdasarkan genre dan kata kunci yang pernah kamu cari.</p>

                @if (count($autoRecommendations) > 0)
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        @foreach (array_slice($autoRecommendations, 0, 3) as $item)
                            <div class="bg-[#244951] p-5 rounded-2xl border border-[#416a70] shadow-sm">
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
                        <h2 class="text-xl font-bold text-[#19383f]">Katalog Buku Gramedia</h2>
                        <p class="text-sm text-slate-500">Menampilkan {{ $catalogBooks->total() }} buku tersedia</p>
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
                        <div class="bg-[#19383f] rounded-2xl border border-[#416a70] p-5 shadow-sm flex flex-col justify-between">
                            <div>
                                <div class="flex justify-between items-center mb-2">
                                    <span class="text-xs font-mono text-slate-500">{{ $book->kode_buku }}</span>
                                    <span class="text-xs font-semibold bg-blue-50 text-blue-700 px-2.5 py-0.5 rounded-full">{{ $book->genre }}</span>
                                </div>
                                <h3 class="font-bold text-lg text-white"><a href="{{ route('buku.show', $book->id) }}" class="hover:text-[#f5cf59]">{{ $book->judul }}</a></h3>
                                <p class="text-sm text-[#9fc0c2] mb-3">Penulis: {{ $book->penulis }}</p>
                                <p class="text-xs text-[#b5d1d3] mb-3">{{ $book->deskripsi }}</p>
                            </div>
                            <div class="pt-3 border-t border-slate-100">
                                <span class="text-xs text-slate-400 block">Subjek:</span>
                                <span class="text-xs text-[#b5d1d3]">{{ $book->subjek }}</span>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-full bg-white p-8 rounded-xl border border-slate-200 text-center text-slate-500">
                            Buku tidak ditemukan untuk kata kunci atau filter tersebut.
                        </div>
                    @endforelse
                </div>
                @if ($catalogBooks->hasPages())
                    <div class="mt-7">{{ $catalogBooks->links() }}</div>
                @endif
            </section>
        @endif

        <!-- TAB 3: REKOMENDASI CONTENT-BASED FILTERING -->
        @if ($activeTab === 'rekomendasi')
            <section class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Form Input Preferensi -->
                <div class="bg-[#19383f] p-6 rounded-2xl border border-[#416a70] shadow-sm h-fit">
                    <h2 class="text-lg font-bold text-slate-900 mb-1">Profil Preferensi Kamu</h2>
                    <p class="text-xs text-slate-500 mb-4">Pilih genre dan masukkan kata kunci untuk menghitung kemiripan buku.</p>

                    <form action="{{ route('buku.rekomendasi') }}" method="POST" class="space-y-4">
                        @csrf
                        <div>
                            <label class="block text-sm font-medium text-[#b5d1d3] mb-2">1. Pilih Genre Diminati</label>
                            <p class="mb-3 text-xs text-[#8eb5b8]">Pilih satu atau beberapa genre.</p>
                            <div class="grid max-h-56 grid-cols-2 gap-2 overflow-y-auto rounded-xl border border-[#416a70] bg-[#19383f] p-3">
                                @foreach ($genres as $genre)
                                    <label class="flex cursor-pointer items-center gap-2 rounded-lg p-2 text-xs text-[#d9f2f4] hover:bg-[#244951]">
                                        <input type="checkbox" name="pref_genre[]" value="{{ $genre }}" {{ in_array($genre, array_map('trim', explode(',', $prefGenre)), true) ? 'checked' : '' }} class="accent-[#f5cf59]">
                                        <span>{{ $genre }}</span>
                                    </label>
                                @endforeach
                            </div>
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
                                <div class="bg-[#19383f] p-5 rounded-2xl border border-[#416a70] shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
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
    </div></div>
</body>
</html>