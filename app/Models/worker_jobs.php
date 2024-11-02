<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class worker_jobs extends Model
{
    use HasFactory;

    protected $fillable = [
        'id',
        'user_id',
        'job_id'
    ];

    /*
     * Связь таблицы users с таблицей worker_jobs
     многие-к-одному
    */
    public function users() {
        return $this->belongsTo(User::class, 'user_id');
    }

    /*
     * Связь таблицы Job_titles с таблицей worker_jobs
    многие-к-одному
    */
    public function job_titles() {
        return $this->belongsTo(Job_title::class, 'job_id');
    }

}
