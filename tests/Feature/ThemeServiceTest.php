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
