<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'address',
        'fio_director',
        'email',
        'telephone',
        'site',
        'telegram',
        'vkontact',
        'logo',
        'image',
        'map',
        'text',
        'time_mess',
        'time_resume'
    ];
}
