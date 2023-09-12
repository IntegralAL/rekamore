<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;
<<<<<<< HEAD
=======

    protected $fillable = [
        'name',
        'is_remove'
        ];

    public function scopeActive($query) {
        return $query->where('is_remove', '=', '0');
    }
>>>>>>> 5b2dcf44bcbc4104982dafd29e39da7190924e3b
}
