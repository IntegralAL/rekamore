<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PrevCompany extends Model
{
    use HasFactory;

    protected $table = 'prev_company';

    protected $fillable = [
        'worker_id',
        'name_company',
        'direct',
        'telephone',
        'telephone2'
    ];
}
