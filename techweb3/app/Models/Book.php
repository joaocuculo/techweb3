<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'author',
        'publisher',
        'published_date',
        'page_count'
    ];

    public function ratings() 
    {
        return $this->hasMany(Rating::class);
    }
}
