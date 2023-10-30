<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Media extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'file',
    ];

    /*
    * Связь таблицы media с таблицей users
    многие-к-одному
   */
    public function user() {
        return $this->belongsTo(User::class, 'user_id');
    }
}
