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
        'coord',
        'plus',
        'is_remove',
        'oficial_status',
        'social_is',
        'sending_is',
        'category',
        'comment_admin',
        'code',
        'status_hidden',
        'email_2',
        'telephone_2'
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

    // связь Работодателя с флотом
    public function flots(){
        return $this->hasMany(Flot::class);
    }

    // связь Работодателя с Должностями в Вакансиях
    //public function ad_jobs() {
    //    return $this->belongsToMany(Ad_jobs::class, 'ad_employers');
    //}

    public function scopeActive($query) {
        return $query->where('is_remove', '=', '0');
    }
}
