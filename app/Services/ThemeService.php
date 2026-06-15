<?php

namespace App\Services;

use App\Models\ActiveThemeAssignment;
use App\Models\Theme;
use App\Models\ThemeAsset;
use App\Models\ThemeImport;
use App\Models\ThemeVersion;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use ZipArchive;

class ThemeService
{
    public function __construct(
        protected ThemeNormalizer $themeNormalizer
    ) {}


    private const BLOCKED_EXTENSIONS = ['php', 'phtml', 'php3', 'php4', 'php5', 'phar', 'exe', 'sh', 'bat'];

    private const MAX_VERSIONS = 50;

    public function validatePackage(string $zipPath): array
    {
        $errors = [];

        if (! file_exists($zipPath)) {
            return ['ZIP file not found.'];
        }

        if (filesize($zipPath) > $this->maxZipSizeBytes()) {
            $errors[] = 'File size exceeds '.$this->maxZipSizeMb().' MB limit.';
        }

        $zip = new ZipArchive();
        if ($zip->open($zipPath) !== true) {
            return ['Unable to open ZIP file.'];
        }

        $hasThemeJson = false;
        $hasHtmlFile = false;
        $themeJsonContent = null;

        for ($i = 0; $i < $zip->numFiles; $i++) {
            $entry = $zip->getNameIndex($i);
            if ($entry === false) {
                continue;
            }

            if (str_contains($entry, '../') || str_starts_with($entry, '/')) {
                $errors[] = "Invalid path in archive: {$entry}";
                continue;
            }

            $ext = strtolower(pathinfo($entry, PATHINFO_EXTENSION));
            if (in_array($ext, self::BLOCKED_EXTENSIONS, true)) {
                $errors[] = "Blocked file type in archive: {$entry}";
            }
            if (in_array($ext, ['html', 'htm'], true)) {
                $hasHtmlFile = true;
            }

            $normalized = ltrim(str_replace('\\', '/', $entry), '/');
            if ($normalized === 'theme.json' || str_ends_with($normalized, '/theme.json')) {
                $hasThemeJson = true;
                $themeJsonContent = $zip->getFromIndex($i);
            }
        }

        $zip->close();

        if (! $hasThemeJson && ! $hasHtmlFile) {
            $errors[] = 'Theme ZIP must include theme.json or at least one HTML file.';
        } elseif ($themeJsonContent) {
            $json = json_decode($themeJsonContent, true);
            if (! is_array($json)) {
                $errors[] = 'theme.json is not valid JSON.';
            } else {
                if (empty($json['name'])) {
                    $errors[] = 'theme.json must include a "name" field.';
                }
                if (empty($json['version'])) {
                    $errors[] = 'theme.json must include a "version" field.';
                }
            }
        }

        return $errors;
    }

