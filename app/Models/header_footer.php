<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class header_footer extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'link',
        'code_id',
        'category',
        'header',
        'sort'
    ];
}
