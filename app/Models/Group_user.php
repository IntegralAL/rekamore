<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Group_user extends Model
{
    use HasFactory;
<<<<<<< HEAD
=======

    protected $fillable = [
        'name_group',
        'user_id',
        'is_remove',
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

    /*
   * Связь модели Группы (Group_users) с моделью Группы пользователей (Group_works)
     один-ко-многим
   */
    public function peoples() {
        return $this->hasMany(Group_works::class);
    }

    public function scopeActive($query) {
        return $query->where('is_remove', '=', '0');
    }

>>>>>>> 5b2dcf44bcbc4104982dafd29e39da7190924e3b
}
