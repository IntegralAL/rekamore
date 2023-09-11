<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class job_titles_main extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'job_title_id',
        'sort',
    ];
}
