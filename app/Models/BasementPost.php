<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BasementPost extends Model
{
    protected $fillable = [
        'name',
        'topic',
        'body',
        'created_ip',
        'edit_token_hash',
        'is_hidden',
    ];

    protected function casts(): array
    {
        return ['is_hidden' => 'boolean'];
    }
}
