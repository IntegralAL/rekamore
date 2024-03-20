<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Flot extends Model
{
    use HasFactory;

    protected $fillable = [
        'employer_id',
        'name',
        'text',
        'image',
        'region',
        'power',
        'DWT',
        'POWER_GD',
        'IMO',
        'DW'
    ];
}
