<?php
namespace App\View\Components;

use App\Models\Book;
use Illuminate\Support\Collection;
use Illuminate\View\Component;

class CardBook extends Component
{
    public function __construct(public Book $book, public Collection $authors) {}

    public function render()
    {
        return view('components.card-book');
    }
}
