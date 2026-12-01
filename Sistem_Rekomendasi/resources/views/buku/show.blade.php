<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $book->judul }} — BukuRuang</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="dashboard-shell min-h-screen text-[#d9f2f4]">
<main class="mx-auto max-w-5xl px-5 py-8 sm:px-8">
    <a href="{{ route('buku.index', ['tab' => 'katalog']) }}" class="text-sm font-semibold text-[#19383f]">← Kembali ke katalog</a>
    <section class="mt-5 grid gap-7 rounded-3xl bg-[#19383f] p-6 shadow-2xl sm:p-9 lg:grid-cols-[220px_1fr]">
        <div class="book-cover grid min-h-72 place-items-center rounded-2xl text-7xl font-black text-[#f5cf59]">
            {{ substr($book->judul, 0, 1) }}
        </div>
        <div>
            <span class="rounded-full bg-[#f5cf59] px-3 py-1 text-xs font-bold text-[#19383f]">{{ $book->genre }}</span>
            <h1 class="mt-4 text-3xl font-black text-white">{{ $book->judul }}</h1>
            <p class="mt-2 text-[#9fc0c2]">{{ $book->penulis }} · {{ $book->kode_buku }}</p>
            <p class="mt-6 leading-7 text-[#b5d1d3]">{{ $book->deskripsi }}</p>
            <div class="mt-7 grid grid-cols-2 gap-3 sm:grid-cols-4">
                <div class="rounded-xl bg-[#244951] p-3"><span class="block text-xs text-[#8eb5b8]">Penerbit</span><strong>{{ $book->penerbit ?: 'Gramedia' }}</strong></div>
                <div class="rounded-xl bg-[#244951] p-3"><span class="block text-xs text-[#8eb5b8]">Terbit</span><strong>{{ $book->tahun_terbit ?: '-' }}</strong></div>
                <div class="rounded-xl bg-[#244951] p-3"><span class="block text-xs text-[#8eb5b8]">Halaman</span><strong>{{ $book->jumlah_halaman ?: '-' }}</strong></div>
                <div class="rounded-xl bg-[#244951] p-3"><span class="block text-xs text-[#8eb5b8]">Rating</span><strong>{{ $book->rating ?: '-' }}</strong></div>
            </div>
            <p class="mt-6 text-sm text-[#9fc0c2]"><strong class="text-white">Subjek:</strong> {{ $book->subjek }}</p>
        </div>
    </section>
    <section class="mt-10">
        <h2 class="text-2xl font-bold text-[#19383f]">Buku serupa</h2>
        <div class="mt-4 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @forelse ($similarBooks as $item)
                <a href="{{ route('buku.show', $item['book']) }}" class="rounded-2xl bg-[#19383f] p-4 text-white ring-1 ring-[#416a70]">
                    <div class="book-cover grid place-items-center rounded-xl text-3xl font-black text-[#f5cf59]">{{ substr(data_get($item, 'book.judul'), 0, 1) }}</div>
                    <h3 class="mt-3 font-bold">{{ data_get($item, 'book.judul') }}</h3>
                    <p class="mt-1 text-xs text-[#9fc0c2]">Kemiripan {{ $item['percentage'] }}%</p>
                </a>
            @empty
                <p class="text-sm text-[#19383f]">Belum ada buku serupa.</p>
            @endforelse
        </div>
    </section>
</main>
</body>
</html>
