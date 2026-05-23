@php
    $publishedAt = $book->published_at ? \Illuminate\Support\Carbon::parse($book->published_at) : null;
@endphp

<article class="group flex h-full flex-col bg-white transition duration-300 ease-out hover:-translate-y-1">
    @if($book->image)
        <div class="mx-auto aspect-[3/4] w-full max-w-44 overflow-hidden rounded-sm bg-slate-100 shadow-[0_10px_22px_rgba(15,23,42,0.22)] ring-1 ring-slate-200 transition duration-300 group-hover:shadow-[0_18px_30px_rgba(15,23,42,0.28)]">
            <img src="{{ asset('storage/' . $book->image) }}" alt="Couverture de {{ $book->title }}" class="h-full w-full object-cover transition duration-500 ease-out group-hover:scale-105">
        </div>
    @else
        <div class="mx-auto flex aspect-[3/4] w-full max-w-44 items-center justify-center rounded-sm bg-gradient-to-br from-slate-100 to-orange-50 text-center text-xs font-bold text-slate-400 shadow-[0_10px_22px_rgba(15,23,42,0.16)] ring-1 ring-slate-200 transition duration-300 group-hover:text-[#ff6b4a]">
            Aucune image
        </div>
    @endif

    <div class="flex flex-1 flex-col pt-3">
        <div class="flex items-start justify-between gap-2">
            <h2 class="line-clamp-2 min-h-10 text-sm font-bold leading-5 text-slate-900 transition duration-300 group-hover:text-[#ff6b4a]">{{ $book->title }}</h2>
            <span class="shrink-0 rounded-sm bg-orange-50 px-2 py-1 text-[11px] font-bold leading-4 text-[#ff6b4a] ring-1 ring-orange-100">
                {{ $book->pages ?? 'N/A' }}p
            </span>
        </div>

        <dl class="mt-2 grid gap-1.5 border-y border-slate-100 py-2 text-xs">
            <div class="flex items-center justify-between gap-3">
                <dt class="font-semibold text-slate-400">ISBN</dt>
                <dd class="truncate text-right font-semibold text-slate-700">{{ $book->isbn }}</dd>
            </div>
            <div class="flex items-center justify-between gap-3">
                <dt class="font-semibold text-slate-400">Publication</dt>
                <dd class="text-right font-semibold text-slate-700">{{ $publishedAt?->format('d/m/Y') ?? 'Inconnu' }}</dd>
            </div>
        </dl>

        <p class="mt-2 flex-1 text-xs leading-5 text-slate-500">
            {{ Str::limit($book->description, 75) }}
        </p>

        @if($book->authors->isNotEmpty())
            <p class="mt-2 rounded-sm bg-slate-50 px-2 py-1.5 text-xs text-slate-600 ring-1 ring-slate-100">
                <span class="font-bold text-slate-800">Auteur(s) :</span>
                {{ Str::limit($book->authors->pluck('name')->join(', '), 42) }}
            </p>
        @endif

        <div class="mt-3 flex flex-wrap items-center gap-1.5">
            <a href="{{ route('books.show', $book) }}" class="inline-flex items-center rounded-sm bg-slate-900 px-2.5 py-1.5 text-xs font-bold text-white shadow-sm transition duration-200 hover:-translate-y-0.5 hover:bg-slate-700">
                Voir detail
            </a>

            <details class="w-full sm:w-auto">
                <summary class="inline-flex cursor-pointer items-center rounded-sm bg-[#ff9f1c] px-2.5 py-1.5 text-xs font-bold text-white shadow-sm transition duration-200 hover:-translate-y-0.5 hover:bg-[#f08b00]">
                    Modifier
                </summary>

                <form action="{{ route('books.update', $book) }}" method="POST" enctype="multipart/form-data" class="relative z-10 mt-3 grid gap-3 rounded-md border border-slate-200 bg-white p-4 shadow-2xl sm:w-96">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="action" value="update">

                    <input name="title" value="{{ old('title', $book->title) }}" class="rounded-sm border border-slate-300 bg-white px-3 py-2 text-sm outline-none transition focus:border-[#ff6b4a] focus:ring-2 focus:ring-orange-100">
                    <input name="isbn" value="{{ old('isbn', $book->isbn) }}" class="rounded-sm border border-slate-300 bg-white px-3 py-2 text-sm outline-none transition focus:border-[#ff6b4a] focus:ring-2 focus:ring-orange-100">
                    <select name="authors[]" multiple class="min-h-28 rounded-sm border border-slate-300 bg-white px-3 py-2 text-sm outline-none transition focus:border-[#ff6b4a] focus:ring-2 focus:ring-orange-100">
                        @foreach($authors as $author)
                            <option value="{{ $author->id }}" @selected(in_array($author->id, old('authors', $book->authors->pluck('id')->all())))>
                                {{ $author->name }}
                            </option>
                        @endforeach
                    </select>
                    <input name="image" type="file" accept="image/*" class="rounded-sm border border-slate-300 bg-white px-3 py-2 text-sm outline-none transition file:mr-3 file:rounded-sm file:border-0 file:bg-slate-100 file:px-3 file:py-1.5 file:text-sm file:font-semibold file:text-slate-700 hover:file:bg-slate-200 focus:border-[#ff6b4a] focus:ring-2 focus:ring-orange-100">
                    <input name="published_at" type="date" value="{{ old('published_at', $publishedAt?->format('Y-m-d')) }}" class="rounded-sm border border-slate-300 bg-white px-3 py-2 text-sm outline-none transition focus:border-[#ff6b4a] focus:ring-2 focus:ring-orange-100">
                    <input name="pages" type="number" min="1" value="{{ old('pages', $book->pages) }}" class="rounded-sm border border-slate-300 bg-white px-3 py-2 text-sm outline-none transition focus:border-[#ff6b4a] focus:ring-2 focus:ring-orange-100">
                    <textarea name="description" rows="3" class="rounded-sm border border-slate-300 bg-white px-3 py-2 text-sm outline-none transition focus:border-[#ff6b4a] focus:ring-2 focus:ring-orange-100">{{ old('description', $book->description) }}</textarea>

                    <button class="rounded-sm bg-teal-600 px-3 py-2 text-sm font-bold text-white transition hover:bg-teal-700">
                        Enregistrer
                    </button>
                </form>
            </details>

            <form action="{{ route('books.destroy', $book) }}" method="POST">
                @csrf
                @method('DELETE')
                <input type="hidden" name="action" value="delete">
                <button class="rounded-sm bg-red-600 px-2.5 py-1.5 text-xs font-bold text-white shadow-sm transition duration-200 hover:-translate-y-0.5 hover:bg-red-700"
                        onclick="return confirm('Supprimer ce livre ?')">
                    Supprimer
                </button>
            </form>
        </div>
    </div>
</article>
