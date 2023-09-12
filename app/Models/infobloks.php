<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class infobloks extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'is_remove',
        'sort',
    ];

    public function ScopeActive($query) {
        return $query->where('is_remove', '=', '0');
    }
}
