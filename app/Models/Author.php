<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Author extends Model
{
    use HasFactory;

    protected $fillable = ['name','biography','birth_date','nationality'];

    public function books()
    {
        return $this->belongsToMany(Book::class)
            ->withPivot('contribution_role')
            ->withTimestamps();
    }
}