<?php

namespace App\Services;

use Illuminate\Filesystem\Filesystem;
use Illuminate\View\Compilers\BladeCompiler;
use Illuminate\View\Factory as ViewFactory;
use Throwable;

class WidgetLoader
{
    public function __construct(
        private ViewFactory $view,
        private BladeCompiler $compiler,
        private Filesystem $files,
    ) {}

    /**
     * Load all widget blade files into shared registration arrays.
     *
     * Blade @include does not propagate array mutations back to the parent view,
     * so each widget is evaluated in a shared scope with references (EXTR_REFS).
     */
    public function load(): array
    {
        $widgetCategories = [];
        $widgetDefaults = [];
        $widgetRenders = [];
        $widgetPanels = [];
        $widgetIcons = [];
        $widgetLayouts = [];

        $widgetsPath = resource_path('views/admin/pages/partials/widgets');
        $widgetFiles = glob($widgetsPath . '/_*.blade.php') ?: [];

        sort($widgetFiles);

        foreach ($widgetFiles as $file) {
            $filename = basename($file);
            $widgetName = str_replace(['_', '.blade.php'], '', $filename);
            $viewName = 'admin.pages.partials.widgets._' . $widgetName;

            try {
                $this->renderWithSharedRefs(
                    $viewName,
                    $widgetCategories,
                    $widgetDefaults,
                    $widgetRenders,
                    $widgetPanels,
                    $widgetIcons,
                    $widgetLayouts,
                );
            } catch (Throwable $e) {
                report($e);
            }
        }

        return compact(
            'widgetCategories',
            'widgetDefaults',
            'widgetRenders',
            'widgetPanels',
            'widgetIcons',
            'widgetLayouts',
        );
    }

    private function renderWithSharedRefs(
        string $viewName,
        array &$widgetCategories,
        array &$widgetDefaults,
        array &$widgetRenders,
        array &$widgetPanels,
        array &$widgetIcons,
        array &$widgetLayouts,
    ): void {
        $path = $this->view->getFinder()->find($viewName);
        $compiled = $this->compiler->getCompiledPath($path);

        if (! $this->files->exists($compiled)) {
            $this->compiler->compile($path);
        }

        $data = [
            'widgetCategories' => &$widgetCategories,
            'widgetDefaults' => &$widgetDefaults,
            'widgetRenders' => &$widgetRenders,
            'widgetPanels' => &$widgetPanels,
            'widgetIcons' => &$widgetIcons,
            'widgetLayouts' => &$widgetLayouts,
            '__env' => $this->view,
        ];

        $__path = $compiled;
        $__data = $data;

        ob_start();
        (static function () use ($__path, $__data) {
            extract($__data, EXTR_REFS | EXTR_SKIP);
            require $__path;
        })();
        ob_end_clean();
    }
}
