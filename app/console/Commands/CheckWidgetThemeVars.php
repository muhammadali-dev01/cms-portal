<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Symfony\Component\Finder\Finder;

class CheckWidgetThemeVars extends Command
{
    protected $signature = 'widgets:check-theme-vars {--path= : Optional widget root path}';

    protected $description = 'Scan widget render.php files for hardcoded hex colors and font-family values';

    public function handle(): int
    {
        $root = $this->option('path')
            ?: resource_path('views/admin/pages/partials/widgets');

        if (! is_dir($root)) {
            $this->error("Widget path not found: {$root}");

            return self::FAILURE;
        }

        $finder = (new Finder())
            ->files()
            ->in($root)
            ->name('render.php');

        $hexPattern = '/#(?:[0-9a-fA-F]{3}|[0-9a-fA-F]{6}|[0-9a-fA-F]{8})\b/';
        $fontPattern = '/font-family\s*:/i';

        $hexIssues = [];
        $fontIssues = [];

        foreach ($finder as $file) {
            $contents = $file->getContents();
            $relative = str_replace('\\', '/', $file->getRelativePathname());

            if (preg_match_all($hexPattern, $contents, $hexMatches)) {
                $hexIssues[$relative] = array_values(array_unique($hexMatches[0]));
            }

            if (preg_match($fontPattern, $contents)) {
                $fontIssues[] = $relative;
            }
        }

        $this->info('Widget theme variable scan');
        $this->line("Path: {$root}");
        $this->newLine();

        if ($hexIssues === [] && $fontIssues === []) {
            $this->info('No hardcoded hex colors or font-family declarations found.');

            return self::SUCCESS;
        }

        if ($hexIssues !== []) {
            $this->warn('Hardcoded hex colors (' . count($hexIssues) . ' files):');
            foreach ($hexIssues as $file => $colors) {
                $this->line("  {$file}: " . implode(', ', $colors));
            }
            $this->newLine();
        }

        if ($fontIssues !== []) {
            $this->warn('Hardcoded font-family declarations (' . count($fontIssues) . ' files):');
            foreach ($fontIssues as $file) {
                $this->line("  {$file}");
            }
        }

        return self::SUCCESS;
    }
}
