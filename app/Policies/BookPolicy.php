<?php
namespace App\Policies;

use App\Models\Book;
use App\Models\User;

class BookPolicy
{
    /**
     * Avant tout check : l'admin a tous les droits.
     */
    public function before(User $user, string $ability): bool|null
    {
        if ($user->role === 'admin') {
            return true;
        }
        return null;
    }

    public function update(User $user, Book $book): bool
    {
        // Seul l'admin (géré par before()) peut modifier
        return false;
    }

    public function delete(User $user, Book $book): bool
    {
        // Seul l'admin (géré par before()) peut supprimer
        return false;
    }
}