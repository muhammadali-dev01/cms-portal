<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Theme extends Model
{
    protected $table = 'themes';

    protected $fillable = [
        'name',
        'slug',
        'version',
        'author',
        'description',
        'screenshot',
        'preview_image',
        'thumbnail',
        'settings',
        'draft_config',
        'published_config',
        'published_version_id',
        'last_published_at',
        'is_active',
        'is_builtin',
        'source_type',
        'status',
        'theme_path',
        'updated_by',
    ];

    protected $casts = [
        'settings' => 'array',
        'draft_config' => 'array',
        'published_config' => 'array',
        'is_active' => 'boolean',
        'is_builtin' => 'boolean',
        'last_published_at' => 'datetime',
    ];

    public function versions(): HasMany
    {
        return $this->hasMany(ThemeVersion::class)->orderByDesc('version_number');
    }

    public function latestVersion(): HasOne
    {
        return $this->hasOne(ThemeVersion::class)->latestOfMany('version_number');
    }

    public function publishedVersion(): BelongsTo
    {
        return $this->belongsTo(ThemeVersion::class, 'published_version_id');
    }

    public function assets(): HasMany
    {
        return $this->hasMany(ThemeAsset::class);
    }

    public function imports(): HasMany
    {
        return $this->hasMany(ThemeImport::class);
    }

    public function assignment(): HasOne
    {
        return $this->hasOne(ActiveThemeAssignment::class);
    }

    public function setAsActive(): void
    {
        self::where('is_active', true)->update(['is_active' => false]);
        $this->is_active = true;
        $this->save();
    }

    public static function getActive(): ?self
    {
        return self::where('is_active', true)->first();
    }

    public static function active(): ?self
    {
        return self::getActive();
    }

    public function isPublished(): bool
    {
        return $this->status === 'published';
    }

    public function getSetting(string $key, $default = null)
    {
        $settings = $this->settings ?? [];
        $keys = explode('.', $key);

        foreach ($keys as $segment) {
            if (! is_array($settings) || ! array_key_exists($segment, $settings)) {
                return $default;
            }
            $settings = $settings[$segment];
        }

        return $settings;
    }
}
