<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employer extends Model
{
    use HasFactory;

    protected $fillable = [
        'name_company',
        'email',
        'telephone',
        'logo',
        'rate',
        'user_id',
        'sort',
        'text',
        'address',
        'map',
        'site',
        ];

    /*
     * Связь таблицы users с таблицей employers
    */
    public function users() {
        return $this->belongsTo(User::class, 'user_id');
    }

    /*
    * Связь Работодателя с вакансиями
    */
    public function ads() {
        return $this->hasMany(Ad_employer::class);
    }


}
