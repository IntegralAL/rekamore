<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Dop_info extends Model
{
    use HasFactory;

    public $table = 'dop_info';

    public $fillable = [
        'worker_id',
        'infoblok_id',
        'text',
        'status'
    ];
}
