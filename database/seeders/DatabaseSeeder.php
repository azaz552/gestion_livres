<?php
// database/seeders/DatabaseSeeder.php

namespace Database\Seeders;

use App\Models\Author;
use App\Models\Book;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Créer un admin
        User::factory()->create([
            'name'     => 'Admin User',
            'email'    => 'admin2@example.com',
            'password' => bcrypt('password'),
            'role'     => 'admin',   // colonne à ajouter dans users si besoin
        ]);

        // Créer un utilisateur normal
        User::factory()->create([
            'name'     => 'Regular User',
            'email'    => 'user@example.com',
            'password' => bcrypt('password'),
            'role'     => 'user',
        ]);

        // Créer 10 auteurs
        $authors = Author::factory(10)->create();

        // Créer 20 livres et les associer à des auteurs aléatoires
        $books = Book::factory(20)->create();

        $roles = ['writer', 'editor', 'translator', 'illustrator'];

        $books->each(function ($book) use ($authors, $roles) {
            // Chaque livre a entre 1 et 3 auteurs
            $randomAuthors = $authors->random(rand(1, 3));
            foreach ($randomAuthors as $author) {
                $book->authors()->attach($author->id, [
                    'contribution_role' => $roles[array_rand($roles)],
                ]);
            }
        });
    }
}