<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Group_user extends Model
{
    use HasFactory;

    protected $fillable = [
        'name_group',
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
    * Связь модели Группы (Group_user) с Моделью Юзеры (User) - участники группы
      многие-ко-многим
    */
    public function ingroup() {
        return $this->belongsToMany(User::class, 'group_works');
    }

}
