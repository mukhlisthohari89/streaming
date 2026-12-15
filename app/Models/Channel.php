<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['name', 'slug', 'short_code', 'category', 'logo_url', 'stream_url', 'is_enabled'])]
class Channel extends Model
{
    protected function casts(): array
    {
        return ['is_enabled' => 'boolean'];
    }
}
