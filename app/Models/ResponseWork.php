<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ResponseWork extends Model
{
    use HasFactory;

    public $fillable = [
        'worker_id',
        'stars',
        'message'
    ];

}
