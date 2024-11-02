<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Blade;

/**
 * @property string $question
 * @property string $answer
 * @property string $target
 * @property boolean $active
 */
class Faq extends Model
{
    protected $guarded = [
        'created_at',
        'updated_at'
    ];

    protected static function boot()
    {
        parent::boot();
        Blade::withoutDoubleEncoding();
    }
}
