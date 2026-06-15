<?php

namespace Tests\Feature;

use App\Models\ActiveThemeAssignment;
use App\Models\Theme;
use App\Models\ThemeAsset;
use App\Models\ThemeImport;
use App\Models\ThemeVersion;
use App\Services\ThemeService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;
use ZipArchive;

class ThemeServiceTest extends TestCase
{
    use RefreshDatabase;

    private string $publicPath;

    protected function setUp(): void
    {
        parent::setUp();

        $this->publicPath = storage_path('framework/testing/public-theme-service-'.uniqid());
        mkdir($this->publicPath.'/themes', 0755, true);
        $this->app->usePublicPath($this->publicPath);
    }

    protected function tearDown(): void
    {
        $this->deleteDirectory($this->publicPath);

        parent::tearDown();
    }

    public function test_import_from_zip_with_valid_zip_creates_theme_assets_and_import_audit(): void
    {
        $service = app(ThemeService::class);
        $file = $this->themeZip('valid-theme.zip', [
            'theme.json' => json_encode([
                'name' => 'Valid Theme',
                'version' => '1.2.3',
                'author' => 'Test Author',
                'description' => 'A valid test theme.',
                'settings' => ['colors' => ['primary' => '#123456']],
            ]),
            'assets/css/style.css' => 'body { color: #123456; }',
            'assets/js/script.js' => 'console.log("theme");',
        ]);

        $theme = $service->importFromZip($file, 7);

        $this->assertSame('Valid Theme', $theme->name);
        $this->assertSame('imported', $theme->source_type);
        $this->assertSame('published', $theme->status);
        $this->assertDatabaseHas('themes', ['slug' => 'valid-theme']);
        $this->assertSame(3, ThemeAsset::where('theme_id', $theme->id)->count());
        $this->assertDatabaseHas('theme_imports', [
            'theme_id' => $theme->id,
            'filename' => 'valid-theme.zip',
            'status' => 'success',
        ]);
        $this->assertFileExists($this->publicPath.'/themes/valid-theme/theme.json');
    }

    public function test_import_from_plain_html_zip_normalizes_theme_contract(): void
    {
        $service = app(ThemeService::class);
        $file = $this->themeZip('plain-html-theme.zip', [
            'plain-html-theme/Documentation/index.html' => '<html><body>Docs only</body></html>',
            'plain-html-theme/site/index.html' => '<html><head><link rel="stylesheet" href="assets/css/style.css"></head><body><header>Header</header><main>Home</main><footer>Footer</footer></body></html>',
            'plain-html-theme/site/assets/css/style.css' => ':root { --primary-color: #112233; --secondary-color: #445566; --body-font: Arial, sans-serif; } body { color: #778899; }',
            'plain-html-theme/site/assets/js/app.js' => 'console.log("plain theme");',
        ]);

        $theme = $service->importFromZip($file, 11);

        $this->assertSame('Plain Html Theme', $theme->name);
        $this->assertSame('plain-html-theme', $theme->slug);
        $this->assertSame('#112233', $theme->published_config['tokens']['color_primary']);
        $this->assertSame('#445566', $theme->published_config['tokens']['color_secondary']);
        $this->assertNotEmpty($theme->published_config['assets']['css']);
        $this->assertSame('#112233', $theme->settings['colors']['primary']);
        $this->assertFileExists($this->publicPath.'/themes/plain-html-theme/templates/home.blade.php');
        $this->assertStringNotContainsString('Docs only', file_get_contents($this->publicPath.'/themes/plain-html-theme/templates/home.blade.php'));
        $this->assertDatabaseHas('theme_imports', [
            'theme_id' => $theme->id,
            'filename' => 'plain-html-theme.zip',
            'status' => 'success',
        ]);
    }

    public function test_import_from_zip_with_invalid_zip_creates_failed_import_audit(): void
    {
        $service = app(ThemeService::class);
        $file = $this->themeZip('invalid-theme.zip', [
            'theme.json' => json_encode(['name' => 'Invalid Theme', 'version' => '1.0.0']),
            'bad.php' => '<?php echo "no";',
        ]);

        $this->expectException(\Illuminate\Validation\ValidationException::class);

        try {
            $service->importFromZip($file, 9);
        } finally {
            $this->assertDatabaseHas('theme_imports', [
                'filename' => 'invalid-theme.zip',
                'status' => 'failed',
                'imported_by' => 9,
            ]);
        }
    }

