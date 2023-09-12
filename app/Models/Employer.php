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
<<<<<<< HEAD
=======
        'coord',
        'plus',
        'is_remove',
        'oficial_status',
        'social_is',
        'sending_is',
>>>>>>> 5b2dcf44bcbc4104982dafd29e39da7190924e3b
        ];

    /*
     * Связь таблицы users с таблицей employers
    */
    public function users() {
        return $this->belongsTo(User::class, 'user_id');
    }

<<<<<<< HEAD
=======
    /*
    * Связь Работодателя с вакансиями
    */
    public function ads() {
        return $this->hasMany(Ad_employer::class);
    }

    public function scopeActive($query) {
        return $query->where('is_remove', '=', '0');
    }

>>>>>>> 5b2dcf44bcbc4104982dafd29e39da7190924e3b
}
