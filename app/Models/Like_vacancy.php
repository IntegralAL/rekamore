<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Like_vacancy extends Model
{
    use HasFactory;

    public $table = 'like_vacancy';

    public $fillable = [
        'code_record',
        'ip_address'
    ];
}
