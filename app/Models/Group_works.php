<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Group_works extends Model
{
    use HasFactory;

    protected $table = 'group_works';

    protected $fillable = [
        'group_user_id',
        'user_id',
    ];

    /*
     * Связь Модели Группы (Group_user) с Модели Юзеры (User)
     многие-к-одному
    */
    public function user() {
        return $this->belongsTo(User::class, 'user_id');
    }

    /*
     * Связь Модели Группы (Group_user) с Модели Юзеры (User)
     многие-к-одному
    */
    public function group() {
        return $this->belongsTo(Group_user::class, 'group_user_id');
    }

}
