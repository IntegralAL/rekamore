<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class place_works extends Model
{
    use HasFactory;

    public $fillable = [
        'job_title',
        'tanker',
        'teplohod',
        'GWT',
        'KBT',
        'Begin_work',
        'End_work',
        'name_company',
        'worker_id',
        'GRT',
        'Marka_GD'
    ];
}
