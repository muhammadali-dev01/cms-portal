<?php

namespace Database\Seeders;

use App\Services\ThemeService;
use Illuminate\Database\Seeder;

class ThemeSeeder extends Seeder
{
    public function run(): void
    {
        $service = app(ThemeService::class);
        $service->seedBuiltinThemes();
        $service->scanThemesFolder();
    }
}
