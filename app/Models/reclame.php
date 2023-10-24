<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class reclame extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'image',
        'link',
        'text',
        'position',
        'is_hidden',
        'col_vo_click',
        'is_remove',
        'name',
    ];
}
