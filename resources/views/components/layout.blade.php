<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-white text-slate-900 antialiased">
    <div class="min-h-screen">
        <header class="border-b border-slate-200 bg-white">
            <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-2.5 sm:px-6 lg:px-8">
                <a href="{{ route('books.index') }}" class="flex items-center gap-3">
                    <span class="flex h-9 w-9 items-center justify-center rounded-md bg-[#ff6b4a] text-lg font-bold text-white shadow-sm">B</span>
                    <span>
                        <span class="block text-xs font-bold uppercase tracking-wide text-[#ff6b4a]">Gestion Books</span>
                        <span class="block text-base font-bold leading-tight text-slate-900">{{ $title }}</span>
                    </span>
                </a>

                <nav class="hidden items-center gap-4 sm:flex">
                    <a href="{{ route('books.index') }}" class="text-sm font-semibold text-slate-700 underline-offset-4 transition hover:text-[#ff6b4a] hover:underline">
                        Livres
                    </a>
                </nav>
            </div>

            <div class="bg-gradient-to-r from-[#ff7043] to-[#ff4f8b]">
                <div class="mx-auto flex max-w-7xl items-center gap-3 px-4 py-3 sm:px-6 lg:px-8">
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-md bg-white/95 text-sm font-black text-[#ff6b4a] shadow-sm">M</span>
                    <button class="hidden rounded px-2 py-1 text-xs font-bold uppercase text-white/95 transition hover:bg-white/10 sm:inline-flex">
                        Discover
                    </button>
                    <div class="flex min-w-0 flex-1 items-center">
                        <input type="search" placeholder="Search by title, author or keyword" class="h-9 w-full max-w-md rounded-l-sm border-0 bg-white px-3 text-xs text-slate-700 outline-none ring-1 ring-white/40 placeholder:text-slate-400">
                        <button class="h-9 rounded-r-sm bg-teal-600 px-3 text-xs font-bold text-white transition hover:bg-teal-700">
                            Search
                        </button>
                    </div>
                    <span class="hidden text-xs font-bold text-white sm:inline">My Profile</span>
                </div>
            </div>
        </header>

        <main class="mx-auto w-full max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
            {{ $slot }}
        </main>
    </div>
</body>
</html>