    public function importFromZip(UploadedFile $file, int $userId, string $strategy = 'fail'): Theme
    {
        $strategy = in_array($strategy, ['fail', 'rename', 'overwrite'], true) ? $strategy : 'fail';

        $errors = $this->validatePackage($file->getPathname());

        if (! empty($errors)) {
            ThemeImport::create([
                'filename' => $file->getClientOriginalName(),
                'format' => 'zip',
                'status' => 'failed',
                'validation_errors' => $errors,
                'imported_by' => $userId,
            ]);

            throw ValidationException::withMessages(['theme_zip' => $errors]);
        }

        $zip = new ZipArchive();
        $zip->open($file->getPathname());

        $themeJsonRaw = null;
        for ($i = 0; $i < $zip->numFiles; $i++) {
            $entry = ltrim(str_replace('\\', '/', $zip->getNameIndex($i)), '/');
            if ($entry === 'theme.json' || str_ends_with($entry, '/theme.json')) {
                $themeJsonRaw = $zip->getFromIndex($i);
                break;
            }
        }

        $themeJson = $themeJsonRaw ? (json_decode($themeJsonRaw, true) ?? []) : [];
        $fallbackName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
        $themeName = $themeJson['name'] ?? Str::title(str_replace(['-', '_'], ' ', $fallbackName));
        $baseSlug = $this->generateSlug($themeJson['slug'] ?? $fallbackName ?? $themeName);

        try {
            $themeSlug = $this->resolveImportSlug($baseSlug, $strategy);
        } catch (ValidationException $e) {
            $zip->close();
            ThemeImport::create([
                'filename' => $file->getClientOriginalName(),
                'format' => 'zip',
                'status' => 'failed',
                'validation_errors' => collect($e->errors())->flatten()->all(),
                'imported_by' => $userId,
            ]);
            throw $e;
        }

        $themePath = public_path('themes/' . $themeSlug);
        $existingTheme = Theme::where('slug', $themeSlug)->first();

        if ($strategy === 'overwrite' && (is_dir($themePath) || $existingTheme)) {
            if (is_dir($themePath)) {
                $this->deleteDirectory($themePath);
            }
        }

        if (! is_dir($themePath)) {
            mkdir($themePath, 0755, true);
        }

        $this->safeExtract($zip, $themePath);
        $zip->close();

        if (! file_exists($themePath . '/theme.json')) {
            $this->getOrCreateThemeJson($themePath, $themeSlug, $themeName);
        }

        if ($this->findAllFiles($themePath, 'html')) {
            $this->convertToStandardFormat($themePath, $themeSlug, $themeName);
        }

        $themeJson = $this->readThemeJson($themePath);
        $contract = $this->themeNormalizer->resolveFromZip($themePath, [
            'name' => $themeJson['name'] ?? $themeName,
            'version' => $themeJson['version'] ?? '1.0.0',
            'source_type' => 'imported',
        ]);
        $legacySettings = array_replace_recursive(
            $this->themeNormalizer->legacySettingsFromContract($contract),
            $themeJson['settings'] ?? []
        );


        $theme = Theme::updateOrCreate(
            ['slug' => $themeSlug],
            [
                'name' => $themeJson['name'] ?? $themeName,
                'version' => $themeJson['version'] ?? '1.0.0',
                'author' => $themeJson['author'] ?? 'Unknown',
                'description' => $themeJson['description'] ?? '',
                'screenshot' => 'themes/' . $themeSlug . '/' . ($themeJson['screenshot'] ?? 'screenshot.png'),
                'settings' => $legacySettings,
                'published_config' => $contract,
                'is_active' => $existingTheme?->is_active ?? false,
                'is_builtin' => false,
                'source_type' => 'imported',
                'status' => 'published',
                'theme_path' => 'themes/' . $themeSlug,
            ]
        );

        $this->indexThemeAssets($theme, $themePath);

        ThemeImport::create([
            'theme_id' => $theme->id,
            'filename' => $file->getClientOriginalName(),
            'format' => 'zip',
            'status' => 'success',
            'imported_by' => $userId,
        ]);

        ActivityLogger::log('theme.imported', $theme, "Imported theme: {$theme->name}");

        return $theme;
    }

    /** @deprecated Use importFromZip() */
    public function installFromZip(UploadedFile $file): array
    {
        try {
            $theme = $this->importFromZip($file, auth()->id() ?? 0);

            return ['success' => true, 'message' => 'Theme installed successfully!', 'theme' => $theme];
        } catch (ValidationException $e) {
            return ['success' => false, 'message' => collect($e->errors())->flatten()->first()];
        }
    }

    public function importFromJson(array $data, int $userId): Theme
    {
        $slug = $this->generateSlug($data['slug'] ?? $data['name'] ?? 'imported-theme');

        $theme = Theme::updateOrCreate(
            ['slug' => $slug],
            [
                'name' => $data['name'] ?? $slug,
                'version' => $data['version'] ?? '1.0.0',
                'author' => $data['author'] ?? 'Unknown',
                'description' => $data['description'] ?? '',
                'settings' => $data['settings'] ?? [],
                'draft_config' => $data['draft_config'] ?? null,
                'published_config' => $data['published_config'] ?? $data['settings'] ?? [],
                'source_type' => $data['source_type'] ?? 'imported',
                'status' => $data['status'] ?? 'published',
                'theme_path' => $data['theme_path'] ?? null,
                'is_builtin' => $data['is_builtin'] ?? false,
            ]
        );

        ThemeImport::create([
            'theme_id' => $theme->id,
            'filename' => ($slug . '.json'),
            'format' => 'json',
            'status' => 'success',
            'imported_by' => $userId,
        ]);

        return $theme;
    }

