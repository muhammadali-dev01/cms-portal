<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Filesystem\Filesystem;

class SyncWidgetScripts extends Command
{
    protected $signature = 'widgets:sync-js';

    protected $description = 'Copy widget JavaScript files from resources to public';

    public function handle(Filesystem $files): int
    {
        $source = resource_path('js/page-builder/widgets');
        $target = public_path('js/page-builder/widgets');

        if (! $files->isDirectory($source)) {
            $this->error("Source not found: {$source}");

            return self::FAILURE;
        }

        $files->ensureDirectoryExists($target);

        $count = 0;
        foreach ($files->files($source) as $file) {
            if ($file->getExtension() !== 'js') {
                continue;
            }

            $files->copy($file->getPathname(), $target . '/' . $file->getFilename());
            $count++;
        }

        $utilsSource = resource_path('js/page-builder/utils');
        $utilsTarget = public_path('js/page-builder/utils');
        if ($files->isDirectory($utilsSource)) {
            $files->ensureDirectoryExists($utilsTarget);
            foreach ($files->files($utilsSource) as $file) {
                if ($file->getExtension() !== 'js') {
                    continue;
                }
                $files->copy($file->getPathname(), $utilsTarget . '/' . $file->getFilename());
            }
        }

        $base = resource_path('js/page-builder/BaseWidget.js');
        if ($files->exists($base)) {
            $files->ensureDirectoryExists(public_path('js/page-builder'));
            $files->copy($base, public_path('js/page-builder/BaseWidget.js'));
        }

        $this->info("Synced {$count} widget JS files to public/js/page-builder/widgets/");

        return self::SUCCESS;
    }
}