    public function test_activate_theme_sets_single_active_theme_and_assignment(): void
    {
        $service = app(ThemeService::class);
        $old = Theme::create(['name' => 'Old', 'slug' => 'old', 'is_active' => true]);
        $new = Theme::create(['name' => 'New', 'slug' => 'new', 'is_active' => false]);

        $service->activateTheme($new, 12);

        $this->assertFalse($old->fresh()->is_active);
        $this->assertTrue($new->fresh()->is_active);
        $this->assertDatabaseHas('active_theme_assignments', [
            'theme_id' => $new->id,
            'scope' => 'site',
            'activated_by' => 12,
            'is_active' => true,
        ]);
        $this->assertSame(1, ActiveThemeAssignment::count());
    }

    public function test_save_draft_updates_draft_config_and_status(): void
    {
        $service = app(ThemeService::class);
        $theme = Theme::create(['name' => 'Draftable', 'slug' => 'draftable', 'status' => 'published']);

        $updated = $service->saveDraft($theme, [
            'components' => [['type' => 'hero']],
            'settings' => ['colors' => ['primary' => '#abcdef']],
        ]);

        $this->assertSame('draft', $updated->fresh()->status);
        $this->assertSame('hero', $updated->fresh()->draft_config['components'][0]['type']);
        $this->assertSame('#abcdef', $updated->fresh()->settings['colors']['primary']);
    }

    public function test_publish_draft_creates_published_version(): void
    {
        $service = app(ThemeService::class);
        $theme = Theme::create([
            'name' => 'Publishable',
            'slug' => 'publishable',
            'settings' => ['colors' => ['primary' => '#111111']],
            'draft_config' => ['components' => [['type' => 'cta']]],
            'status' => 'draft',
        ]);

        $published = $service->publishDraft($theme, 14);

        $this->assertSame('published', $published->status);
        $this->assertNotNull($published->last_published_at);
        $this->assertDatabaseHas('theme_versions', [
            'theme_id' => $theme->id,
            'status' => 'published',
            'created_by' => 14,
        ]);
        $this->assertSame($published->published_version_id, ThemeVersion::first()->id);
    }

    public function test_restore_version_updates_theme_settings_and_publishes_new_snapshot(): void
    {
        $service = app(ThemeService::class);
        $theme = Theme::create([
            'name' => 'Restorable',
            'slug' => 'restorable',
            'settings' => ['colors' => ['primary' => '#000000']],
        ]);
        $version = ThemeVersion::create([
            'theme_id' => $theme->id,
            'version_number' => 1,
            'content' => ['settings' => ['colors' => ['primary' => '#ffffff']]],
            'status' => 'published',
        ]);

        $restored = $service->restoreVersion($version, 15);

        $this->assertSame('#ffffff', $restored->settings['colors']['primary']);
        $this->assertSame('published', $restored->status);
        $this->assertSame(2, ThemeVersion::where('theme_id', $theme->id)->count());
    }

    public function test_active_theme_returns_published_config_with_tokens(): void
    {
        Theme::create([
            'name' => 'Token Active',
            'slug' => 'token-active',
            'is_active' => true,
            'status' => 'published',
            'published_config' => [
                'tokens' => ['color_primary' => '#7c3aed'],
            ],
        ]);

        $active = app(ThemeService::class)->getActive();

        $this->assertNotNull($active);
        $this->assertEquals('#7c3aed', $active->published_config['tokens']['color_primary']);
    }

    public function test_save_draft_merges_config_without_losing_existing_keys(): void
    {
        $theme = Theme::create([
            'name' => 'Merge Draft',
            'slug' => 'merge-draft',
            'published_config' => [
                'tokens' => ['color_primary' => '#ff0000', 'font_heading' => 'Inter'],
                'layout' => ['max_width' => '1280px'],
            ],
        ]);

        app(ThemeService::class)->saveDraft($theme, [
            'tokens' => ['color_primary' => '#00ff00'],
        ]);

        $theme->refresh();
        $this->assertEquals('#00ff00', $theme->draft_config['tokens']['color_primary']);
        $this->assertEquals('Inter', $theme->draft_config['tokens']['font_heading']);
        $this->assertEquals('1280px', $theme->draft_config['layout']['max_width']);
    }

