<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BasementPost extends Model
{
    protected $fillable = [
        'name',
        'body',
        'created_ip',
        'is_hidden',
    ];

    protected function casts(): array
    {
        return ['is_hidden' => 'boolean'];
    }
}
