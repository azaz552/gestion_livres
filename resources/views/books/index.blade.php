<x-layout title="Liste des livres" :with-sidebar="false">
    <section class="mb-5 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <div class="flex flex-wrap items-center gap-2">
                <p class="text-sm font-black uppercase tracking-wide text-slate-800">Bibliotheque</p>
                <span class="text-xs font-semibold text-teal-600">(view all)</span>
            </div>
            <h1 class="mt-1 text-2xl font-black text-slate-950 sm:text-3xl">Liste des livres</h1>
            <p class="mt-1 max-w-2xl text-sm leading-6 text-slate-500">
                Consultez les ouvrages, leurs informations principales et les actions disponibles.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-3">
            <details class="relative">
                <summary class="inline-flex cursor-pointer items-center rounded-sm bg-[#ff6b4a] px-4 py-2.5 text-sm font-bold text-white shadow-sm transition hover:bg-[#ff4f2f]">
                    Nouveau livre
                </summary>

                <form action="{{ route('books.store') }}" method="POST" enctype="multipart/form-data" class="absolute right-0 z-10 mt-3 grid w-[min(92vw,28rem)] gap-3 rounded-md border border-slate-200 bg-white p-4 shadow-2xl">
                    @csrf
                    <input type="hidden" name="action" value="store">

                    <input name="title" value="{{ old('title') }}" placeholder="Titre du livre" class="rounded-sm border border-slate-300 bg-white px-3 py-2 text-sm outline-none transition focus:border-[#ff6b4a] focus:ring-2 focus:ring-orange-100">
                    <input name="isbn" value="{{ old('isbn') }}" placeholder="ISBN" class="rounded-sm border border-slate-300 bg-white px-3 py-2 text-sm outline-none transition focus:border-[#ff6b4a] focus:ring-2 focus:ring-orange-100">
                    <select name="authors[]" multiple class="min-h-28 rounded-sm border border-slate-300 bg-white px-3 py-2 text-sm outline-none transition focus:border-[#ff6b4a] focus:ring-2 focus:ring-orange-100">
                        @foreach($authors as $author)
                            <option value="{{ $author->id }}" @selected(in_array($author->id, old('authors', [])))>
                                {{ $author->name }}
                            </option>
                        @endforeach
                    </select>
                    <input name="image" type="file" accept="image/*" class="rounded-sm border border-slate-300 bg-white px-3 py-2 text-sm outline-none transition file:mr-3 file:rounded-sm file:border-0 file:bg-slate-100 file:px-3 file:py-1.5 file:text-sm file:font-semibold file:text-slate-700 hover:file:bg-slate-200 focus:border-[#ff6b4a] focus:ring-2 focus:ring-orange-100">
                    <input name="published_at" type="date" value="{{ old('published_at') }}" class="rounded-sm border border-slate-300 bg-white px-3 py-2 text-sm outline-none transition focus:border-[#ff6b4a] focus:ring-2 focus:ring-orange-100">
                    <input name="pages" type="number" min="1" value="{{ old('pages') }}" placeholder="Nombre de pages" class="rounded-sm border border-slate-300 bg-white px-3 py-2 text-sm outline-none transition focus:border-[#ff6b4a] focus:ring-2 focus:ring-orange-100">
                    <textarea name="description" rows="3" placeholder="Description" class="rounded-sm border border-slate-300 bg-white px-3 py-2 text-sm outline-none transition focus:border-[#ff6b4a] focus:ring-2 focus:ring-orange-100">{{ old('description') }}</textarea>

                    <button class="rounded-sm bg-teal-600 px-3 py-2 text-sm font-bold text-white transition hover:bg-teal-700">
                        Enregistrer le livre
                    </button>
                </form>
            </details>

            <div class="rounded-sm border border-slate-200 bg-white px-4 py-2.5 shadow-sm">
                <p class="text-xs font-medium uppercase tracking-wide text-slate-500">Total affiche</p>
                <p class="mt-1 text-2xl font-bold text-slate-950">{{ $books->count() }}</p>
            </div>
        </div>
    </section>

    <x-alert />

    <div class="grid gap-x-5 gap-y-8 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5">
        @foreach($books as $book)
            <x-card-book :book="$book" :authors="$authors" />
        @endforeach
    </div>

</x-layout>
