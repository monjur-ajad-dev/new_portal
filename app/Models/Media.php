<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Media extends Model
{
    protected $fillable = ['file_path', 'file_type', 'file_size', 'metadata'];

    /**
     * Store metadata as encrypted JSON in the database.
     */
    protected function casts(): array
    {
        return [
            'metadata' => 'encrypted:json', // Automatically encrypted by Laravel
        ];
    }
}
