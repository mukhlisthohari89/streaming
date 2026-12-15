<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['name', 'format', 'url', 'is_enabled'])]
class IptvSource extends Model
{
    protected function casts(): array
    {
        return [
            'url' => 'encrypted',
            'is_enabled' => 'boolean',
        ];
    }
}
