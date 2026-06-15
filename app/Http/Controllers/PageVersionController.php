<?php

namespace App\Http\Controllers;

use App\Models\Page;
use App\Models\PageVersion;
use Illuminate\Support\Facades\Auth;

class PageVersionController extends Controller
{
    // GET /admin/pages/{id}/versions (HTML view or API)
    public function index(Page $page)
    {
        $this->authorize('view', $page);

        $versions = $page->versions()
            ->with('user')
            ->get(['id', 'page_id', 'version_number', 'change_note', 'saved_by', 'created_at']);

        if (request()->expectsJson() || request()->header('Accept') === 'application/json') {
            return response()->json([
                'success' => true,
                'data' => $versions
            ]);
        }
        
        return view('admin.pages.versions', compact('page', 'versions'));
    }
    
    // GET /admin/pages/{id}/versions/{vid}
    public function show(Page $page, PageVersion $version)
    {
        $this->authorize('view', $page);

        abort_unless($version->page_id === $page->id, 404);
        
        return response()->json([
            'success' => true,
            'data' => [
                'content' => $version->content,
                'version_number' => $version->version_number,
                'change_note' => $version->change_note,
                'created_at' => $version->created_at,
                'saved_by' => $version->user?->name
            ]
        ]);
    }
    
    // POST /admin/pages/{id}/versions/{vid}/restore
    public function restore(Page $page, PageVersion $version)
    {
        $this->authorize('update', $page);

        abort_unless($version->page_id === $page->id, 404);

        $this->createVersionSnapshot($page, 'Before restore from version #' . $version->version_number);
        
        $restoredContent = is_array($version->content) ? $version->content : [];

        $page->update([
            'title' => $restoredContent['title'] ?? $page->title,
            'slug' => $restoredContent['slug'] ?? $page->slug,
            'content' => $restoredContent['content'] ?? $page->content,
            'status' => $restoredContent['status'] ?? $page->status,
            'template' => $restoredContent['template'] ?? $page->template,
            'meta_title' => $restoredContent['meta_title'] ?? $page->meta_title,
            'meta_description' => $restoredContent['meta_description'] ?? $page->meta_description,
        ]);

        if (request()->expectsJson() || request()->header('Accept') === 'application/json') {
            return response()->json([
                'success' => true,
                'message' => 'Page restored successfully',
                'data' => $restoredContent
            ]);
        }

        return redirect()
            ->route('admin.pages.versions.index', $page)
            ->with('success', 'Page restored successfully.');
    }
    
    // Helper method for creating snapshot
    private function createVersionSnapshot($page, $note = null)
    {
        $latestVersion = $page->versions()->max('version_number') ?? 0;
        $nextVersion = round($latestVersion + 0.1, 1);
        
        PageVersion::create([
            'page_id' => $page->id,
            'content' => [
                'title' => $page->title,
                'slug' => $page->slug,
                'content' => $page->content,
                'status' => $page->status,
                'template' => $page->template,
                'meta_title' => $page->meta_title,
                'meta_description' => $page->meta_description,
            ],
            'version_number' => $nextVersion,
            'saved_by' => Auth::id(),
            'change_note' => $note ?? 'Auto-saved before restore'
        ]);
    }
}
