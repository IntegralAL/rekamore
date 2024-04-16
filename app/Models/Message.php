<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'to_user_id',
        'text',
        'file',
        'flag_new',
        'ad_employer_id',
        'job_title_id'
    ];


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

    // Связь модели Сообщения (Message) с моделью Вакансии (Ad_employer)
    public function vacancies() {
        return $this->belongsToMany(Ad_employer::class, 'ad_responses');
    }
}
