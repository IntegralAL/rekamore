<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ad_response extends Model
{
    use HasFactory;

    protected $fillable = [
        'message_id',
        'ad_employer_id',
        'job_title_id',
        'flag',
        'created_at',
        'updated_at'
    ];
    /*
     * Связь таблицы Отклик на вакансию (ad_response) с таблицей Вакансия (ad_employer)
    */
    public function ad_employer() {
        return $this->belongsTo(Ad_employer::class, 'ad_employer_id');
    }

    /*
     * Связь таблицы Отклик на вакансию (ad_response) с таблицей Должность (job_title)
   */
    public function job_title() {
        return $this->belongsTo(Job_title::class, 'job_title_id');
    }

    /*
     * Связь таблицы Отклик на вакансию (ad_response) с таблицей Сообщение (messages)
    */
    public function message() {
        return $this->belongsTo(Message::class, 'message_id');
    }

}
