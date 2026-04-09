@extends('layouts.app')

@section('title', 'Katalog Buku - Brun Pedia')

@section('content')
<style>
    .page-katalog-sidebar {
        position: fixed;
        top: 64px;
        left: 0;
        width: 18rem;
        height: calc(100vh - 64px);
        overflow-y: auto;
        z-index: 30;
        background: transparent;
    }

    .page-katalog-main {
        margin-left: 0;
    }

    @media (min-width: 1024px) {
        .page-katalog-main {
            margin-left: 18rem;
        }
    }
</style>

<div class="relative">
    @if(auth()->check())
        <aside class="page-katalog-sidebar hidden lg:block">
            @if(auth()->user()->isRegularUser())
                @include('components.sidebar-user-clean')
            @elseif(auth()->user()->isSeller())
                @include('components.sidebar-seller-clean')
            @elseif(auth()->user()->isAdmin())
                @include('components.sidebar-admin-clean')
            @endif
        </aside>
    @endif

    <main class="page-katalog-main">
        <div class="space-y-10">
            <section class="rounded-[2rem] bg-gradient-to-r from-indigo-600 via-purple-600 to-fuchsia-600 p-10 text-white shadow-2xl">
                <h1 class="text-4xl sm:text-5xl font-extrabold mb-3">📚 Katalog Buku</h1>
                <p class="max-w-3xl text-base sm:text-lg text-indigo-100/90">Temukan judul buku terbaik dari berbagai kategori dan penulis ternama. Gunakan fitur pencarian dan kategori untuk menemukan buku yang Anda inginkan.</p>
            </section>

            <section class="rounded-[1.8rem] border border-slate-200 bg-white p-6 shadow-xl">
                <form action="{{ route('katalog.index') }}" method="GET" class="space-y-6">
                    <div class="grid gap-4 md:grid-cols-2">
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">Cari Buku</label>
                            <input
                                type="text"
                                name="search"
                                placeholder="Judul, penulis, atau ISBN"
                                value="{{ request('search') }}"
                                class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-5 py-3 text-sm text-slate-900 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-100"
                            >
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">Kategori</label>
                            <select name="category" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-5 py-3 text-sm text-slate-900 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-100">
                                <option value="">Semua Kategori</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }} ({{ $category->books_count }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                        <div class="flex flex-col sm:flex-row sm:gap-3">
                            <button type="submit" class="inline-flex items-center justify-center rounded-2xl bg-indigo-600 px-8 py-3 text-sm font-semibold text-white shadow-lg shadow-indigo-500/10 transition hover:bg-indigo-700">🔍 Cari</button>
                            <a href="{{ route('katalog.index') }}" class="inline-flex items-center justify-center rounded-2xl bg-slate-100 px-8 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-200">↻ Reset</a>
                        </div>
                        @if(request('search') || request('category'))
                            <div class="text-sm text-slate-500">
                                Filter aktif: <span class="font-semibold text-slate-900">{{ request('search') ? request('search') : '' }}{{ request('search') && request('category') ? ' • ' : '' }}{{ request('category') ? $categories->find(request('category'))?->name ?? 'Tidak diketahui' : '' }}</span>
                            </div>
                        @endif
                    </div>
                </form>
            </section>

            <section class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                @forelse($books as $book)
                    <article class="overflow-hidden rounded-[1.8rem] border border-slate-200 bg-white shadow-lg transition hover:-translate-y-1 hover:shadow-2xl">
                        <div class="overflow-hidden bg-slate-100">
                            @if($book->cover_image && \Storage::disk('public')->exists($book->cover_image))
                                <img src="{{ asset('storage/' . $book->cover_image) }}" alt="{{ $book->title }}" class="h-64 w-full object-cover transition duration-300 hover:scale-105" />
                            @else
                                <div class="flex h-64 items-center justify-center text-slate-500">
                                    <span class="text-5xl">📖</span>
                                </div>
                            @endif
                        </div>
                        <div class="p-5 space-y-4">
                            <div class="space-y-2">
                                <p class="text-xs uppercase tracking-[0.24em] text-indigo-600 font-semibold">{{ $book->category->name }}</p>
                                <h3 class="text-lg font-semibold text-slate-900 line-clamp-2">{{ $book->title }}</h3>
                                <p class="text-sm text-slate-500">{{ $book->author }}</p>
                            </div>
                            <div class="space-y-2">
                                <p class="text-sm text-slate-500">Harga</p>
                                <p class="text-2xl font-extrabold text-indigo-600">Rp {{ number_format($book->price, 0, ',', '.') }}</p>
                            </div>
                            <div class="flex items-center justify-between gap-3">
                                <span class="inline-flex rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">{{ $book->stock > 0 ? $book->stock . ' stok' : 'Habis' }}</span>
                                @if($book->stock > 0)
                                    <form action="{{ route('cart.add', $book->id) }}" method="POST" class="flex-1">
                                        @csrf
                                        <button type="submit" class="w-full rounded-2xl bg-indigo-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-indigo-700">Tambah ke Keranjang</button>
                                    </form>
                                @else
                                    <button disabled class="w-full rounded-2xl bg-slate-200 px-4 py-2 text-sm font-semibold text-slate-500">Habis</button>
                                @endif
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="lg:col-span-4 rounded-[1.8rem] border border-slate-200 bg-white p-10 text-center shadow-lg">
                        <p class="text-4xl mb-4">😔</p>
                        <p class="text-2xl font-semibold text-slate-900 mb-2">Buku tidak ditemukan</p>
                        <p class="text-slate-600 mb-6">Silakan coba ulang pencarian atau pilih kategori lain.</p>
                        <a href="{{ route('katalog.index') }}" class="inline-flex items-center justify-center rounded-2xl bg-indigo-600 px-8 py-3 text-sm font-semibold text-white transition hover:bg-indigo-700">Kembali ke Katalog</a>
                    </div>
                @endforelse
            </section>

            <div class="flex justify-center">
                {{ $books->links() }}
            </div>
        </div>
    </main>
</div>
@endsection