    public function exportToJson(Theme $theme): array
    {
        return [
            'name' => $theme->name,
            'slug' => $theme->slug,
            'version' => $theme->version,
            'author' => $theme->author,
            'description' => $theme->description,
            'settings' => $theme->settings,
            'draft_config' => $theme->draft_config,
            'published_config' => $theme->published_config,
            'theme_path' => $theme->theme_path,
            'source_type' => $theme->source_type,
            'status' => $theme->status,
        ];
    }

    public function exportToZip(Theme $theme): string
    {
        $tempDir = storage_path('app/temp');
        if (! is_dir($tempDir)) {
            mkdir($tempDir, 0755, true);
        }

        $zipPath = $tempDir . DIRECTORY_SEPARATOR . $theme->slug . '-theme-' . uniqid('', true) . '.zip';
        $zip = new ZipArchive();
        if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            throw ValidationException::withMessages(['theme' => 'Unable to create theme export archive.']);
        }

        $contract = is_array($theme->published_config) ? $theme->published_config : [];
        $themeJson = [
            'name' => $theme->name,
            'slug' => $theme->slug,
            'version' => $theme->version,
            'author' => $theme->author,
            'description' => $theme->description,
            'screenshot' => basename($theme->screenshot ?? 'screenshot.png'),
            'settings' => $theme->settings ?? [],
        ];

        foreach (['meta', 'tokens', 'layout', 'widgets', 'assets'] as $section) {
            if (! empty($contract[$section]) && is_array($contract[$section])) {
                $themeJson[$section] = $contract[$section];
            }
        }

        $zip->addFromString(
            'theme.json',
            json_encode($themeJson, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)
        );

        if ($theme->theme_path) {
            $themeDirectory = public_path($theme->theme_path);
            if (is_dir($themeDirectory)) {
                $this->addDirectoryToZip($zip, $themeDirectory, '', ['theme.json']);
            }
        }

        $zip->close();

