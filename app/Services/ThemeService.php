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
    private const MAX_ZIP_SIZE = 52428800;

    private const BLOCKED_EXTENSIONS = ['php', 'phtml', 'php3', 'php4', 'php5', 'phar', 'exe', 'sh', 'bat'];

    private const MAX_VERSIONS = 50;

    public function validatePackage(string $zipPath): array
    {
        $errors = [];

        if (! file_exists($zipPath)) {
            return ['ZIP file not found.'];
        }

        if (filesize($zipPath) > self::MAX_ZIP_SIZE) {
            $errors[] = 'File size exceeds 50 MB limit.';
        }

        $zip = new ZipArchive();
        if ($zip->open($zipPath) !== true) {
            return ['Unable to open ZIP file.'];
        }

        $hasThemeJson = false;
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

            $normalized = ltrim(str_replace('\\', '/', $entry), '/');
            if ($normalized === 'theme.json' || str_ends_with($normalized, '/theme.json')) {
                $hasThemeJson = true;
                $themeJsonContent = $zip->getFromIndex($i);
            }
        }

        $zip->close();

        if (! $hasThemeJson) {
            $errors[] = 'theme.json is missing from the ZIP root.';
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

    public function importFromZip(UploadedFile $file, int $userId): Theme
    {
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

        $themeJson = json_decode($themeJsonRaw, true) ?? [];
        $themeName = $themeJson['name'] ?? pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
        $themeSlug = $this->generateSlug($themeJson['slug'] ?? $themeName);
        $themePath = public_path('themes/' . $themeSlug);

        if (is_dir($themePath)) {
            $zip->close();
            ThemeImport::create([
                'filename' => $file->getClientOriginalName(),
                'format' => 'zip',
                'status' => 'failed',
                'validation_errors' => ['A theme with this slug already exists.'],
                'imported_by' => $userId,
            ]);
            throw ValidationException::withMessages(['theme_zip' => 'A theme with this name already exists.']);
        }

        mkdir($themePath, 0755, true);
        $this->safeExtract($zip, $themePath);
        $zip->close();

        if (! file_exists($themePath . '/theme.json')) {
            $this->getOrCreateThemeJson($themePath, $themeSlug, $themeName);
        }

        if ($this->findAllFiles($themePath, 'html')) {
            $this->convertToStandardFormat($themePath, $themeSlug, $themeName);
        }

        $themeJson = $this->readThemeJson($themePath);

        $theme = Theme::create([
            'name' => $themeJson['name'] ?? $themeName,
            'slug' => $themeSlug,
            'version' => $themeJson['version'] ?? '1.0.0',
            'author' => $themeJson['author'] ?? 'Unknown',
            'description' => $themeJson['description'] ?? '',
            'screenshot' => 'themes/' . $themeSlug . '/' . ($themeJson['screenshot'] ?? 'screenshot.png'),
            'settings' => $themeJson['settings'] ?? [],
            'published_config' => $themeJson['settings'] ?? [],
            'is_active' => false,
            'is_builtin' => false,
            'source_type' => 'imported',
            'status' => 'published',
            'theme_path' => 'themes/' . $themeSlug,
        ]);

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
        $theme->draft_config = $config;
        $theme->status = 'draft';
        $theme->updated_by = auth()->id();

        if (isset($config['settings'])) {
            $settings = $theme->settings ?? [];
            $theme->settings = array_merge($settings, $config['settings']);
        }

        if (isset($config['components'])) {
            $settings = $theme->settings ?? [];
            $settings['components'] = $config['components'];
            $theme->settings = $settings;
        }

        if (isset($config['globalStyles'])) {
            $settings = $theme->settings ?? [];
            $settings['globalStyles'] = $config['globalStyles'];
            $theme->settings = $settings;
        }

        $theme->save();

        return $theme;
    }

    public function publishDraft(Theme $theme, int $userId): Theme
    {
        $config = $theme->draft_config ?? $theme->settings ?? [];

        $version = $this->createVersionSnapshot($theme, 'Published', $userId);
        $version->update(['status' => 'published', 'content' => $config]);

        $theme->published_config = $config;
        $theme->settings = array_merge($theme->settings ?? [], is_array($config) ? $config : []);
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
        $content = $version->content ?? [];

        $theme->settings = $content['settings'] ?? $content;
        $theme->draft_config = $content;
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

    private function registerThemeFromFolder(string $slug, string $sourceType, bool $isBuiltin): ?Theme
    {
        $folder = public_path('themes/' . $slug);
        $jsonPath = $folder . '/theme.json';

        if (! file_exists($jsonPath)) {
            return null;
        }

        $json = json_decode(file_get_contents($jsonPath), true) ?? [];

        return Theme::updateOrCreate(
            ['slug' => $slug],
            [
                'name' => $json['name'] ?? $slug,
                'version' => $json['version'] ?? '1.0.0',
                'author' => $json['author'] ?? 'Unknown',
                'description' => $json['description'] ?? '',
                'screenshot' => 'themes/' . $slug . '/' . ($json['screenshot'] ?? 'screenshot.png'),
                'settings' => $json['settings'] ?? [],
                'published_config' => $json['settings'] ?? [],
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
            if (in_array($filename, ['index', 'home'])) {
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
            $basename = strtolower(basename($file, '.html'));
            foreach ($names as $name) {
                if ($basename === strtolower($name)) {
                    return $file;
                }
            }
        }

        return $files[0] ?? null;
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
}
