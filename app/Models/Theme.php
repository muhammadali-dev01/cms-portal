<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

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
        'settings',
        'is_active',
        'is_builtin',
        'theme_path',
    ];

    protected $casts = [
        'settings' => 'array',
        'is_active' => 'boolean',
        'is_builtin' => 'boolean',
    ];

    public function setAsActive()
    {
        // Deactivate all other themes
        self::where('is_active', true)->update(['is_active' => false]);
        
        // Activate this theme
        $this->is_active = true;
        $this->save();
        self::forgetActiveCache();
    }

    public static function getActive()
    {
        return Cache::rememberForever('themes.active', function () {
            return self::where('is_active', true)->first();
        });
    }

    public static function forgetActiveCache(): void
    {
        Cache::forget('themes.active');
    }

    public function getSetting(string $key, $default = null)
    {
        $settings = $this->settings ?? [];
        $keys = explode('.', $key);
        
        foreach ($keys as $segment) {
            if (!is_array($settings) || !array_key_exists($segment, $settings)) {
                return $default;
            }
            $settings = $settings[$segment];
        }
        
        return $settings;
    }
}
