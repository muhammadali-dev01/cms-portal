<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ThemeImport extends Model
{
    protected $fillable = [
        'theme_id',
        'filename',
        'format',
        'status',
        'validation_errors',
        'imported_by',
    ];

    protected $casts = [
        'validation_errors' => 'array',
    ];

    public function theme(): BelongsTo
    {
        return $this->belongsTo(Theme::class);
    }
}
