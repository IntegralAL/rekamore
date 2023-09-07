<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Answer extends Model
{
    use HasFactory;

    protected $fillable = [
        'employer_id',
        'user_id',
        'plus',
        'minus',
        'rate',
        'title',
        'text',
        'is_moderate',
    ];

    /*
    * Связь таблицы employers с таблицей answers
      многие-к-одному
    */
    public function employer() {
        return $this->belongsTo(Employer::class, 'employer_id');
    }

    /*
     * Связь таблицы users с таблицей answers
     многие-к-одному
    */
    public function user() {
        return $this->belongsTo(User::class, 'user_id');
    }

}
