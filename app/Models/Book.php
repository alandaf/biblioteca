<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'registration_number',
        'title',
        'isbn',
        'author_id',
        'additional_authors',
        'publication_place',
        'publisher',
        'edition',
        'published_at',
        'material_type',
        'physical_description',
        'dewey_code',
        'language',
        'copies_count',
        'summary',
        'notes',
        'collection_type',
        'status',
        'type',
        'file_path',
        'cover_image',
        'has_copyright',
        'category_id'
    ];

    protected $casts = [
        'has_copyright' => 'boolean',
        'copies_count' => 'integer',
    ];

    public function author()
    {
        return $this->belongsTo(Author::class);
    }

    public function tags()
    {
        return $this->belongsToMany(Tag::class);
    }

    public function loans()
    {
        return $this->hasMany(Loan::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
