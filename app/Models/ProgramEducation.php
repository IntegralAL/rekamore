<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProgramEducation extends Model
{
    use HasFactory;

    protected $fillable = [
        'id',
        'name',
        'education_id',
        'text',
        'email',
        'telephone',
        'level',
    ];
}
