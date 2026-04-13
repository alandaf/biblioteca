<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Author extends Model {
    protected $fillable = ['name', 'nationality', 'bio', 'profile_image'];

    public function books()
    {
        return $this->hasMany(Book::class);
    }
}
