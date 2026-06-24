<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ad extends Model
{
    protected $fillable = ['title', 'position', 'type', 'content', 'link', 'is_active'];

    protected $casts = [
        'is_active' => 'boolean',
    ];
}
