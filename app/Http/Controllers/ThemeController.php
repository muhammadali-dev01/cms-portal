<?php

namespace App\Http\Controllers;

use App\Http\Requests\ThemeImportRequest;
use App\Models\Theme;
use App\Models\ThemeVersion;
use App\Services\ThemeService;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class ThemeController extends Controller
{
    public function __construct(
        protected ThemeService $themeService
    ) {}

    public function index()
    {
        $themes = Theme::with(['latestVersion', 'assignment'])->get();
        $active = $themes->firstWhere('is_active', true);
        $builtin = $themes->where('source_type', 'builtin');
        $imported = $themes->where('source_type', 'imported');

        return view('admin.themes.index', compact('active', 'builtin', 'imported', 'themes'));
    }

    public function create()
    {
        return view('admin.themes.create');
    }

    public function store(ThemeImportRequest $request)
    {
        try {
            $this->themeService->importFromZip(
                $request->file('theme_zip'),
                auth()->id() ?? 0
            );

            return redirect()->route('admin.themes.index')
                ->with('success', 'Theme installed successfully!');
        } catch (ValidationException $e) {
            return back()
                ->withErrors($e->errors())
                ->with('error', collect($e->errors())->flatten()->first());
        }
    }

    public function show(Theme $theme)
    {
        $theme->load(['versions', 'assets', 'assignment']);

        return response()->json($theme);
    }

    public function update(Request $request, Theme $theme)
    {
        $validated = $request->validate([
            'name' => 'sometimes|string|max:150',
            'description' => 'sometimes|nullable|string',
            'author' => 'sometimes|nullable|string|max:150',
        ]);

        $theme->update($validated);

        return redirect()->route('admin.themes.index')
            ->with('success', 'Theme updated successfully!');
    }

    public function activate(Theme $theme)
    {
        $this->themeService->activateTheme($theme, auth()->id() ?? 0);

        if (request()->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => "Theme '{$theme->name}' activated successfully!",
            ]);
        }

        return back()->with('success', "Theme '{$theme->name}' activated successfully!");
    }

    public function preview(Theme $theme)
    {
        $themeSettings = $theme->published_config ?? $theme->settings ?? [];

        return view('admin.themes.preview', compact('theme', 'themeSettings'));
    }

    public function customize(Theme $theme)
    {
        $config = $theme->draft_config ?? $theme->settings ?? [];

        $page = (object) [
            'id' => null,
            'title' => 'Theme: ' . $theme->name,
            'content' => json_encode([
                'components' => $config['components'] ?? [],
                'globalStyles' => $config['globalStyles'] ?? ($config['settings']['globalStyles'] ?? []),
            ]),
            'status' => $theme->status,
        ];

        return view('admin.pages.create', [
            'page' => $page,
            'theme' => $theme,
            'themeId' => $theme->id,
            'isThemeMode' => true,
        ]);
    }

    public function saveDraft(Request $request, Theme $theme)
    {
        $validated = $request->validate(['config' => 'required|array']);
        $theme = $this->themeService->saveDraft($theme, $validated['config']);

        return response()->json([
            'success' => true,
            'status' => $theme->status,
        ]);
    }

    public function publish(Theme $theme)
    {
        $theme = $this->themeService->publishDraft($theme, auth()->id() ?? 0);

        return response()->json([
            'success' => true,
            'published_at' => $theme->last_published_at?->toISOString(),
        ]);
    }

    /** @deprecated Use saveDraft() */
    public function saveThemeContent(Request $request, $id)
    {
        $theme = Theme::findOrFail($id);

        return $this->saveDraft($request->merge([
            'config' => [
                'components' => $request->components ?? [],
                'globalStyles' => $request->globalStyles ?? [],
            ],
        ]), $theme);
    }

    /** @deprecated Use saveDraft() */
    public function updateSettings(Request $request, $id)
    {
        $theme = Theme::findOrFail($id);
        $theme->settings = $request->settings;
        $theme->save();

        return response()->json([
            'success' => true,
            'message' => 'Theme settings updated!',
        ]);
    }

    public function export(Theme $theme)
    {
        $data = $this->themeService->exportToJson($theme);

        return response()->json($data)
            ->header('Content-Disposition', 'attachment; filename="' . $theme->slug . '-theme.json"');
    }

    public function versions(Theme $theme)
    {
        return response()->json(
            $theme->versions()
                ->select('id', 'version_number', 'status', 'change_note', 'created_at')
                ->get()
        );
    }

    public function restore(Theme $theme, ThemeVersion $version)
    {
        abort_unless($version->theme_id === $theme->id, 404);

        $this->themeService->restoreVersion($version, auth()->id() ?? 0);

        return redirect()
            ->route('admin.themes.customize', $theme)
            ->with('success', 'Theme version restored and published.');
    }

    public function destroy(Theme $theme)
    {
        try {
            $this->themeService->deleteTheme($theme);
        } catch (ValidationException $e) {
            if (request()->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => collect($e->errors())->flatten()->first(),
                ], 400);
            }

            return back()->with('error', collect($e->errors())->flatten()->first());
        }

        if (request()->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Theme deleted successfully!',
            ]);
        }

        return redirect()->route('admin.themes.index')
            ->with('success', 'Theme deleted successfully!');
    }
}
