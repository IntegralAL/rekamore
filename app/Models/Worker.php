<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Worker extends Model
{
    use HasFactory;

    protected $table = 'Workers';

    protected $fillable = [
        'user_id',
        'status_work',
        'position_work',
        'telephone',
        'telephone2',
        'persent_anketa',
        'photo',
        'email_data',
        'status_profile',
        'old_year',
        'experience',
        'en_is',
        'education',
        'email',
        'interpassport',
        'mk',
        'vvp',
        'vlm',
        'reka_diplom',
        'more_diplom',
        'mpss',
        'tanker',
        'gmssb',
        'resume',
        'sort',
        'updated_at',
        'text',
        'address',
        'city',
        'coord',
        'file',
        'is_remove',
        'favorite_user',
        'sroch_user'
    ];

    /*
     * Связь таблицы users с таблицей workers
    */
    public function users() {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function scopeActive($query) {
        return $query->where('is_remove', '=', '0');
    }
}
