<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class News extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'content',
        'category',
        'author',
        'image',
        'is_published',
        'is_featured',
        'is_breaking',
        'views',
        'comments',
        'shares',
    ];
}