    public function test_child_theme_merges_parent_tokens(): void
    {
        Theme::create([
            'name' => 'Parent',
            'slug' => 'parent-theme',
            'published_config' => [
                'meta' => ['name' => 'Parent', 'version' => '1.0.0'],
                'tokens' => [
                    'color_primary' => '#111111',
                    'color_secondary' => '#222222',
                    'font_heading' => 'Inter',
                ],
            ],
        ]);

        $child = Theme::create([
            'name' => 'Child',
            'slug' => 'child-theme',
            'published_config' => [
                'meta' => [
                    'name' => 'Child',
                    'version' => '1.0.0',
                    'parent_slug' => 'parent-theme',
                ],
                'tokens' => [
                    'color_primary' => '#abcdef',
                ],
            ],
        ]);

        $config = app(ThemeService::class)->resolveConfig($child);

        $this->assertEquals('#abcdef', $config['tokens']['color_primary']);
        $this->assertEquals('#222222', $config['tokens']['color_secondary']);
        $this->assertEquals('Inter', $config['tokens']['font_heading']);
    }

    public function test_export_zip_round_trip_reimports_theme(): void
    {
        $service = app(ThemeService::class);
        $themePath = $this->publicPath.'/themes/round-trip-theme';
        mkdir($themePath.'/assets/css', 0755, true);
        file_put_contents($themePath.'/theme.json', json_encode([
            'name' => 'Round Trip',
            'slug' => 'round-trip-theme',
            'version' => '1.0.0',
        ]));
        file_put_contents($themePath.'/assets/css/style.css', 'body { color: #123456; }');

        $theme = Theme::create([
            'name' => 'Round Trip',
            'slug' => 'round-trip-theme',
            'version' => '1.0.0',
            'published_config' => [
                'meta' => ['name' => 'Round Trip', 'version' => '1.0.0'],
                'tokens' => ['color_primary' => '#123456'],
                'assets' => ['css' => ['assets/css/style.css'], 'js' => [], 'fonts' => []],
            ],
            'theme_path' => 'themes/round-trip-theme',
            'source_type' => 'imported',
        ]);

        $zipPath = $service->exportToZip($theme);
        $this->assertFileExists($zipPath);

        $theme->delete();
        $this->deleteDirectory($themePath);

        $file = new UploadedFile($zipPath, 'round-trip-theme.zip', 'application/zip', null, true);
        $imported = $service->importFromZip($file, 3);

        $this->assertSame('round-trip-theme', $imported->slug);
        $this->assertEquals('#123456', $imported->published_config['tokens']['color_primary']);
        $this->assertFileExists($this->publicPath.'/themes/round-trip-theme/theme.json');
        $this->assertDatabaseHas('theme_imports', [
            'theme_id' => $imported->id,
            'filename' => 'round-trip-theme.zip',
            'status' => 'success',
        ]);

        if (file_exists($zipPath)) {
            unlink($zipPath);
        }
    }

    private function themeZip(string $name, array $entries): UploadedFile
    {
        $path = storage_path('framework/testing/'.$name);
        if (! is_dir(dirname($path))) {
            mkdir(dirname($path), 0755, true);
        }

        $zip = new ZipArchive();
        $zip->open($path, ZipArchive::CREATE | ZipArchive::OVERWRITE);
        foreach ($entries as $entry => $contents) {
            $zip->addFromString($entry, $contents);
        }
        $zip->close();

        return new UploadedFile($path, $name, 'application/zip', null, true);
    }

    private function deleteDirectory(string $path): void
    {
        if (! is_dir($path)) {
            return;
        }

        foreach (array_diff(scandir($path), ['.', '..']) as $item) {
            $target = $path.DIRECTORY_SEPARATOR.$item;
            is_dir($target) ? $this->deleteDirectory($target) : unlink($target);
        }

        rmdir($path);
    }
}

