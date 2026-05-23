<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Storage;

class Book extends Model
{
    use HasFactory;

    protected $fillable = ['title','description','image','isbn','published_at','pages'];

    protected static function booted(): void
    {
        static::deleting(function (Book $book) {
            if ($book->image) {
                Storage::disk('public')->delete($book->image);
            }
        });
    }

    public function authors()
    {
        return $this->belongsToMany(Author::class)
            ->withPivot('contribution_role')
            ->withTimestamps();
    }
}
