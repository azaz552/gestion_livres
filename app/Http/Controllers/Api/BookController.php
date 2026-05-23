<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Author;
use App\Models\Book;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

class BookController extends Controller
{
    // GET /api/books
    public function index(): JsonResponse
    {
        $books   = Book::with('authors')->latest()->get();
        $authors = Author::orderBy('name')->get();

        return response()->json([
            'data' => [
                'books'   => $books,
                'authors' => $authors,
            ],
        ]);
    }

    // GET /api/books/{book}
    public function show(Book $book): JsonResponse
    {
        $book->load('authors');

        return response()->json(['data' => $book]);
    }
 
    
    // POST /api/books
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title'        => 'required|string|max:255',
            'description'  => 'nullable|string',
            'image'        => 'nullable|image|max:2048',
            'isbn'         => 'required|string|unique:books,isbn',
            'published_at' => 'nullable|date',
            'pages'        => 'nullable|integer|min:1',
            'authors'      => 'nullable|array',
            'authors.*'    => 'exists:authors,id',
        ]);

        $authorIds = $validated['authors'] ?? [];
        unset($validated['authors']);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('books', 'public');
        }

        $book = Book::create($validated);
        $book->authors()->sync($this->authorSyncData($authorIds));
        $book->load('authors');

        return response()->json([
            'message' => 'Livre créé avec succès.',
            'data'    => $book,
        ], 201);
    }

    // PATCH /api/books/{book}
    public function update(Request $request, Book $book): JsonResponse
    {
        Gate::authorize('update', $book);

        $validated = $request->validate([
            'title'        => 'required|string|max:255',
            'description'  => 'nullable|string',
            'image'        => 'nullable|image|max:2048',
            'isbn'         => 'required|string|unique:books,isbn,' . $book->id,
            'published_at' => 'nullable|date',
            'pages'        => 'nullable|integer|min:1',
            'authors'      => 'nullable|array',
            'authors.*'    => 'exists:authors,id',
        ]);

        $authorIds = $validated['authors'] ?? [];
        unset($validated['authors']);

        if ($request->hasFile('image')) {
            if ($book->image) {
                Storage::disk('public')->delete($book->image);
            }
            $validated['image'] = $request->file('image')->store('books', 'public');
        }

        $book->update($validated);
        $book->authors()->sync($this->authorSyncData($authorIds));
        $book->load('authors');

        return response()->json([
            'message' => 'Livre modifié avec succès.',
            'data'    => $book,
        ]);
    }

    // DELETE /api/books/{book}
    public function destroy(Book $book): JsonResponse
    {
        Gate::authorize('delete', $book);

        if ($book->image) {
            Storage::disk('public')->delete($book->image);
        }

        $book->delete();

        return response()->json([
            'message' => 'Livre supprimé avec succès.',
        ]);
    }

    private function authorSyncData(array $authorIds): array
    {
        return collect($authorIds)
            ->mapWithKeys(fn ($authorId) => [$authorId => ['contribution_role' => 'writer']])
            ->all();
    }
}