        return $zipPath;
    }

    /**
     * Return the theme currently assigned to the public site.
     */
    public function getActive(): ?Theme
    {
        $assignment = ActiveThemeAssignment::where('scope', 'site')
            ->where('is_active', true)
            ->with('theme')
            ->first();

        if ($assignment?->theme) {
            return $assignment->theme;
        }

        return Theme::where('is_active', true)
            ->where('status', 'published')
            ->first();
    }

    public function resolveConfig(Theme $theme, bool $useDraft = false): array
    {
        $raw = $useDraft
            ? ($theme->draft_config ?? $theme->published_config ?? $theme->settings ?? [])
            : ($theme->published_config ?: $theme->settings ?: []);

        return $this->themeNormalizer->resolveWithParent($theme, is_array($raw) ? $raw : []);
    }

    public function activateTheme(Theme $theme, int $userId): void
    {
        DB::transaction(function () use ($theme, $userId) {
            ActiveThemeAssignment::updateOrCreate(
                ['scope' => 'site'],
                [
                    'theme_id' => $theme->id,
                    'activated_by' => $userId,
                    'activated_at' => now(),
                    'is_active' => true,
                ]
            );

            Theme::query()->update(['is_active' => false]);
            $theme->update(['is_active' => true]);
        });

        ActivityLogger::log('theme.activated', $theme, "Activated theme: {$theme->name}");
    }

    public function createVersionSnapshot(Theme $theme, string $note, int $userId): ThemeVersion
    {
        $nextNumber = (int) ($theme->versions()->max('version_number') ?? 0) + 1;

        $version = ThemeVersion::create([
            'theme_id' => $theme->id,
            'version_number' => $nextNumber,
            'content' => [
                'settings' => $theme->settings,
                'draft_config' => $theme->draft_config,
                'published_config' => $theme->published_config,
            ],
            'status' => 'draft',
            'change_note' => $note,
            'created_by' => $userId,
        ]);

        $count = $theme->versions()->count();
        if ($count > self::MAX_VERSIONS) {
            $oldest = $theme->versions()->orderBy('version_number')->first();
            $oldest?->delete();
        }

        return $version;
    }

    public function saveDraft(Theme $theme, array $config): Theme
    {
        $existing = $theme->draft_config ?? $theme->published_config ?? $theme->settings ?? [];
        $merged = array_replace_recursive(is_array($existing) ? $existing : [], $config);

        $theme->draft_config = $merged;
        $theme->status = 'draft';
        $theme->updated_by = auth()->id();

        $legacySettings = $this->themeNormalizer->legacySettingsFromContract($merged);
        if (isset($config['settings'])) {
            $legacySettings = array_replace_recursive($legacySettings, $config['settings']);
        }
        if (isset($config['components'])) {
            $legacySettings['components'] = $config['components'];
        }
        if (isset($config['globalStyles'])) {
            $legacySettings['globalStyles'] = $config['globalStyles'];
        }

        $theme->settings = array_replace_recursive($theme->settings ?? [], $legacySettings);
        $theme->save();

        return $theme->fresh();
    }
    public function publishDraft(Theme $theme, int $userId): Theme
    {
        $config = $theme->draft_config ?? $theme->published_config ?? $theme->settings ?? [];
        $config = is_array($config) ? $config : [];

        $version = $this->createVersionSnapshot($theme, 'Published', $userId);
        $version->update(['status' => 'published', 'content' => $config]);

        $theme->published_config = $config;
        $legacySettings = $this->themeNormalizer->legacySettingsFromContract($config);
        if (isset($config['settings']) && is_array($config['settings'])) {
            $legacySettings = array_replace_recursive($legacySettings, $config['settings']);
        }
        if (isset($config['components'])) {
            $legacySettings['components'] = $config['components'];
        }
        if (isset($config['globalStyles'])) {
            $legacySettings['globalStyles'] = $config['globalStyles'];
        }
        $theme->settings = array_replace_recursive($theme->settings ?? [], $legacySettings);
        $theme->status = 'published';
        $theme->published_version_id = $version->id;
        $theme->last_published_at = now();
        $theme->updated_by = $userId;
        $theme->save();

        ActivityLogger::log('theme.published', $theme, "Published theme: {$theme->name}");

        return $theme->fresh();
    }
    public function restoreVersion(ThemeVersion $version, int $userId): Theme
    {
        $theme = $version->theme;
        $content = is_array($version->content) ? $version->content : [];
        $contract = $this->themeNormalizer->resolveFromVersionContent($content, $theme);

        $theme->settings = $this->themeNormalizer->legacySettingsFromContract($contract);
        $theme->draft_config = $contract;
        $theme->updated_by = $userId;
        $theme->save();

        $this->publishDraft($theme, $userId);

        return $theme->fresh();
    }

    public function deleteTheme(Theme $theme): void
    {
        if ($theme->is_builtin) {
            throw ValidationException::withMessages(['theme' => 'Cannot delete built-in themes.']);
        }

        if ($theme->is_active) {
            throw ValidationException::withMessages(['theme' => 'Cannot delete the active theme.']);
        }

        if ($theme->theme_path) {
            $themePath = public_path($theme->theme_path);
            if (is_dir($themePath)) {
                $this->deleteDirectory($themePath);
            }
        }

        $theme->delete();

        ActivityLogger::log('theme.deleted', null, "Deleted theme: {$theme->name}");
    }

    public function seedBuiltinThemes(): void
    {
        $builtins = [
            [
                'slug' => 'aura',
                'name' => 'Aura',
                'author' => 'CMS Portal',
                'description' => 'A light, airy theme with soft blue accents.',
                'colors' => ['primary' => '#38bdf8', 'secondary' => '#818cf8', 'accent' => '#34d399'],
            ],
            [
                'slug' => 'obsidian',
                'name' => 'Obsidian',
                'author' => 'CMS Portal',
                'description' => 'A dark, elegant theme for modern sites.',
                'colors' => ['primary' => '#6366f1', 'secondary' => '#a78bfa', 'accent' => '#f472b6'],
            ],
            [
                'slug' => 'ember',
                'name' => 'Ember',
                'author' => 'CMS Portal',
                'description' => 'A warm theme with orange and amber tones.',
                'colors' => ['primary' => '#f97316', 'secondary' => '#ef4444', 'accent' => '#fbbf24'],
            ],
        ];

        foreach ($builtins as $builtin) {
            $this->ensureBuiltinThemeFiles($builtin);
            $this->registerThemeFromFolder($builtin['slug'], 'builtin', true);
        }

        $this->registerThemeFromFolder('default', 'builtin', true);

        if (! Theme::where('is_active', true)->exists()) {
            $default = Theme::where('slug', 'default')->first()
                ?? Theme::where('slug', 'aura')->first();
            if ($default) {
                $this->activateTheme($default, 0);
            }
        }
    }

    public function scanThemesFolder(): array
    {
        $themesPath = public_path('themes');
        if (! is_dir($themesPath)) {
            return [];
        }

        $installed = [];
        foreach (glob($themesPath . '/*', GLOB_ONLYDIR) as $folder) {
            $slug = basename($folder);
            $theme = $this->registerThemeFromFolder(
                $slug,
                in_array($slug, ['default', 'aura', 'obsidian', 'ember']) ? 'builtin' : 'imported',
                in_array($slug, ['default', 'aura', 'obsidian', 'ember'])
            );
            if ($theme) {
                $installed[] = $theme;
            }
        }

        return $installed;
    }

    private function maxZipSizeBytes(): int
    {
        return (int) config('themes.upload_max_kb', 102400) * 1024;
    }

    private function maxZipSizeMb(): int
    {
        return (int) ceil($this->maxZipSizeBytes() / 1048576);
    }

    private function registerThemeFromFolder(string $slug, string $sourceType, bool $isBuiltin): ?Theme
    {
        $folder = public_path('themes/' . $slug);
        $jsonPath = $folder . '/theme.json';

        if (! file_exists($jsonPath)) {
            return null;
        }

        $json = json_decode(file_get_contents($jsonPath), true) ?? [];

        $contract = $this->themeNormalizer->resolveFromZip($folder, [
            'name' => $json['name'] ?? $slug,
            'version' => $json['version'] ?? '1.0.0',
            'source_type' => $sourceType,
        ]);
        $legacySettings = array_replace_recursive(
            $this->themeNormalizer->legacySettingsFromContract($contract),
            $json['settings'] ?? []
        );

        return Theme::updateOrCreate(
            ['slug' => $slug],
            [
                'name' => $json['name'] ?? $slug,
                'version' => $json['version'] ?? '1.0.0',
                'author' => $json['author'] ?? 'Unknown',
                'description' => $json['description'] ?? '',
                'screenshot' => 'themes/' . $slug . '/' . ($json['screenshot'] ?? 'screenshot.png'),
                'settings' => $legacySettings,
                'published_config' => $contract,
                'theme_path' => 'themes/' . $slug,
                'is_builtin' => $isBuiltin,
                'source_type' => $sourceType,
                'status' => 'published',
            ]
        );
    }

    private function ensureBuiltinThemeFiles(array $builtin): void
    {
        $slug = $builtin['slug'];
        $themePath = public_path('themes/' . $slug);

        if (is_dir($themePath) && file_exists($themePath . '/theme.json')) {
            return;
        }

        $defaultPath = public_path('themes/default');
        if (is_dir($defaultPath)) {
            $this->recursiveCopy($defaultPath, $themePath);
        } else {
            foreach (['templates', 'assets/css', 'assets/js', 'assets/images'] as $folder) {
                mkdir($themePath . '/' . $folder, 0755, true);
            }
        }

        $colors = array_merge([
            'primary' => '#0ea5e9',
            'secondary' => '#8b5cf6',
            'accent' => '#f59e0b',
            'background' => '#ffffff',
            'text' => '#1e293b',
            'header_bg' => '#ffffff',
            'footer_bg' => '#f8fafc',
        ], $builtin['colors']);

        $themeJson = [
            'name' => $builtin['name'],
            'slug' => $slug,
            'version' => '1.0.0',
            'author' => $builtin['author'],
            'description' => $builtin['description'],
            'screenshot' => 'screenshot.png',
            'settings' => [
                'colors' => $colors,
                'fonts' => [
                    'heading' => 'Inter, sans-serif',
                    'body' => 'Inter, sans-serif',
                    'heading_weight' => '700',
                    'body_size' => '16px',
                ],
                'layout' => [
                    'container' => 'full-width',
                    'sidebar' => 'right',
                    'header_style' => 'centered',
                    'footer_columns' => 4,
                ],
            ],
            'templates' => [
                'home' => 'templates/home.blade.php',
                'page' => 'templates/page.blade.php',
                'blog' => 'templates/blog.blade.php',
                'header' => 'templates/header.blade.php',
                'footer' => 'templates/footer.blade.php',
            ],
        ];

        file_put_contents($themePath . '/theme.json', json_encode($themeJson, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
    }

    private function safeExtract(ZipArchive $zip, string $destination): void
    {
        for ($i = 0; $i < $zip->numFiles; $i++) {
            $entry = $zip->getNameIndex($i);
            if ($entry === false || str_contains($entry, '../')) {
                continue;
            }

            $target = $destination . '/' . $entry;
            if (str_ends_with($entry, '/')) {
                if (! is_dir($target)) {
                    mkdir($target, 0755, true);
                }
                continue;
            }

            $dir = dirname($target);
            if (! is_dir($dir)) {
                mkdir($dir, 0755, true);
            }

            $ext = strtolower(pathinfo($entry, PATHINFO_EXTENSION));
            if (in_array($ext, self::BLOCKED_EXTENSIONS, true)) {
                continue;
            }

            copy('zip://' . $zip->filename . '#' . $entry, $target);
        }
    }

    private function indexThemeAssets(Theme $theme, string $themePath): void
    {
        $theme->assets()->delete();
        $iterator = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($themePath, \RecursiveDirectoryIterator::SKIP_DOTS)
        );

        foreach ($iterator as $file) {
            if (! $file->isFile()) {
                continue;
            }

            $relativePath = str_replace('\\', '/', substr($file->getPathname(), strlen($themePath) + 1));
            $ext = strtolower($file->getExtension());

            ThemeAsset::create([
                'theme_id' => $theme->id,
                'path' => $relativePath,
                'type' => $this->assetTypeFromExtension($ext),
                'mime' => mime_content_type($file->getPathname()) ?: null,
                'size' => $file->getSize(),
                'checksum' => hash_file('sha256', $file->getPathname()),
            ]);
        }
    }

    private function assetTypeFromExtension(string $ext): string
    {
        return match ($ext) {
            'css' => 'css',
            'js' => 'js',
            'png', 'jpg', 'jpeg', 'gif', 'webp', 'svg', 'ico' => 'image',
            'woff', 'woff2', 'ttf', 'eot', 'otf' => 'font',
            default => 'other',
        };
    }

    private function readThemeJson(string $themePath): array
    {
        $jsonPath = $themePath . '/theme.json';

        return file_exists($jsonPath)
            ? (json_decode(file_get_contents($jsonPath), true) ?? [])
            : [];
    }

    private function convertToStandardFormat(string $themePath, string $slug, string $name): void
    {
        foreach (['templates', 'assets', 'assets/css', 'assets/js'] as $folder) {
            $folderPath = $themePath . '/' . $folder;
            if (! is_dir($folderPath)) {
                mkdir($folderPath, 0755, true);
            }
        }

        $allFiles = $this->findAllFiles($themePath, 'html');
        $indexFile = $this->findFile($allFiles, ['index', 'home']);

        if ($indexFile && file_exists($indexFile)) {
            $content = file_get_contents($indexFile);
            file_put_contents($themePath . '/templates/header.blade.php', $this->htmlToBlade($this->extractHeader($content), $slug));
            file_put_contents($themePath . '/templates/footer.blade.php', $this->htmlToBlade($this->extractFooter($content), $slug));
            file_put_contents($themePath . '/templates/home.blade.php', $this->htmlToBlade($this->extractMainContent($content), $slug));
        }

        foreach ($allFiles as $file) {
            $filename = basename($file, '.html');
            if (in_array($filename, ['index', 'home']) || $this->isDocumentationFile($file)) {
                continue;
            }
            $content = file_get_contents($file);
            $templateName = $this->mapToTemplate($filename);
            file_put_contents($themePath . '/templates/' . $templateName . '.blade.php', $this->htmlToBlade($this->extractMainContent($content), $slug));
        }

        foreach (array_merge(glob($themePath . '/*.css'), $this->findAllFiles($themePath, 'css')) as $cssFile) {
            copy($cssFile, $themePath . '/assets/css/' . basename($cssFile));
        }

        foreach (array_merge(glob($themePath . '/*.js'), $this->findAllFiles($themePath, 'js')) as $jsFile) {
            copy($jsFile, $themePath . '/assets/js/' . basename($jsFile));
        }

        $this->copyFolder($themePath, 'images', $themePath . '/assets/images');
        $this->copyFolder($themePath, 'img', $themePath . '/assets/images');
        $this->copyFolder($themePath, 'fonts', $themePath . '/assets/fonts');
    }

    private function findAllFiles(string $path, string $extension): array
    {
        $files = glob($path . '/*.' . $extension) ?: [];
        foreach (glob($path . '/*', GLOB_ONLYDIR) ?: [] as $dir) {
            $files = array_merge($files, $this->findAllFiles($dir, $extension));
        }

        return $files;
    }

    private function findFile(array $files, array $names): ?string
    {
        foreach ($files as $file) {
            if ($this->isDocumentationFile($file)) {
                continue;
            }
            $basename = strtolower(basename($file, '.html'));
            foreach ($names as $name) {
                if ($basename === strtolower($name)) {
                    return $file;
                }
            }
        }

        return $files[0] ?? null;
    }

    private function isDocumentationFile(string $file): bool
    {
        return str_contains(strtolower(str_replace('\\\\', '/', $file)), '/documentation/');
    }

    private function extractHeader(string $html): string
    {
        if (preg_match('/<header[^>]*>(.*?)<\/header>/si', $html, $m)) {
            return $m[0];
        }
        if (preg_match('/<nav[^>]*>(.*?)<\/nav>/si', $html, $m)) {
            return '<header>' . $m[0] . '</header>';
        }

        return substr($html, 0, (int) (strlen($html) * 0.2));
    }

    private function extractFooter(string $html): string
    {
        if (preg_match('/<footer[^>]*>(.*?)<\/footer>/si', $html, $m)) {
            return $m[0];
        }

        return substr($html, (int) (strlen($html) * 0.85));
    }

    private function extractMainContent(string $html): string
    {
        $html = preg_replace('/<header[^>]*>.*?<\/header>/si', '', $html);
        $html = preg_replace('/<footer[^>]*>.*?<\/footer>/si', '', $html);
        $html = preg_replace('/<nav[^>]*>.*?<\/nav>/si', '', $html);

        return trim($html);
    }

    private function htmlToBlade(string $html, string $slug): string
    {
        return $html;
    }

    private function mapToTemplate(string $filename): string
    {
        $map = ['about' => 'page', 'contact' => 'page', 'services' => 'page', 'blog' => 'blog', 'shop' => 'page'];
        $filename = strtolower($filename);
        foreach ($map as $key => $template) {
            if (str_contains($filename, $key)) {
                return $template;
            }
        }

        return 'page';
    }

    private function copyFolder(string $basePath, string $folderName, string $destination): void
    {
        $source = $basePath . '/' . $folderName;
        if (is_dir($source)) {
            if (! is_dir($destination)) {
                mkdir($destination, 0755, true);
            }
            $this->recursiveCopy($source, $destination);
        }
    }

    private function recursiveCopy(string $source, string $dest): void
    {
        if (! is_dir($dest)) {
            mkdir($dest, 0755, true);
        }

        $dir = opendir($source);
        while (($file = readdir($dir)) !== false) {
            if ($file === '.' || $file === '..') {
                continue;
            }
            $srcFile = $source . '/' . $file;
            $dstFile = $dest . '/' . $file;
            if (is_dir($srcFile)) {
                $this->recursiveCopy($srcFile, $dstFile);
            } else {
                copy($srcFile, $dstFile);
            }
        }
        closedir($dir);
    }

    private function getOrCreateThemeJson(string $themePath, string $slug, string $name): array
    {
        $jsonPath = $themePath . '/theme.json';
        if (file_exists($jsonPath)) {
            return json_decode(file_get_contents($jsonPath), true) ?? [];
        }

        $themeJson = [
            'name' => $name,
            'slug' => $slug,
            'version' => '1.0.0',
            'author' => 'Unknown',
            'description' => 'Imported theme',
            'screenshot' => 'screenshot.png',
            'settings' => [],
            'templates' => [
                'home' => 'templates/home.blade.php',
                'page' => 'templates/page.blade.php',
                'blog' => 'templates/blog.blade.php',
                'header' => 'templates/header.blade.php',
                'footer' => 'templates/footer.blade.php',
            ],
        ];
        file_put_contents($jsonPath, json_encode($themeJson, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));

        return $themeJson;
    }

    private function generateSlug(string $name): string
    {
        $slug = Str::slug($name);

        return $slug ?: 'theme-' . uniqid();
    }

    private function slugConflictExists(string $slug): bool
    {
        return is_dir(public_path('themes/' . $slug))
            || Theme::where('slug', $slug)->exists();
    }

    private function resolveImportSlug(string $baseSlug, string $strategy): string
    {
        if ($strategy === 'rename') {
            $slug = $baseSlug;
            $suffix = 2;
            while ($this->slugConflictExists($slug)) {
                $slug = $baseSlug . '-' . $suffix;
                $suffix++;
            }

            return $slug;
        }

        if ($this->slugConflictExists($baseSlug)) {
            if ($strategy === 'overwrite') {
                return $baseSlug;
            }

            throw ValidationException::withMessages([
                'theme_zip' => 'A theme with this slug already exists. Choose rename or overwrite to continue.',
            ]);
        }

        return $baseSlug;
    }

    private function deleteDirectory(string $dir): void
    {
        if (! is_dir($dir)) {
            return;
        }

        foreach (array_diff(scandir($dir), ['.', '..']) as $item) {
            $path = $dir . DIRECTORY_SEPARATOR . $item;
            is_dir($path) ? $this->deleteDirectory($path) : unlink($path);
        }

        rmdir($dir);
    }

    private function addDirectoryToZip(ZipArchive $zip, string $directory, string $zipPrefix, array $exclude = []): void
    {
        $directory = rtrim(str_replace('\\', '/', $directory), '/');
        $iterator = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($directory, \RecursiveDirectoryIterator::SKIP_DOTS)
        );

        foreach ($iterator as $file) {
            if (! $file->isFile()) {
                continue;
            }

            $relative = ltrim(str_replace('\\', '/', substr($file->getPathname(), strlen($directory))), '/');
            if (in_array($relative, $exclude, true)) {
                continue;
            }

            $zipPath = $zipPrefix !== '' ? $zipPrefix . '/' . $relative : $relative;
            $zip->addFile($file->getPathname(), $zipPath);
        }
    }
}


