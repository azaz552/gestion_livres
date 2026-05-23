@php
    $publishedAt = $book->published_at ? \Illuminate\Support\Carbon::parse($book->published_at) : null;
@endphp

<x-layout title="Detail du livre" :with-sidebar="false">
    <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
        <a href="{{ route('books.index') }}" class="inline-flex items-center rounded-md border border-slate-300 bg-white px-3 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-100">
            Retour aux livres
        </a>
    </div>

    <article class="overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm">
        <div class="grid gap-0 lg:grid-cols-[minmax(0,24rem)_1fr]">
            @if($book->image)
                <img src="{{ asset('storage/' . $book->image) }}" alt="Couverture de {{ $book->title }}" class="h-80 w-full object-cover lg:h-full">
            @else
                <div class="flex h-80 w-full items-center justify-center bg-slate-100 text-sm font-semibold text-slate-400 lg:h-full">
                    Aucune image
                </div>
            @endif

            <div class="p-6 sm:p-8">
                <p class="text-sm font-semibold uppercase tracking-wide text-emerald-700">Livre</p>
                <h1 class="mt-2 text-3xl font-bold leading-tight text-slate-950">{{ $book->title }}</h1>

                <dl class="mt-6 grid gap-4 border-y border-slate-100 py-6 text-sm sm:grid-cols-2">
                    <div>
                        <dt class="font-medium text-slate-500">ISBN</dt>
                        <dd class="mt-1 font-semibold text-slate-900">{{ $book->isbn }}</dd>
                    </div>
                    <div>
                        <dt class="font-medium text-slate-500">Publication</dt>
                        <dd class="mt-1 font-semibold text-slate-900">{{ $publishedAt?->format('d/m/Y') ?? 'Inconnu' }}</dd>
                    </div>
                    <div>
                        <dt class="font-medium text-slate-500">Pages</dt>
                        <dd class="mt-1 font-semibold text-slate-900">{{ $book->pages ?? 'N/A' }}</dd>
                    </div>
                    <div>
                        <dt class="font-medium text-slate-500">Auteur(s)</dt>
                        <dd class="mt-1 font-semibold text-slate-900">
                            {{ $book->authors->isNotEmpty() ? $book->authors->pluck('name')->join(', ') : 'Aucun auteur' }}
                        </dd>
                    </div>
                </dl>

                <div class="mt-6">
                    <h2 class="text-lg font-bold text-slate-950">Description</h2>
                    <p class="mt-3 text-sm leading-7 text-slate-600">
                        {{ $book->description ?: 'Aucune description.' }}
                    </p>
                </div>
            </div>
        </div>
    </article>
</x-layout>
