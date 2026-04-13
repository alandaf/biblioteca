<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reader extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'id_card', 'email', 'phone', 'address'];

    public function loans()
    {
        return $this->hasMany(Loan::class);
    }
}
