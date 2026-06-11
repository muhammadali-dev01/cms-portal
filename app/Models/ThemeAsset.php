<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ThemeAsset extends Model
{
    protected $fillable = [
        'theme_id',
        'path',
        'type',
        'mime',
        'size',
        'checksum',
        'meta',
    ];

    protected $casts = [
        'meta' => 'array',
    ];

    public function theme(): BelongsTo
    {
        return $this->belongsTo(Theme::class);
    }
}
