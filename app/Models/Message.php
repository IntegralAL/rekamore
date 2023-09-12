<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    use HasFactory;
<<<<<<< HEAD
=======

    /*
     * Связь таблицы Message с таблицей User (Отправитель)
    */
    public function user_from() {
        return $this->belongsTo(User::class, 'user_id');
    }

    /*
     * Связь таблицы Message с таблицей User (Получатель)
    */
    public function user_to() {
        return $this->belongsTo(User::class, 'to_user_id');
    }

    /*
    * Связь модели Сообщения (Message) с моделью Отклик на Вакансию (Ad_response)
    */
    public function response() {
        return $this->hasMany(ad_response::class);
    }
>>>>>>> 5b2dcf44bcbc4104982dafd29e39da7190924e3b
}
