<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Module extends Model
{
    protected $fillable = ['name', 'slug', 'icon', 'description', 'is_active'];

    public function permissions()
    {
        return $this->hasMany(Permission::class);
    }

    public function pages()
    {
        return $this->hasMany(Page::class);
    }
}
